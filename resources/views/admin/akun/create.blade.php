<x-admin-layout title="Tambah akun">
    @php
        $input = 'h-11 w-full rounded-lg border border-slate-300 bg-white px-3 transition focus:border-blue-600 focus:ring-blue-600';
    @endphp

    <header class="rounded-2xl bg-gradient-to-r from-blue-900 to-blue-700 p-6 text-white shadow-sm animate-fade-up">
        <a href="{{ route('admin.akun.index') }}" class="inline-flex items-center gap-1 text-sm text-blue-100 transition hover:text-white">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
            Kembali ke daftar akun
        </a>
        <h1 class="mt-2 text-2xl font-semibold">Tambah akun</h1>
        <p class="mt-1 text-sm text-blue-100">
            Password sementara dibuat otomatis dan ditampilkan sekali setelah akun disimpan.
        </p>
    </header>

    @if ($errors->any())
        <div role="alert" class="rounded-lg border border-red-300 bg-red-100 text-red-800 px-4 py-3 text-sm max-w-3xl">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3 max-w-5xl">
        <form method="POST" action="{{ route('admin.akun.store') }}"
              class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-6 animate-fade-up">
            @csrf

            <div class="space-y-5">
                <h2 class="flex items-center gap-2 font-semibold">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-blue-100 text-sm text-blue-800">1</span>
                    Data pengguna
                </h2>

                <div>
                    <label for="name" class="block text-sm font-medium mb-1">Nama</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required class="{{ $input }}">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required class="{{ $input }}">
                </div>
            </div>

            <div class="space-y-5 border-t border-slate-200 pt-6">
                <h2 class="flex items-center gap-2 font-semibold">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-blue-100 text-sm text-blue-800">2</span>
                    Peran dan departemen
                </h2>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="role" class="block text-sm font-medium mb-1">Peran</label>
                        <select id="role" name="role" required class="{{ $input }}">
                            <option value="Peserta_Magang" {{ old('role') === 'Peserta_Magang' ? 'selected' : '' }}>Peserta magang</option>
                            <option value="PIC" {{ old('role') === 'PIC' ? 'selected' : '' }}>PIC</option>
                        </select>
                    </div>

                    <div>
                        <label for="departemen_id" class="block text-sm font-medium mb-1">Departemen</label>
                        <select id="departemen_id" name="departemen_id" required class="{{ $input }}">
                            <option value="">Pilih departemen</option>
                            @foreach ($departemens as $d)
                                <option value="{{ $d->id }}" {{ (string) old('departemen_id') === (string) $d->id ? 'selected' : '' }}>{{ $d->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div id="field-masa" class="space-y-5 border-t border-slate-200 pt-6">
                <h2 class="flex items-center gap-2 font-semibold">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-blue-100 text-sm text-blue-800">3</span>
                    Masa magang
                </h2>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="masa_mulai" class="block text-sm font-medium mb-1">Mulai magang</label>
                        <input type="date" id="masa_mulai" name="masa_mulai" value="{{ old('masa_mulai') }}" class="{{ $input }}">
                    </div>
                    <div>
                        <label for="masa_selesai" class="block text-sm font-medium mb-1">Selesai magang</label>
                        <input type="date" id="masa_selesai" name="masa_selesai" value="{{ old('masa_selesai') }}" class="{{ $input }}">
                    </div>
                </div>
            </div>

            <div class="flex gap-3 border-t border-slate-200 pt-6">
                <button type="submit" class="h-11 px-5 rounded-lg bg-blue-800 text-white font-medium transition hover:bg-blue-900">Simpan akun</button>
                <a href="{{ route('admin.akun.index') }}"
                   class="h-11 px-5 inline-flex items-center rounded-lg border border-slate-300 bg-white font-medium transition hover:bg-slate-50">Batal</a>
            </div>
        </form>

        {{-- Panel bantuan --}}
        <aside class="space-y-4 lg:self-start">
            <div class="rounded-2xl border border-blue-200 bg-blue-50 p-5 text-sm text-blue-900 space-y-2">
                <p class="font-semibold">Tentang password sementara</p>
                <p>Sistem membuat password acak setelah akun disimpan. Password hanya tampil satu kali di daftar akun.</p>
                <p>Pengguna wajib menggantinya saat login pertama.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 text-sm text-slate-700 space-y-2 shadow-sm">
                <p class="font-semibold text-slate-900">Perbedaan peran</p>
                <p><span class="font-medium">Peserta magang</span>: melakukan absensi dan pengajuan. Masa magang wajib diisi.</p>
                <p><span class="font-medium">PIC</span>: meninjau absensi dan pengajuan peserta di departemennya.</p>
            </div>
        </aside>
    </div>

    <script>
        const peran = document.getElementById('role');
        const bidangMasa = document.getElementById('field-masa');
        function aturBidangMasa() {
            bidangMasa.classList.toggle('hidden', peran.value !== 'Peserta_Magang');
        }
        peran.addEventListener('change', aturBidangMasa);
        aturBidangMasa();
    </script>
</x-admin-layout>