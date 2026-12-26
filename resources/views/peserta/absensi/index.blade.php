<x-peserta-layout title="Absensi">

    @php
        $sudahMasuk  = $hariIni && $hariIni->jam_masuk;
        $sudahPulang = $hariIni && $hariIni->jam_pulang;

        $jam = now()->hour;
        $sapaan = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));

        $aksi = ! $sudahMasuk
            ? ['route' => 'peserta.absensi.masuk',  'label' => 'Absen masuk']
            : (! $sudahPulang ? ['route' => 'peserta.absensi.pulang', 'label' => 'Absen pulang'] : null);

        $terlambat = $hariIni && $hariIni->status_waktu === 'terlambat';

        $sah = $absensis->where('status', '!=', 'dibatalkan');
    @endphp

    {{-- Judul --}}
    <div class="animate-fade-up">
        <h1 class="text-[28px] font-bold">Absensi hari ini</h1>
        <p class="text-[15px] text-slate-600">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>

    {{-- Kartu absensi --}}
    <div class="overflow-hidden rounded-2xl border border-slate-300 bg-white shadow-sm animate-fade-up" style="animation-delay:.08s">

        {{-- Bagian atas: sapaan, jam, status --}}
        <div class="relative overflow-hidden bg-blue-800 px-6 py-6 text-white sm:px-8"
             x-data="jamServer({{ now()->hour * 3600 + now()->minute * 60 + now()->second }})"
             x-init="update(); setInterval(() => update(), 1000)">
            <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full border border-white/10"></div>

            <div class="relative flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-sm text-blue-100">{{ $sapaan }}, {{ Auth::user()->name }}</p>
                    <p class="mt-1 text-5xl font-bold tabular-nums tracking-tight" x-text="time">{{ now()->format('H:i:s') }}</p>
                    <p class="mt-1 text-sm text-blue-100">Waktu server. Jam dicatat otomatis oleh sistem saat tombol ditekan.</p>
                </div>

                @if (! $sudahMasuk)
                    <span class="inline-flex items-center gap-2 rounded-full bg-amber-100 px-3.5 py-1.5 text-sm font-semibold text-amber-900">
                        <span class="h-2 w-2 rounded-full bg-amber-500"></span> Belum absen
                    </span>
                @elseif (! $sudahPulang)
                    <span class="inline-flex items-center gap-2 rounded-full {{ $terlambat ? 'bg-amber-100 text-amber-900' : 'bg-green-100 text-green-900' }} px-3.5 py-1.5 text-sm font-semibold">
                        <span class="h-2 w-2 rounded-full {{ $terlambat ? 'bg-amber-500' : 'bg-green-600' }}"></span>
                        Sudah masuk {{ substr($hariIni->jam_masuk, 0, 5) }}{{ $terlambat ? ' (terlambat)' : '' }}
                    </span>
                @else
                    <span class="inline-flex items-center gap-2 rounded-full bg-green-100 px-3.5 py-1.5 text-sm font-semibold text-green-900">
                        <span class="h-2 w-2 rounded-full bg-green-600"></span> Absensi lengkap
                    </span>
                @endif
            </div>
        </div>

        {{-- Bagian bawah: form --}}
        <div class="space-y-5 p-6 sm:p-8">
            @error('foto')
                <div role="alert" class="rounded-lg border border-red-300 bg-red-100 px-4 py-3 text-sm text-red-800">
                    {{ $message }}
                </div>
            @enderror

            @if ($aksi)
                <form method="POST" action="{{ route($aksi['route']) }}" enctype="multipart/form-data"
                      x-data="formFoto()"
                      x-on:submit="loading = true" class="space-y-5">
                    @csrf

                    <div>
                        <label for="foto" class="mb-1.5 block text-sm font-medium">Foto bukti</label>

                        <label for="foto"
                               x-on:dragover.prevent="drag = true" x-on:dragleave.prevent="drag = false"
                               x-on:drop.prevent="drag = false; $refs.foto.files = $event.dataTransfer.files; pilih($refs.foto.files[0])"
                               x-bind:class="drag ? 'border-blue-600 bg-blue-50' : 'border-slate-300 bg-slate-50 hover:border-blue-500 hover:bg-blue-50'"
                               class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed px-4 py-8 text-center transition">

                            <template x-if="preview">
                                <img x-bind:src="preview" alt="Pratinjau foto" class="h-40 w-40 rounded-lg object-cover shadow">
                            </template>

                            <template x-if="! preview">
                                <svg class="h-10 w-10 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z"/></svg>
                            </template>

                            <p class="text-sm font-medium text-slate-700" x-text="nama || 'Ketuk untuk mengambil foto atau pilih berkas'">Ketuk untuk mengambil foto atau pilih berkas</p>
                            <p class="text-xs text-slate-500">Anda juga bisa menyeret foto ke area ini.</p>

                            <input id="foto" name="foto" type="file" accept="image/*" capture="user" required
                                   x-ref="foto" x-on:change="pilih($event.target.files[0])" class="sr-only">
                        </label>
                    </div>

                    <button type="submit" x-bind:disabled="loading"
                            class="flex h-12 w-full items-center justify-center gap-2 rounded-lg bg-blue-800 px-7 text-base font-semibold text-white transition hover:bg-blue-900 active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-blue-300 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-70 sm:w-auto">
                        <svg x-show="loading" x-cloak class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/></svg>
                        <span x-text="loading ? 'Memproses...' : '{{ $aksi['label'] }}'">{{ $aksi['label'] }}</span>
                    </button>
                </form>
            @else
                <p class="text-sm font-medium text-green-800">
                    Absensi hari ini lengkap: masuk {{ substr($hariIni->jam_masuk, 0, 5) }},
                    pulang {{ substr($hariIni->jam_pulang, 0, 5) }}.
                </p>
            @endif
        </div>
    </div>

    {{-- Ringkasan status --}}
    <div class="grid gap-4 sm:grid-cols-3">

        <div class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg animate-fade-up" style="animation-delay:.16s">
            <span class="absolute inset-x-0 top-0 h-1 bg-green-500"></span>
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Hadir tercatat</p>
                    <p class="mt-2 text-4xl font-bold text-green-700">{{ $sah->where('keterangan', 'Hadir')->count() }}</p>
                    <p class="mt-1 text-xs text-slate-500">Hari tercatat hadir</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-100 text-green-700 transition group-hover:scale-110">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                </span>
            </div>
        </div>

        <div class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg animate-fade-up" style="animation-delay:.22s">
            <span class="absolute inset-x-0 top-0 h-1 bg-amber-500"></span>
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Terlambat</p>
                    <p class="mt-2 text-4xl font-bold text-amber-700">{{ $sah->where('status_waktu', 'terlambat')->count() }}</p>
                    <p class="mt-1 text-xs text-slate-500">Hari masuk terlambat</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-amber-700 transition group-hover:scale-110">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
        </div>

        <div class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg animate-fade-up" style="animation-delay:.28s">
            <span class="absolute inset-x-0 top-0 h-1 bg-red-500"></span>
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Dibatalkan</p>
                    <p class="mt-2 text-4xl font-bold text-red-700">{{ $absensis->where('status', 'dibatalkan')->count() }}</p>
                    <p class="mt-1 text-xs text-slate-500">Absensi dibatalkan PIC</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-100 text-red-700 transition group-hover:scale-110">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </span>
            </div>
        </div>

    </div>

    {{-- Riwayat --}}
    <section id="riwayat" class="rounded-xl border border-slate-300 bg-white">
        <div class="border-b border-slate-200 px-6 py-5">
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
                    </tr>
                </thead>
                <tbody>
                    @forelse ($absensis as $absensi)
                        @php
                            $badge = match ($absensi->status) {
                                'dibatalkan' => ['Dibatalkan', 'bg-red-100 text-red-800'],
                                default      => $absensi->status_waktu === 'terlambat'
                                                    ? ['Tercatat, terlambat', 'bg-amber-100 text-amber-800']
                                                    : ['Tercatat', 'bg-green-100 text-green-800'],
                            };
                        @endphp
                        <tr class="border-t border-slate-200 align-top transition hover:bg-slate-50">
                            <td class="px-6 py-3.5 font-medium">
                                {{ \Carbon\Carbon::parse($absensi->tanggal)->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-4 py-3.5">{{ $absensi->jam_masuk ? substr($absensi->jam_masuk, 0, 5) : '-' }}</td>
                            <td class="px-4 py-3.5">{{ $absensi->jam_pulang ? substr($absensi->jam_pulang, 0, 5) : '-' }}</td>
                            <td class="px-4 py-3.5">
                                <div>{{ $absensi->keterangan }}</div>
                                @if ($absensi->status === 'dibatalkan' && $absensi->alasan_pembatalan)
                                    <p class="mt-1.5 max-w-xs leading-relaxed text-red-800">
                                        Alasan pembatalan: {{ $absensi->alasan_pembatalan }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-block rounded-full px-2.5 py-1 text-[13px] font-medium {{ $badge[1] }}">
                                    {{ $badge[0] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-600">Belum ada riwayat absensi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <script>
        function jamServer(base) {
            return {
                base: Math.floor(base),
                t0: Date.now(),
                time: '',
                update() {
                    const p = (n) => String(n).padStart(2, '0');
                    const x = (this.base + Math.floor((Date.now() - this.t0) / 1000)) % 86400;
                    this.time = p(Math.floor(x / 3600)) + ':' + p(Math.floor((x % 3600) / 60)) + ':' + p(x % 60);
                },
            };
        }

        function formFoto() {
            return {
                preview: null,
                nama: '',
                drag: false,
                loading: false,
                pilih(file) {
                    if (!file) { return; }
                    this.nama = file.name;
                    this.preview = URL.createObjectURL(file);
                },
            };
        }
    </script>

</x-peserta-layout>