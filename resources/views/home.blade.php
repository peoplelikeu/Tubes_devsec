
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Skrining Klinik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">

        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 w-100" style="max-width: 650px;">

            <div class="text-center">

                <h1 class="fw-bold mb-3" style="color: #0F766E;">
                    Skrining Klinik
                </h1>

                <p class="text-secondary">
                    Sistem skrining awal pasien untuk membantu proses
                    pendaftaran dan pelayanan klinik.
                </p>

                <div class="alert alert-info text-start mt-4">
                    <strong>Informasi:</strong>
                    <p class="mb-0 small">
                        Skrining ini bukan diagnosis medis.
                        Jika mengalami kondisi darurat, segera cari pertolongan medis.
                    </p>
                </div>

                @auth

                    <a href="{{ route('dashboard') }}" class="btn btn-success w-100 mt-3">
                        Buka Dashboard
                    </a>

                @else

                    <a href="{{ route('login') }}" class="btn btn-success w-100 mt-3">
                        Login
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-outline-success w-100 mt-2">
                        Registrasi Pasien
                    </a>

                @endauth

            </div>

        </div>

    </main>

</body>
</html>
