
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pemeriksaan Spesialis - Klinik Sehat</title>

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
            font-size: 20px;
        }

        .container {
            max-width: 900px;
            margin: 35px auto;
            padding: 0 20px;
        }

        h1, h2 {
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
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(15, 118, 110, 0.05);
        }

        .info-group {
            margin-bottom: 16px;
        }

        .info-group:last-child {
            margin-bottom: 0;
        }

        .info-group label {
            display: block;
            font-weight: bold;
            color: #0F766E;
            margin-bottom: 6px;
        }

        .info-group p {
            margin: 0;
            line-height: 1.6;
            white-space: pre-line;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #CCFBF1;
            color: #115E59;
            font-size: 12px;
            font-weight: bold;
        }

        .empty {
            padding: 20px;
            background: #F0FDFA;
            border-radius: 8px;
            color: #64748B;
            text-align: center;
        }

        .back {
            display: inline-block;
            margin: 5px 0 30px;
            color: #0F766E;
            text-decoration: none;
            font-weight: bold;
        }

        @media (max-width: 600px) {
            .panel {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <h2>Klinik Sehat</h2>
    </nav>

    <main class="container">

        <h1>Detail Pemeriksaan</h1>

        <p class="subtitle">
            Informasi lengkap hasil pemeriksaan pasien oleh dokter spesialis.
        </p>

        {{-- Informasi pasien --}}
        <section class="panel">
            <h2>Informasi Pasien</h2>

            <div class="info-group">
                <label>Nama Pasien</label>
                <p>{{ $examination->screening->patient->name ?? '-' }}</p>
            </div>

            <div class="info-group">
                <label>Tanggal Pemeriksaan</label>
                <p>{{ $examination->created_at->format('d-m-Y H:i') }}</p>
            </div>

            <div class="info-group">
                <label>Keluhan Utama</label>
                <p>{{ $examination->screening->main_complaint ?? '-' }}</p>
            </div>
        </section>

        {{-- Hasil pemeriksaan dokter umum --}}
        <section class="panel">
            <h2>Pemeriksaan Dokter Umum</h2>

            <div class="info-group">
                <label>Dokter Umum</label>
                <p>{{ $examination->doctor->name ?? '-' }}</p>
            </div>

            <div class="info-group">
                <label>Catatan Pemeriksaan</label>
                <p>{{ $examination->examination_notes ?? '-' }}</p>
            </div>

            <div class="info-group">
                <label>Diagnosis</label>
                <p>{{ $examination->diagnosis ?? '-' }}</p>
            </div>

            <div class="info-group">
                <label>Tindakan atau Pengobatan</label>
                <p>{{ $examination->treatment ?? '-' }}</p>
            </div>

            <div class="info-group">
                <label>Keputusan Pemeriksaan</label>
                <p>
                    <span class="status">{{ $examination->result }}</span>
                </p>
            </div>

            <div class="info-group">
                <label>Dokter Spesialis Tujuan</label>
                <p>{{ $examination->specialist->name ?? '-' }}</p>
            </div>

            <div class="info-group">
                <label>Catatan Rujukan</label>
                <p>{{ $examination->referral_notes ?? '-' }}</p>
            </div>
        </section>

        {{-- Hasil pemeriksaan dokter spesialis --}}
        <section class="panel">
            <h2>Hasil Pemeriksaan Dokter Spesialis</h2>

            @if ($examination->specialistExamination)

                <div class="info-group">
                    <label>Dokter Spesialis</label>
                    <p>
                        {{ $examination->specialistExamination->specialist->name ?? '-' }}
                    </p>
                </div>

                <div class="info-group">
                    <label>Tanggal Pemeriksaan</label>
                    <p>
                        {{ $examination->specialistExamination->created_at->format('d-m-Y H:i') }}
                    </p>
                </div>

                <div class="info-group">
                    <label>Catatan Pemeriksaan</label>
                    <p>
                        {{ $examination->specialistExamination->examination_notes ?? '-' }}
                    </p>
                </div>

                <div class="info-group">
                    <label>Diagnosis</label>
                    <p>
                        {{ $examination->specialistExamination->diagnosis ?? '-' }}
                    </p>
                </div>

                <div class="info-group">
                    <label>Tindakan atau Pengobatan</label>
                    <p>
                        {{ $examination->specialistExamination->treatment ?? '-' }}
                    </p>
                </div>

                <div class="info-group">
                    <label>Hasil Pemeriksaan</label>
                    <p>
                        {{ $examination->specialistExamination->result ?? '-' }}
                    </p>
                </div>

            @else

                <div class="empty">
                    <p>Belum ada hasil pemeriksaan dari dokter spesialis.</p>
                </div>

            @endif
        </section>

        <a href="{{ route('specialist-doctor.dashboard') }}" class="back">
            ← Kembali ke Dashboard
        </a>

    </main>

</body>
</html>
