<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PastikanAkunValid
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        $masaSelesai = $user->role === 'Peserta_Magang'
            && $user->masa_selesai
            && $user->masa_selesai->lt(today());

        if (! $user->aktif || $masaSelesai) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $pesan = ! $user->aktif
                ? 'Akun Anda dinonaktifkan. Hubungi Admin HRD.'
                : 'Masa magang Anda sudah berakhir. Hubungi Admin HRD.';

            return redirect()->route('login')->withErrors(['email' => $pesan]);
        }

        if ($user->wajib_ganti_password && ! $request->routeIs('akun.password.*')) {
            return redirect()->route('akun.password.edit');
        }

        return $next($request);
    }
}