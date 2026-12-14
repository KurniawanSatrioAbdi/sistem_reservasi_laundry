<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Reservasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Halaman utama publik dengan daftar layanan aktif dari database.
     */
    public function index(): View
    {
        $layanans = Layanan::where('status', 'aktif')
            ->orderBy('id')
            ->get();

        return view('landing.home', compact('layanans'));
    }

    /**
     * Halaman khusus formulir pemesanan / reservasi laundry.
     */
    public function pesan(Request $request): View
    {
        $layanans = Layanan::where('status', 'aktif')
            ->orderBy('id')
            ->get();

        $selectedLayananId = $request->query('layanan');

        return view('landing.pesan', compact('layanans', 'selectedLayananId'));
    }

    /**
     * Simpan pemesanan reservasi dari halaman publik.
     */
    public function storeReservasi(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:255'],
            'no_wa' => ['required', 'string', 'max:25'],
            'alamat' => ['required', 'string'],
            'layanan_id' => [
                'required',
                Rule::exists('layanans', 'id')->where('status', 'aktif'),
            ],
            'jenis_pengantaran' => ['required', 'in:pickup_delivery,drop_off'],
            'tanggal_jemput' => ['required', 'date', 'after_or_equal:today'],
            'jam_jemput' => ['required', 'string', 'max:50'],
            'catatan' => ['nullable', 'string'],
        ], [
            'nama_pelanggan.required' => 'Nama lengkap wajib diisi.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'layanan_id.required' => 'Silakan pilih paket layanan terlebih dahulu.',
            'layanan_id.exists' => 'Paket layanan yang dipilih tidak tersedia.',
            'tanggal_jemput.required' => 'Tanggal jemput/antar wajib diisi.',
            'tanggal_jemput.after_or_equal' => 'Tanggal jemput/antar minimal hari ini.',
            'jam_jemput.required' => 'Jam jemput/antar wajib dipilih.',
        ]);

        $kodeReservasi = Reservasi::generateKodeReservasi();

        Reservasi::create([
            'kode_reservasi' => $kodeReservasi,
            'nama_pelanggan' => $validated['nama_pelanggan'],
            'no_wa' => $validated['no_wa'],
            'alamat' => $validated['alamat'],
            'layanan_id' => $validated['layanan_id'],
            'jenis_pengantaran' => $validated['jenis_pengantaran'],
            'tanggal_jemput' => $validated['tanggal_jemput'],
            'jam_jemput' => $validated['jam_jemput'],
            'berat_aktual' => null,
            'total_biaya' => 0,
            'status_pembayaran' => 'belum_bayar',
            'metode_pembayaran' => null,
            'status_cucian' => 'menunggu_konfirmasi',
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect(route('home') . '#form-reservasi')
            ->with('reservasi_sukses', $kodeReservasi);
    }

    /**
     * Halaman publik untuk cek status cucian berdasarkan kode reservasi.
     */
    public function cekStatus(Request $request): View
    {
        $rawKode = trim((string) $request->query('kode', ''));
        $kode = $rawKode !== '' ? Reservasi::extractKodeFromScan($rawKode) : '';
        $reservasi = null;

        if ($kode !== '') {
            $reservasi = Reservasi::with('layanan')
                ->where('kode_reservasi', $kode)
                ->orWhere('kode_pengambilan', strtoupper($kode))
                ->first();
        }

        return view('landing.cek-status', compact('kode', 'reservasi'));
    }
}
