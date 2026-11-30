<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PerpusAuthController extends Controller
{
    // Form Registrasi (Tugas Pertemuan 14)
    public function register()
    {
        return view('tugas_pertemuan14.register');
    }

    public function simpanRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:pustakawan,anggota'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect('/perpus/login')->with('sukses', 'Registrasi akun perpustakaan berhasil! Silakan login.');
    }

    // Form Login
    public function login()
    {
        return view('tugas_pertemuan14.login');
    }

    public function cekLogin(Request $request)
    {
        $kredensial = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($kredensial)) {
            $request->session()->regenerate();
            return redirect('/perpus/dashboard');
        }

        return back()->withErrors([
            'email' => 'Kombinasi Email dan Password tidak sesuai!',
        ])->onlyInput('email');
    }

    // Dashboard
    public function dashboard()
    {
        return view('tugas_pertemuan14.dashboard');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/perpus/login')->with('sukses', 'Anda telah berhasil logout dari Portal Perpustakaan.');
    }
}
