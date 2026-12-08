<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservasis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_reservasi')->unique();
            $table->string('nama_pelanggan');
            $table->string('no_wa', 25);
            $table->text('alamat');
            $table->foreignId('layanan_id')->constrained('layanans')->restrictOnDelete();
            $table->enum('jenis_pengantaran', ['pickup_delivery', 'drop_off'])->default('pickup_delivery');
            $table->date('tanggal_jemput');
            $table->string('jam_jemput');
            $table->decimal('berat_aktual', 8, 2)->nullable();
            $table->integer('total_biaya')->default(0);
            $table->enum('status_pembayaran', ['belum_bayar', 'lunas'])->default('belum_bayar');
            $table->enum('metode_pembayaran', ['tunai', 'qris', 'transfer'])->nullable();
            $table->enum('status_cucian', [
                'menunggu_konfirmasi',
                'dijemput',
                'dicuci',
                'selesai',
                'diantar_diambil',
            ])->default('menunggu_konfirmasi');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};
