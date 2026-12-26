<x-guest-layout>
    <h1 class="text-xl font-semibold mb-1">Ganti password</h1>
    <p class="text-sm text-gray-600 mb-4">
        Anda masuk dengan password sementara. Buat password baru untuk melanjutkan.
    </p>

    <div role="alert" class="mb-4 rounded-lg border border-red-300 bg-red-100 text-red-800 px-4 py-3 text-sm {{ $errors->any() ? '' : 'hidden' }}">
        <ul class="list-disc pl-5 space-y-1">
            @foreach ($errors->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    </div>

    <form method="POST" action="{{ route('akun.password.update') }}" class="space-y-4">
        @csrf

        <div>
            <label for="password_lama" class="block text-sm font-medium mb-1">Password sementara</label>
            <input type="password" id="password_lama" name="password_lama" required autocomplete="current-password"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium mb-1">Password baru (minimal 8 karakter)</label>
            <input type="password" id="password" name="password" required autocomplete="new-password"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2">
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium mb-1">Ulangi password baru</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2">
        </div>

        <button type="submit" class="w-full rounded-lg bg-gray-900 text-white py-2.5 font-medium">Simpan password</button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
        @csrf
        <button type="submit" class="text-sm text-gray-600 underline">Keluar</button>
    </form>
</x-guest-layout>