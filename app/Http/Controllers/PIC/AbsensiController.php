<?php

namespace App\Http\Controllers\Pic;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $departemenId = $this->pastikanPic();

        $tanggal = $request->query('tanggal', now()->toDateString());

        $absensis = Absensi::with('user')
            ->whereHas('user', fn ($q) => $q->where('departemen_id', $departemenId))
            ->whereDate('tanggal', $tanggal)
            ->orderBy('jam_masuk')
            ->get();

        return view('pic.absensi.index', compact('absensis', 'tanggal'));
    }

    public function batalkan(Request $request, Absensi $absensi)
    {
        $departemenId = $this->pastikanPic();

        // PIC hanya boleh membatalkan absensi peserta di departemennya.
        abort_unless($absensi->user->departemen_id === $departemenId, 403);

        $request->validate([
            'alasan_pembatalan' => ['required', 'string', 'min:10', 'max:500'],
        ], [
            'alasan_pembatalan.required' => 'Alasan pembatalan wajib diisi.',
            'alasan_pembatalan.min'      => 'Alasan pembatalan minimal 10 karakter.',
        ]);

        if ($absensi->status !== 'tercatat') {
            return back()->with('status', 'Absensi ini sudah tidak berstatus Tercatat.');
        }

        $batasHari = config('absensi.batas_pembatalan_hari', 7);
        if ($absensi->tanggal->lt(now()->subDays($batasHari)->startOfDay())) {
            return back()->with('status', "Batas waktu pembatalan ($batasHari hari) sudah lewat.");
        }

        $absensi->update([
            'status'            => 'dibatalkan',
            'alasan_pembatalan' => $request->alasan_pembatalan,
            'dibatalkan_oleh'   => $request->user()->id,
            'dibatalkan_pada'   => now(),
        ]);

        return back()->with('status', 'Absensi '.$absensi->user->name.' dibatalkan.');
    }

    /** Pastikan yang masuk adalah PIC yang sudah punya departemen; kembalikan id departemennya. */
    private function pastikanPic(): int
    {
        $user = auth()->user();

        abort_unless($user->role === 'PIC', 403);
        abort_if($user->departemen_id === null, 403, 'Akun PIC ini belum dikaitkan dengan departemen.');

        return $user->departemen_id;
    }
}