<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\RingkasanAbsensi;

class DashboardController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'Admin', 403);

        $peserta = RingkasanAbsensi::pesertaAktif();
        $baris = RingkasanAbsensi::hariIni($peserta);
        $hariKerja = RingkasanAbsensi::hariKerjaHariIni();

        $ringkas = RingkasanAbsensi::hitung($baris);

        $perDepartemen = $baris
            ->groupBy(fn ($b) => $b['user']->departemen->nama ?? 'Tanpa departemen')
            ->map(fn ($g) => RingkasanAbsensi::hitung($g))
            ->sortKeys();

        $belumAbsen = $hariKerja ? $baris->where('status', 'belum')->values() : collect();

        $segeraBerakhir = $peserta
            ->filter(fn ($u) => $u->masa_selesai && $u->masa_selesai->lte(today()->addDays(7)))
            ->sortBy('masa_selesai')
            ->values();

        return view('admin.dashboard', [
            'hariKerja'         => $hariKerja,
            'ringkas'           => $ringkas,
            'perDepartemen'     => $perDepartemen,
            'belumAbsen'        => $belumAbsen,
            'segeraBerakhir'    => $segeraBerakhir,
            'pengajuanMenunggu' => RingkasanAbsensi::pengajuanMenunggu(),
            'tren'              => RingkasanAbsensi::tren($peserta),
        ]);
    }
}