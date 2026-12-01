
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Skrining - Klinik Sehat</title>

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
            width: 100%;
            max-width: 750px;
            margin: auto;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            margin-bottom: 8px;
            color: #0F766E;
        }

        .header p {
            color: #64748B;
            line-height: 1.6;
        }

        .card {
            padding: 30px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(15, 118, 110, 0.08);
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: #334155;
            font-weight: bold;
        }

        textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        textarea:focus, select:focus {
            border-color: #14B8A6;
            box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.12);
        }

        .hint {
            margin-top: 7px;
            color: #64748B;
            font-size: 12px;
        }

        .symptom-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .symptom-item {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 12px;
            border: 1px solid #CCFBF1;
            border-radius: 8px;
            background: #F0FDFA;
        }

        .symptom-item input {
            width: 16px;
            height: 16px;
            accent-color: #0F766E;
        }

        .symptom-item label {
            margin: 0;
            font-size: 13px;
            font-weight: normal;
            cursor: pointer;
        }

        .warning {
            margin-bottom: 25px;
            padding: 15px;
            border-radius: 8px;
            background: #FEF3C7;
            color: #92400E;
            font-size: 13px;
            line-height: 1.6;
        }

        .error-list {
            margin-bottom: 20px;
            padding: 15px 15px 15px 35px;
            border-radius: 8px;
            background: #FEE2E2;
            color: #991B1B;
            font-size: 13px;
        }

        .buttons {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            background: #0F766E;
            color: white;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
        }

        .btn:hover {
            background: #0D5F59;
        }

        .btn-secondary {
            background: #E2E8F0;
            color: #334155;
        }

        .btn-secondary:hover {
            background: #CBD5E1;
        }

        @media (max-width: 550px) {
            .card {
                padding: 20px;
            }

            .symptom-list {
                grid-template-columns: 1fr;
            }

            .buttons {
                flex-direction: column;
            }

            .buttons .btn {
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <main class="container">

        <div class="header">
            <h1>Form Skrining Kesehatan</h1>

            <p>
                Halo, {{ $patient->name }}. Silakan isi informasi
                keluhan kesehatan Anda dengan lengkap dan benar.
            </p>
        </div>

        <div class="card">

            {{-- Menampilkan kesalahan validasi --}}
            @if ($errors->any())
                <ul class="error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="warning">
                <strong>Informasi:</strong>
                Skrining ini merupakan pengumpulan informasi awal,
                bukan diagnosis medis. Jika mengalami gejala berat,
                segera sampaikan kepada petugas klinik.
            </div>

            <form method="POST"
                  action="{{ route('screening.store', $patient) }}">

                @csrf

                {{-- Keluhan utama pasien --}}
                <div class="form-group">
                    <label for="main_complaint">
                        1. Apa keluhan utama yang Anda rasakan?
                    </label>

                    <textarea
                        id="main_complaint"
                        name="main_complaint"
                        maxlength="1000"
                        placeholder="Jelaskan keluhan yang Anda rasakan..."
                        required
                    >{{ old('main_complaint') }}</textarea>

                    <p class="hint">
                        Jelaskan keluhan yang paling mengganggu.
                    </p>
                </div>

                {{-- Durasi keluhan --}}
                <div class="form-group">
                    <label for="duration">
                        2. Sejak kapan keluhan tersebut dirasakan?
                    </label>

                    <select id="duration" name="duration" required>
                        <option value="">-- Pilih durasi --</option>

                        <option value="Hari ini"
                            {{ old('duration') == 'Hari ini' ? 'selected' : '' }}>
                            Hari ini
                        </option>

                        <option value="1-3 hari"
                            {{ old('duration') == '1-3 hari' ? 'selected' : '' }}>
                            1-3 hari
                        </option>

                        <option value="4-7 hari"
                            {{ old('duration') == '4-7 hari' ? 'selected' : '' }}>
                            4-7 hari
                        </option>

                        <option value="Lebih dari 1 minggu"
                            {{ old('duration') == 'Lebih dari 1 minggu' ? 'selected' : '' }}>
                            Lebih dari 1 minggu
                        </option>
                    </select>
                </div>

                {{-- Gejala tambahan --}}
                <div class="form-group">
                    <label>
                        3. Apakah Anda mengalami gejala berikut?
                    </label>

                    <p class="hint">
                        Pilih semua gejala yang sesuai. Jika tidak ada,
                        biarkan tidak terpilih.
                    </p>

                    <div class="symptom-list">

                        @php
                            $symptoms = [
                                'Demam',
                                'Batuk',
                                'Pilek',
                                'Sakit kepala',
                                'Mual',
                                'Muntah',
                                'Diare',
                                'Pusing',
                                'Sesak napas berat',
                                'Nyeri dada berat',
                                'Penurunan kesadaran',
                            ];

                            $selectedSymptoms = old('other_symptoms', []);
                        @endphp

                        @foreach ($symptoms as $symptom)
                            <div class="symptom-item">
                                <input
                                    type="checkbox"
                                    id="symptom_{{ $loop->index }}"
                                    name="other_symptoms[]"
                                    value="{{ $symptom }}"
                                    {{ in_array($symptom, $selectedSymptoms) ? 'checked' : '' }}
                                >

                                <label for="symptom_{{ $loop->index }}">
                                    {{ $symptom }}
                                </label>
                            </div>
                        @endforeach

                    </div>
                </div>

                {{-- Tombol formulir --}}
                <div class="buttons">

                    <a href="{{ route('patient.dashboard') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn">
                        Kirim Skrining
                    </button>

                </div>

            </form>
        </div>

    </main>

</body>
</html>
