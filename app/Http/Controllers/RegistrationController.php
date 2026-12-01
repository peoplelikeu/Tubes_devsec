<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    // Menampilkan halaman registrasi.
    public function showRegister()
    {
        return view('auth.register');
    }

    // Memproses registrasi pasien.
    public function register(Request $request)
    {
        // Memvalidasi data yang dikirim dari formulir.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'birth_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'gender' => ['required', 'in:L,P'],
        ]);

        // Membuat akun dan profil pasien dalam satu transaksi.
        $user = DB::transaction(function () use ($validated) {

            // Membuat akun dengan role pasien.
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'patient',
                'is_active' => true,
            ]);

            // Membuat profil pasien yang terhubung dengan akun.
            $user->patient()->create([
                'name' => $validated['name'],
                'birth_date' => $validated['birth_date'],
                'gender' => $validated['gender'],
            ]);

            return $user;
        });

        // Login otomatis setelah registrasi berhasil.
        Auth::login($user);

        // Memperbarui session setelah login.
        $request->session()->regenerate();

        // Mengarahkan pasien ke dashboard.
        return redirect()
            ->route('dashboard')
            ->with('success', 'Registrasi berhasil. Selamat datang!');
    }
}
