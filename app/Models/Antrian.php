<?php

namespace App\Models;

use App\Enums\StatusAntrian;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Antrian extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_antrian',
        'layanan_id',
        'loket_id',
        'dilayani_oleh',
        'status',
        'waktu_dipanggil',
        'waktu_selesai',
    ];

    protected $casts = [
        'waktu_dipanggil' => 'datetime',
        'waktu_selesai' => 'datetime',
        'status' => StatusAntrian::class,
    ];

    /** Relasi */
    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }

    public function loket(): BelongsTo
    {
        return $this->belongsTo(Loket::class, 'loket_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dilayani_oleh');
    }
}

