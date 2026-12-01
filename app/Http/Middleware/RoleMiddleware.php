<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Memastikan pengguna sudah login.
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Mengambil data pengguna yang sedang login.
        $user = Auth::user();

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

        // Memastikan role pengguna sesuai dengan akses halaman.
        if (!in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
