
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Skrining Pasien - Klinik Sehat</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 25px 15px;
            background: #F0FDFA;
            color: #334155;
        }

        .container {
            max-width: 800px;
            margin: 25px auto;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            color: #0F766E;
            margin-bottom: 8px;
        }

        .header p {
            color: #64748B;
        }

        .card {
            padding: 25px;
            margin-bottom: 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(15, 118, 110, 0.06);
        }

        .card h2 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #0F766E;
            font-size: 19px;
        }

        .info {
            display: grid;
            grid-template-columns: 180px 1fr;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid #E2E8F0;
        }

        .info:last-child {
            border-bottom: none;
        }

        .label {
            color: #64748B;
            font-size: 14px;
        }

        .value {
            color: #334155;
            font-size: 14px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .priority {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .danger {
            background: #FEE2E2;
            color: #991B1B;
        }

        .normal {
            background: #CCFBF1;
            color: #115E59;
        }

        .summary {
            padding: 17px;
            border-radius: 9px;
            background: #F0FDFA;
            line-height: 1.7;
            color: #475569;
        }

        .warning {
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 9px;
            background: #FEF3C7;
            color: #92400E;
            font-size: 13px;
            line-height: 1.6;
        }

        .emergency {
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 9px;
            background: #FEE2E2;
            color: #991B1B;
            font-size: 13px;
            line-height: 1.6;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 8px;
            background: #0F766E;
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .btn:hover {
            background: #0D5F59;
        }

        @media (max-width: 550px) {
            .info {
                grid-template-columns: 1fr;
                gap: 6px;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <main class="container">

        <header class="header">
            <h1>Detail Skrining Pasien</h1>
            <p>Informasi awal pasien berdasarkan formulir skrining.</p>
        </header>

        {{-- Informasi antrean --}}
        <section class="card">
            <h2>Informasi Antrean</h2>

            <div class="info">
                <span class="label">Nomor Antrean</span>
                <span class="value">{{ $queue->number }}</span>
            </div>

            <div class="info">
                <span class="label">Status Antrean</span>
                <span class="value">{{ $queue->status }}</span>
            </div>

            <div class="info">
                <span class="label">Tanggal Antrean</span>
                <span class="value">
                    {{ $queue->created_at->format('d-m-Y H:i') }}
                </span>
            </div>
        </section>

        {{-- Informasi pasien --}}
        <section class="card">
            <h2>Informasi Pasien</h2>

            <div class="info">
                <span class="label">Nama Pasien</span>
                <span class="value">
                    {{ $queue->screening->patient->name ?? '-' }}
                </span>
            </div>

            <div class="info">
                <span class="label">Tanggal Lahir</span>
                <span class="value">
                    {{ $queue->screening->patient->birth_date
                        ? \Carbon\Carbon::parse(
                            $queue->screening->patient->birth_date
                        )->format('d-m-Y')
                        : '-' }}
                </span>
            </div>

            <div class="info">
                <span class="label">Jenis Kelamin</span>
                <span class="value">
                    {{ $queue->screening->patient->gender === 'L'
                        ? 'Laki-laki'
                        : ($queue->screening->patient->gender === 'P'
                            ? 'Perempuan'
                            : '-') }}
                </span>
            </div>
        </section>

        {{-- Hasil skrining --}}
        <section class="card">
            <h2>Hasil Skrining</h2>

            <div class="info">
                <span class="label">Keluhan Utama</span>
                <span class="value">
                    {{ $queue->screening->main_complaint }}
                </span>
            </div>

            <div class="info">
                <span class="label">Durasi Keluhan</span>
                <span class="value">
                    {{ $queue->screening->duration }}
                </span>
            </div>

            <div class="info">
                <span class="label">Prioritas</span>
                <span>
                    @if ($queue->screening->priority === 'Darurat')
                        <span class="priority danger">Darurat</span>
                    @else
                        <span class="priority normal">Reguler</span>
                    @endif
                </span>
            </div>

            <div class="info">
                <span class="label">Gejala Tambahan</span>
                <span class="value">
                    @php
                        $symptoms = $queue->screening->other_symptoms ?? [];
                    @endphp

                    {{ count($symptoms) > 0
                        ? implode(', ', $symptoms)
                        : 'Tidak disebutkan' }}
                </span>
            </div>

            <h2 style="margin-top: 25px; font-size: 16px;">
                Ringkasan Skrining
            </h2>

            <div class="summary">
                {{ $queue->screening->summary }}
            </div>
        </section>

        {{-- Peringatan gejala darurat --}}
        @if ($queue->screening->priority === 'Darurat')
            <div class="emergency">
                <strong>Perhatian:</strong>
                Pasien melaporkan gejala yang ditandai sebagai darurat.
                Segera koordinasikan penilaian medis dengan dokter
                atau petugas klinik. Jangan hanya mengandalkan urutan antrean.
            </div>
        @endif

        <div class="warning">
            <strong>Catatan:</strong>
            Informasi skrining merupakan informasi awal pasien,
            bukan diagnosis medis. Penilaian dan keputusan medis
            tetap dilakukan oleh dokter.
        </div>

        <a href="{{ route('nurse.queues') }}" class="btn">
            ← Kembali ke Daftar Antrean
        </a>

    </main>

</body>
</html>
