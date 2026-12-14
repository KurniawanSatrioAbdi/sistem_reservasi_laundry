<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::where('email', 'kurniawanlaundry@gmail.com')
            ->orWhere('username', 'kurnialaundry')
            ->delete();

        User::create([
            'name' => 'Admin Kurnia Laundry',
            'username' => 'kurnialaundry',
            'email' => 'kurnialaundry@gmail.com',
            'role' => 'admin',
            'password' => '12345',
        ]);

        $this->call([
            LayananSeeder::class,
            ReservasiSeeder::class,
        ]);
    }
}
