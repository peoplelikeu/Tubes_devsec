
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemeriksaan - Klinik Sehat</title>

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

        .container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 20px;
        }

        h1 {
            color: #0F766E;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748B;
            margin-bottom: 25px;
        }

        .panel {
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(15, 118, 110, 0.05);
            overflow-x: auto;
        }

        .alert {
            margin-bottom: 20px;
            padding: 13px 16px;
            border-radius: 8px;
            background: #CCFBF1;
            color: #115E59;
        }

        table {
            width: 100%;
            min-width: 750px;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #E2E8F0;
            text-align: left;
            font-size: 13px;
            vertical-align: top;
        }

        th {
            background: #F0FDFA;
            color: #0F766E;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .status-done {
            background: #CCFBF1;
            color: #115E59;
        }

        .status-referral {
            background: #FEF3C7;
            color: #92400E;
        }

        .empty {
            padding: 35px;
            text-align: center;
            color: #64748B;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #0F766E;
            text-decoration: none;
            font-weight: bold;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 16px 20px;
            }

            .panel {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <h2>Klinik Sehat</h2>
        <span>Riwayat Dokter Umum</span>
    </nav>

    <main class="container">

        <h1>Riwayat Pemeriksaan</h1>

        <p class="subtitle">
            Daftar pemeriksaan pasien yang telah Anda tangani.
        </p>

        {{-- Notifikasi berhasil --}}
        @if (session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        <section class="panel">

            @if ($examinations->isEmpty())
                <div class="empty">
                    <h3>Belum Ada Riwayat Pemeriksaan</h3>
                    <p>
                        Riwayat pemeriksaan yang Anda lakukan
                        akan ditampilkan di halaman ini.
                    </p>
                </div>
            @else

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal</th>
                            <th>Nama Pasien</th>
                            <th>Keluhan Utama</th>
                            <th>Diagnosis</th>
                            <th>Hasil</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($examinations as $examination)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $examination->created_at->format('d-m-Y H:i') }}
                                </td>

                                <td>
                                    {{ $examination->screening->patient->name ?? '-' }}
                                </td>

                                <td>
                                    {{ \Illuminate\Support\Str::limit(
                                        $examination->screening->main_complaint ?? '-',
                                        45
                                    ) }}
                                </td>

                                <td>
                                    {{ \Illuminate\Support\Str::limit(
                                        $examination->diagnosis ?? '-',
                                        50
                                    ) }}
                                </td>

                                <td>
                                    @if ($examination->result === 'Dirujuk')
                                        <span class="status status-referral">
                                            Dirujuk
                                        </span>
                                    @else
                                        <span class="status status-done">
                                            Selesai
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            @endif

        </section>

        <a href="{{ route('general-doctor.dashboard') }}" class="back">
            ← Kembali ke Dashboard
        </a>

    </main>

</body>
</html>
