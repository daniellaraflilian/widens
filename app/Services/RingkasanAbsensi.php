<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class RingkasanAbsensi
{
    /** Peserta aktif yang masa magangnya mencakup hari ini, opsional per departemen. */
    public static function pesertaAktif(?int $departemenId = null): Collection
    {
        return User::with('departemen')
            ->where('role', 'Peserta_Magang')
            ->where('aktif', true)
            ->where(fn ($q) => $q->whereNull('masa_mulai')->orWhere('masa_mulai', '<=', today()))
            ->where(fn ($q) => $q->whereNull('masa_selesai')->orWhere('masa_selesai', '>=', today()))
            ->when($departemenId, fn ($q) => $q->where('departemen_id', $departemenId))
            ->orderBy('name')
            ->get();
    }

    public static function hariKerjaHariIni(): bool
    {
        $kerja = config('absensi.hari_kerja', [1, 2, 3, 4, 5]);
        $libur = config('absensi.hari_libur', []);

        return in_array(today()->isoWeekday(), $kerja)
            && ! in_array(today()->toDateString(), $libur);
    }

    /** Satu baris per peserta: status absensi hari ini. */
    public static function hariIni(Collection $peserta): Collection
    {
        $absensi = Absensi::whereIn('user_id', $peserta->pluck('id'))
            ->whereDate('tanggal', today())
            ->get()
            ->keyBy('user_id');

        return $peserta->map(function ($u) use ($absensi) {
            $a = $absensi->get($u->id);
            $status = 'belum';

            if ($a) {
                $status = match ($a->status) {
                    'tercatat' => $a->status_waktu === 'terlambat' ? 'terlambat' : 'tepat_waktu',
                    'izin'     => 'izin',
                    'sakit'    => 'sakit',
                    default    => 'belum',
                };
            }

            return [
                'user'   => $u,
                'status' => $status,
                'masuk'  => $a->jam_masuk ?? null,
                'pulang' => $a->jam_pulang ?? null,
            ];
        });
    }

    public static function hitung(Collection $baris): array
    {
        $n = fn (string $s) => $baris->where('status', $s)->count();

        return [
            'total'       => $baris->count(),
            'tepat_waktu' => $n('tepat_waktu'),
            'terlambat'   => $n('terlambat'),
            'hadir'       => $n('tepat_waktu') + $n('terlambat'),
            'izin'        => $n('izin'),
            'sakit'       => $n('sakit'),
            'belum'       => $n('belum'),
        ];
    }

    public static function pengajuanMenunggu(?Collection $idPeserta = null): int
    {
        return Pengajuan::where('status', 'menunggu')
            ->when($idPeserta, fn ($q) => $q->whereIn('user_id', $idPeserta))
            ->count();
    }

    /** Jumlah peserta hadir (status Tercatat) pada tiap hari kerja terakhir. */
    public static function tren(Collection $peserta, int $hari = 7): array
    {
        $kerja = config('absensi.hari_kerja', [1, 2, 3, 4, 5]);
        $libur = config('absensi.hari_libur', []);

        $tanggal = [];
        $d = today();
        $batas = today()->subDays(45);
        while (count($tanggal) < $hari && $d->gte($batas)) {
            if (in_array($d->isoWeekday(), $kerja) && ! in_array($d->toDateString(), $libur)) {
                $tanggal[] = $d->copy();
            }
            $d->subDay();
        }

        if (! $tanggal) {
            return [];
        }

        $tanggal = array_reverse($tanggal);

        $hadir = Absensi::whereIn('user_id', $peserta->pluck('id'))
            ->where('status', 'tercatat')
            ->whereBetween('tanggal', [$tanggal[0]->toDateString(), today()->toDateString()])
            ->get()
            ->groupBy(fn ($a) => Carbon::parse($a->tanggal)->toDateString())
            ->map->count();

        return array_map(fn ($t) => [
            'tanggal' => $t,
            'hadir'   => $hadir->get($t->toDateString(), 0),
        ], $tanggal);
    }
}