<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Reservasi - Bukit Tirosoe</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8faf8;
        }

        .navbar {
            background-color: #14532d;
        }

        .navbar-brand, .navbar .nav-link {
            color: white !important;
        }

        .navbar-brand {
            font-weight: bold;
        }

        .header {
            background: linear-gradient(135deg, #14532d, #3f8f55);
            color: white;
            padding: 45px 20px;
            text-align: center;
        }

        .form-card {
            border: none;
            border-radius: 15px;
        }

        .btn-green {
            background-color: #198754;
            color: white;
        }

        .btn-green:hover {
            background-color: #14532d;
            color: white;
        }

        footer {
            background-color: #14532d;
            color: white;
            padding: 25px;
            text-align: center;
            margin-top: 50px;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            BUKIT TIROSOE
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menuNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuNavbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('reservasi.create') }}">Reservasi</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- HEADER -->
<section class="header">
    <div class="container">
        <h1 class="fw-bold">Cek Reservasi</h1>
        <p class="lead mb-0">
            Periksa status reservasi camping Anda.
        </p>
    </div>
</section>

<!-- FORM CEK RESERVASI -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">

                <div class="card form-card shadow-sm">
                    <div class="card-body p-4 p-md-5">

                        <h4 class="text-success fw-bold mb-3">
                            Periksa Reservasi Anda
                        </h4>

                        <p class="text-muted">
                            Masukkan kode reservasi yang diperoleh setelah mengirim formulir reservasi.
                        </p>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                @foreach ($errors->all() as $error)
                                    <p class="mb-0">{{ $error }}</p>
                                @endforeach
                            </div>
                        @endif

                        <form action="{{ route('reservasi.hasil') }}" method="POST">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label fw-bold">
                                    Kode Reservasi
                                </label>

                                <input type="text"
                                       name="kode_reservasi"
                                       class="form-control form-control-lg"
                                       placeholder="Contoh: TRS-ABC123"
                                       value="{{ old('kode_reservasi') }}"
                                       required>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-green btn-lg">
                                    Cek Status Reservasi
                                </button>

                                <a href="{{ route('home') }}"
                                   class="btn btn-outline-secondary">
                                    Kembali ke Beranda
                                </a>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="container">
        <h5 class="fw-bold">Bukit Tirosoe</h5>
        <p class="mb-1">
            Desa Baebunta, Kecamatan Baebunta,
            Kabupaten Luwu Utara.
        </p>
        <p class="mb-2">
            Website Informasi Wisata dan Reservasi Camping.
        </p>
        <p class="mb-1">
            WhatsApp:
            <a href="https://wa.me/6281218987121"
               class="text-white text-decoration-none"
               target="_blank">
                0812-1898-7121
            </a>
        </p>
        <p class="mb-0">
            Instagram:
            <a href="https://www.instagram.com/tirosoe_official/"
               class="text-white text-decoration-none"
               target="_blank">
                @tirosoe_official
            </a>
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
