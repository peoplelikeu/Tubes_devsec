<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Queue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    // Dashboard admin.
    public function dashboard()
    {
        // Menghitung jumlah pengguna berdasarkan role.
        $totalUsers = User::count();
        $totalPatients = User::where('role', 'patient')->count();
        $totalNurses = User::where('role', 'nurse')->count();
        $totalGeneralDoctors = User::where('role', 'general_doctor')->count();
        $totalSpecialistDoctors = User::where('role', 'specialist_doctor')->count();

        // Menghitung seluruh antrean.
        $totalQueues = Queue::count();

        // Mengambil lima pengguna terbaru.
        $recentUsers = User::latest()->take(5)->get();

        return view('dashboard.admin', compact(
            'totalUsers',
            'totalPatients',
            'totalNurses',
            'totalGeneralDoctors',
            'totalSpecialistDoctors',
            'totalQueues',
            'recentUsers'
        ));
    }

    // Menampilkan daftar pengguna dengan fitur pencarian.
    public function users(Request $request)
    {
        // Memvalidasi kata kunci pencarian.
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $search = $validated['search'] ?? null;

        $users = User::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('role', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }

    // Menampilkan detail pengguna.
    public function showUser(User $user)
    {
        $user->load('patient');

        return view('admin.users.show', compact('user'));
    }

    // Menampilkan formulir tambah akun.
    public function createUser()
    {
        return view('admin.users.create');
    }

    // Menyimpan akun baru.
    public function storeUser(Request $request)
    {
        // Memvalidasi data akun.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => [
                'required',
                Rule::in([
                    'admin',
                    'nurse',
                    'general_doctor',
                    'specialist_doctor',
                    'patient',
                ]),
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'birth_date' => [
                'required_if:role,patient',
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'gender' => [
                'required_if:role,patient',
                'nullable',
                Rule::in(['L', 'P']),
            ],
        ]);

        // Membuat akun dan profil pasien dalam satu transaksi.
        $user = DB::transaction(function () use ($validated) {

            // Membuat akun pengguna.
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => $validated['role'],
                'is_active' => true,
            ]);

            // Membuat data pasien jika role yang dipilih adalah pasien.
            if ($validated['role'] === 'patient') {
                $user->patient()->create([
                    'name' => $validated['name'],
                    'birth_date' => $validated['birth_date'],
                    'gender' => $validated['gender'],
                ]);
            }

            return $user;
        });

        return redirect()
            ->route('admin.users.show', $user->id)
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    // Menampilkan formulir edit akun.
    public function editUser(User $user)
    {
        $user->load('patient');

        return view('admin.users.edit', compact('user'));
    }

    // Memproses perubahan data akun.
    public function updateUser(Request $request, User $user)
    {
        // Memvalidasi data akun.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => [
                'required',
                Rule::in([
                    'admin',
                    'nurse',
                    'general_doctor',
                    'specialist_doctor',
                    'patient',
                ]),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'birth_date' => [
                'required_if:role,patient',
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'gender' => [
                'required_if:role,patient',
                'nullable',
                Rule::in(['L', 'P']),
            ],
        ]);

        // Admin tidak boleh mengubah role akunnya sendiri.
        if (
            $user->id === auth()->id() &&
            $validated['role'] !== $user->role
        ) {
            throw ValidationException::withMessages([
                'role' => 'Anda tidak dapat mengubah role akun sendiri.',
            ]);
        }

        DB::transaction(function () use ($validated, $user) {

            // Mengunci seluruh akun admin untuk menjaga
            // agar tidak terjadi perubahan admin secara bersamaan.
            $admins = User::where('role', 'admin')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            // Mengunci akun yang sedang diperbarui.
            $lockedUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Menghitung jumlah admin yang masih aktif.
            $activeAdmins = $admins->where('is_active', true)->count();

            // Mencegah perubahan role satu-satunya admin aktif.
            if (
                $lockedUser->role === 'admin' &&
                $lockedUser->is_active &&
                $validated['role'] !== 'admin' &&
                $activeAdmins <= 1
            ) {
                throw ValidationException::withMessages([
                    'role' => 'Tidak dapat mengubah role karena ini adalah satu-satunya admin aktif.',
                ]);
            }

            // Menyiapkan data pengguna yang akan diperbarui.
            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
            ];

            // Password hanya diperbarui jika kolom password diisi.
            if (!empty($validated['password'])) {
                $userData['password'] = $validated['password'];
            }

            $lockedUser->update($userData);

            // Membuat atau memperbarui profil pasien.
            // Riwayat pasien sebelumnya tetap dipertahankan.
            if ($validated['role'] === 'patient') {
                $lockedUser->patient()->updateOrCreate(
                    ['user_id' => $lockedUser->id],
                    [
                        'name' => $validated['name'],
                        'birth_date' => $validated['birth_date'],
                        'gender' => $validated['gender'],
                    ]
                );
            }
        });

        return redirect()
            ->route('admin.users.show', $user->id)
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // Mengaktifkan atau menonaktifkan akun pengguna.
    public function toggleUserStatus(User $user)
    {
        // Admin tidak boleh mengubah status akunnya sendiri.
        if ($user->id === auth()->id()) {
            return back()->with(
                'error',
                'Anda tidak dapat mengubah status akun sendiri.'
            );
        }

        DB::transaction(function () use ($user) {

            // Mengunci seluruh akun admin.
            $admins = User::where('role', 'admin')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            // Mengunci akun yang statusnya akan diubah.
            $lockedUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Menghitung jumlah admin aktif.
            $activeAdmins = $admins->where('is_active', true)->count();

            // Mencegah penonaktifan satu-satunya admin aktif.
            if (
                $lockedUser->role === 'admin' &&
                $lockedUser->is_active &&
                $activeAdmins <= 1
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Tidak dapat menonaktifkan satu-satunya admin aktif.',
                ]);
            }

            // Mengubah status akun.
            $lockedUser->update([
                'is_active' => !$lockedUser->is_active,
            ]);
        });

        return back()->with(
            'success',
            'Status akun berhasil diperbarui.'
        );
    }
}
