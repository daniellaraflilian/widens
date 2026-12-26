<x-admin-layout title="Laporan rekap">
    @php
        $namaBulan = \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $bulan.'-01')->translatedFormat('F Y');
        $ringkasan = [
            ['Peserta',   $baris->count(),                              'bg-blue-600',   'text-blue-700'],
            ['Hadir',     $baris->sum('hadir'),                         'bg-green-500',  'text-green-700'],
            ['Terlambat', $baris->sum('terlambat'),                     'bg-amber-500',  'text-amber-700'],
            ['Izin / Sakit', $baris->sum('izin').' / '.$baris->sum('sakit'), 'bg-violet-500', 'text-violet-700'],
            ['Alpha',     $baris->sum('alpha'),                         'bg-red-500',    'text-red-700'],
        ];
    @endphp

    <header class="rounded-2xl bg-gradient-to-r from-blue-900 to-blue-700 p-6 text-white shadow-sm animate-fade-up">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-blue-100">{{ $namaBulan }}</p>
                <h1 class="mt-1 text-2xl font-semibold">Laporan rekap kehadiran</h1>
                <p class="mt-1 text-sm text-blue-100">
                    Rekap per peserta untuk satu bulan. Hanya absensi berstatus Tercatat yang dihitung hadir.
                </p>
            </div>
            <a href="{{ route('admin.laporan.unduh', request()->query()) }}"
               class="inline-flex h-11 shrink-0 items-center gap-2 rounded-lg bg-white px-4 font-semibold text-blue-900 transition hover:bg-blue-50">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                Unduh CSV
            </a>
        </div>
    </header>

    <form method="GET" action="{{ route('admin.laporan.index') }}" class="flex flex-wrap items-end gap-3">
        <div>
            <label for="bulan" class="block text-sm font-medium mb-1">Bulan</label>
            <input type="month" id="bulan" name="bulan" value="{{ $bulan }}"
                   class="h-11 rounded-lg border border-slate-300 bg-white px-3 focus:border-blue-600 focus:ring-blue-600">
        </div>
        <div>
            <label for="departemen_id" class="block text-sm font-medium mb-1">Departemen</label>
            <select id="departemen_id" name="departemen_id" class="h-11 rounded-lg border border-slate-300 bg-white px-3 focus:border-blue-600 focus:ring-blue-600">
                <option value="">Semua departemen</option>
                @foreach ($departemens as $d)
                    <option value="{{ $d->id }}" {{ (string) $departemenId === (string) $d->id ? 'selected' : '' }}>{{ $d->nama }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="h-11 px-4 rounded-lg bg-blue-800 text-white font-medium transition hover:bg-blue-900">Tampilkan</button>
    </form>

    <div class="grid gap-4 grid-cols-2 lg:grid-cols-5">
        @foreach ($ringkasan as $k)
            <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg animate-fade-up">
                <span class="absolute inset-x-0 top-0 h-1 {{ $k[2] }}"></span>
                <p class="text-sm font-medium text-slate-600">{{ $k[0] }}</p>
                <p class="mt-2 text-3xl font-bold {{ $k[3] }}">{{ $k[1] }}</p>
            </div>
        @endforeach
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 font-semibold">Nama</th>
                    <th class="px-4 py-3 font-semibold">Departemen</th>
                    <th class="px-4 py-3 font-semibold text-right">Hadir</th>
                    <th class="px-4 py-3 font-semibold text-right">Tepat waktu</th>
                    <th class="px-4 py-3 font-semibold text-right">Terlambat</th>
                    <th class="px-4 py-3 font-semibold text-right">Izin</th>
                    <th class="px-4 py-3 font-semibold text-right">Sakit</th>
                    <th class="px-4 py-3 font-semibold text-right">Alpha</th>
                    <th class="px-4 py-3 font-semibold text-right">Dibatalkan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach ($baris as $b)
                    <tr class="transition hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-800 text-sm font-bold">{{ strtoupper(mb_substr($b['nama'], 0, 1)) }}</span>
                                <span class="font-medium">{{ $b['nama'] }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ $b['departemen'] }}</td>
                        <td class="px-4 py-3 text-right font-semibold text-green-700 tabular-nums">{{ $b['hadir'] }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $b['tepat_waktu'] }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $b['terlambat'] }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $b['izin'] }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $b['sakit'] }}</td>
                        <td class="px-4 py-3 text-right">
                            <span class="inline-block min-w-[2rem] rounded-full px-2.5 py-0.5 text-center text-xs font-semibold tabular-nums {{ $b['alpha'] > 0 ? 'bg-red-100 text-red-800' : 'bg-slate-100 text-slate-600' }}">{{ $b['alpha'] }}</span>
                        </td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $b['dibatalkan'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if ($baris->count() === 0)
            <p class="px-4 py-12 text-center text-slate-500">Belum ada peserta untuk filter ini.</p>
        @endif
    </div>
</x-admin-layout>