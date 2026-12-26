<x-peserta-layout title="Perbaiki absensi">

    <div>
        <a href="{{ route('peserta.absensi.index') }}" class="text-sm font-medium text-blue-700 hover:underline">
            Kembali ke absensi
        </a>
        <h1 class="mt-2 text-[28px] font-semibold">Perbaiki absensi</h1>
        <p class="text-[15px] text-slate-600">Ubah data sesuai catatan PIC, lalu kirim ulang.</p>
    </div>

    @if ($absensi->alasan_penolakan)
        <div role="alert" class="rounded-lg border border-red-300 bg-red-100 px-4 py-3 text-sm text-red-800 leading-relaxed">
            <span class="font-semibold">Alasan penolakan:</span> {{ $absensi->alasan_penolakan }}
        </div>
    @endif

    <form method="POST" action="{{ route('peserta.absensi.update', $absensi) }}"
          class="bg-white border border-slate-300 rounded-xl p-6 space-y-5">
        @csrf
        @method('PUT')

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="space-y-1.5">
                <label for="tanggal" class="text-sm font-medium">Tanggal</label>
                <input id="tanggal" name="tanggal" type="date"
                       value="{{ old('tanggal', $absensi->tanggal->toDateString()) }}"
                       class="h-[46px] w-full rounded-lg border border-slate-400 px-3 text-[15px]">
                @error('tanggal') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-1.5">
                <label for="jam_masuk" class="text-sm font-medium">Jam masuk</label>
                <input id="jam_masuk" name="jam_masuk" type="time"
                       value="{{ old('jam_masuk', $absensi->jam_masuk ? substr($absensi->jam_masuk, 0, 5) : '') }}"
                       class="h-[46px] w-full rounded-lg border border-slate-400 px-3 text-[15px]">
                @error('jam_masuk') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-1.5">
                <label for="jam_pulang" class="text-sm font-medium">Jam pulang</label>
                <input id="jam_pulang" name="jam_pulang" type="time"
                       value="{{ old('jam_pulang', $absensi->jam_pulang ? substr($absensi->jam_pulang, 0, 5) : '') }}"
                       class="h-[46px] w-full rounded-lg border border-slate-400 px-3 text-[15px]">
                @error('jam_pulang') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-1.5">
                <label for="keterangan" class="text-sm font-medium">Keterangan</label>
                <select id="keterangan" name="keterangan"
                        class="h-[46px] w-full rounded-lg border border-slate-400 px-3 text-[15px] bg-white">
                    @foreach (['Hadir', 'Izin', 'Sakit'] as $opsi)
                        <option value="{{ $opsi }}" @selected(old('keterangan', $absensi->keterangan) === $opsi)>{{ $opsi }}</option>
                    @endforeach
                </select>
                @error('keterangan') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-3">
            <a href="{{ route('peserta.absensi.index') }}"
               class="inline-flex h-12 items-center rounded-lg border border-slate-400 px-6 font-medium text-slate-700 hover:bg-slate-50">
                Batal
            </a>
            <button type="submit"
                    class="h-12 px-7 rounded-lg bg-blue-700 hover:bg-blue-800 text-white font-semibold text-base">
                Kirim ulang
            </button>
        </div>
    </form>

</x-peserta-layout>