<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loket extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor',
        'nama',
        'layanan_id',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    /** Relasi */
    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }

    public function antrian(): HasMany
    {
        return $this->hasMany(Antrian::class, 'loket_id');
    }

    public function petugas(): HasMany
    {
        return $this->hasMany(User::class, 'counter_id');
    }
}

