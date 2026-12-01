
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengguna - Klinik Sehat</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { margin: 0; background: #F0FDFA; color: #334155; }
        .navbar { background: #0F766E; color: white; padding: 18px 6%; }
        .container { max-width: 750px; margin: 35px auto; padding: 0 20px; }
        .panel { background: white; padding: 25px; border-radius: 12px; }
        h1, h2 { color: #0F766E; }
        .info { padding: 13px 0; border-bottom: 1px solid #E2E8F0; }
        .info strong { display: inline-block; width: 150px; }
        .active { color: #0F766E; font-weight: bold; }
        .inactive { color: #B91C1C; font-weight: bold; }
        button, .btn { display: inline-block; margin-top: 20px; padding: 11px 15px; border: 0; border-radius: 7px; background: #0F766E; color: white; text-decoration: none; cursor: pointer; }
        .btn-secondary { background: #64748B; }
        .btn-danger { background: #B91C1C; }
        .alert { padding: 12px; background: #CCFBF1; color: #115E59; border-radius: 7px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <nav class="navbar"><strong>Klinik Sehat | Admin</strong></nav>

    <main class="container">
        <h1>Detail Pengguna</h1>

        <section class="panel">
            @if (session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif

            <h2>Informasi Akun</h2>

            <div class="info"><strong>Nama</strong>{{ $user->name }}</div>
            <div class="info"><strong>Email</strong>{{ $user->email }}</div>
            <div class="info"><strong>Role</strong>{{ ucfirst(str_replace('_', ' ', $user->role)) }}</div>
            <div class="info">
                <strong>Status Akun</strong>
                @if ($user->is_active)
                    <span class="active">Aktif</span>
                @else
                    <span class="inactive">Nonaktif</span>
                @endif
            </div>
            <div class="info">
                <strong>Dibuat</strong>
                {{ $user->created_at->format('d-m-Y H:i') }}
            </div>

            @if ($user->patient)
                <h2>Informasi Pasien</h2>
                <div class="info">
                    <strong>Tanggal Lahir</strong>
                    {{ $user->patient->birth_date ?? '-' }}
                </div>
                <div class="info">
                    <strong>Jenis Kelamin</strong>
                    {{ $user->patient->gender === 'L' ? 'Laki-laki' : ($user->patient->gender === 'P' ? 'Perempuan' : '-') }}
                </div>
            @endif

            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn">
                Edit Pengguna
            </a>

            @if ($user->id !== auth()->id())
                <form action="{{ route('admin.users.toggle-status', $user->id) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin mengubah status akun ini?')">
                    @csrf
                    @method('PATCH')

                    @if ($user->is_active)
                        <button type="submit" class="btn-danger">Nonaktifkan Akun</button>
                    @else
                        <button type="submit">Aktifkan Akun</button>
                    @endif
                </form>
            @endif

            <a href="{{ route('admin.users') }}" class="btn btn-secondary">
                Kembali ke Daftar
            </a>
        </section>
    </main>
</body>
</html>
