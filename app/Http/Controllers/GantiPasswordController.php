<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class GantiPasswordController extends Controller
{
    public function edit()
    {
        return view('auth.ganti-password');
    }

    public function update(Request $request)
    {
        $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password'      => ['required', 'confirmed', 'different:password_lama', Password::min(8)],
        ], [
            'password_lama.current_password' => 'Password sementara salah.',
            'password.confirmed'             => 'Konfirmasi password tidak sama.',
            'password.different'             => 'Password baru harus berbeda dari password sementara.',
        ]);

        $user = $request->user();
        $user->forceFill([
            'password'             => $request->password,
            'wajib_ganti_password' => false,
        ])->save();

        return redirect('/dashboard/'.$user->role)->with('status', 'Password berhasil diganti.');
    }
}