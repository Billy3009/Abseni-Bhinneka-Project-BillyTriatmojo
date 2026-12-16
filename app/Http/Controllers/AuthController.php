<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only('username', 'password');

        if (!Auth::attempt($credentials)) {
            return back()->with(
                'error',
                'Username atau Password salah.'
            );
        }

        // Regenerasi session setelah login
        $request->session()->regenerate();

        $user = Auth::user();

        // Cek status akun
        if ($user->status === 'pending') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with(
                'error',
                'Akun Anda masih menunggu persetujuan Admin.'
            );
        }

        if ($user->status === 'ditolak') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with(
                'error',
                'Akun Anda ditolak oleh Admin.'
            );
        }

        // Login berhasil
        return redirect()->route('dashboard');
    }

    // Proses register
    public function register(Request $request)
    {
        $request->validate([
            'nik_nip_nis' => 'required|max:30',
            'name' => 'required|max:255',
            'username' => 'required|max:50|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|confirmed|min:6',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'role' => 'siswa',
            'nik_nip_nis' => $request->nik_nip_nis,
            'status' => 'pending',
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with(
            'success',
            'Registrasi berhasil! Silakan tunggu persetujuan Admin.'
        );
    }
}
