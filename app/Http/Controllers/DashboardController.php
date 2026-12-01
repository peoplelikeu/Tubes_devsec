<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Mengarahkan pengguna ke dashboard berdasarkan role.
    public function index(Request $request)
    {
        // Memastikan pengguna sudah login.
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Memastikan akun pengguna masih aktif.
        if (!$user->isActive()) {
            Auth::logout();

            // Menghapus session pengguna yang dinonaktifkan.
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Akun Anda sedang dinonaktifkan.',
                ]);
        }

        // Mengarahkan pengguna ke dashboard sesuai role.
        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');

            case 'nurse':
                return redirect()->route('nurse.dashboard');

            case 'general_doctor':
                return redirect()->route('general-doctor.dashboard');

            case 'specialist_doctor':
                return redirect()->route('specialist-doctor.dashboard');

            case 'patient':
                return redirect()->route('patient.dashboard');

            default:
                abort(403, 'Role tidak dikenali.');
        }
    }
}
