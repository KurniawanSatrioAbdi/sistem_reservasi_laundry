<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $layanans = [
            [
                'nama_layanan' => 'Cuci Komplit Reguler',
                'satuan' => 'Kg',
                'harga' => 7000,
                'estimasi_hari' => 2,
                'status' => 'aktif',
            ],
            [
                'nama_layanan' => 'Cuci Express',
                'satuan' => 'Kg',
                'harga' => 12000,
                'estimasi_hari' => 1,
                'status' => 'aktif',
            ],
            [
                'nama_layanan' => 'Cuci Kering Lipat',
                'satuan' => 'Kg',
                'harga' => 5000,
                'estimasi_hari' => 2,
                'status' => 'aktif',
            ],
            [
                'nama_layanan' => 'Cuci Bedcover',
                'satuan' => 'Pcs',
                'harga' => 25000,
                'estimasi_hari' => 3,
                'status' => 'aktif',
            ],
        ];

        foreach ($layanans as $data) {
            Layanan::updateOrCreate(
                ['nama_layanan' => $data['nama_layanan']],
                $data
            );
        }
    }
}
