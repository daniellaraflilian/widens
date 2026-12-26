<?php

namespace App\Http\Controllers\Pic;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\User;
use App\Services\RingkasanAbsensi;

class DashboardController extends Controller
{
    public function index()
    {
        $pic = auth()->user();
        abort_unless($pic->role === 'PIC' && $pic->departemen_id, 403);

        $peserta = RingkasanAbsensi::pesertaAktif($pic->departemen_id);
        $baris = RingkasanAbsensi::hariIni($peserta);
        $hariKerja = RingkasanAbsensi::hariKerjaHariIni();

        $semuaId = User::where('role', 'Peserta_Magang')
            ->where('departemen_id', $pic->departemen_id)
            ->pluck('id');

        $bulan = Absensi::whereIn('user_id', $semuaId)
            ->whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->get();

        $rekap = [
            'hadir'      => $bulan->where('status', 'tercatat')->count(),
            'terlambat'  => $bulan->where('status', 'tercatat')->where('status_waktu', 'terlambat')->count(),
            'izin'       => $bulan->where('status', 'izin')->count(),
            'sakit'      => $bulan->where('status', 'sakit')->count(),
            'dibatalkan' => $bulan->where('status', 'dibatalkan')->count(),
        ];

        return view('pic.dashboard', [
            'hariKerja'         => $hariKerja,
            'baris'             => $baris,
            'ringkas'           => RingkasanAbsensi::hitung($baris),
            'pengajuanMenunggu' => RingkasanAbsensi::pengajuanMenunggu($semuaId),
            'tren'              => RingkasanAbsensi::tren($peserta),
            'rekap'             => $rekap,
        ]);
    }
}