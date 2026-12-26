<x-peserta-layout title="Pengajuan">
    <header>
        <h1 class="text-2xl font-semibold">Pengajuan</h1>
        <p class="text-sm text-slate-600 mt-1">
            Ajukan izin, sakit, atau koreksi absensi. Pengajuan akan diperiksa oleh PIC.
        </p>
    </header>

    @if ($errors->any())
        <div role="alert" class="rounded-lg border border-red-300 bg-red-100 text-red-800 px-4 py-3 text-sm max-w-2xl">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('peserta.pengajuan.store') }}" enctype="multipart/form-data"
          class="bg-white rounded-xl border border-slate-300 p-6 space-y-5 max-w-2xl">
        @csrf

        <div>
            <label for="jenis" class="block text-sm font-medium mb-1">Jenis pengajuan</label>
            <select id="jenis" name="jenis" required
                    class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3">
                <option value="izin"    @selected(old('jenis') === 'izin')>Izin</option>
                <option value="sakit"   @selected(old('jenis') === 'sakit')>Sakit</option>
                <option value="koreksi" @selected(old('jenis') === 'koreksi')>Lupa atau salah absen (koreksi)</option>
            </select>
        </div>

        <div>
            <label for="tanggal" class="block text-sm font-medium mb-1">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal') }}" required
                   class="h-11 w-full rounded-lg border border-slate-300 px-3">
        </div>

        <div id="field-koreksi" class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="jam_masuk" class="block text-sm font-medium mb-1">Jam masuk yang benar</label>
                <input type="time" id="jam_masuk" name="jam_masuk" value="{{ old('jam_masuk') }}"
                       class="h-11 w-full rounded-lg border border-slate-300 px-3">
            </div>
            <div>
                <label for="jam_pulang" class="block text-sm font-medium mb-1">Jam pulang yang benar (opsional)</label>
                <input type="time" id="jam_pulang" name="jam_pulang" value="{{ old('jam_pulang') }}"
                       class="h-11 w-full rounded-lg border border-slate-300 px-3">
            </div>
        </div>

        <div>
            <label for="alasan" class="block text-sm font-medium mb-1">Alasan</label>
            <textarea id="alasan" name="alasan" rows="3" required minlength="10"
                      class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('alasan') }}</textarea>
        </div>

        <div>
            <label for="bukti" class="block text-sm font-medium mb-1">
                Bukti (surat atau foto) <span class="text-slate-500 font-normal">wajib untuk sakit dan koreksi</span>
            </label>
            <input type="file" id="bukti" name="bukti" accept=".jpg,.jpeg,.png,.pdf">
        </div>

        <button type="submit" class="h-11 px-5 rounded-lg bg-blue-900 text-white font-medium">
            Kirim pengajuan
        </button>
    </form>

    <section aria-labelledby="judul-riwayat" class="space-y-3">
        <h2 id="judul-riwayat" class="text-lg font-semibold">Riwayat pengajuan</h2>

        <div class="bg-white rounded-xl border border-slate-300 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Tanggal</th>
                        <th class="px-4 py-3 font-semibold">Jenis</th>
                        <th class="px-4 py-3 font-semibold">Alasan</th>
                        <th class="px-4 py-3 font-semibold">Bukti</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($pengajuans as $p)
                        <tr class="align-top">
                            <td class="px-4 py-3">{{ $p->tanggal->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-3 capitalize">{{ $p->jenis }}</td>
                            <td class="px-4 py-3">{{ $p->alasan }}</td>
                            <td class="px-4 py-3">
                                @if ($p->bukti)
                                    <a href="{{ asset('storage/'.$p->bukti) }}" target="_blank"
                                       class="text-blue-900 underline">Lihat</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if ($p->status === 'disetujui')
                                    <span class="inline-block rounded-full bg-green-100 text-green-800 px-3 py-1 text-xs font-semibold">Disetujui</span>
                                @elseif ($p->status === 'ditolak')
                                    <span class="inline-block rounded-full bg-red-100 text-red-800 px-3 py-1 text-xs font-semibold">Ditolak</span>
                                    <p class="text-slate-600 mt-1">{{ $p->alasan_penolakan }}</p>
                                @else
                                    <span class="inline-block rounded-full bg-amber-100 text-amber-800 px-3 py-1 text-xs font-semibold">Menunggu</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada pengajuan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <script>
        const jenis = document.getElementById('jenis');
        const bidangKoreksi = document.getElementById('field-koreksi');
        function aturBidangKoreksi() {
            bidangKoreksi.classList.toggle('hidden', jenis.value !== 'koreksi');
        }
        jenis.addEventListener('change', aturBidangKoreksi);
        aturBidangKoreksi();
    </script>
</x-peserta-layout>