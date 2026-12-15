<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Reservasi extends Model
{
    use HasFactory;

    protected $table = 'reservasis';

    protected $fillable = [
        'kode_reservasi',
        'kode_pengambilan',
        'nama_pelanggan',
        'no_wa',
        'alamat',
        'layanan_id',
        'jenis_pengantaran',
        'tanggal_jemput',
        'jam_jemput',
        'berat_aktual',
        'total_biaya',
        'status_pembayaran',
        'metode_pembayaran',
        'snap_token',
        'status_cucian',
        'waktu_diambil',
        'catatan',
    ];

    protected $casts = [
        'tanggal_jemput' => 'date',
        'berat_aktual' => 'decimal:2',
        'total_biaya' => 'integer',
        'waktu_diambil' => 'datetime',
    ];

    /**
     * Otomatis isi kode_reservasi & kode_pengambilan setiap kali data baru dibuat.
     */
    protected static function booted(): void
    {
        static::creating(function (Reservasi $reservasi) {
            if (empty($reservasi->kode_reservasi)) {
                $reservasi->kode_reservasi = static::generateKodeReservasi();
            }

            if (empty($reservasi->kode_pengambilan)) {
                $reservasi->kode_pengambilan = static::generateKodePengambilan();
            }
        });
    }

    /**
     * Generate kode reservasi unik dengan format RSV-YYYYMMDD-NNN.
     */
    public static function generateKodeReservasi(): string
    {
        $prefix = 'RSV-' . now()->format('Ymd') . '-';
        $last = static::where('kode_reservasi', 'like', $prefix . '%')
            ->orderByDesc('kode_reservasi')
            ->first();

        $nextNumber = 1;
        if ($last) {
            $lastSequence = (int) substr($last->kode_reservasi, strlen($prefix));
            $nextNumber = $lastSequence + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Generate PIN unik 6 karakter untuk validasi QR/pengambilan cucian.
     */
    public static function generateKodePengambilan(): string
    {
        do {
            $kode = strtoupper(Str::random(6));
        } while (static::where('kode_pengambilan', $kode)->exists());

        return $kode;
    }

    /**
     * Ekstrak kode reservasi (RSV-...) atau PIN dari hasil scan QR (URL maupun teks langsung).
     */
    public static function extractKodeFromScan(string $input): string
    {
        $clean = trim($input);

        if (preg_match('/RSV-\d{8}-\d+/i', $clean, $matches)) {
            return strtoupper($matches[0]);
        }

        if (filter_var($clean, FILTER_VALIDATE_URL)) {
            $query = parse_url($clean, PHP_URL_QUERY);
            if ($query) {
                parse_str($query, $params);
                if (!empty($params['kode'])) {
                    return trim((string) $params['kode']);
                }
            }
        }

        return $clean;
    }

    /**
     * Relasi ke paket layanan laundry.
     */
    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }

    /**
     * Label jenis pengantaran yang mudah dibaca.
     */
    public function getLabelJenisPengantaranAttribute(): string
    {
        return $this->jenis_pengantaran === 'pickup_delivery'
            ? 'Antar Jemput Kurir'
            : 'Ambil Sendiri (Drop Off)';
    }

    /**
     * Label status cucian yang spesifik sesuai jenis pengantaran (diantar vs diambil).
     */
    public function getLabelStatusCucianAttribute(): string
    {
        $isDelivery = $this->jenis_pengantaran === 'pickup_delivery';

        return match ($this->status_cucian) {
            'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
            'dijemput' => $isDelivery ? 'Dijemput Kurir' : 'Diterima di Outlet',
            'dicuci' => 'Sedang Dicuci',
            'selesai' => $isDelivery ? 'Selesai (Siap Diantar)' : 'Selesai (Siap Diambil)',
            'diantar_diambil' => $isDelivery ? 'Sudah Diantar Kurir' : 'Sudah Diambil Pelanggan',
            default => ucfirst(str_replace('_', ' ', (string) $this->status_cucian)),
        };
    }

    /**
     * Label verifikasi serah terima cucian pada tabel/tiket.
     */
    public function getLabelVerifikasiSerahTerimaAttribute(): string
    {
        if ($this->status_cucian === 'diantar_diambil') {
            $waktu = ($this->waktu_diambil ?? $this->updated_at)?->format('d/m/Y H:i');
            $aksi = $this->jenis_pengantaran === 'pickup_delivery'
                ? 'Sudah Diantar Kurir'
                : 'Sudah Diambil Pelanggan';

            return $waktu ? "{$aksi} ({$waktu} WIB)" : $aksi;
        }

        if ($this->status_cucian === 'selesai') {
            return $this->jenis_pengantaran === 'pickup_delivery'
                ? 'Siap Diantar (Menunggu Verifikasi)'
                : 'Siap Diambil (Menunggu Verifikasi)';
        }

        return 'Belum Diverifikasi';
    }

    /**
     * Class badge Bootstrap 4 bawaan Xeloro untuk status cucian.
     */
    public function getBadgeStatusCucianAttribute(): string
    {
        return match ($this->status_cucian) {
            'menunggu_konfirmasi' => 'badge-soft-warning',
            'dijemput' => 'badge-soft-info',
            'dicuci' => 'badge-soft-primary',
            'selesai' => 'badge-soft-success',
            'diantar_diambil' => 'badge-soft-secondary',
            default => 'badge-soft-dark',
        };
    }

    /**
     * Nomor WhatsApp dalam format internasional (62...) untuk tautan wa.me.
     */
    public function getWhatsappNumberAttribute(): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->no_wa);
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return $digits;
    }

    /**
     * URL WhatsApp berisi rincian tagihan, link pembayaran/tiket, & status cucian pelanggan.
     */
    public function getWhatsappUrlAttribute(): string
    {
        $layananNama = $this->layanan?->nama_layanan ?? '-';
        $satuan = $this->layanan?->satuan ?? 'Kg';
        $berat = $this->berat_aktual !== null ? number_format((float) $this->berat_aktual, 2, ',', '.') . ' ' . $satuan : 'Belum ditimbang';
        $total = 'Rp ' . number_format((int) $this->total_biaya, 0, ',', '.');
        $pembayaran = $this->status_pembayaran === 'lunas' ? 'Lunas' : 'Belum Bayar';
        $linkTiket = route('reservations.detail', $this->kode_reservasi);

        $pesan = "Halo *{$this->nama_pelanggan}*,\n"
            . "Berikut update reservasi laundry Anda di *Kurnia Laundry*:\n\n"
            . "• Kode: *{$this->kode_reservasi}*\n"
            . "• Layanan: {$layananNama}\n"
            . "• Berat/Jumlah: {$berat}\n"
            . "• Total Tagihan: *{$total}*\n"
            . "• Status Cucian: *{$this->label_status_cucian}*\n"
            . "• Status Pembayaran: *{$pembayaran}*\n";

        if ($this->status_pembayaran === 'lunas' && $this->kode_pengambilan) {
            $pesan .= "• PIN Pengambilan: *{$this->kode_pengambilan}*\n";
        }

        $pesan .= "\nCek tagihan, bayar online, & tiket QR:\n{$linkTiket}\n\n"
            . "Terima kasih telah mempercayakan cucian Anda kepada kami.";

        return 'https://wa.me/' . $this->whatsapp_number . '?text=' . urlencode($pesan);
    }
}