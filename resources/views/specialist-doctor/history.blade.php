
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemeriksaan Spesialis - Klinik Sehat</title>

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
            background: #0F766E;
            color: white;
            padding: 18px 6%;
        }

        .navbar h2 {
            margin: 0;
        }

        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        h1 {
            color: #0F766E;
        }

        .subtitle {
            color: #64748B;
            margin-bottom: 25px;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(15, 118, 110, 0.05);
            overflow-x: auto;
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

        .empty {
            text-align: center;
            padding: 35px;
            color: #64748B;
        }

        .btn {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 7px;
            background: #0F766E;
            color: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
        }

        .btn:hover {
            background: #0D5F59;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #0F766E;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <h2>Klinik Sehat</h2>
    </nav>

    <main class="container">

        <h1>Riwayat Pemeriksaan</h1>

        <p class="subtitle">
            Daftar pasien yang telah selesai Anda tangani.
        </p>

        <section class="panel">

            @if ($examinations->isEmpty())

                <div class="empty">
                    <h3>Belum Ada Riwayat Pemeriksaan</h3>
                    <p>Hasil pemeriksaan yang sudah disimpan akan muncul di sini.</p>
                </div>

            @else

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal</th>
                            <th>Nama Pasien</th>
                            <th>Diagnosis</th>
                            <th>Hasil Pemeriksaan</th>
                            <th>Detail</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($examinations as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $item->created_at->format('d-m-Y H:i') }}
                                </td>

                                <td>
                                    {{ $item->examination->screening->patient->name ?? '-' }}
                                </td>

                                <td>
                                    {{ \Illuminate\Support\Str::limit($item->diagnosis ?? '-', 50) }}
                                </td>

                                <td>
                                    {{ \Illuminate\Support\Str::limit($item->result ?? '-', 60) }}
                                </td>

                                <td>
                                    <a
                                        href="{{ route('specialist-doctor.examination.detail', $item->examination_id) }}"
                                        class="btn"
                                    >
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            @endif

        </section>

        <a href="{{ route('specialist-doctor.dashboard') }}" class="back">
            ← Kembali ke Dashboard
        </a>

    </main>

</body>
</html>
