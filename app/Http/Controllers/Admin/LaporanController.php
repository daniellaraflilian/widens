<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Departemen;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $this->pastikanAdmin();

        [$bulan, $departemenId, $baris] = $this->susun($request);
        $departemens = Departemen::orderBy('nama')->get();

        return view('admin.laporan.index', compact('bulan', 'departemenId', 'baris', 'departemens'));
    }

    public function unduh(Request $request)
    {
        $this->pastikanAdmin();

        [$bulan, , $baris] = $this->susun($request);

        return response()->streamDownload(function () use ($baris) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Nama', 'Email', 'Departemen', 'Hadir', 'Tepat waktu', 'Terlambat', 'Izin', 'Sakit', 'Alpha', 'Dibatalkan']);
            foreach ($baris as $b) {
                fputcsv($out, [
                    $b['nama'], $b['email'], $b['departemen'],
                    $b['hadir'], $b['tepat_waktu'], $b['terlambat'],
                    $b['izin'], $b['sakit'], $b['alpha'], $b['dibatalkan'],
                ]);
            }
            fclose($out);
        }, 'rekap-kehadiran-'.$bulan.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function susun(Request $request): array
    {
        $bulan = (string) $request->query('bulan');
        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
            $bulan = now()->format('Y-m');
        }

        $awal = Carbon::createFromFormat('Y-m-d', $bulan.'-01')->startOfMonth();
        $akhir = $awal->copy()->endOfMonth();
        $departemenId = $request->query('departemen_id');

        $peserta = User::with('departemen')
            ->where('role', 'Peserta_Magang')
            ->when($departemenId, fn ($q) => $q->where('departemen_id', $departemenId))
            ->orderBy('name')
            ->get();

        $idPeserta = $peserta->pluck('id');

        $absensi = Absensi::whereIn('user_id', $idPeserta)
            ->whereBetween('tanggal', [$awal->toDateString(), $akhir->toDateString()])
            ->get()
            ->groupBy('user_id');

        $menunggu = Pengajuan::whereIn('user_id', $idPeserta)
            ->where('status', 'menunggu')
            ->whereBetween('tanggal', [$awal->toDateString(), $akhir->toDateString()])
            ->get()
            ->groupBy('user_id');

        $hariKerja = config('absensi.hari_kerja', [1, 2, 3, 4, 5]);
        $libur = config('absensi.hari_libur', []);
        $kemarin = today()->subDay();

        $baris = $peserta->map(function ($u) use ($absensi, $menunggu, $awal, $akhir, $hariKerja, $libur, $kemarin) {
            $a = $absensi->get($u->id, collect());
            $tercatat = $a->where('status', 'tercatat');

            $mulai = $awal->copy();
            if ($u->masa_mulai && $u->masa_mulai->gt($mulai)) {
                $mulai = $u->masa_mulai->copy();
            }
            $selesai = $akhir->copy();
            if ($u->masa_selesai && $u->masa_selesai->lt($selesai)) {
                $selesai = $u->masa_selesai->copy();
            }
            if ($kemarin->lt($selesai)) {
                $selesai = $kemarin->copy();
            }

            $adaKehadiran = $a->whereIn('status', ['tercatat', 'izin', 'sakit'])
                ->map(fn ($x) => Carbon::parse($x->tanggal)->toDateString())
                ->flip();

            $adaPengajuan = $menunggu->get($u->id, collect())
                ->map(fn ($p) => Carbon::parse($p->tanggal)->toDateString())
                ->flip();

            $alpha = 0;
            for ($d = $mulai->copy(); $d->lte($selesai); $d->addDay()) {
                $tgl = $d->toDateString();

                if (! in_array($d->isoWeekday(), $hariKerja) || in_array($tgl, $libur)) {
                    continue;
                }
                if ($adaKehadiran->has($tgl) || $adaPengajuan->has($tgl)) {
                    continue;
                }
                $alpha++;
            }

            return [
                'nama'        => $u->name,
                'email'       => $u->email,
                'departemen'  => $u->departemen->nama ?? '-',
                'hadir'       => $tercatat->count(),
                'tepat_waktu' => $tercatat->where('status_waktu', 'tepat_waktu')->count(),
                'terlambat'   => $tercatat->where('status_waktu', 'terlambat')->count(),
                'izin'        => $a->where('status', 'izin')->count(),
                'sakit'       => $a->where('status', 'sakit')->count(),
                'alpha'       => $alpha,
                'dibatalkan'  => $a->where('status', 'dibatalkan')->count(),
            ];
        });

        return [$bulan, $departemenId, $baris];
    }

    private function pastikanAdmin(): void
    {
        abort_unless(auth()->user()->role === 'Admin', 403);
    }
}