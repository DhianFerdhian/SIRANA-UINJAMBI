<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'nim' => ['required', 'string', 'max:30', 'unique:users,nim'],
            'no_hp' => ['required', 'string', 'max:30', 'unique:users,no_hp'],
            'organisasi' => ['required', 'string', 'max:100', 'unique:users,organisasi'],
            'alamat' => ['required', 'string'],
            'kartu_identitas' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $kartu = $request->file('kartu_identitas')->store('kartu_identitas', 'public');

        $user = User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'email' => $request->email,
            'nim' => $request->nim,
            'no_hp' => $request->no_hp,
            'organisasi' => $request->organisasi,
            'alamat' => $request->alamat,
            'kartu_identitas' => $kartu,
            'password' => Hash::make($request->password),
            'role' => 'peminjam',
            'status' => 'pending',
            'kategori_peminjam' => 'mahasiswa',
        ]);

        event(new Registered($user));

        // Tidak login-kan user, karena status pending. Arahkan ke login dengan pesan.
        return redirect()->route('login')->with('status', 'Pendaftaran berhasil! Admin sedang memproses pembuatan akun Anda.');
    }
}