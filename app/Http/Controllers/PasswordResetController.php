<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    // Menampilkan halaman lupa password
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    // Mengirim link reset ke email
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status == Password::RESET_LINK_SENT) {
            return back()->with(
                'success',
                'Link reset password berhasil dikirim ke email kamu.'
            );
        }

        return back()->withErrors([
            'email' => __($status),
        ]);
    }

    // Menampilkan halaman password baru
    public function showResetForm(Request $request, $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    // Menyimpan password baru
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),
            function ($user, $password) {

                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

            }
        );

        if ($status == Password::PASSWORD_RESET) {
            return redirect()->route('login')->with(
                'success',
                'Password berhasil diubah. Silakan login kembali.'
            );
        }

        return back()->withErrors([
            'email' => [__($status)],
        ]);
    }
}
