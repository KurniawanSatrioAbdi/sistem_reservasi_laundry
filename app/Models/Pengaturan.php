<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturans';

    protected $fillable = [
        'kunci',
        'nilai',
    ];

    /**
     * Ambil nilai pengaturan berdasarkan kunci dengan nilai default opsional.
     */
    public static function getNilai(string $kunci, ?string $default = null): ?string
    {
        $row = static::where('kunci', $kunci)->first();

        return $row ? $row->nilai : $default;
    }

    /**
     * Simpan atau perbarui nilai pengaturan.
     */
    public static function setNilai(string $kunci, ?string $nilai): void
    {
        static::updateOrCreate(
            ['kunci' => $kunci],
            ['nilai' => $nilai]
        );
    }
}
