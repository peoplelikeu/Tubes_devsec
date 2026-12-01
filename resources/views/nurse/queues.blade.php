
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Antrean - Klinik Sehat</title>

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
            max-width: 1200px;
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

        .alert-error {
            background: #FEE2E2;
            color: #991B1B;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #E2E8F0;
            text-align: left;
            font-size: 13px;
            vertical-align: middle;
        }

        th {
            background: #F0FDFA;
            color: #0F766E;
        }

        .priority {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: bold;
        }

        .priority-danger {
            background: #FEE2E2;
            color: #991B1B;
        }

        .priority-normal {
            background: #CCFBF1;
            color: #115E59;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 15px;
            background: #E2E8F0;
            color: #334155;
            font-size: 11px;
            font-weight: bold;
        }

        select {
            width: 150px;
            padding: 8px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            font-size: 12px;
        }

        .btn {
            display: inline-block;
            padding: 8px 12px;
            border: none;
            border-radius: 7px;
            background: #0F766E;
            color: white;
            text-decoration: none;
            font-size: 12px;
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
        <span>Panel Perawat</span>
    </nav>

    <main class="container">

        <h1>Daftar Antrean Pasien</h1>

        <p class="subtitle">
            Kelola antrean dan pantau proses pelayanan pasien.
        </p>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <section class="panel">

            @if ($queues->isEmpty())
                <div class="empty">
                    <h3>Belum Ada Antrean</h3>
                    <p>Belum terdapat data antrean pasien.</p>
                </div>
            @else

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nomor Antrean</th>
                            <th>Nama Pasien</th>
                            <th>Keluhan</th>
                            <th>Prioritas</th>
                            <th>Status</th>
                            <th>Detail</th>
                            <th>Ubah Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($queues as $queue)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong>{{ $queue->number }}</strong>
                                </td>

                                <td>
                                    {{ $queue->screening->patient->name ?? 'Data tidak tersedia' }}
                                </td>

                                <td>
                                    {{ \Illuminate\Support\Str::limit(
                                        $queue->screening->main_complaint ?? '-',
                                        45
                                    ) }}
                                </td>

                                <td>
                                    @if ($queue->screening->priority === 'Darurat')
                                        <span class="priority priority-danger">
                                            Darurat
                                        </span>
                                    @else
                                        <span class="priority priority-normal">
                                            Reguler
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="status">
                                        {{ $queue->status }}
                                    </span>
                                </td>

                                <td>
                                    <a
                                        href="{{ route('nurse.queues.screening', $queue) }}"
                                        class="btn"
                                    >
                                        Lihat Skrining
                                    </a>
                                </td>

                                <td>
                                    <form
                                        action="{{ route('nurse.queues.update', $queue) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <select name="status" required>
                                            @foreach ([
                                                'Menunggu',
                                                'Prioritas medis',
                                                'Sedang diperiksa'
                                            ] as $status)
                                                <option
                                                    value="{{ $status }}"
                                                    {{ $queue->status === $status ? 'selected' : '' }}
                                                >
                                                    {{ $status }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <button type="submit" class="btn">
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            @endif

        </section>

        <a href="{{ route('nurse.dashboard') }}" class="back">
            ← Kembali ke Dashboard
        </a>

    </main>

</body>
</html>
