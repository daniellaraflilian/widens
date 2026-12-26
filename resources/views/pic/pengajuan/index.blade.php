<x-pic-layout title="Pengajuan">
    @php
        $badgeJenis = ['izin' => 'bg-blue-100 text-blue-800', 'sakit' => 'bg-violet-100 text-violet-800', 'koreksi' => 'bg-amber-100 text-amber-800'];
    @endphp

    <header class="rounded-2xl bg-gradient-to-r from-blue-900 to-blue-700 p-6 text-white shadow-sm animate-fade-up">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold">Pengajuan peserta</h1>
                <p class="mt-1 text-sm text-blue-100">
                    Periksa bukti, lalu setujui atau tolak. Pengajuan yang disetujui otomatis masuk ke rekap kehadiran.
                </p>
            </div>
            <div class="shrink-0 rounded-xl bg-white/15 px-5 py-3 text-center">
                <p class="text-3xl font-bold">{{ count($menunggu) }}</p>
                <p class="text-xs text-blue-100">menunggu</p>
            </div>
        </div>
    </header>

    @if ($errors->any())
        <div role="alert" class="rounded-lg border border-red-300 bg-red-100 text-red-800 px-4 py-3 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Menunggu --}}
    <section aria-labelledby="judul-menunggu" class="space-y-3">
        <h2 id="judul-menunggu" class="text-lg font-semibold">Menunggu pemeriksaan</h2>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Peserta</th>
                        <th class="px-4 py-3 font-semibold">Jenis</th>
                        <th class="px-4 py-3 font-semibold">Tanggal</th>
                        <th class="px-4 py-3 font-semibold">Keterangan</th>
                        <th class="px-4 py-3 font-semibold">Bukti</th>
                        <th class="px-4 py-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($menunggu as $p)
                        <tr class="align-top transition hover:bg-slate-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-800 text-sm font-bold">{{ strtoupper(mb_substr($p->user->name, 0, 1)) }}</span>
                                    <span class="font-medium">{{ $p->user->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold capitalize {{ $badgeJenis[$p->jenis] ?? 'bg-slate-100 text-slate-800' }}">{{ $p->jenis }}</span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $p->tanggal->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-3 max-w-xs">
                                <p>{{ $p->alasan }}</p>
                                @if ($p->jenis === 'koreksi')
                                    <p class="text-slate-600 mt-1">
                                        Jam yang diajukan: masuk {{ substr($p->jam_masuk, 0, 5) }}
                                        @if ($p->jam_pulang), pulang {{ substr($p->jam_pulang, 0, 5) }} @endif
                                    </p>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if ($p->bukti)
                                    <a href="{{ asset('storage/'.$p->bukti) }}" target="_blank"
                                       class="inline-flex items-center gap-1 rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-blue-800 font-medium transition hover:bg-blue-100">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        Lihat
                                    </a>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 space-y-2">
                                <form method="POST" action="{{ route('pic.pengajuan.setujui', $p) }}">
                                    @csrf
                                    <button type="submit"
                                            onclick="return confirm('Setujui pengajuan ini?')"
                                            class="h-10 w-full px-3 rounded-lg bg-green-700 text-white font-medium transition hover:bg-green-800">
                                        Setujui
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('pic.pengajuan.tolak', $p) }}" class="flex gap-2">
                                    @csrf
                                    <input type="text" name="alasan_penolakan" required minlength="10"
                                           placeholder="Alasan penolakan"
                                           class="h-10 w-44 rounded-lg border border-slate-300 px-3 focus:border-blue-600 focus:ring-blue-600">
                                    <button type="submit"
                                            onclick="return confirm('Tolak pengajuan ini?')"
                                            class="h-10 px-3 rounded-lg bg-red-700 text-white font-medium transition hover:bg-red-800">
                                        Tolak
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center">
                                <p class="font-medium text-slate-700">Semua sudah diperiksa</p>
                                <p class="text-sm text-slate-500">Tidak ada pengajuan yang menunggu.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Diproses --}}
    <section aria-labelledby="judul-diproses" class="space-y-3">
        <h2 id="judul-diproses" class="text-lg font-semibold">Sudah diproses (20 terakhir)</h2>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Peserta</th>
                        <th class="px-4 py-3 font-semibold">Jenis</th>
                        <th class="px-4 py-3 font-semibold">Tanggal</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($diproses as $p)
                        <tr class="align-top transition hover:bg-slate-50">
                            <td class="px-4 py-3 font-medium">{{ $p->user->name }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold capitalize {{ $badgeJenis[$p->jenis] ?? 'bg-slate-100 text-slate-800' }}">{{ $p->jenis }}</span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $p->tanggal->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-3">
                                @if ($p->status === 'disetujui')
                                    <span class="inline-block rounded-full bg-green-100 text-green-800 px-3 py-1 text-xs font-semibold">Disetujui</span>
                                @else
                                    <span class="inline-block rounded-full bg-red-100 text-red-800 px-3 py-1 text-xs font-semibold">Ditolak</span>
                                    <p class="text-slate-600 mt-1">{{ $p->alasan_penolakan }}</p>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-10 text-center text-slate-500">Belum ada riwayat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-pic-layout>