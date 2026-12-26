<x-admin-layout title="Kelola akun">
    @php
        $badgeRole = ['Peserta_Magang' => 'bg-blue-100 text-blue-800', 'PIC' => 'bg-violet-100 text-violet-800', 'Admin' => 'bg-slate-200 text-slate-800'];
        $jmlAktif  = $akuns->where('aktif', true)->count();
        $jmlNon    = $akuns->where('aktif', false)->count();
    @endphp

    <header class="rounded-2xl bg-gradient-to-r from-blue-900 to-blue-700 p-6 text-white shadow-sm animate-fade-up">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold">Kelola akun</h1>
                <p class="mt-1 text-sm text-blue-100">
                    Buat akun PIC dan peserta magang, atur departemen dan masa magang, nonaktifkan, atau reset password.
                </p>
            </div>
            <a href="{{ route('admin.akun.create') }}"
               class="inline-flex h-11 shrink-0 items-center gap-2 rounded-lg bg-white px-4 font-semibold text-blue-900 transition hover:bg-blue-50">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Tambah akun
            </a>
        </div>
    </header>

    @if (session('kredensial'))
        <div role="alert" class="rounded-2xl border border-amber-300 bg-amber-50 text-amber-900 px-5 py-4 text-sm space-y-1">
            <p class="font-semibold">Kredensial sementara untuk {{ session('kredensial')['nama'] }}</p>
            <p>Email: <span class="font-mono">{{ session('kredensial')['email'] }}</span></p>
            <p>Password sementara: <span class="rounded bg-amber-100 px-2 py-0.5 font-mono font-semibold">{{ session('kredensial')['password'] }}</span></p>
            <p>Password hanya ditampilkan sekali. Sampaikan lewat jalur tertutup; pengguna wajib menggantinya saat login pertama.</p>
        </div>
    @endif

    <div class="grid gap-4 grid-cols-3">
        <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg animate-fade-up">
            <span class="absolute inset-x-0 top-0 h-1 bg-blue-600"></span>
            <p class="text-sm font-medium text-slate-600">Ditampilkan</p>
            <p class="mt-2 text-3xl font-bold text-blue-700">{{ $akuns->count() }}</p>
        </div>
        <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg animate-fade-up">
            <span class="absolute inset-x-0 top-0 h-1 bg-green-500"></span>
            <p class="text-sm font-medium text-slate-600">Aktif</p>
            <p class="mt-2 text-3xl font-bold text-green-700">{{ $jmlAktif }}</p>
        </div>
        <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg animate-fade-up">
            <span class="absolute inset-x-0 top-0 h-1 bg-red-500"></span>
            <p class="text-sm font-medium text-slate-600">Nonaktif</p>
            <p class="mt-2 text-3xl font-bold text-red-700">{{ $jmlNon }}</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.akun.index') }}" class="flex items-end gap-3">
        <div>
            <label for="role" class="block text-sm font-medium mb-1">Peran</label>
            <select id="role" name="role" class="h-11 rounded-lg border border-slate-300 bg-white px-3 focus:border-blue-600 focus:ring-blue-600">
                <option value="">Semua</option>
                <option value="Peserta_Magang" {{ $role === 'Peserta_Magang' ? 'selected' : '' }}>Peserta magang</option>
                <option value="PIC" {{ $role === 'PIC' ? 'selected' : '' }}>PIC</option>
                <option value="Admin" {{ $role === 'Admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>
        <button type="submit" class="h-11 px-4 rounded-lg bg-blue-800 text-white font-medium transition hover:bg-blue-900">Tampilkan</button>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 font-semibold">Nama</th>
                    <th class="px-4 py-3 font-semibold">Peran</th>
                    <th class="px-4 py-3 font-semibold">Departemen</th>
                    <th class="px-4 py-3 font-semibold">Masa magang</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($akuns as $a)
                    @php
                        $selesai = $a->role === 'Peserta_Magang' && $a->masa_selesai && $a->masa_selesai->lt(today());
                    @endphp
                    <tr class="align-top transition hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-800 text-sm font-bold">{{ strtoupper(mb_substr($a->name, 0, 1)) }}</span>
                                <div>
                                    <p class="font-medium">{{ $a->name }}</p>
                                    <p class="text-slate-500">{{ $a->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold {{ $badgeRole[$a->role] ?? 'bg-slate-100 text-slate-800' }}">{{ str_replace('_', ' ', $a->role) }}</span>
                        </td>
                        <td class="px-4 py-3">{{ $a->departemen->nama ?? '-' }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            @if ($a->masa_mulai && $a->masa_selesai)
                                {{ $a->masa_mulai->translatedFormat('d M Y') }} &ndash; {{ $a->masa_selesai->translatedFormat('d M Y') }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if (! $a->aktif)
                                <span class="inline-block rounded-full bg-red-100 text-red-800 px-3 py-1 text-xs font-semibold">Nonaktif</span>
                            @elseif ($selesai)
                                <span class="inline-block rounded-full bg-amber-100 text-amber-800 px-3 py-1 text-xs font-semibold">Masa selesai</span>
                            @else
                                <span class="inline-block rounded-full bg-green-100 text-green-800 px-3 py-1 text-xs font-semibold">Aktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-2">
                                @if ($a->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.akun.status', $a) }}">
                                        @csrf
                                        <button type="submit"
                                                onclick="return confirm('{{ $a->aktif ? 'Nonaktifkan' : 'Aktifkan' }} akun ini?')"
                                                class="h-9 px-3 rounded-lg border font-medium transition {{ $a->aktif ? 'border-red-200 text-red-700 hover:bg-red-50' : 'border-green-200 text-green-700 hover:bg-green-50' }}">
                                            {{ $a->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('admin.akun.reset', $a) }}">
                                    @csrf
                                    <button type="submit"
                                            onclick="return confirm('Reset password akun ini?')"
                                            class="h-9 px-3 rounded-lg border border-slate-300 bg-white font-medium transition hover:bg-slate-50">
                                        Reset password
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center">
                            <p class="font-medium text-slate-700">Belum ada akun</p>
                            <p class="text-sm text-slate-500">Klik "Tambah akun" untuk membuat akun pertama.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin-layout>