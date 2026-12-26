<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Absensi Magang') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-slate-900">
    <div class="min-h-screen lg:grid lg:grid-cols-2">

        {{-- Panel kiri --}}
        <div class="relative overflow-hidden bg-blue-800 text-white p-8 lg:p-14 flex flex-col justify-between">
            {{-- hiasan lingkaran --}}
            <div class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-20 h-80 w-80 rounded-full border border-white/10"></div>

            <div class="relative flex items-center gap-3 animate-fade-up">
                <div class="bg-white rounded-xl p-2 shadow-sm"><x-logo class="h-9 w-auto" /></div>
                <span class="font-semibold text-lg">PT Widatra Bhakti</span>
            </div>

            <div class="relative py-8 lg:py-0">
                <h1 class="text-3xl lg:text-5xl font-bold leading-tight animate-fade-up" style="animation-delay:.1s">
                    Sistem Absensi<br>Peserta Magang
                </h1>
                <div class="mt-4 h-1 w-16 rounded bg-red-500 animate-fade-up" style="animation-delay:.15s"></div>
                <p class="mt-5 text-blue-100 max-w-md animate-fade-up" style="animation-delay:.2s">
                    Catat kehadiran harian, ajukan izin atau sakit, dan pantau rekap kehadiran dalam satu tempat.
                </p>

                <div class="hidden lg:grid grid-cols-3 gap-3 mt-10 max-w-lg">
                    <div class="rounded-xl bg-white/10 border border-white/15 p-4 transition hover:bg-white/20 hover:-translate-y-1 animate-fade-up" style="animation-delay:.3s">
                        <svg class="h-6 w-6 text-yellow-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="mt-3 text-sm font-semibold">Absen harian</p>
                    </div>
                    <div class="rounded-xl bg-white/10 border border-white/15 p-4 transition hover:bg-white/20 hover:-translate-y-1 animate-fade-up" style="animation-delay:.4s">
                        <svg class="h-6 w-6 text-yellow-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                        <p class="mt-3 text-sm font-semibold">Izin &amp; sakit</p>
                    </div>
                    <div class="rounded-xl bg-white/10 border border-white/15 p-4 transition hover:bg-white/20 hover:-translate-y-1 animate-fade-up" style="animation-delay:.5s">
                        <svg class="h-6 w-6 text-yellow-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                        <p class="mt-3 text-sm font-semibold">Rekap kehadiran</p>
                    </div>
                </div>
            </div>

            <p class="relative hidden lg:block text-sm text-blue-200">Departemen HRD &middot; PT Widatra Bhakti</p>
        </div>

        {{-- Panel kanan --}}
        <main class="flex items-center justify-center bg-slate-50 p-6 sm:p-10">
            <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-lg shadow-slate-200/60 p-6 sm:p-8 animate-fade-up" style="animation-delay:.1s">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>