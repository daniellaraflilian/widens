<x-pic-layout title="Dashboard">
    @php
        $label = ['tepat_waktu' => 'Tepat waktu', 'terlambat' => 'Terlambat', 'izin' => 'Izin', 'sakit' => 'Sakit', 'belum' => $hariKerja ? 'Belum absen' : '-'];
        $warna = ['tepat_waktu' => 'bg-green-100 text-green-800', 'terlambat' => 'bg-amber-100 text-amber-800', 'izin' => 'bg-blue-100 text-blue-800', 'sakit' => 'bg-violet-100 text-violet-800', 'belum' => 'bg-red-100 text-red-800'];
        $kartu = [
            ['Peserta aktif', $ringkas['total'],     'bg-blue-600',   'text-blue-700',   'bg-blue-100',   'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z'],
            ['Hadir hari ini', $ringkas['hadir'],    'bg-green-500',  'text-green-700',  'bg-green-100',  'M4.5 12.75l6 6 9-13.5'],
            ['Terlambat',      $ringkas['terlambat'],'bg-amber-500',  'text-amber-700',  'bg-amber-100',  'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['Izin / Sakit',   $ringkas['izin'].' / '.$ringkas['sakit'], 'bg-violet-500', 'text-violet-700', 'bg-violet-100', 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
            ['Belum absen',    $hariKerja ? $ringkas['belum'] : '-', 'bg-red-500', 'text-red-700', 'bg-red-100', 'M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z'],
        ];
    @endphp

    {{-- Header --}}
    <header class="rounded-2xl bg-gradient-to-r from-blue-900 to-blue-700 p-6 text-white shadow-sm animate-fade-up">
        <p class="text-sm text-blue-100">{{ now()->translatedFormat('l, d F Y') }}</p>
        <h1 class="mt-1 text-2xl font-semibold">Halo, {{ strtok(auth()->user()->name, ' ') }}</h1>
        <p class="mt-1 text-sm text-blue-100">
            Ringkasan kehadiran peserta magang {{ auth()->user()->departemen->nama ?? 'departemen belum diatur' }}.
        </p>
    </header>

    @unless ($hariKerja)
        <p class="rounded-lg border border-amber-300 bg-amber-100 text-amber-900 px-4 py-3 text-sm">
            Hari ini bukan hari kerja, jadi peserta tidak dihitung belum absen.
        </p>
    @endunless

    {{-- Kartu ringkasan --}}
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

        <a href="{{ route('pic.pengajuan.index') }}" class="group relative overflow-hidden rounded-2xl bg-blue-800 p-5 text-white shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg animate-fade-up">
            <p class="text-sm font-medium text-blue-100">Pengajuan menunggu</p>
            <p class="mt-2 text-3xl font-bold">{{ $pengajuanMenunggu }}</p>
            <p class="mt-1 text-xs text-blue-200 transition group-hover:translate-x-1">Periksa sekarang &rarr;</p>
        </a>
    </section>

    {{-- Absensi hari ini --}}
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-200">
            <h2 class="font-semibold">Absensi hari ini</h2>
            <a href="{{ route('pic.absensi.index') }}" class="text-sm font-medium text-blue-800 hover:underline">Tinjau foto &rarr;</a>
        </div>
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-5 py-3 font-semibold">Nama</th>
                    <th class="px-5 py-3 font-semibold">Masuk</th>
                    <th class="px-5 py-3 font-semibold">Pulang</th>
                    <th class="px-5 py-3 font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach ($baris as $b)
                    <tr class="transition hover:bg-slate-50">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-800 text-sm font-bold">{{ strtoupper(mb_substr($b['user']->name, 0, 1)) }}</span>
                                <span class="font-medium">{{ $b['user']->name }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3 font-medium tabular-nums">{{ $b['masuk'] ?? '-' }}</td>
                        <td class="px-5 py-3 font-medium tabular-nums">{{ $b['pulang'] ?? '-' }}</td>
                        <td class="px-5 py-3">
                            <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold {{ $warna[$b['status']] }}">{{ $label[$b['status']] }}</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if ($baris->count() === 0)
            <p class="px-5 py-10 text-center text-slate-500">Belum ada peserta aktif di departemen ini.</p>
        @endif
    </section>

    <div class="grid gap-6 lg:grid-cols-2">
        {{-- Tren --}}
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

        {{-- Rekap bulan --}}
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <h2 class="font-semibold mb-4">Rekap bulan {{ now()->translatedFormat('F Y') }}</h2>
            <dl class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-sm">
                @foreach ([
                    ['Hadir',      $rekap['hadir'],      'bg-green-50 text-green-800 border-green-200'],
                    ['Terlambat',  $rekap['terlambat'],  'bg-amber-50 text-amber-800 border-amber-200'],
                    ['Izin',       $rekap['izin'],       'bg-blue-50 text-blue-800 border-blue-200'],
                    ['Sakit',      $rekap['sakit'],      'bg-violet-50 text-violet-800 border-violet-200'],
                    ['Dibatalkan', $rekap['dibatalkan'], 'bg-red-50 text-red-800 border-red-200'],
                ] as $r)
                    <div class="rounded-xl border p-3 transition hover:-translate-y-0.5 hover:shadow-sm {{ $r[2] }}">
                        <dt class="text-xs font-medium">{{ $r[0] }}</dt>
                        <dd class="text-2xl font-bold mt-1">{{ $r[1] }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
    </div>
</x-pic-layout>