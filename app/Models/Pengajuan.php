<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $fillable = [
        'user_id', 'jenis', 'tanggal', 'jam_masuk', 'jam_pulang', 'alasan',
        'bukti', 'status', 'alasan_penolakan', 'diproses_oleh', 'diproses_pada',
    ];

    protected $casts = [
        'tanggal'       => 'date',
        'diproses_pada' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}