<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Admin' }} | {{ config('app.name', 'Absensi Magang') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-100 text-slate-900">
    @php
        $menu = [
            ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'],
            ['route' => 'admin.akun.index', 'match' => 'admin.akun.*', 'label' => 'Kelola akun', 'icon' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z'],
            ['route' => 'admin.laporan.index', 'match' => 'admin.laporan.*', 'label' => 'Laporan rekap', 'icon' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z'],
        ];
        $nama = Auth::user()->name;
    @endphp

    <div class="min-h-screen lg:flex">

        <aside class="border-t-4 border-t-red-600 bg-gradient-to-b from-blue-950 via-blue-900 to-blue-800 text-white lg:w-64 lg:shrink-0 lg:sticky lg:top-0 lg:h-screen lg:self-start flex flex-col justify-between">
            <div class="p-4 space-y-6">
                <div class="flex items-center gap-3 px-1 pt-1">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white p-1.5 shadow-md">
                        <img src="{{ asset('images/logo-widatra.png') }}" alt="Logo PT Widatra Bhakti" class="h-full w-full object-contain">
                    </span>
                    <div class="leading-tight">
                        <p class="font-semibold">Panel Admin</p>
                        <p class="text-xs text-blue-200">PT Widatra Bhakti</p>
                    </div>
                </div>

                <div>
                    <p class="hidden lg:block px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-blue-300">Menu</p>
                    <nav aria-label="Menu utama" class="flex lg:flex-col gap-1 overflow-x-auto">
                        @foreach ($menu as $m)
                            @php $aktif = request()->routeIs($m['match']); @endphp
                            <a href="{{ route($m['route']) }}"
                               @if($aktif) aria-current="page" @endif
                               class="group relative flex items-center gap-3 h-11 px-3 rounded-lg text-[15px] whitespace-nowrap transition {{ $aktif ? 'bg-white/15 text-white font-semibold shadow-sm' : 'text-blue-100 font-medium hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}">
                                @if($aktif)<span class="absolute left-0 top-2 bottom-2 w-1 rounded-r bg-white"></span>@endif
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $m['icon'] }}"/></svg>
                                {{ $m['label'] }}
                            </a>
                        @endforeach
                    </nav>
                </div>
            </div>

            <div class="p-4 space-y-3">
                <div class="hidden lg:flex items-center gap-3 p-3 rounded-xl bg-white/10 border border-white/10">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white text-blue-900 font-bold">{{ strtoupper(mb_substr($nama, 0, 1)) }}</span>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold truncate">{{ $nama }}</p>
                        <p class="text-[13px] text-blue-200 truncate">Admin HRD</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 h-11 px-3 rounded-lg text-[15px] font-medium text-white border border-white/25 hover:bg-red-500/80 hover:border-red-400 transition">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 min-w-0 p-4 sm:p-8 space-y-7">
            @if (session('status'))
                <div role="status" class="rounded-lg border border-green-300 bg-green-100 text-green-800 px-4 py-3 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>