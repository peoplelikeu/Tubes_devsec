
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengguna - Klinik Sehat</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { margin: 0; background: #F0FDFA; color: #334155; }
        .navbar { background: #0F766E; color: white; padding: 18px 6%; }
        .container { max-width: 750px; margin: 35px auto; padding: 0 20px; }
        .panel { background: white; padding: 25px; border-radius: 12px; }
        h1 { color: #0F766E; }
        label { display: block; margin: 15px 0 7px; font-weight: bold; }
        input, select { width: 100%; padding: 11px; border: 1px solid #CBD5E1; border-radius: 7px; }
        button, .btn { display: inline-block; margin-top: 20px; padding: 12px 17px; border: 0; border-radius: 7px; background: #0F766E; color: white; text-decoration: none; cursor: pointer; }
        .btn-secondary { background: #64748B; }
        .errors { background: #FEE2E2; color: #991B1B; padding: 12px 25px; border-radius: 7px; }
        .note { color: #64748B; font-size: 13px; }
    </style>
</head>
<body>
    <nav class="navbar"><strong>Klinik Sehat | Admin</strong></nav>

    <main class="container">
        <h1>Edit Pengguna</h1>

        <section class="panel">
            @if ($errors->any())
                <div class="errors">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <label for="name">Nama Lengkap</label>
                <input id="name" type="text" name="name"
                    value="{{ old('name', $user->name) }}" required>

                <label for="email">Email</label>
                <input id="email" type="email" name="email"
                    value="{{ old('email', $user->email) }}" required>

                <label for="role">Role Pengguna</label>
                <select id="role" name="role" required>
                    <option value="patient" @selected(old('role', $user->role) === 'patient')>Pasien</option>
                    <option value="nurse" @selected(old('role', $user->role) === 'nurse')>Perawat</option>
                    <option value="general_doctor" @selected(old('role', $user->role) === 'general_doctor')>Dokter Umum</option>
                    <option value="specialist_doctor" @selected(old('role', $user->role) === 'specialist_doctor')>Dokter Spesialis</option>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                </select>

                <label for="password">Password Baru</label>
                <input id="password" type="password" name="password" minlength="8">
                <p class="note">Kosongkan jika tidak ingin mengubah password.</p>

                @if ($user->patient)
                    <label for="birth_date">Tanggal Lahir</label>
                    <input id="birth_date" type="date" name="birth_date"
                        value="{{ old('birth_date', $user->patient->birth_date) }}">

                    <label for="gender">Jenis Kelamin</label>
                    <select id="gender" name="gender">
                        <option value="L" @selected(old('gender', $user->patient->gender) === 'L')>Laki-laki</option>
                        <option value="P" @selected(old('gender', $user->patient->gender) === 'P')>Perempuan</option>
                    </select>
                @endif

                <button type="submit">Simpan Perubahan</button>
                <a href="{{ route('admin.users') }}" class="btn btn-secondary">Batal</a>
            </form>
        </section>
    </main>
</body>
</html>
