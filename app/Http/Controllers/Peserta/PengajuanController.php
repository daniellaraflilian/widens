<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Pengajuan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    public function index()
    {
        $this->pastikanPeserta();

        $pengajuans = Pengajuan::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('peserta.pengajuan.index', compact('pengajuans'));
    }

    public function store(Request $request)
    {
        $this->pastikanPeserta();

        $data = $request->validate([
            'jenis'      => ['required', 'in:izin,sakit,koreksi'],
            'tanggal'    => ['required', 'date'],
            'jam_masuk'  => ['required_if:jenis,koreksi', 'nullable', 'date_format:H:i'],
            'jam_pulang' => ['nullable', 'date_format:H:i', 'after:jam_masuk'],
            'alasan'     => ['required', 'string', 'min:10', 'max:500'],
            'bukti'      => ['required_if:jenis,sakit,koreksi', 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'jam_masuk.required_if' => 'Jam masuk yang benar wajib diisi untuk koreksi.',
            'bukti.required_if'     => 'Bukti wajib diunggah untuk sakit dan koreksi.',
            'alasan.min'            => 'Alasan minimal 10 karakter.',
            'jam_pulang.after'      => 'Jam pulang harus setelah jam masuk.',
        ]);

        $tanggal  = Carbon::parse($data['tanggal'])->startOfDay();
        $hariIni  = now()->startOfDay();
        $batasHari = config('absensi.batas_koreksi_hari', 3);

        if ($data['jenis'] === 'izin') {
            if ($tanggal->lt($hariIni)) {
                return back()->withErrors(['tanggal' => 'Tanggal izin tidak boleh sebelum hari ini.'])->withInput();
            }
        } else {
            if ($tanggal->gt($hariIni)) {
                return back()->withErrors(['tanggal' => 'Tanggal sakit atau koreksi tidak boleh di masa depan.'])->withInput();
            }
            if ($tanggal->lt($hariIni->copy()->subDays($batasHari))) {
                return back()->withErrors(['tanggal' => "Pengajuan hanya bisa untuk $batasHari hari terakhir."])->withInput();
            }
        }

        // Sudah ada absensi tercatat pada tanggal itu?
        $sudahAbsen = Absensi::where('user_id', auth()->id())
            ->whereDate('tanggal', $tanggal)
            ->where('status', 'tercatat')
            ->exists();
        if ($sudahAbsen) {
            return back()->withErrors(['tanggal' => 'Sudah ada absensi tercatat pada tanggal tersebut.'])->withInput();
        }

        // Sudah ada pengajuan aktif pada tanggal itu?
        $sudahAjukan = Pengajuan::where('user_id', auth()->id())
            ->whereDate('tanggal', $tanggal)
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->exists();
        if ($sudahAjukan) {
            return back()->withErrors(['tanggal' => 'Sudah ada pengajuan aktif pada tanggal tersebut.'])->withInput();
        }

        $path = null;
        if ($request->hasFile('bukti')) {
            $path = $request->file('bukti')->store('pengajuan/'.now()->format('Y/m'), 'public');
        }

        Pengajuan::create([
            'user_id'    => auth()->id(),
            'jenis'      => $data['jenis'],
            'tanggal'    => $tanggal->toDateString(),
            'jam_masuk'  => $data['jenis'] === 'koreksi' ? $data['jam_masuk'] : null,
            'jam_pulang' => $data['jenis'] === 'koreksi' ? ($data['jam_pulang'] ?? null) : null,
            'alasan'     => $data['alasan'],
            'bukti'      => $path,
            'status'     => 'menunggu',
        ]);

        return redirect()->route('peserta.pengajuan.index')
            ->with('status', 'Pengajuan dikirim dan menunggu pemeriksaan PIC.');
    }

    private function pastikanPeserta(): void
    {
        abort_unless(auth()->user()->role === 'Peserta_Magang', 403);
    }
}