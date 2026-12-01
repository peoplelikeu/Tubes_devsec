
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dokter Spesialis - Klinik Sehat</title>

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
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            padding: 23px;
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
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(15, 118, 110, 0.05);
        }

        .panel h2 {
            margin-top: 0;
            color: #0F766E;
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

        @media (max-width: 650px) {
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
            <h1>Dashboard Dokter Spesialis</h1>

            <p>
                Selamat datang,
                <strong>{{ auth()->user()->name }}</strong>.
                Berikut ringkasan rujukan dan pemeriksaan Anda.
            </p>
        </section>

        <section class="stats">

            <div class="stat-card">
                <p>Rujukan Menunggu Pemeriksaan</p>
                <h2>{{ $pendingReferrals ?? 0 }}</h2>
            </div>

            <div class="stat-card">
                <p>Rujukan Selesai Ditangani</p>
                <h2>{{ $completedReferrals ?? 0 }}</h2>
            </div>

        </section>

        <section class="panel">
            <h2>Menu Dokter Spesialis</h2>

            <p>
                Pilih menu untuk mengelola rujukan dan melihat
                riwayat pemeriksaan pasien.
            </p>

            <div class="menu">

                <a href="{{ route('specialist-doctor.dashboard') }}">
                    Daftar Rujukan
                    <p>Melihat pasien yang dirujuk oleh dokter umum.</p>
                </a>

                <a href="{{ route('specialist-doctor.history') }}">
                    Riwayat Pemeriksaan
                    <p>Melihat hasil pemeriksaan yang telah dilakukan.</p>
                </a>

            </div>
        </section>

    </main>

</body>
</html>
