<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    use HasFactory;

    protected $table = 'layanans';

    protected $fillable = [
        'nama_layanan',
        'satuan',
        'harga',
        'estimasi_hari',
        'status',
    ];

    protected $casts = [
        'harga' => 'integer',
        'estimasi_hari' => 'integer',
    ];

    /**
     * Relasi ke daftar reservasi yang memilih layanan ini.
     */
    public function reservasis(): HasMany
    {
        return $this->hasMany(Reservasi::class, 'layanan_id');
    }
}
