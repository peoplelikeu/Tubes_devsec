
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pemeriksaan - Klinik Sehat</title>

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
            padding: 18px 7%;
            background: #0F766E;
            color: white;
        }

        .navbar h2 {
            margin: 0;
            font-size: 21px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            max-width: 900px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .page-title {
            margin-bottom: 25px;
        }

        .page-title h1 {
            margin-bottom: 8px;
            color: #0F766E;
        }

        .page-title p {
            color: #64748B;
        }

        .card {
            margin-bottom: 22px;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(15, 118, 110, 0.07);
        }

        .card h2 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #0F766E;
            font-size: 20px;
            border-bottom: 1px solid #CCFBF1;
            padding-bottom: 12px;
        }

        .info-row {
            display: grid;
            grid-template-columns: 180px 1fr;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #F1F5F9;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #64748B;
            font-size: 14px;
        }

        .info-value {
            color: #334155;
            font-size: 14px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #DCFCE7;
            color: #166534;
            font-size: 12px;
        }

        .referral {
            background: #F3E8FF;
            color: #7E22CE;
        }

        .empty {
            color: #64748B;
            font-style: italic;
        }

        .back-button {
            display: inline-block;
            margin-bottom: 25px;
            padding: 11px 17px;
            border-radius: 7px;
            background: #0F766E;
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .back-button:hover {
            background: #0D5F59;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 16px 5%;
            }

            .navbar h2 {
                font-size: 17px;
            }

            .info-row {
                grid-template-columns: 1fr;
                gap: 6px;
            }

            .card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

    {{-- Navigasi --}}
    <nav class="navbar">
        <h2>Klinik Sehat</h2>
        <a href="{{ route('patient.dashboard') }}">Dashboard</a>
    </nav>

    <main class="container">

        <div class="page-title">
            <h1>Detail Hasil Pemeriksaan</h1>
            <p>Informasi hasil pemeriksaan kesehatan pasien.</p>
        </div>

        <a href="{{ route('patient.dashboard') }}" class="back-button">
            &larr; Kembali ke Dashboard
        </a>

        {{-- Informasi pasien --}}
        <section class="card">
            <h2>Informasi Pasien</h2>

            <div class="info-row">
                <div class="info-label">Nama Pasien</div>
                <div class="info-value">
                    {{ $detail->screening->patient->name ?? '-' }}
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Tanggal Pemeriksaan</div>
                <div class="info-value">
                    {{ $detail->created_at->format('d-m-Y H:i') }}
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Keluhan Utama</div>
                <div class="info-value">
                    {{ $detail->screening->main_complaint ?? '-' }}
                </div>
            </div>
        </section>

        {{-- Hasil pemeriksaan dokter umum --}}
        <section class="card">
            <h2>Hasil Pemeriksaan Dokter Umum</h2>

            <div class="info-row">
                <div class="info-label">Dokter Pemeriksa</div>
                <div class="info-value">
                    {{ $detail->doctor->name ?? '-' }}
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Catatan Pemeriksaan</div>
                <div class="info-value">
                    {{ $detail->examination_notes ?: '-' }}
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Diagnosis</div>
                <div class="info-value">
                    {{ $detail->diagnosis ?: '-' }}
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Tindakan / Pengobatan</div>
                <div class="info-value">
                    {{ $detail->treatment ?: '-' }}
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Hasil Pemeriksaan</div>
                <div class="info-value">
                    @if ($detail->result == 'Dirujuk')
                        <span class="status referral">Dirujuk</span>
                    @else
                        <span class="status">Selesai</span>
                    @endif
                </div>
            </div>

            @if ($detail->result == 'Dirujuk')
                <div class="info-row">
                    <div class="info-label">Dokter Spesialis Tujuan</div>
                    <div class="info-value">
                        {{ $detail->specialist->name ?? '-' }}
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">Catatan Rujukan</div>
                    <div class="info-value">
                        {{ $detail->referral_notes ?: '-' }}
                    </div>
                </div>
            @endif
        </section>

        {{-- Hasil pemeriksaan dokter spesialis --}}
        @if ($detail->specialistExamination)

            <section class="card">
                <h2>Hasil Pemeriksaan Dokter Spesialis</h2>

                <div class="info-row">
                    <div class="info-label">Dokter Spesialis</div>
                    <div class="info-value">
                        {{ $detail->specialistExamination->specialist->name ?? '-' }}
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">Catatan Pemeriksaan</div>
                    <div class="info-value">
                        {{ $detail->specialistExamination->examination_notes ?: '-' }}
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">Diagnosis</div>
                    <div class="info-value">
                        {{ $detail->specialistExamination->diagnosis ?: '-' }}
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">Tindakan / Pengobatan</div>
                    <div class="info-value">
                        {{ $detail->specialistExamination->treatment ?: '-' }}
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">Hasil Akhir</div>
                    <div class="info-value">
                        {{ $detail->specialistExamination->result ?: '-' }}
                    </div>
                </div>
            </section>

        @elseif ($detail->result == 'Dirujuk')

            <section class="card">
                <h2>Pemeriksaan Lanjutan</h2>
                <p class="empty">
                    Pasien telah dirujuk. Hasil pemeriksaan dokter spesialis
                    belum tersedia.
                </p>
            </section>

        @endif

    </main>

</body>
</html>
