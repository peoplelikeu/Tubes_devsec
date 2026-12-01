
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemeriksaan Spesialis - Klinik Sehat</title>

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
            max-width: 850px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(15, 118, 110, 0.05);
        }

        h1, h2 {
            color: #0F766E;
        }

        .patient-info {
            background: #F0FDFA;
            padding: 17px;
            border-radius: 9px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            font-size: 14px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .btn {
            padding: 12px 18px;
            border: none;
            border-radius: 7px;
            background: #0F766E;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .btn:hover {
            background: #0D5F59;
        }

        .back {
            display: inline-block;
            margin-top: 18px;
            color: #0F766E;
            text-decoration: none;
            font-weight: bold;
        }

        .errors {
            background: #FEE2E2;
            color: #991B1B;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <h2>Klinik Sehat</h2>
    </nav>

    <main class="container">

        <h1>Pemeriksaan Dokter Spesialis</h1>

        <section class="panel">

            @if ($errors->any())
                <div class="errors">
                    <strong>Periksa kembali data berikut:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="patient-info">
                <h2>Informasi Rujukan</h2>

                <p>
                    <strong>Nama Pasien:</strong>
                    {{ $examination->screening->patient->name ?? '-' }}
                </p>

                <p>
                    <strong>Keluhan:</strong>
                    {{ $examination->screening->main_complaint ?? '-' }}
                </p>

                <p>
                    <strong>Diagnosis Dokter Umum:</strong>
                    {{ $examination->diagnosis ?? '-' }}
                </p>

                <p>
                    <strong>Catatan Rujukan:</strong>
                    {{ $examination->referral_notes ?? '-' }}
                </p>
            </div>

            <form
                action="{{ route('specialist-doctor.examination.store', $examination) }}"
                method="POST"
            >
                @csrf

                <div class="form-group">
                    <label for="examination_notes">Catatan Pemeriksaan</label>
                    <textarea
                        id="examination_notes"
                        name="examination_notes"
                        required
                    >{{ old('examination_notes') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="diagnosis">Diagnosis</label>
                    <textarea
                        id="diagnosis"
                        name="diagnosis"
                        required
                    >{{ old('diagnosis') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="treatment">Tindakan atau Pengobatan</label>
                    <textarea
                        id="treatment"
                        name="treatment"
                        required
                    >{{ old('treatment') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="result">Hasil Pemeriksaan</label>
                    <textarea
                        id="result"
                        name="result"
                        required
                    >{{ old('result') }}</textarea>
                </div>

                <button type="submit" class="btn">
                    Simpan Pemeriksaan
                </button>
            </form>

        </section>

        <a href="{{ route('specialist-doctor.dashboard') }}" class="back">
            ← Kembali ke Dashboard
        </a>

    </main>

</body>
</html>
