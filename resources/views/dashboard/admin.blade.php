
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Klinik Sehat</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #F0FDFA;
            color: #334155;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 6%;
            background: #0F766E;
            color: white;
        }

        .navbar h2 {
            margin: 0;
            font-size: 20px;
        }

        .logout button {
            padding: 9px 15px;
            border: none;
            border-radius: 7px;
            background: white;
            color: #0F766E;
            font-weight: bold;
            cursor: pointer;
        }

        .container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h1 {
            color: #0F766E;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #64748B;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            padding: 22px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(15, 118, 110, 0.05);
            border-left: 5px solid #14B8A6;
        }

        .stat-card p {
            margin: 0 0 10px;
            color: #64748B;
        }

        .stat-card h2 {
            margin: 0;
            color: #0F766E;
            font-size: 30px;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(15, 118, 110, 0.05);
        }

        .panel h2 {
            color: #0F766E;
            margin-top: 0;
        }

        .menu {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 20px;
        }

        .menu a {
            display: block;
            padding: 20px;
            border: 1px solid #CCFBF1;
            border-radius: 10px;
            color: #0F766E;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }

        .menu a:hover {
            background: #F0FDFA;
            border-color: #14B8A6;
        }

        .menu p {
            margin-bottom: 0;
            color: #64748B;
            font-size: 13px;
            font-weight: normal;
        }

        @media (max-width: 750px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 550px) {
            .stats, .menu {
                grid-template-columns: 1fr;
            }

            .navbar {
                padding: 16px 20px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <h2>Klinik Sehat</h2>

        <form action="{{ route('logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </nav>

    <main class="container">

        <section class="welcome">
            <h1>Dashboard Administrator</h1>

            <p>
                Selamat datang,
                <strong>{{ auth()->user()->name }}</strong>.
                Kelola akun dan pantau aktivitas klinik melalui dashboard ini.
            </p>
        </section>

        <section class="stats">

            <div class="stat-card">
                <p>Total Pengguna</p>
                <h2>{{ $totalUsers ?? 0 }}</h2>
            </div>

            <div class="stat-card">
                <p>Total Pasien</p>
                <h2>{{ $totalPatients ?? 0 }}</h2>
            </div>

            <div class="stat-card">
                <p>Total Perawat</p>
                <h2>{{ $totalNurses ?? 0 }}</h2>
            </div>

            <div class="stat-card">
                <p>Total Dokter Umum</p>
                <h2>{{ $totalGeneralDoctors ?? 0 }}</h2>
            </div>

            <div class="stat-card">
                <p>Total Dokter Spesialis</p>
                <h2>{{ $totalSpecialistDoctors ?? 0 }}</h2>
            </div>

            <div class="stat-card">
                <p>Total Antrean</p>
                <h2>{{ $totalQueues ?? 0 }}</h2>
            </div>

        </section>

        <section class="panel">
            <h2>Manajemen Sistem</h2>

            <p>
                Pilih menu untuk mengelola akun pengguna klinik.
            </p>

            <div class="menu">

                <a href="{{ route('admin.users') }}">
                    Kelola Pengguna
                    <p>Melihat, mencari, menambah, dan mengubah akun pengguna.</p>
                </a>

                <a href="{{ route('admin.users.create') }}">
                    Tambah Pengguna
                    <p>Membuat akun baru untuk pasien, perawat, dan dokter.</p>
                </a>

            </div>
        </section>

    </main>

</body>
</html>
