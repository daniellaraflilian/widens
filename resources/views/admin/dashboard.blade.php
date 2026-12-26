<x-admin-layout title="Dashboard">
    @php
        $kartu = [
            ['Peserta aktif', $ringkas['total'],     'bg-blue-600',  'text-blue-700',  'bg-blue-100',  'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z'],
            ['Hadir hari ini', $ringkas['hadir'],     'bg-green-500', 'text-green-700', 'bg-green-100', 'M4.5 12.75l6 6 9-13.5'],
            ['Terlambat',      $ringkas['terlambat'], 'bg-amber-500', 'text-amber-700', 'bg-amber-100', 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['Izin / Sakit',   $ringkas['izin'].' / '.$ringkas['sakit'], 'bg-violet-500', 'text-violet-700', 'bg-violet-100', 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
            ['Belum absen',    $hariKerja ? $ringkas['belum'] : '-', 'bg-red-500', 'text-red-700', 'bg-red-100', 'M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z'],
        ];
    @endphp

    <header class="rounded-2xl bg-gradient-to-r from-blue-900 to-blue-700 p-6 text-white shadow-sm animate-fade-up">
        <p class="text-sm text-blue-100">{{ now()->translatedFormat('l, d F Y') }}</p>
        <h1 class="mt-1 text-2xl font-semibold">Dashboard</h1>
        <p class="mt-1 text-sm text-blue-100">Pemantauan absensi seluruh departemen.</p>
    </header>

    @unless ($hariKerja)
        <p class="rounded-lg border border-amber-300 bg-amber-100 text-amber-900 px-4 py-3 text-sm">
            Hari ini bukan hari kerja, jadi peserta tidak dihitung belum absen.
        </p>
    @endunless

    <section class="grid gap-4 grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
        @foreach ($kartu as $k)
            <div class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg animate-fade-up">
                <span class="absolute inset-x-0 top-0 h-1 {{ $k[2] }}"></span>
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="text-sm font-medium text-slate-600">{{ $k[0] }}</p>
                        <p class="mt-2 text-3xl font-bold {{ $k[3] }}">{{ $k[1] }}</p>
                    </div>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $k[4] }} {{ $k[3] }} transition group-hover:scale-110">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $k[5] }}"/></svg>
                    </span>
                </div>
            </div>
        @endforeach

        <div class="rounded-2xl bg-blue-800 p-5 text-white shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg animate-fade-up">
            <p class="text-sm font-medium text-blue-100">Pengajuan menunggu</p>
            <p class="mt-2 text-3xl font-bold">{{ $pengajuanMenunggu }}</p>
            <p class="mt-1 text-xs text-blue-200">Diperiksa oleh PIC</p>
        </div>
    </section>

    {{-- Per departemen --}}
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
        <div class="px-5 py-4 border-b border-slate-200">
            <h2 class="font-semibold">Per departemen hari ini</h2>
        </div>
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-5 py-3 font-semibold">Departemen</th>
                    <th class="px-5 py-3 font-semibold text-right">Peserta</th>
                    <th class="px-5 py-3 font-semibold">Kehadiran</th>
                    <th class="px-5 py-3 font-semibold text-right">Terlambat</th>
                    <th class="px-5 py-3 font-semibold text-right">Izin / Sakit</th>
                    <th class="px-5 py-3 font-semibold text-right">Belum absen</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach ($perDepartemen as $nama => $r)
                    @php $pd = $r['total'] ? min(100, round($r['hadir'] / $r['total'] * 100)) : 0; @endphp
                    <tr class="transition hover:bg-slate-50">
                        <td class="px-5 py-3 font-medium">{{ $nama }}</td>
                        <td class="px-5 py-3 text-right tabular-nums">{{ $r['total'] }}</td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3 min-w-[9rem]">
                                <div class="flex-1 h-2.5 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-2.5 rounded-full bg-gradient-to-r from-blue-600 to-blue-800" style="width: {{ $pd }}%"></div>
                                </div>
                                <span class="w-14 text-right font-medium tabular-nums">{{ $r['hadir'] }} ({{ $pd }}%)</span>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-right tabular-nums">{{ $r['terlambat'] }}</td>
                        <td class="px-5 py-3 text-right tabular-nums">{{ $r['izin'] }} / {{ $r['sakit'] }}</td>
                        <td class="px-5 py-3 text-right font-semibold tabular-nums">{{ $hariKerja ? $r['belum'] : '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if ($perDepartemen->count() === 0)
            <p class="px-5 py-10 text-center text-slate-500">Belum ada peserta aktif.</p>
        @endif
    </section>

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-semibold">Belum absen hari ini</h2>
                <span class="rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-800">{{ $belumAbsen->count() }}</span>
            </div>
            <ul class="divide-y divide-slate-200 text-sm">
                @foreach ($belumAbsen as $b)
                    <li class="py-2.5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-800 text-xs font-bold">{{ strtoupper(mb_substr($b['user']->name, 0, 1)) }}</span>
                            <span class="font-medium">{{ $b['user']->name }}</span>
                        </div>
                        <span class="text-slate-600">{{ $b['user']->departemen->nama ?? '-' }}</span>
                    </li>
                @endforeach
            </ul>
            @if ($belumAbsen->count() === 0)
                <p class="text-sm text-slate-500">Tidak ada peserta yang belum absen.</p>
            @endif
        </section>

        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-semibold">Masa magang berakhir dalam 7 hari</h2>
                <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">{{ $segeraBerakhir->count() }}</span>
            </div>
            <ul class="divide-y divide-slate-200 text-sm">
                @foreach ($segeraBerakhir as $u)
                    @php $sisa = (int) today()->diffInDays($u->masa_selesai->copy()->startOfDay(), false); @endphp
                    <li class="py-2.5 flex items-center justify-between gap-3">
                        <div>
                            <p class="font-medium">{{ $u->name }}</p>
                            <p class="text-slate-500">{{ $u->departemen->nama ?? '-' }}</p>
                        </div>
                        <div class="text-right">
                            <p>{{ $u->masa_selesai->translatedFormat('d M Y') }}</p>
                            <p class="text-xs font-semibold {{ $sisa < 0 ? 'text-red-700' : 'text-amber-700' }}">
                                {{ $sisa < 0 ? 'Sudah berakhir' : ($sisa === 0 ? 'Hari ini' : $sisa.' hari lagi') }}
                            </p>
                        </div>
                    </li>
                @endforeach
            </ul>
            @if ($segeraBerakhir->count() === 0)
                <p class="text-sm text-slate-500">Tidak ada.</p>
            @endif
        </section>
    </div>

    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
        <h2 class="font-semibold mb-4">Kehadiran 7 hari kerja terakhir</h2>
        <div class="space-y-3">
            @foreach ($tren as $t)
                @php $persen = $ringkas['total'] ? min(100, round($t['hadir'] / $ringkas['total'] * 100)) : 0; @endphp
                <div class="flex items-center gap-3 text-sm" title="{{ $persen }}% hadir">
                    <span class="w-28 shrink-0 text-slate-600">{{ $t['tanggal']->translatedFormat('D, d M') }}</span>
                    <div class="flex-1 h-3 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-3 rounded-full bg-gradient-to-r from-blue-600 to-blue-800" style="width: {{ $persen }}%"></div>
                    </div>
                    <span class="w-14 text-right font-medium tabular-nums">{{ $t['hadir'] }}/{{ $ringkas['total'] }}</span>
                </div>
            @endforeach
        </div>
    </section>
</x-admin-layout>