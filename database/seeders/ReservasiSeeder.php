<?php

namespace Database\Seeders;

use App\Models\Layanan;
use App\Models\Reservasi;
use Illuminate\Database\Seeder;

class ReservasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reguler = Layanan::where('nama_layanan', 'Cuci Komplit Reguler')->first() ?? Layanan::first();
        $express = Layanan::where('nama_layanan', 'Cuci Express')->first() ?? $reguler;
        $kering = Layanan::where('nama_layanan', 'Cuci Kering Lipat')->first() ?? $reguler;
        $bedcover = Layanan::where('nama_layanan', 'Cuci Bedcover')->first() ?? $reguler;

        $today = now()->format('Y-m-d');
        $todayCode = now()->format('Ymd');

        $reservasis = [
            [
                'kode_reservasi' => "RSV-{$todayCode}-001",
                'nama_pelanggan' => 'Budi Santoso',
                'no_wa' => '081234567890',
                'alamat' => 'Jl. Merdeka No. 12, Purwokerto',
                'layanan_id' => $reguler->id,
                'jenis_pengantaran' => 'pickup_delivery',
                'tanggal_jemput' => $today,
                'jam_jemput' => '09:00 - 11:00',
                'berat_aktual' => null,
                'total_biaya' => 0,
                'status_pembayaran' => 'belum_bayar',
                'metode_pembayaran' => null,
                'status_cucian' => 'menunggu_konfirmasi',
                'catatan' => 'Pakaian putih mohon dipisah.',
            ],
            [
                'kode_reservasi' => "RSV-{$todayCode}-002",
                'nama_pelanggan' => 'Siti Aminah',
                'no_wa' => '085678901234',
                'alamat' => 'Perum Griya Indah Blok B4',
                'layanan_id' => $express->id,
                'jenis_pengantaran' => 'pickup_delivery',
                'tanggal_jemput' => $today,
                'jam_jemput' => '13:00 - 15:00',
                'berat_aktual' => 4.50,
                'total_biaya' => (int) round(4.50 * $express->harga),
                'status_pembayaran' => 'belum_bayar',
                'metode_pembayaran' => null,
                'status_cucian' => 'dicuci',
                'catatan' => 'Butuh selesai cepat untuk acara besok pagi.',
            ],
            [
                'kode_reservasi' => "RSV-{$todayCode}-003",
                'nama_pelanggan' => 'Andi Wijaya',
                'no_wa' => '082198765432',
                'alamat' => 'Jl. Sudirman No. 88 (Datang Langsung)',
                'layanan_id' => $kering->id,
                'jenis_pengantaran' => 'drop_off',
                'tanggal_jemput' => now()->subDay()->format('Y-m-d'),
                'jam_jemput' => '10:30',
                'berat_aktual' => 6.00,
                'total_biaya' => (int) round(6.00 * $kering->harga),
                'status_pembayaran' => 'lunas',
                'metode_pembayaran' => 'qris',
                'status_cucian' => 'selesai',
                'catatan' => 'Pewangi lavender.',
            ],
            [
                'kode_reservasi' => "RSV-{$todayCode}-004",
                'nama_pelanggan' => 'Dewi Lestari',
                'no_wa' => '081345678901',
                'alamat' => 'Jl. Ahmad Yani No. 45',
                'layanan_id' => $bedcover->id,
                'jenis_pengantaran' => 'pickup_delivery',
                'tanggal_jemput' => now()->subDays(2)->format('Y-m-d'),
                'jam_jemput' => '15:00 - 17:00',
                'berat_aktual' => 2.00,
                'total_biaya' => (int) round(2.00 * $bedcover->harga),
                'status_pembayaran' => 'lunas',
                'metode_pembayaran' => 'transfer',
                'status_cucian' => 'diantar_diambil',
                'catatan' => '2 pcs bedcover ukuran king.',
            ],
            [
                'kode_reservasi' => "RSV-{$todayCode}-005",
                'nama_pelanggan' => 'Rizky Pratama',
                'no_wa' => '087812345678',
                'alamat' => 'Jl. Diponegoro No. 19',
                'layanan_id' => $reguler->id,
                'jenis_pengantaran' => 'pickup_delivery',
                'tanggal_jemput' => $today,
                'jam_jemput' => '16:00 - 18:00',
                'berat_aktual' => 3.20,
                'total_biaya' => (int) round(3.20 * $reguler->harga),
                'status_pembayaran' => 'lunas',
                'metode_pembayaran' => 'tunai',
                'status_cucian' => 'selesai',
                'catatan' => 'Kurir hubungi saat sudah di depan pagar.',
            ],
        ];

        foreach ($reservasis as $data) {
            Reservasi::updateOrCreate(
                ['kode_reservasi' => $data['kode_reservasi']],
                $data
            );
        }
    }
}
