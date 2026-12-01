
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nomor Antrean - Klinik Sehat</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 30px 15px;
            background: #F0FDFA;
            color: #334155;
        }

        .container {
            max-width: 650px;
            margin: 40px auto;
        }

        .card {
            padding: 35px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(15, 118, 110, 0.08);
            text-align: center;
        }

        .success-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #CCFBF1;
            color: #0F766E;
            font-size: 32px;
            font-weight: bold;
        }

        h1 {
            color: #0F766E;
            font-size: 25px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748B;
            margin-bottom: 25px;
        }

        .queue-box {
            padding: 25px;
            margin: 20px 0;
            border-radius: 12px;
            background: #F0FDFA;
            border: 1px solid #CCFBF1;
        }

        .queue-number {
            margin: 12px 0;
            color: #0F766E;
            font-size: 52px;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            background: #CCFBF1;
            color: #0F766E;
            font-size: 13px;
            font-weight: bold;
        }

        .summary {
            margin-top: 25px;
            padding: 20px;
            border-radius: 10px;
            background: #F8FAFC;
            text-align: left;
        }

        .summary h2 {
            color: #0F766E;
            font-size: 17px;
            margin-top: 0;
        }

        .summary p {
            line-height: 1.7;
            color: #475569;
        }

        .warning {
            margin-top: 20px;
            padding: 15px;
            border-radius: 9px;
            background: #FEF3C7;
            color: #92400E;
            font-size: 13px;
            line-height: 1.6;
            text-align: left;
        }

        .emergency {
            margin-top: 20px;
            padding: 15px;
            border-radius: 9px;
            background: #FEE2E2;
            color: #991B1B;
            font-size: 13px;
            line-height: 1.6;
            text-align: left;
        }

        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 22px;
            border-radius: 8px;
            background: #0F766E;
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn:hover {
            background: #0D5F59;
        }

        .note {
            margin-top: 22px;
            color: #94A3B8;
            font-size: 12px;
            line-height: 1.6;
        }

        @media (max-width: 500px) {
            .card {
                padding: 25px 18px;
            }

            .queue-number {
                font-size: 42px;
            }
        }
    </style>
</head>

<body>

    <main class="container">
        <div class="card">

            <div class="success-icon">✓</div>

            <h1>Skrining Berhasil!</h1>

            <p class="subtitle">
                Data skrining Anda berhasil disimpan.
                Berikut informasi nomor antrean Anda.
            </p>

            {{-- Nomor dan status antrean --}}
            <div class="queue-box">
                <p>Nomor Antrean Anda</p>

                <div class="queue-number">
                    {{ $queue->number }}
                </div>

                <span class="status">
                    {{ $queue->status }}
                </span>
            </div>

            {{-- Ringkasan skrining --}}
            <div class="summary">
                <h2>Ringkasan Skrining</h2>

                <p>
                    <strong>Nama Pasien:</strong>
                    {{ $queue->screening->patient->name ?? '-' }}
                </p>

                <p>
                    {{ $queue->screening->summary ?? 'Belum tersedia.' }}
                </p>

                <p>
                    <strong>Prioritas:</strong>
                    {{ $queue->screening->priority ?? '-' }}
                </p>

                <p>
                    <strong>Tanggal:</strong>
                    {{ $queue->created_at->format('d-m-Y H:i') }}
                </p>
            </div>

            {{-- Pemberitahuan untuk gejala darurat --}}
            @if ($queue->screening->priority === 'Darurat')
                <div class="emergency">
                    <strong>Perhatian:</strong>
                    Gejala yang Anda pilih memerlukan penilaian
                    medis segera. Jangan menunggu antrean biasa.
                    Segera hubungi petugas medis klinik atau layanan
                    darurat setempat.
                </div>
            @endif

            <div class="warning">
                <strong>Informasi:</strong>
                Skrining ini bukan diagnosis medis.
                Dokter akan melakukan pemeriksaan lebih lanjut
                untuk menentukan kondisi dan penanganan yang sesuai.
            </div>

            <a href="{{ route('patient.dashboard') }}" class="btn">
                Kembali ke Dashboard
            </a>

            <p class="note">
                Klinik Sehat - Sistem Skrining dan Antrean Pasien
            </p>

        </div>
    </main>

</body>
</html>
