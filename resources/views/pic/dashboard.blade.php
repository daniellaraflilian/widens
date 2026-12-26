<x-pic-layout title="Dashboard">
    @php
        $jamAwal   = now()->hour * 3600 + now()->minute * 60 + now()->second;
        $izinSakit = (int) $ringkas['izin'] + (int) $ringkas['sakit'];
        $belumNilai = $hariKerja ? (int) $ringkas['belum'] : null;

        $label = ['tepat_waktu' => 'Tepat waktu', 'terlambat' => 'Terlambat', 'izin' => 'Izin', 'sakit' => 'Sakit', 'belum' => $hariKerja ? 'Belum absen' : '-'];
        $warna = ['tepat_waktu' => 'bg-green-100 text-green-800', 'terlambat' => 'bg-amber-100 text-amber-800', 'izin' => 'bg-blue-100 text-blue-800', 'sakit' => 'bg-violet-100 text-violet-800', 'belum' => 'bg-red-100 text-red-800'];

        $kartu = [
            ['semua',     'Peserta aktif',  (int) $ringkas['total'],     'bg-blue-600',   'text-blue-700',   'ring-blue-500',   'bg-blue-100',   'Semua peserta',                                 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z'],
            ['hadir',     'Hadir hari ini', (int) $ringkas['hadir'],     'bg-green-500',  'text-green-700',  'ring-green-500',  'bg-green-100',  'Sudah absen masuk',                             'M4.5 12.75l6 6 9-13.5'],
            ['terlambat', 'Terlambat',      (int) $ringkas['terlambat'], 'bg-amber-500',  'text-amber-700',  'ring-amber-500',  'bg-amber-100',  'Masuk melewati batas',                          'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['izinsakit', 'Izin / Sakit',   $izinSakit,                  'bg-violet-500', 'text-violet-700', 'ring-violet-500', 'bg-violet-100', 'Izin '.$ringkas['izin'].' · Sakit '.$ringkas['sakit'], 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
            ['belum',     'Belum absen',    $belumNilai,                 'bg-red-500',    'text-red-700',    'ring-red-500',    'bg-red-100',    'Perlu diingatkan',                              'M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z'],
        ];

        // Donat rekap bulan ini
        $hadirTepat = max(0, (int) $rekap['hadir'] - (int) $rekap['terlambat']);
        $seg = [
            ['Tepat waktu', $hadirTepat,                  '#22c55e', 'bg-green-500'],
            ['Terlambat',   (int) $rekap['terlambat'],    '#f59e0b', 'bg-amber-500'],
            ['Izin',        (int) $rekap['izin'],         '#3b82f6', 'bg-blue-500'],
            ['Sakit',       (int) $rekap['sakit'],        '#8b5cf6', 'bg-violet-500'],
            ['Dibatalkan',  (int) $rekap['dibatalkan'],   '#ef4444', 'bg-red-500'],
        ];
        $totalRekap = array_sum(array_column($seg, 1));
        $konik = '#e2e8f0 0% 100%';
        if ($totalRekap > 0) {
            $potong = [];
            $mulaiPersen = 0;
            foreach ($seg as $s) {
                $akhirPersen = $mulaiPersen + ($s[1] / $totalRekap * 100);
                $potong[] = $s[2].' '.round($mulaiPersen, 2).'% '.round($akhirPersen, 2).'%';
                $mulaiPersen = $akhirPersen;
            }
            $konik = implode(', ', $potong);
        }
    @endphp

    <div x-data="dashPic()" class="space-y-7">

        {{-- Header --}}
        <header class="rounded-2xl bg-gradient-to-r from-blue-900 to-blue-700 p-6 text-white shadow-sm animate-fade-up">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm text-blue-100">{{ now()->translatedFormat('l, d F Y') }} &middot; <span class="font-semibold tabular-nums" x-data="jamDash({{ $jamAwal }})" x-text="teks">{{ now()->format('H:i:s') }}</span></p>
                    <h1 class="mt-1 text-2xl font-semibold">Halo, {{ strtok(auth()->user()->name, ' ') }}</h1>
                    <p class="mt-1 text-sm text-blue-100">
                        Pantau kehadiran peserta magang {{ auth()->user()->departemen->nama ?? 'departemen belum diatur' }}. Klik kartu di bawah untuk menyaring daftar.
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <label class="flex cursor-pointer items-center gap-2 text-sm text-blue-100">
                        <input type="checkbox" class="h-4 w-4 rounded border-white/40 text-blue-800 focus:ring-white" x-model="auto" x-on:change="aturAuto()">
                        Perbarui otomatis
                    </label>
                    <button type="button" x-on:click="window.location.reload()"
                            class="inline-flex h-10 items-center gap-2 rounded-lg bg-white/15 px-3 text-sm font-medium text-white transition hover:bg-white/25">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                        Muat ulang
                    </button>
                </div>
            </div>
        </header>

        @unless ($hariKerja)
            <p class="rounded-lg border border-amber-300 bg-amber-100 text-amber-900 px-4 py-3 text-sm">
                Hari ini bukan hari kerja, jadi peserta tidak dihitung belum absen.
            </p>
        @endunless

        {{-- Kartu ringkasan (klik untuk menyaring) --}}
        <section class="grid gap-4 grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
            @foreach ($kartu as $k)
                <button type="button"
                        x-on:click="pilih('{{ $k[0] }}')"
                        x-bind:class="filter === '{{ $k[0] }}' ? 'ring-2 {{ $k[5] }} shadow-lg -translate-y-1' : 'shadow-sm'"
                        class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 text-left transition duration-200 hover:-translate-y-1 hover:shadow-lg animate-fade-up focus:outline-none focus-visible:ring-2 {{ $k[5] }}">
                    <span class="absolute inset-x-0 top-0 h-1 {{ $k[3] }}"></span>
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="text-sm font-medium text-slate-600">{{ $k[1] }}</p>
                            @if ($k[2] === null)
                                <p class="mt-2 text-3xl font-bold {{ $k[4] }}">-</p>
                            @else
                                <p class="mt-2 text-3xl font-bold tabular-nums {{ $k[4] }}" x-data="angka({{ $k[2] }})" x-text="n">{{ $k[2] }}</p>
                            @endif
                        </div>
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $k[6] }} {{ $k[4] }} transition group-hover:scale-110">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $k[8] }}"/></svg>
                        </span>
                    </div>
                    <p class="mt-2 text-xs text-slate-500">{{ $k[7] }}</p>
                </button>
            @endforeach
        </section>

        <a href="{{ route('pic.pengajuan.index') }}"
           class="group flex items-center justify-between rounded-2xl bg-blue-800 px-6 py-4 text-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-blue-900 hover:shadow-lg animate-fade-up">
            <div>
                <p class="text-sm text-blue-100">Pengajuan menunggu pemeriksaan</p>
                <p class="text-3xl font-bold tabular-nums" x-data="angka({{ (int) $pengajuanMenunggu }})" x-text="n">{{ $pengajuanMenunggu }}</p>
            </div>
            <span class="flex items-center gap-2 text-sm font-medium transition group-hover:translate-x-1">
                Periksa sekarang
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </span>
        </a>

        {{-- Absensi hari ini --}}
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden animate-fade-up">
            <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <h2 class="font-semibold">Absensi hari ini</h2>
                    <span x-show="filter !== 'semua'" x-cloak class="inline-flex items-center gap-1 rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-800">
                        Filter: <span x-text="namaFilter()"></span>
                        <button type="button" x-on:click="filter = 'semua'" class="ml-1 text-blue-800 hover:text-blue-950" aria-label="Hapus filter">&times;</button>
                    </span>
                </div>
                <div class="relative sm:w-64">
                    <svg class="pointer-events-none absolute left-3 top-2.5 h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                    <input type="search" x-model="cari" placeholder="Cari nama peserta"
                           class="h-10 w-full rounded-lg border border-slate-300 bg-white pl-10 pr-3 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Nama</th>
                            <th class="px-5 py-3 font-semibold">Masuk</th>
                            <th class="px-5 py-3 font-semibold">Pulang</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200" x-ref="tbody">
                        @foreach ($baris as $b)
                            <tr class="transition hover:bg-slate-50"
                                data-status="{{ $b['status'] }}"
                                data-nama="{{ strtolower($b['user']->name) }}"
                                x-show="cocok($el)">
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
            </div>

            @if ($baris->count() === 0)
                <div class="px-5 py-12 text-center">
                    <p class="font-medium text-slate-700">Belum ada peserta aktif di departemen ini</p>
                    <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">Minta Admin HRD menambahkan peserta magang ke departemen {{ auth()->user()->departemen->nama ?? 'Anda' }} agar kehadirannya muncul di sini.</p>
                </div>
            @else
                <p x-show="kosong()" x-cloak class="px-5 py-10 text-center text-slate-500">Tidak ada peserta yang cocok dengan filter atau pencarian.</p>
            @endif
        </section>

        <div class="grid gap-6 lg:grid-cols-2">
            {{-- Tren --}}
            <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 animate-fade-up">
                <h2 class="font-semibold mb-4">Kehadiran 7 hari kerja terakhir</h2>
                <div class="space-y-3">
                    @foreach ($tren as $t)
                        @php $persen = $ringkas['total'] ? min(100, round($t['hadir'] / $ringkas['total'] * 100)) : 0; @endphp
                        <div class="group flex items-center gap-3 text-sm" x-data="{ on: false }" x-init="setTimeout(function () { on = true }, 200)">
                            <span class="w-28 shrink-0 text-slate-600">{{ $t['tanggal']->translatedFormat('D, d M') }}</span>
                            <div class="relative flex-1 h-3 rounded-full bg-slate-100">
                                <div class="h-3 rounded-full bg-gradient-to-r from-blue-600 to-blue-800 transition-all duration-700 ease-out"
                                     x-bind:style="on ? 'width: {{ $persen }}%' : 'width: 0%'"></div>
                                <span class="pointer-events-none absolute -top-8 right-0 hidden rounded-md bg-slate-900 px-2 py-1 text-xs text-white group-hover:block">{{ $persen }}% hadir</span>
                            </div>
                            <span class="w-14 text-right font-medium tabular-nums">{{ $t['hadir'] }}/{{ $ringkas['total'] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Rekap bulan --}}
            <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 animate-fade-up">
                <h2 class="font-semibold mb-4">Rekap bulan {{ now()->translatedFormat('F Y') }}</h2>
                <div class="flex flex-col items-center gap-6 sm:flex-row">
                    <div class="relative h-36 w-36 shrink-0 rounded-full transition duration-300 hover:scale-105" style="background: conic-gradient({{ $konik }})">
                        <div class="absolute inset-4 flex flex-col items-center justify-center rounded-full bg-white">
                            <span class="text-2xl font-bold tabular-nums">{{ $totalRekap }}</span>
                            <span class="text-xs text-slate-500">catatan</span>
                        </div>
                    </div>
                    <ul class="w-full space-y-2 text-sm">
                        @foreach ($seg as $s)
                            <li class="flex items-center justify-between rounded-lg px-2 py-1 transition hover:bg-slate-50">
                                <span class="flex items-center gap-2"><span class="h-3 w-3 rounded-full {{ $s[3] }}"></span>{{ $s[0] }}</span>
                                <span class="font-semibold tabular-nums">{{ $s[1] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                @if ($totalRekap === 0)
                    <p class="mt-4 text-center text-sm text-slate-500">Belum ada catatan kehadiran bulan ini.</p>
                @endif
            </section>
        </div>
    </div>

    <script>
        function dashPic() {
            return {
                filter: 'semua',
                cari: '',
                auto: false,
                timer: null,
                init() {
                    try { this.auto = localStorage.getItem('pic_auto') === '1'; } catch (e) {}
                    this.aturAuto();
                },
                pilih(k) {
                    this.filter = (this.filter === k) ? 'semua' : k;
                },
                namaFilter() {
                    var n = { hadir: 'Hadir', terlambat: 'Terlambat', izinsakit: 'Izin / Sakit', belum: 'Belum absen', semua: 'Semua' };
                    return n[this.filter] || '';
                },
                cocok(el) {
                    var s = el.dataset.status;
                    var okStatus = true;
                    if (this.filter === 'hadir') { okStatus = (s === 'tepat_waktu' || s === 'terlambat'); }
                    else if (this.filter === 'terlambat') { okStatus = (s === 'terlambat'); }
                    else if (this.filter === 'izinsakit') { okStatus = (s === 'izin' || s === 'sakit'); }
                    else if (this.filter === 'belum') { okStatus = (s === 'belum'); }
                    var kata = this.cari.trim().toLowerCase();
                    var okNama = (kata === '') || (el.dataset.nama.indexOf(kata) !== -1);
                    return okStatus && okNama;
                },
                kosong() {
                    var baris = this.$refs.tbody ? this.$refs.tbody.querySelectorAll('tr[data-status]') : [];
                    for (var i = 0; i < baris.length; i++) {
                        if (this.cocok(baris[i])) { return false; }
                    }
                    return baris.length > 0;
                },
                aturAuto() {
                    try { localStorage.setItem('pic_auto', this.auto ? '1' : '0'); } catch (e) {}
                    if (this.timer) { clearInterval(this.timer); this.timer = null; }
                    if (this.auto) {
                        this.timer = setInterval(function () { window.location.reload(); }, 60000);
                    }
                }
            };
        }

        function angka(target) {
            return {
                n: 0,
                init() {
                    var self = this;
                    var mulai = null;
                    var durasi = 700;
                    function langkah(waktu) {
                        if (mulai === null) { mulai = waktu; }
                        var p = Math.min(1, (waktu - mulai) / durasi);
                        self.n = Math.round(target * p);
                        if (p < 1) { requestAnimationFrame(langkah); }
                    }
                    requestAnimationFrame(langkah);
                }
            };
        }

        function jamDash(base) {
            return {
                detik: Math.floor(base),
                teks: '',
                init() {
                    var self = this;
                    function dua(x) { return (x < 10 ? '0' : '') + x; }
                    function perbarui() {
                        var d = self.detik % 86400;
                        self.teks = dua(Math.floor(d / 3600)) + ':' + dua(Math.floor((d % 3600) / 60)) + ':' + dua(d % 60);
                    }
                    perbarui();
                    setInterval(function () { self.detik += 1; perbarui(); }, 1000);
                }
            };
        }
    </script>
</x-pic-layout>