<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AkunController extends Controller
{
    public function index(Request $request)
    {
        $this->pastikanAdmin();

        $role = $request->query('role');

        $akuns = User::with('departemen')
            ->when(in_array($role, ['Peserta_Magang', 'PIC', 'Admin']), fn ($q) => $q->where('role', $role))
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return view('admin.akun.index', compact('akuns', 'role'));
    }

    public function create()
    {
        $this->pastikanAdmin();

        $departemens = Departemen::orderBy('nama')->get();

        return view('admin.akun.create', compact('departemens'));
    }

    public function store(Request $request)
    {
        $this->pastikanAdmin();

        $data = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'max:255', 'unique:users,email'],
            'role'          => ['required', Rule::in(['Peserta_Magang', 'PIC'])],
            'departemen_id' => ['required', 'exists:departemens,id'],
            'masa_mulai'    => ['required_if:role,Peserta_Magang', 'nullable', 'date'],
            'masa_selesai'  => ['required_if:role,Peserta_Magang', 'nullable', 'date', 'after_or_equal:masa_mulai'],
        ], [
            'email.unique'              => 'Email ini sudah terdaftar.',
            'departemen_id.required'    => 'Departemen wajib dipilih.',
            'masa_mulai.required_if'    => 'Tanggal mulai magang wajib diisi untuk peserta.',
            'masa_selesai.required_if'  => 'Tanggal selesai magang wajib diisi untuk peserta.',
            'masa_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ]);

        $peserta  = $data['role'] === 'Peserta_Magang';
        $password = Str::random(10);

        $user = new User();
        $user->forceFill([
            'name'                 => $data['name'],
            'email'                => $data['email'],
            'password'             => $password,
            'role'                 => $data['role'],
            'departemen_id'        => $data['departemen_id'],
            'masa_mulai'           => $peserta ? $data['masa_mulai'] : null,
            'masa_selesai'         => $peserta ? $data['masa_selesai'] : null,
            'aktif'                => true,
            'wajib_ganti_password' => true,
        ])->save();

        return redirect()->route('admin.akun.index')->with('kredensial', [
            'nama'     => $user->name,
            'email'    => $user->email,
            'password' => $password,
        ]);
    }

    public function ubahStatus(Request $request, User $user)
    {
        $this->pastikanAdmin();

        abort_if($user->id === $request->user()->id, 403, 'Anda tidak dapat menonaktifkan akun sendiri.');

        $user->forceFill(['aktif' => ! $user->aktif])->save();

        return back()->with('status', 'Akun '.$user->name.($user->aktif ? ' diaktifkan.' : ' dinonaktifkan.'));
    }

    public function resetPassword(Request $request, User $user)
    {
        $this->pastikanAdmin();

        $password = Str::random(10);

        $user->forceFill([
            'password'             => $password,
            'wajib_ganti_password' => true,
        ])->save();

        return back()->with('kredensial', [
            'nama'     => $user->name,
            'email'    => $user->email,
            'password' => $password,
        ]);
    }

    private function pastikanAdmin(): void
    {
        abort_unless(auth()->user()->role === 'Admin', 403);
    }
}