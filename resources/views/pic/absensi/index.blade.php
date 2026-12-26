<x-pic-layout title="Tinjau absensi">
    @php
        $total      = $absensis->count();
        $tercatat   = $absensis->where('status', 'tercatat')->count();
        $terlambat  = $absensis->where('status', 'tercatat')->where('status_waktu', 'terlambat')->count();
        $dibatalkan = $absensis->where('status', 'dibatalkan')->count();
        $tglIndo    = \Illuminate\Support\Carbon::parse($tanggal)->translatedFormat('l, d F Y');
    @endphp

    {{-- Header --}}
    <header class="rounded-2xl bg-gradient-to-r from-blue-900 to-blue-700 p-6 text-white shadow-sm animate-fade-up">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm text-blue-100">{{ $tglIndo }}</p>
                <h1 class="mt-1 text-2xl font-semibold">Tinjau absensi</h1>
                <p class="mt-1 text-sm text-blue-100">Periksa foto dan jam. Batalkan hanya jika absensi terindikasi palsu.</p>
            </div>
            <form method="GET" action="{{ route('pic.absensi.index') }}" class="flex items-end gap-2">
                <div>
                    <label for="tanggal" class="block text-xs font-medium text-blue-100 mb-1">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" value="{{ $tanggal }}"
                           class="h-11 rounded-lg border-0 bg-white px-3 text-slate-900 focus:ring-2 focus:ring-white">
                </div>
                <button type="submit" class="h-11 px-4 rounded-lg bg-white text-blue-900 font-semibold transition hover:bg-blue-50">
                    Tampilkan
                </button>
            </form>
        </div>
    </header>

    @if ($errors->any())
        <div role="alert" class="rounded-lg border border-red-300 bg-red-100 text-red-800 px-4 py-3 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="grid gap-4 grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['Total absensi', $total,      'bg-blue-600',  'text-blue-700',  'bg-blue-100',  'Tercatat pada tanggal ini'],
            ['Tercatat',      $tercatat,   'bg-green-500', 'text-green-700', 'bg-green-100', 'Masih berlaku'],
            ['Terlambat',     $terlambat,  'bg-amber-500', 'text-amber-700', 'bg-amber-100', 'Masuk melewati batas'],
            ['Dibatalkan',    $dibatalkan, 'bg-red-500',   'text-red-700',   'bg-red-100',   'Dibatalkan PIC'],
        ] as $k)
            <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg animate-fade-up">
                <span class="absolute inset-x-0 top-0 h-1 {{ $k[2] }}"></span>
                <p class="text-sm font-medium text-slate-600">{{ $k[0] }}</p>
                <p class="mt-2 text-4xl font-bold {{ $k[3] }}">{{ $k[1] }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ $k[5] }}</p>
            </div>
        @endforeach
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 font-semibold">Peserta</th>
                    <th class="px-4 py-3 font-semibold">Masuk</th>
                    <th class="px-4 py-3 font-semibold">Pulang</th>
                    <th class="px-4 py-3 font-semibold">Foto</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($absensis as $a)
                    <tr class="align-top transition hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-800 text-sm font-bold">{{ strtoupper(mb_substr($a->user->name, 0, 1)) }}</span>
                                <span class="font-medium">{{ $a->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 font-medium tabular-nums">{{ $a->jam_masuk ? substr($a->jam_masuk, 0, 5) : '-' }}</td>
                        <td class="px-4 py-3 font-medium tabular-nums">{{ $a->jam_pulang ? substr($a->jam_pulang, 0, 5) : '-' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2">
                                @foreach (['masuk' => $a->foto_masuk, 'pulang' => $a->foto_pulang] as $label => $foto)
                                    @if ($foto)
                                        <a href="{{ asset('storage/'.$foto) }}" target="_blank" title="Foto {{ $label }}" class="group relative">
                                            <img src="{{ asset('storage/'.$foto) }}" alt="Foto {{ $label }}"
                                                 class="h-14 w-14 rounded-lg object-cover border border-slate-300 transition group-hover:scale-110 group-hover:shadow-md">
                                            <span class="absolute bottom-0 inset-x-0 rounded-b-lg bg-slate-900/60 text-[10px] text-white text-center capitalize">{{ $label }}</span>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            @if ($a->status === 'dibatalkan')
                                <span class="inline-block rounded-full bg-red-100 text-red-800 px-3 py-1 text-xs font-semibold">Dibatalkan</span>
                            @elseif ($a->status_waktu === 'terlambat')
                                <span class="inline-block rounded-full bg-amber-100 text-amber-800 px-3 py-1 text-xs font-semibold">Tercatat, terlambat</span>
                            @else
                                <span class="inline-block rounded-full bg-green-100 text-green-800 px-3 py-1 text-xs font-semibold">Tercatat</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if ($a->status === 'tercatat')
                                <form method="POST" action="{{ route('pic.absensi.batalkan', $a) }}" class="flex gap-2">
                                    @csrf
                                    <input type="text" name="alasan_pembatalan" required minlength="10"
                                           placeholder="Alasan pembatalan"
                                           class="h-10 w-48 rounded-lg border border-slate-300 px-3 focus:border-blue-600 focus:ring-blue-600">
                                    <button type="submit"
                                            onclick="return confirm('Batalkan absensi ini?')"
                                            class="h-10 px-3 rounded-lg bg-red-700 text-white font-medium transition hover:bg-red-800">
                                        Batalkan
                                    </button>
                                </form>
                            @elseif ($a->status === 'dibatalkan')
                                <p class="text-slate-600">{{ $a->alasan_pembatalan }}</p>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center">
                            <p class="font-medium text-slate-700">Belum ada absensi</p>
                            <p class="text-sm text-slate-500">Tidak ada data pada {{ $tglIndo }}.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-pic-layout>
