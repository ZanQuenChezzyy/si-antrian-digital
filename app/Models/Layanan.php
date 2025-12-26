<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    use HasFactory;
    protected $fillable = [
        'kode',
        'nama',
        'awalan',
        'estimasi_waktu',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    /** Relasi */
    public function loket(): HasMany
    {
        return $this->hasMany(Loket::class, 'layanan_id');
    }

    public function antrian(): HasMany
    {
        return $this->hasMany(Antrian::class, 'layanan_id');
    }
}

