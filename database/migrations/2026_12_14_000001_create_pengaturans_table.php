<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengaturans', function (Blueprint $table) {
            $table->id();
            $table->string('kunci')->unique();
            $table->text('nilai')->nullable();
            $table->timestamps();
        });

        $defaults = [
            ['kunci' => 'nama_outlet', 'nilai' => 'Kurnia Laundry'],
            ['kunci' => 'no_wa_admin', 'nilai' => '6281234567890'],
            ['kunci' => 'jam_operasional', 'nilai' => 'Senin - Minggu: 07:00 - 21:00 WIB'],
            ['kunci' => 'alamat_outlet', 'nilai' => 'Jl. Merdeka No. 10, Purwokerto'],
        ];

        foreach ($defaults as $item) {
            DB::table('pengaturans')->insert([
                ...$item,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaturans');
    }
};
