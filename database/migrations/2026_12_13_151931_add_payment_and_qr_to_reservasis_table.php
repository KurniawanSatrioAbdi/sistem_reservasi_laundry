<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            if (!Schema::hasColumn('reservasis', 'kode_pengambilan')) {
                $table->string('kode_pengambilan', 10)->nullable()->unique()->after('kode_reservasi');
            }

            if (!Schema::hasColumn('reservasis', 'snap_token')) {
                $table->string('snap_token')->nullable()->after('metode_pembayaran');
            }

            if (!Schema::hasColumn('reservasis', 'waktu_diambil')) {
                $table->timestamp('waktu_diambil')->nullable()->after('status_cucian');
            }

            $table->string('metode_pembayaran', 50)->nullable()->change();
        });

        // Isi PIN pengambilan untuk data reservasi lama yang belum punya kode_pengambilan
        $existingIds = DB::table('reservasis')
            ->whereNull('kode_pengambilan')
            ->pluck('id');

        foreach ($existingIds as $id) {
            do {
                $pin = strtoupper(Str::random(6));
            } while (DB::table('reservasis')->where('kode_pengambilan', $pin)->exists());

            DB::table('reservasis')
                ->where('id', $id)
                ->update(['kode_pengambilan' => $pin]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            $columnsToDrop = [];
            foreach (['kode_pengambilan', 'snap_token', 'waktu_diambil'] as $column) {
                if (Schema::hasColumn('reservasis', $column)) {
                    $columnsToDrop[] = $column;
                }
            }

            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
