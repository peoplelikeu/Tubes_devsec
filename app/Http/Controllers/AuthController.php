<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // Menampilkan halaman login.
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses login pengguna.
    public function login(Request $request)
    {
        // Memvalidasi email dan password.
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Membuat identitas pembatasan berdasarkan email dan IP.
        $throttleKey = Str::lower($credentials['email'])
            . '|' . $request->ip();

        // Membatasi percobaan login yang gagal.
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Terlalu banyak percobaan login. Silakan coba kembali dalam beberapa saat.',
            ]);
        }

        // Hanya akun aktif yang boleh login.
        $credentials['is_active'] = true;

        if (Auth::attempt($credentials)) {
            // Menghapus hitungan percobaan setelah login berhasil.
            RateLimiter::clear($throttleKey);

            // Memperbarui session setelah login berhasil.
            $request->session()->regenerate();

            // Mengarahkan pengguna ke dashboard sesuai role.
            return redirect()->intended(route('dashboard'));
        }

        // Mencatat percobaan login yang gagal.
        RateLimiter::hit($throttleKey, 60);

        return back()
            ->withErrors([
                'email' => 'Email atau password salah, atau akun sedang dinonaktifkan.',
            ])
            ->onlyInput('email');
    }

    // Memproses logout pengguna.
    public function logout(Request $request)
    {
        Auth::logout();

        // Menghapus session lama dan membuat token baru.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
