<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Reservasi - Bukit Tirosoe</title>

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

        .result-card {
            border: none;
            border-radius: 15px;
        }

        .detail-label {
            color: #14532d;
            font-weight: bold;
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
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('reservasi.cek') }}">Cek Reservasi</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- HEADER -->
<section class="header">
    <div class="container">
        <h1 class="fw-bold">Hasil Pengecekan Reservasi</h1>
        <p class="lead mb-0">
            Informasi status reservasi camping Bukit Tirosoe.
        </p>
    </div>
</section>

<!-- HASIL RESERVASI -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">

                <div class="card result-card shadow-sm">
                    <div class="card-body p-4 p-md-5">

                        <h4 class="text-success fw-bold mb-4">
                            Detail Reservasi
                        </h4>

                        <div class="mb-3">
                            <span class="detail-label">Kode Reservasi</span>
                            <h5 class="text-success fw-bold">
                                {{ $reservasi->kode_reservasi }}
                            </h5>
                        </div>

                        <hr>

                        <p>
                            <span class="detail-label">Nama Pengunjung:</span><br>
                            {{ $reservasi->nama_pengunjung }}
                        </p>

                        <p>
                            <span class="detail-label">Nomor WhatsApp:</span><br>
                            {{ $reservasi->no_hp }}
                        </p>

                        <p>
                            <span class="detail-label">Tanggal Check-in:</span><br>
                            {{ \Carbon\Carbon::parse($reservasi->tanggal_checkin)->format('d-m-Y') }}
                        </p>

                        <p>
                            <span class="detail-label">Tanggal Check-out:</span><br>
                            {{ \Carbon\Carbon::parse($reservasi->tanggal_checkout)->format('d-m-Y') }}
                        </p>

                        <p>
                            <span class="detail-label">Jumlah Pengunjung:</span><br>
                            {{ $reservasi->jumlah_pengunjung }} orang
                        </p>

                        <p>
                            <span class="detail-label">Jumlah Tenda:</span><br>
                            {{ $reservasi->jumlah_tenda }} unit
                        </p>

                        <p>
                            <span class="detail-label">Catatan:</span><br>
                            {{ $reservasi->catatan ?: '-' }}
                        </p>

                        <hr>

                        <div class="mb-4">
                            <span class="detail-label">Status Reservasi:</span><br>

                            @if ($reservasi->status == 'menunggu')
                                <span class="badge bg-warning text-dark fs-6 mt-2">
                                    Menunggu Konfirmasi
                                </span>
                            @elseif ($reservasi->status == 'dikonfirmasi')
                                <span class="badge bg-success fs-6 mt-2">
                                    Reservasi Dikonfirmasi
                                </span>
                            @elseif ($reservasi->status == 'ditolak')
                                <span class="badge bg-danger fs-6 mt-2">
                                    Reservasi Ditolak
                                </span>
                            @elseif ($reservasi->status == 'selesai')
                                <span class="badge bg-primary fs-6 mt-2">
                                    Reservasi Selesai
                                </span>
                            @endif
                        </div>

                        <div class="alert alert-info">
                            Status reservasi dapat berubah setelah admin melakukan pemeriksaan.
                            Silakan hubungi pengelola jika membutuhkan informasi lebih lanjut.
                        </div>

                        <div class="d-grid gap-2">
                            <a href="{{ route('reservasi.cek') }}"
                               class="btn btn-success">
                                Cek Reservasi Lain
                            </a>

                            <a href="{{ route('home') }}"
                               class="btn btn-outline-secondary">
                                Kembali ke Beranda
                            </a>
                        </div>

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
