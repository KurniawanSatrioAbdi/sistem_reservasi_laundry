<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class ReservationController extends Controller
{
    /**
     * 1. Simpan data dari form Landing Page -> Redirect ke halaman detail proses
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan'    => 'required|string|max:255',
            'no_wa'             => 'required|string|max:20',
            'layanan_id'        => 'required|exists:layanans,id',
            'jenis_pengantaran' => 'required|in:pickup_delivery,drop_off',
            'tanggal_jemput'    => 'required|date',
            'jam_jemput'        => 'required|string',
            'alamat'            => 'required|string',
            'catatan'           => 'nullable|string',
        ]);

        $reservasi = Reservasi::create([
            ...$validated,
            'kode_reservasi'    => Reservasi::generateKodeReservasi(),
            'kode_pengambilan'  => Reservasi::generateKodePengambilan(),
            'status_pembayaran' => 'belum_bayar',
            'status_cucian'     => 'menunggu_konfirmasi',
        ]);

        return redirect()->route('reservations.detail', $reservasi->kode_reservasi);
    }

    /**
     * 2. Halaman Baru: Detail Reservasi, Tombol WA Admin, Bayar Midtrans, & Tiket QR
     */
    public function detail($kode)
    {
        $reservasi = Reservasi::with('layanan')
            ->where('kode_reservasi', $kode)
            ->firstOrFail();

        return view('reservations.detail', compact('reservasi'));
    }

    /**
     * 3. Generate Snap Token Midtrans Sandbox
     */
    public function pay($kode)
    {
        $reservasi = Reservasi::with('layanan')
            ->where('kode_reservasi', $kode)
            ->firstOrFail();

        if (!$reservasi->total_biaya || $reservasi->total_biaya <= 0) {
            return response()->json([
                'error' => 'Total tagihan belum dikonfirmasi oleh admin.'
            ], 400);
        }

        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;

        $orderId = $reservasi->kode_reservasi . '-' . time();
        $satuan  = $reservasi->layanan?->satuan ?? 'Kg';
        $berat   = $reservasi->berat_aktual ?? 1;

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int) $reservasi->total_biaya,
            ],
            'customer_details' => [
                'first_name' => $reservasi->nama_pelanggan,
                'phone'      => $reservasi->no_wa,
            ],
            'item_details' => [
                [
                    'id'       => 'LYN-' . $reservasi->layanan_id,
                    'price'    => (int) $reservasi->total_biaya,
                    'quantity' => 1,
                    'name'     => ($reservasi->layanan?->nama_layanan ?? 'Layanan Laundry') . " ({$berat} {$satuan})",
                ]
            ],
        ];

        $snapToken = Snap::getSnapToken($params);
        $reservasi->update(['snap_token' => $snapToken]);

        return response()->json(['snap_token' => $snapToken]);
    }

    /**
     * 4. Verifikasi Status Pembayaran Langsung ke API Midtrans (untuk Localhost 127.0.0.1)
     */
    public function verifyPayment(Request $request, $kode)
    {
        $request->validate([
            'order_id' => 'required|string',
        ]);

        $reservasi = Reservasi::where('kode_reservasi', $kode)->firstOrFail();

        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');

        try {
            $status = Transaction::status($request->order_id);

            if (in_array($status->transaction_status, ['capture', 'settlement'])) {
                $reservasi->update([
                    'status_pembayaran' => 'lunas',
                    'metode_pembayaran' => $status->payment_type ?? 'midtrans',
                    'status_cucian'     => $reservasi->status_cucian === 'menunggu_konfirmasi'
                        ? 'dicuci'
                        : $reservasi->status_cucian,
                ]);

                return response()->json(['status' => 'lunas']);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }

        return response()->json(['status' => 'pending']);
    }

    /**
     * 5. Webhook / Callback Resmi dari Server Midtrans
     */
    public function callback(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        $hashed = hash('sha512', $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed !== $request->signature_key) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $parts = explode('-', $request->order_id);
        if (count($parts) < 3) {
            return response()->json(['message' => 'Invalid order_id format'], 400);
        }
        $kodeReservasi = $parts[0] . '-' . $parts[1] . '-' . $parts[2];

        $reservasi = Reservasi::where('kode_reservasi', $kodeReservasi)->first();
        if (!$reservasi) {
            return response()->json(['message' => 'Reservation not found'], 404);
        }

        if (in_array($request->transaction_status, ['capture', 'settlement'])) {
            $reservasi->update([
                'status_pembayaran' => 'lunas',
                'metode_pembayaran' => $request->payment_type ?? 'midtrans',
                'status_cucian'     => $reservasi->status_cucian === 'menunggu_konfirmasi'
                    ? 'dicuci'
                    : $reservasi->status_cucian,
            ]);
        }

        return response()->json(['message' => 'OK']);
    }

    /**
     * 6. Admin: Input Berat Aktual & Hitung Otomatis Total Biaya
     */
    public function updateBill(Request $request, $id)
    {
        $request->validate([
            'berat_aktual' => 'required|numeric|min:0.1',
        ]);

        $reservasi = Reservasi::with('layanan')->findOrFail($id);
        $hargaSatuan = $reservasi->layanan?->harga ?? 0;
        $totalBiaya  = (int) round($request->berat_aktual * $hargaSatuan);

        $reservasi->update([
            'berat_aktual'  => $request->berat_aktual,
            'total_biaya'   => $totalBiaya,
            'status_cucian' => $reservasi->status_cucian === 'menunggu_konfirmasi'
                ? 'dijemput'
                : $reservasi->status_cucian,
        ]);

        return back()->with(
            'sukses',
            "Tagihan {$reservasi->kode_reservasi} diperbarui menjadi Rp " . number_format($totalBiaya, 0, ',', '.')
        );
    }

    /**
     * 7. Admin: Validasi Pengambilan Cucian via Scan QR Code atau PIN 6 Karakter
     */
    public function verifyPickup(Request $request)
    {
        $request->validate([
            'kode' => 'required|string',
        ]);

        $kode = Reservasi::extractKodeFromScan((string) $request->kode);

        $reservasi = Reservasi::where('kode_reservasi', $kode)
            ->orWhere('kode_pengambilan', strtoupper($kode))
            ->first();

        if (!$reservasi) {
            return back()->with('error', 'Kode reservasi atau PIN pengambilan tidak ditemukan.');
        }

        if ($reservasi->status_pembayaran !== 'lunas') {
            return back()->with('error', "Pesanan {$reservasi->kode_reservasi} BELUM LUNAS. Harap selesaikan pembayaran terlebih dahulu.");
        }

        if ($reservasi->status_cucian === 'diantar_diambil') {
            $waktu = $reservasi->waktu_diambil?->format('d/m/Y H:i') ?? '-';
            $aksiLabel = $reservasi->jenis_pengantaran === 'pickup_delivery'
                ? 'sudah diantar ke pelanggan'
                : 'sudah diambil pelanggan';

            return back()->with('error', "Pesanan {$reservasi->kode_reservasi} {$aksiLabel} sebelumnya pada {$waktu} WIB.");
        }

        $reservasi->update([
            'status_cucian' => 'diantar_diambil',
            'waktu_diambil' => now(),
        ]);

        $statusLabel = $reservasi->jenis_pengantaran === 'pickup_delivery'
            ? 'SUDAH DIANTAR KURIR'
            : 'SUDAH DIAMBIL PELANGGAN';

        return back()->with(
            'sukses',
            "Verifikasi berhasil! Pesanan {$reservasi->kode_reservasi} atas nama {$reservasi->nama_pelanggan} telah dikonfirmasi {$statusLabel}."
        );
    }
}