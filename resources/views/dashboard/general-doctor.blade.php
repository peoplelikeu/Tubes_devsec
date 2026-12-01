
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dokter Umum - Klinik Sehat</title>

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

        .logout {
            padding: 9px 16px;
            border: none;
            border-radius: 7px;
            background: white;
            color: #0F766E;
            font-weight: bold;
            cursor: pointer;
        }

        .container {
            max-width: 1100px;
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
            margin-bottom: 30px;
        }

        .stat-card {
            padding: 22px;
            background: white;
            border: 1px solid #CCFBF1;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(15, 118, 110, 0.05);
        }

        .stat-card p {
            margin: 0 0 12px;
            color: #64748B;
            font-size: 14px;
        }

        .stat-card h2 {
            margin: 0;
            color: #0F766E;
            font-size: 30px;
        }

        .panel {
            padding: 25px;
            margin-bottom: 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(15, 118, 110, 0.05);
        }

        .panel h2 {
            margin-top: 0;
            color: #0F766E;
        }

        .panel p {
            color: #64748B;
            line-height: 1.6;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin-top: 20px;
        }

        .menu-card {
            padding: 20px;
            border: 1px solid #CCFBF1;
            border-radius: 10px;
            background: #F0FDFA;
        }

        .menu-card h3 {
            margin-top: 0;
            color: #0F766E;
        }

        .btn {
            display: inline-block;
            margin-top: 10px;
            padding: 11px 18px;
            border-radius: 8px;
            background: #0F766E;
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
        }

        .btn:hover {
            background: #0D5F59;
        }

        .alert {
            margin-bottom: 20px;
            padding: 13px 16px;
            border-radius: 8px;
            background: #CCFBF1;
            color: #115E59;
        }

        .alert-error {
            background: #FEE2E2;
            color: #991B1B;
        }

        @media (max-width: 650px) {
            .stats, .menu-grid {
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

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout">Logout</button>
        </form>
    </nav>

    <main class="container">

        <section class="welcome">
            <h1>Dashboard Dokter Umum</h1>

            <p>
                Selamat datang, {{ auth()->user()->name }}.
                Kelola pemeriksaan pasien dan riwayat pelayanan di sini.
            </p>
        </section>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        {{-- Statistik pemeriksaan --}}
        <section class="stats">

            <div class="stat-card">
                <p>Total Antrean Hari Ini</p>
                <h2>{{ $totalQueues ?? 0 }}</h2>
            </div>

            <div class="stat-card">
                <p>Pasien Menunggu</p>
                <h2>{{ $waitingQueues ?? 0 }}</h2>
            </div>

            <div class="stat-card">
                <p>Sedang Diperiksa</p>
                <h2>{{ $inProgressQueues ?? 0 }}</h2>
            </div>

        </section>

        {{-- Menu dokter --}}
        <section class="panel">
            <h2>Menu Pemeriksaan</h2>

            <p>
                Pilih menu berikut untuk mengakses data pasien
                dan melakukan pemeriksaan.
            </p>

            <div class="menu-grid">

                <div class="menu-card">
                    <h3>Daftar Pasien</h3>

                    <p>
                        Lihat pasien yang membutuhkan pemeriksaan
                        dokter umum.
                    </p>

                    <a href="{{ route('general-doctor.dashboard') }}"
                       class="btn">
                        Lihat Daftar Pasien
                    </a>
                </div>

                <div class="menu-card">
                    <h3>Riwayat Pemeriksaan</h3>

                    <p>
                        Lihat riwayat pemeriksaan yang telah
                        dilakukan oleh dokter.
                    </p>

                    <a href="{{ route('general-doctor.history') }}"
                       class="btn">
                        Lihat Riwayat
                    </a>
                </div>

            </div>
        </section>

    </main>

</body>
</html>
