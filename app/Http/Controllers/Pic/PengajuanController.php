<?php

namespace App\Http\Controllers\Pic;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengajuanController extends Controller
{
    public function index()
    {
        $departemenId = $this->pastikanPic();

        $idPeserta = User::where('role', 'Peserta_Magang')
            ->where('departemen_id', $departemenId)
            ->pluck('id');

        $menunggu = Pengajuan::with('user')
            ->whereIn('user_id', $idPeserta)
            ->where('status', 'menunggu')
            ->orderBy('tanggal')
            ->get();

        $diproses = Pengajuan::with('user')
            ->whereIn('user_id', $idPeserta)
            ->whereIn('status', ['disetujui', 'ditolak'])
            ->latest('diproses_pada')
            ->limit(20)
            ->get();

        return view('pic.pengajuan.index', compact('menunggu', 'diproses'));
    }

    public function setujui(Request $request, Pengajuan $pengajuan)
    {
        $departemenId = $this->pastikanPic();
        abort_unless($pengajuan->user->departemen_id === $departemenId, 403);

        if ($pengajuan->status !== 'menunggu') {
            return back()->with('status', 'Pengajuan ini sudah diproses.');
        }

        $tanggal = $pengajuan->tanggal->toDateString();

        // Jangan menimpa absensi yang sudah tercatat pada tanggal itu.
        $sudahAbsen = Absensi::where('user_id', $pengajuan->user_id)
            ->whereDate('tanggal', $tanggal)
            ->where('status', 'tercatat')
            ->exists();
        if ($sudahAbsen) {
            return back()->with('status', 'Peserta sudah punya absensi tercatat pada tanggal itu. Tolak pengajuan ini atau batalkan absensinya lebih dulu.');
        }

        DB::transaction(function () use ($pengajuan, $request, $tanggal) {
            $absensi = Absensi::firstOrNew([
                'user_id' => $pengajuan->user_id,
                'tanggal' => $tanggal,
            ]);

            if ($pengajuan->jenis === 'koreksi') {
                $terlambat = substr($pengajuan->jam_masuk, 0, 5) > config('absensi.batas_terlambat', '07:30');

                $isi = [
                    'jam_masuk'      => $pengajuan->jam_masuk,
                    'jam_pulang'     => $pengajuan->jam_pulang,
                    'keterangan'     => 'Hadir',
                    'status'         => 'tercatat',
                    'status_waktu'   => $terlambat ? 'terlambat' : 'tepat_waktu',
                    'koreksi_manual' => true,
                ];
            } else {
                $isi = [
                    'jam_masuk'      => null,
                    'jam_pulang'     => null,
                    'keterangan'     => ucfirst($pengajuan->jenis),   // Izin atau Sakit
                    'status'         => $pengajuan->jenis,            // izin atau sakit
                    'status_waktu'   => null,
                    'koreksi_manual' => false,
                ];
            }

            $absensi->forceFill($isi + [
                'alasan_pembatalan' => null,
                'dibatalkan_oleh'   => null,
                'dibatalkan_pada'   => null,
                'diverifikasi_oleh' => $request->user()->id,
                'diverifikasi_pada' => now(),
            ])->save();

            $pengajuan->update([
                'status'        => 'disetujui',
                'diproses_oleh' => $request->user()->id,
                'diproses_pada' => now(),
            ]);
        });

        return back()->with('status', 'Pengajuan '.$pengajuan->user->name.' disetujui dan rekap diperbarui.');
    }

    public function tolak(Request $request, Pengajuan $pengajuan)
    {
        $departemenId = $this->pastikanPic();
        abort_unless($pengajuan->user->departemen_id === $departemenId, 403);

        $request->validate([
            'alasan_penolakan' => ['required', 'string', 'min:10', 'max:500'],
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
            'alasan_penolakan.min'      => 'Alasan penolakan minimal 10 karakter.',
        ]);

        if ($pengajuan->status !== 'menunggu') {
            return back()->with('status', 'Pengajuan ini sudah diproses.');
        }

        $pengajuan->update([
            'status'           => 'ditolak',
            'alasan_penolakan' => $request->alasan_penolakan,
            'diproses_oleh'    => $request->user()->id,
            'diproses_pada'    => now(),
        ]);

        return back()->with('status', 'Pengajuan '.$pengajuan->user->name.' ditolak.');
    }

    private function pastikanPic(): int
    {
        $user = auth()->user();

        abort_unless($user->role === 'PIC', 403);
        abort_if($user->departemen_id === null, 403, 'Akun PIC ini belum dikaitkan dengan departemen.');

        return $user->departemen_id;
    }
}