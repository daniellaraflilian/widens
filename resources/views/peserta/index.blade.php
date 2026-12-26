<h1>Dashboard Peserta_Magang</h1>
<p>Selamat datang di halaman Peserta_Magang.</p>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Logout</button>
</form>
<x-peserta-layout title="Absensi">

    {{-- Judul --}}
    <div>
        <h1 class="text-[28px] font-semibold">Absensi hari ini</h1>
        <p class="text-[15px] text-slate-600">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>

    {{-- Form absensi --}}
    <form method="POST" action="{{ route('peserta.absensi.store') }}"
          class="bg-white border border-slate-300 rounded-xl p-6 space-y-5">
        @csrf

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="space-y-1.5">
                <label for="tanggal" class="text-sm font-medium">Tanggal</label>
                <input id="tanggal" name="tanggal" type="date"
                       value="{{ old('tanggal', now()->toDateString()) }}"
                       class="h-[46px] w-full rounded-lg border border-slate-400 px-3 text-[15px]">
                @error('tanggal') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-1.5">
                <label for="jam_masuk" class="text-sm font-medium">Jam masuk</label>
                <input id="jam_masuk" name="jam_masuk" type="time"
                       value="{{ old('jam_masuk', '08:00') }}"
                       class="h-[46px] w-full rounded-lg border border-slate-400 px-3 text-[15px]">
                @error('jam_masuk') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-1.5">
                <label for="jam_pulang" class="text-sm font-medium">Jam pulang</label>
                <input id="jam_pulang" name="jam_pulang" type="time"
                       value="{{ old('jam_pulang', '17:00') }}"
                       class="h-[46px] w-full rounded-lg border border-slate-400 px-3 text-[15px]">
                @error('jam_pulang') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-1.5">
                <label for="keterangan" class="text-sm font-medium">Keterangan</label>
                <select id="keterangan" name="keterangan"
                        class="h-[46px] w-full rounded-lg border border-slate-400 px-3 text-[15px] bg-white">
                    @foreach (['Hadir', 'Izin', 'Sakit'] as $opsi)
                        <option value="{{ $opsi }}" @selected(old('keterangan', 'Hadir') === $opsi)>{{ $opsi }}</option>
                    @endforeach
                </select>
                @error('keterangan') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4">
            <p class="text-sm text-slate-600 max-w-xl">
                Setelah dikirim, absensi berstatus Menunggu verifikasi sampai disetujui PIC.
            </p>
            <button type="submit"
                    class="h-12 px-7 rounded-lg bg-blue-700 hover:bg-blue-800 text-white font-semibold text-base">
                Kirim absensi
            </button>
        </div>
    </form>

    {{-- Ringkasan status --}}
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="bg-white border border-slate-300 rounded-xl px-5 py-4">
            <p class="text-sm text-slate-600">Disetujui</p>
            <p class="text-[28px] font-semibold text-green-800">{{ $absensis->where('status', 'approved')->count() }}</p>
        </div>
        <div class="bg-white border border-slate-300 rounded-xl px-5 py-4">
            <p class="text-sm text-slate-600">Menunggu verifikasi</p>
            <p class="text-[28px] font-semibold text-amber-800">{{ $absensis->where('status', 'pending')->count() }}</p>
        </div>
        <div class="bg-white border border-slate-300 rounded-xl px-5 py-4">
            <p class="text-sm text-slate-600">Ditolak</p>
            <p class="text-[28px] font-semibold text-red-800">{{ $absensis->where('status', 'rejected')->count() }}</p>
        </div>
    </div>

    {{-- Riwayat --}}
    <section id="riwayat" class="bg-white border border-slate-300 rounded-xl">
        <div class="px-6 py-5 border-b border-slate-200">
            <h2 class="text-lg font-semibold">Riwayat absensi</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-6 py-3 font-medium">Tanggal</th>
                        <th class="px-4 py-3 font-medium">Masuk</th>
                        <th class="px-4 py-3 font-medium">Pulang</th>
                        <th class="px-4 py-3 font-medium">Keterangan</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-6 py-3 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($absensis as $absensi)
                        @php
                            $badge = match ($absensi->status) {
                                'approved' => ['Disetujui', 'bg-green-100 text-green-800'],
                                'rejected' => ['Ditolak', 'bg-red-100 text-red-800'],
                                default    => ['Menunggu verifikasi', 'bg-amber-100 text-amber-800'],
                            };
                        @endphp
                        <tr class="border-t border-slate-200 align-top">
                            <td class="px-6 py-3.5 font-medium">
                                {{ \Carbon\Carbon::parse($absensi->tanggal)->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-4 py-3.5">{{ $absensi->jam_masuk ? substr($absensi->jam_masuk, 0, 5) : '-' }}</td>
                            <td class="px-4 py-3.5">{{ $absensi->jam_pulang ? substr($absensi->jam_pulang, 0, 5) : '-' }}</td>
                            <td class="px-4 py-3.5">
                                <div>{{ $absensi->keterangan }}</div>
                                @if ($absensi->status === 'rejected' && $absensi->alasan_penolakan)
                                    <p class="mt-1.5 max-w-xs text-red-800 leading-relaxed">
                                        Alasan penolakan: {{ $absensi->alasan_penolakan }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-block rounded-full px-2.5 py-1 text-[13px] font-medium {{ $badge[1] }}">
                                    {{ $badge[0] }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5">
                                @if ($absensi->status === 'rejected')
                                    <a href="{{ route('peserta.absensi.edit', $absensi) }}"
                                       class="inline-flex h-9 items-center rounded-lg border border-blue-700 px-3.5 font-semibold text-blue-700 hover:bg-blue-50">
                                        Perbaiki
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-600">Belum ada riwayat absensi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</x-peserta-layout>