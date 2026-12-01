
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna - Klinik Sehat</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { margin: 0; background: #F0FDFA; color: #334155; }
        .navbar { background: #0F766E; color: white; padding: 18px 6%; display: flex; justify-content: space-between; }
        .container { max-width: 1150px; margin: 35px auto; padding: 0 20px; }
        h1, h2 { color: #0F766E; }
        .panel { background: white; padding: 24px; border-radius: 12px; box-shadow: 0 3px 12px #0f766e10; }
        .toolbar { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 20px; }
        input { padding: 11px; border: 1px solid #CBD5E1; border-radius: 7px; }
        button, .btn { padding: 10px 14px; border: 0; border-radius: 7px; background: #0F766E; color: white; text-decoration: none; cursor: pointer; font-weight: bold; }
        .btn-secondary { background: #64748B; }
        table { width: 100%; border-collapse: collapse; min-width: 800px; }
        th, td { padding: 13px 10px; text-align: left; border-bottom: 1px solid #E2E8F0; font-size: 13px; }
        th { background: #F0FDFA; color: #0F766E; }
        .table-wrap { overflow-x: auto; }
        .active { color: #0F766E; font-weight: bold; }
        .inactive { color: #B91C1C; font-weight: bold; }
        .actions { display: flex; gap: 6px; flex-wrap: wrap; }
        .alert { padding: 12px; background: #CCFBF1; color: #115E59; border-radius: 7px; margin-bottom: 15px; }
        .back { display: inline-block; margin-top: 20px; color: #0F766E; text-decoration: none; font-weight: bold; }
        .pagination { margin-top: 18px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <strong>Klinik Sehat | Admin</strong>
        <span>Manajemen Pengguna</span>
    </nav>

    <main class="container">
        <h1>Manajemen Pengguna</h1>
        <p>Kelola akun pasien, perawat, dan dokter.</p>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <section class="panel">
            <div class="toolbar">
                <form action="{{ route('admin.users') }}" method="GET">
                    <input type="text" name="search" value="{{ $search ?? '' }}"
                        placeholder="Cari nama atau email...">
                    <button type="submit">Cari</button>
                    <a href="{{ route('admin.users') }}" class="btn btn-secondary">Reset</a>
                </form>

                <a href="{{ route('admin.users.create') }}" class="btn">
                    + Tambah Pengguna
                </a>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $users->firstItem() + $loop->index }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $user->role)) }}</td>
                                <td>
                                    @if ($user->is_active)
                                        <span class="active">Aktif</span>
                                    @else
                                        <span class="inactive">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a class="btn" href="{{ route('admin.users.show', $user->id) }}">Detail</a>
                                        <a class="btn btn-secondary" href="{{ route('admin.users.edit', $user->id) }}">Edit</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center;padding:30px">
                                    Belum ada pengguna ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $users->withQueryString()->links() }}
            </div>
        </section>

        <a href="{{ route('admin.dashboard') }}" class="back">← Kembali ke Dashboard</a>
    </main>
</body>
</html>
