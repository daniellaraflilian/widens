<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Admin' }} | {{ config('app.name', 'Absensi Magang') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-100 text-slate-900">
    <div class="min-h-screen lg:flex">

        <aside class="bg-white border-b lg:border-b-0 lg:border-r border-slate-300 lg:w-64 lg:shrink-0 lg:min-h-screen flex flex-col justify-between">
            <div class="p-4 space-y-6">
                <div class="flex items-center gap-3 px-2">
                    <div class="w-9 h-9 rounded-lg bg-teal-800 text-white flex items-center justify-center font-semibold">A</div>
                    <span class="font-semibold">Panel Admin</span>
                </div>

                <nav aria-label="Menu utama" class="flex lg:flex-col gap-1">
                    @php
                        $menu = [
                            ['label' => 'Kelola akun', 'route' => 'admin.akun.index', 'active' => 'admin.akun.*'],
                        ];
                    @endphp

                    @foreach ($menu as $item)
                        <a href="{{ route($item['route']) }}"
                           @if (request()->routeIs($item['active'])) aria-current="page" @endif
                           class="flex items-center h-11 px-3 rounded-lg text-[15px]
                                  {{ request()->routeIs($item['active'])
                                        ? 'bg-teal-100 text-teal-900 font-semibold'
                                        : 'text-slate-700 font-medium hover:bg-slate-100' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center h-11 px-3 rounded-lg text-[15px] text-slate-700 font-medium hover:bg-slate-100 text-left">
                            Keluar
                        </button>
                    </form>
                </nav>
            </div>

            <div class="hidden lg:block m-4 p-3 rounded-lg bg-slate-50 border border-slate-200">
                <p class="text-sm font-semibold">{{ Auth::user()->name }}</p>
                <p class="text-[13px] text-slate-600">Admin HRD</p>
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