<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    protected $fillable = [
        'alasan_pembatalan',
        'dibatalkan_oleh',
        'dibatalkan_pada',
        'user_id',
        'foto_masuk',
        'foto_pulang',
        'status_waktu',
        'tanggal',
        'jam_masuk',
        'jam_pulang',
        'keterangan',
        'status',
        'alasan_penolakan',
        'diverifikasi_oleh',
        'diverifikasi_pada',
    ];

    protected $casts = [
        'dibatalkan_pada' => 'datetime',
        'tanggal' => 'date',
        'diverifikasi_pada' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}