
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pasien - Klinik Sehat</title>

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

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .navbar-right span {
            font-size: 14px;
        }

        .logout-button {
            padding: 9px 15px;
            border: 1px solid white;
            border-radius: 7px;
            background: transparent;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        .logout-button:hover {
            background: white;
            color: #0F766E;
        }

        .container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h1 {
            margin-bottom: 8px;
            color: #0F766E;
        }

        .welcome p {
            color: #64748B;
        }

        .top-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            border: none;
            border-radius: 7px;
            background: #0F766E;
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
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

        .section {
            margin-bottom: 25px;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(15, 118, 110, 0.07);
        }

        .section h2 {
            margin-top: 0;
            color: #0F766E;
            font-size: 20px;
        }

        .patient-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
        }

        .info-item {
            padding: 15px;
            background: #F0FDFA;
            border-radius: 8px;
        }

        .info-item small {
            display: block;
            margin-bottom: 7px;
            color: #64748B;
        }

        .info-item strong {
            color: #0F766E;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto auto;
            gap: 12px;
            margin-bottom: 20px;
        }

        .filter-form input,
        .filter-form select {
            width: 100%;
            padding: 11px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            background: white;
            outline: none;
        }

        .filter-form input:focus,
        .filter-form select:focus {
            border-color: #14B8A6;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #E2E8F0;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #CCFBF1;
            color: #0F766E;
        }

        tr:hover td {
            background: #F8FFFE;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .waiting {
            background: #FEF3C7;
            color: #92400E;
        }

        .priority {
            background: #FFEDD5;
            color: #9A3412;
        }

        .processing {
            background: #DBEAFE;
            color: #1D4ED8;
        }

        .completed {
            background: #DCFCE7;
            color: #166534;
        }

        .referred {
            background: #F3E8FF;
            color: #7E22CE;
        }

        .detail-link {
            color: #0F766E;
            font-weight: bold;
            text-decoration: none;
        }

        .detail-link:hover {
            text-decoration: underline;
        }

        .empty {
            padding: 30px;
            color: #64748B;
            text-align: center;
        }

        .alert {
            margin-bottom: 20px;
            padding: 13px 16px;
            border-radius: 8px;
            background: #DCFCE7;
            color: #166534;
        }

        .alert-error {
            background: #FEE2E2;
            color: #991B1B;
        }

        .examination-info {
            margin-top: 8px;
            color: #64748B;
            font-size: 12px;
        }

        @media (max-width: 850px) {
            .filter-form {
                grid-template-columns: 1fr 1fr;
            }

            .filter-form input:first-child {
                grid-column: span 2;
            }
        }

        @media (max-width: 550px) {
            .navbar {
                padding: 16px 5%;
            }

            .navbar h2 {
                font-size: 17px;
            }

            .navbar-right span {
                display: none;
            }

            .container {
                margin-top: 25px;
            }

            .top-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }

            .filter-form input:first-child {
                grid-column: auto;
            }

            .section {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

    {{-- Navigasi utama --}}
    <nav class="navbar">
        <h2>Klinik Sehat</h2>

        <div class="navbar-right">
            <span>{{ auth()->user()->name }}</span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-button">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="container">

        {{-- Sapaan pasien --}}
        <section class="welcome">
            <h1>Selamat Datang, {{ $patient->name }}!</h1>
            <p>Kelola kunjungan dan pantau riwayat pemeriksaan kesehatan Anda.</p>
        </section>

        {{-- Pesan berhasil atau gagal --}}
        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        {{-- Informasi pasien --}}
        <section class="section">
            <h2>Informasi Pasien</h2>

            <div class="patient-info">
                <div class="info-item">
                    <small>Nama Lengkap</small>
                    <strong>{{ $patient->name }}</strong>
                </div>

                <div class="info-item">
                    <small>Email</small>
                    <strong>{{ auth()->user()->email }}</strong>
                </div>

                <div class="info-item">
                    <small>Tanggal Lahir</small>
                    <strong>
                        {{ $patient->birth_date
                            ? \Carbon\Carbon::parse($patient->birth_date)->format('d-m-Y')
                            : '-' }}
                    </strong>
                </div>

                <div class="info-item">
                    <small>Jenis Kelamin</small>
                    <strong>
                        {{ $patient->gender == 'L' ? 'Laki-laki' : ($patient->gender == 'P' ? 'Perempuan' : '-') }}
                    </strong>
                </div>
            </div>
        </section>

        {{-- Tombol membuat kunjungan baru --}}
        <div class="top-actions">
            <div>
                <h2 style="color: #0F766E; margin: 0 0 6px;">
                    Riwayat Kunjungan
                </h2>
                <small style="color: #64748B;">
                    Pantau seluruh antrean dan pemeriksaan Anda.
                </small>
            </div>

            <a href="{{ route('patient.create') }}" class="btn">
                + Buat Kunjungan Baru
            </a>
        </div>

        {{-- Riwayat antrean dan pemeriksaan --}}
        <section class="section">

            <h2>Daftar Riwayat</h2>

            {{-- Form pencarian dan filter --}}
            <form method="GET"
                  action="{{ route('patient.dashboard') }}"
                  class="filter-form">

                <input
                    type="text"
                    name="search"
                    placeholder="Cari berdasarkan keluhan..."
                    value="{{ $search }}"
                >

                <select name="status">
                    <option value="">Semua Status</option>

                    <option value="Menunggu"
                        {{ $status == 'Menunggu' ? 'selected' : '' }}>
                        Menunggu
                    </option>

                    <option value="Prioritas medis"
                        {{ $status == 'Prioritas medis' ? 'selected' : '' }}>
                        Prioritas Medis
                    </option>

                    <option value="Sedang diperiksa"
                        {{ $status == 'Sedang diperiksa' ? 'selected' : '' }}>
                        Sedang Diperiksa
                    </option>

                    <option value="Dirujuk"
                        {{ $status == 'Dirujuk' ? 'selected' : '' }}>
                        Dirujuk
                    </option>

                    <option value="Selesai"
                        {{ $status == 'Selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>
                </select>

                <input
                    type="date"
                    name="date"
                    value="{{ $date }}"
                >

                <button type="submit" class="btn">
                    Filter
                </button>

                <a href="{{ route('patient.dashboard') }}"
                   class="btn btn-secondary">
                    Reset
                </a>
            </form>

            {{-- Tabel riwayat --}}
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal</th>
                            <th>Nomor Antrean</th>
                            <th>Keluhan Utama</th>
                            <th>Status</th>
                            <th>Pemeriksaan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($queues as $index => $queue)

                            @php
                                $statusClass = match ($queue->status) {
                                    'Menunggu' => 'waiting',
                                    'Prioritas medis' => 'priority',
                                    'Sedang diperiksa' => 'processing',
                                    'Dirujuk' => 'referred',
                                    'Selesai' => 'completed',
                                    default => 'waiting',
                                };

                                $examination = $queue->screening
                                    ->examinations
                                    ->first();
                            @endphp

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ $queue->created_at->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ $queue->number }}
                                </td>

                                <td>
                                    {{ $queue->screening->main_complaint ?? '-' }}
                                </td>

                                <td>
                                    <span class="status {{ $statusClass }}">
                                        {{ $queue->status }}
                                    </span>
                                </td>

                                <td>
                                    @if ($examination)
                                        <a
                                            href="{{ route('patient.examination.detail', $examination->id) }}"
                                            class="detail-link">
                                            Lihat Hasil
                                        </a>

                                        @if ($examination->result == 'Dirujuk')
                                            <div class="examination-info">
                                                Dirujuk ke dokter spesialis
                                            </div>
                                        @endif
                                    @else
                                        <span style="color: #94A3B8;">
                                            Belum tersedia
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    Belum ada riwayat kunjungan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>

    </main>

</body>
</html>
