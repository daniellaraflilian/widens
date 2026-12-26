<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index()
    {
        $absensis = Absensi::where('user_id', auth()->id())
            ->orderByDesc('tanggal')
            ->get();

        $hariIni = $absensis->first(fn ($a) => $a->tanggal->isToday());

        return view('peserta.absensi.index', compact('absensis', 'hariIni'));
    }

    public function masuk(Request $request): RedirectResponse
    {
        $request->validate($this->aturanFoto());

        $sekarang = now(); // waktu server, bukan dari peserta

        $buka = $sekarang->copy()->setTimeFromTimeString(config('absensi.jam_buka'));
        $tutup = $sekarang->copy()->setTimeFromTimeString(config('absensi.jam_tutup'));

        if ($sekarang->lt($buka) || $sekarang->gt($tutup)) {
            return back()->withErrors([
                'foto' => 'Absen masuk hanya dibuka pukul '.config('absensi.jam_buka').' sampai '.config('absensi.jam_tutup').'.',
            ]);
        }

        $sudahAda = Absensi::where('user_id', auth()->id())
            ->whereDate('tanggal', $sekarang->toDateString())
            ->exists();

        if ($sudahAda) {
            return back()->withErrors(['foto' => 'Anda sudah absen masuk hari ini.']);
        }

        $batas = $sekarang->copy()->setTimeFromTimeString(config('absensi.batas_terlambat'));

        Absensi::create([
            'user_id' => auth()->id(),
            'tanggal' => $sekarang->toDateString(),
            'jam_masuk' => $sekarang->format('H:i:s'),
            'foto_masuk' => $this->simpanFoto($request, $sekarang),
            'keterangan' => 'Hadir',
            'status_waktu' => $sekarang->gt($batas) ? 'terlambat' : 'tepat_waktu',
            'status' => 'tercatat',
        ]);

        return redirect()
            ->route('peserta.absensi.index')
           ->with('status', 'Absen masuk tercatat pukul '.$sekarang->format('H:i').'.');
    }

    public function pulang(Request $request): RedirectResponse
    {
        $request->validate($this->aturanFoto());

        $sekarang = now();

        $absensi = Absensi::where('user_id', auth()->id())
            ->whereDate('tanggal', $sekarang->toDateString())
            ->first();

        if (! $absensi || ! $absensi->jam_masuk) {
            return back()->withErrors(['foto' => 'Anda belum absen masuk hari ini.']);
        }

        if ($absensi->jam_pulang) {
            return back()->withErrors(['foto' => 'Anda sudah absen pulang hari ini.']);
        }

        $absensi->update([
            'jam_pulang' => $sekarang->format('H:i:s'),
            'foto_pulang' => $this->simpanFoto($request, $sekarang),
        ]);

        return redirect()
            ->route('peserta.absensi.index')
            ->with('status', 'Absen pulang tercatat pukul '.$sekarang->format('H:i').'.');
    }

    private function aturanFoto(): array
    {
        return ['foto' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120']]; // maks 5 MB
    }

    private function simpanFoto(Request $request, $waktu): string
    {
        return $request->file('foto')->store('absensi/'.$waktu->format('Y/m'), 'public');
    }
}