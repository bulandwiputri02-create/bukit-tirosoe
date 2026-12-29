<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukit Tirosoe - Wisata dan Camping</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8faf8;
        }

        .navbar {
            background-color: #14532d;
        }

        .navbar-brand {
            font-weight: bold;
            color: white !important;
        }

        .navbar .nav-link {
            color: white !important;
        }

        .navbar .nav-link:hover {
            color: #bbf7d0 !important;
        }

        .hero {
            background: linear-gradient(135deg, #14532d, #3f8f55);
            color: white;
            padding: 70px 20px;
            text-align: center;
        }

        .hero img {
            width: 100%;
            max-height: 380px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .section-title {
            color: #14532d;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            height: 100%;
        }

        .card img {
            height: 200px;
            object-fit: cover;
        }

        .info-box {
            background: white;
            border-radius: 12px;
            padding: 22px;
            height: 100%;
            border-left: 4px solid #198754;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .info-box h6 {
            color: #198754;
            font-weight: bold;
        }

        .btn-green {
            background-color: #198754;
            color: white;
        }

        .btn-green:hover {
            background-color: #14532d;
            color: white;
        }

        .search-form {
            max-width: 260px;
        }

        footer {
            background-color: #14532d;
            color: white;
            padding: 25px;
            text-align: center;
            margin-top: 50px;
        }

        footer a:hover {
            color: #d1fae5 !important;
            text-decoration: underline !important;
        }

        @media (max-width: 991px) {
            .search-form {
                max-width: 100%;
                margin-top: 10px;
            }

            .hero {
                padding: 45px 15px;
            }

            .hero h1 {
                font-size: 28px;
            }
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
                data-bs-toggle="collapse"
                data-bs-target="#menuNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="#beranda">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#informasi">Informasi Wisata</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#wahana">Wahana</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#fasilitas">Fasilitas</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#camping">Camping</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#galeri">Galeri</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="{{ route('reservasi.create') }}">
                        Reservasi
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="{{ route('reservasi.cek') }}">
                        Cek Reservasi
                    </a>
                </li>

            </ul>

            <!-- PENCARIAN -->
            <form action="{{ route('pengunjung.pencarian') }}"
                  method="GET"
                  class="d-flex ms-lg-3 my-2 my-lg-0 search-form">

                <input type="text"
                       name="keyword"
                       class="form-control form-control-sm"
                       placeholder="Cari informasi..."
                       required>

                <button type="submit"
                        class="btn btn-light btn-sm ms-2">
                    Cari
                </button>
            </form>

            <!-- LOGIN ADMIN -->
            <a href="{{ route('login') }}"
               class="btn btn-outline-light btn-sm ms-lg-3 my-2 my-lg-0">
                Login Admin
            </a>

        </div>
    </div>
</nav>

<!-- NOTIFIKASI LOGIN DAN LOGOUT -->
@if(session('success'))
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show"
             role="alert">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Tutup">
            </button>

        </div>
    </div>
@endif

<!-- BERANDA -->
<section class="hero" id="beranda">
    <div class="container">

        @if ($wisata && $wisata->gambar)
            <img src="{{ asset('storage/' . $wisata->gambar) }}"
                 alt="Bukit Tirosoe">
        @endif

        <h1 class="fw-bold">
            Selamat Datang di Bukit Tirosoe
        </h1>

        <p class="lead mt-3">
            Nikmati keindahan alam, berbagai wahana wisata,
            dan pengalaman camping bersama keluarga maupun teman.
        </p>

        <a href="{{ route('reservasi.create') }}"
           class="btn btn-light btn-lg mt-3">
            Reservasi Camping
        </a>

    </div>
</section>

<!-- INFORMASI WISATA -->
<section class="py-5" id="informasi">
    <div class="container">

        <h2 class="section-title text-center">
            Informasi Wisata Bukit Tirosoe
        </h2>

        @if ($wisata)

            <div class="card shadow-sm p-4">

                <h3 class="text-success fw-bold mb-3">
                    {{ $wisata->nama_wisata }}
                </h3>

                <p class="text-muted">
                    {{ $wisata->deskripsi }}
                </p>

                <hr>

                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="info-box">
                            <h6>Lokasi Wisata</h6>
                            <p class="mb-0">
                                {{ $wisata->lokasi ?: 'Informasi lokasi belum tersedia.' }}
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-box">
                            <h6>Jam Operasional</h6>
                            <p class="mb-0">
                                {{ $wisata->jam_operasional ?: 'Informasi jam operasional belum tersedia.' }}
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-box">
                            <h6>Harga Tiket Masuk</h6>
                            <p class="mb-0">
                                {{ $wisata->harga_tiket ?: 'Informasi harga tiket belum tersedia.' }}
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-box">
                            <h6>Profil Wisata</h6>
                            <p class="mb-0">
                                Bukit Tirosoe merupakan salah satu
                                destinasi wisata alam di Kabupaten
                                Luwu Utara.
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        @else

            <p class="text-center text-muted">
                Informasi wisata belum tersedia.
            </p>

        @endif

    </div>
</section>

<!-- WAHANA -->
<section class="py-5 bg-light" id="wahana">
    <div class="container">

        <h2 class="section-title text-center">
            Wahana Wisata
        </h2>

        <div class="row g-4">

            @forelse ($wahana as $item)

                <div class="col-md-4">
                    <div class="card shadow-sm">

                        @if ($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}"
                                 alt="{{ $item->nama_wahana }}">
                        @endif

                        <div class="card-body">

                            <h5>{{ $item->nama_wahana }}</h5>

                            <p>{{ $item->deskripsi }}</p>

                            <p class="fw-bold text-success">
                                Rp{{ number_format($item->harga, 0, ',', '.') }}
                            </p>

                            <span class="badge bg-success">
                                {{ ucfirst($item->status) }}
                            </span>

                        </div>
                    </div>
                </div>

            @empty

                <p class="text-center">
                    Belum ada informasi wahana.
                </p>

            @endforelse

        </div>
    </div>
</section>

<!-- FASILITAS -->
<section class="py-5" id="fasilitas">
    <div class="container">

        <h2 class="section-title text-center">
            Fasilitas Wisata
        </h2>

        <div class="row g-4">

            @forelse ($fasilitas as $item)

                <div class="col-md-4">
                    <div class="card shadow-sm">

                        @if ($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}"
                                 alt="{{ $item->nama_fasilitas }}">
                        @endif

                        <div class="card-body">

                            <h5>{{ $item->nama_fasilitas }}</h5>

                            <p>{{ $item->deskripsi }}</p>

                            <span class="badge bg-success">
                                {{ ucfirst($item->status) }}
                            </span>

                        </div>
                    </div>
                </div>

            @empty

                <p class="text-center">
                    Belum ada informasi fasilitas.
                </p>

            @endforelse

        </div>
    </div>
</section>

<!-- AREA CAMPING -->
<section class="py-5 bg-light" id="camping">
    <div class="container">

        <h2 class="section-title text-center">
            Area Camping
        </h2>

        <div class="row g-4">

            @forelse ($areaCamping as $item)

                <div class="col-md-4">
                    <div class="card shadow-sm">

                        @if ($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}"
                                 alt="{{ $item->nama_area }}">
                        @endif

                        <div class="card-body">

                            <h5>{{ $item->nama_area }}</h5>

                            <p>{{ $item->deskripsi }}</p>

                            <p>
                                <strong>Harga per orang:</strong>
                                Rp{{ number_format($item->harga_per_orang, 0, ',', '.') }}
                            </p>

                            <p>
                                <strong>Kapasitas:</strong>
                                {{ $item->kapasitas }} orang
                            </p>

                            <span class="badge bg-success">
                                {{ ucfirst($item->status) }}
                            </span>

                        </div>
                    </div>
                </div>

            @empty

                <p class="text-center">
                    Belum ada informasi area camping.
                </p>

            @endforelse

        </div>

        <div class="text-center mt-4">

            <a href="{{ route('reservasi.create') }}"
               class="btn btn-green">

                Pesan Camping Sekarang

            </a>

        </div>

    </div>
</section>

<!-- TENDA -->
<section class="py-5">
    <div class="container">

        <h2 class="section-title text-center">
            Penyewaan Tenda
        </h2>

        <div class="row g-4">

            @forelse ($tenda as $item)

                <div class="col-md-4">
                    <div class="card shadow-sm">

                        @if ($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}"
                                 alt="{{ $item->nama_tenda }}">
                        @endif

                        <div class="card-body">

                            <h5>{{ $item->nama_tenda }}</h5>

                            <p>{{ $item->deskripsi }}</p>

                            <p class="fw-bold text-success">
                                Harga sewa:
                                Rp{{ number_format($item->harga_sewa, 0, ',', '.') }}
                            </p>

                            <p>
                                Stok: {{ $item->jumlah_stok }} unit
                            </p>

                            <span class="badge bg-success">
                                {{ ucfirst($item->status) }}
                            </span>

                        </div>
                    </div>
                </div>

            @empty

                <p class="text-center">
                    Belum ada informasi tenda.
                </p>

            @endforelse

        </div>
    </div>
</section>

<!-- GALERI -->
<section class="py-5 bg-light" id="galeri">
    <div class="container">

        <h2 class="section-title text-center">
            Galeri Bukit Tirosoe
        </h2>

        <div class="row g-4">

            @forelse ($galeri as $item)

                <div class="col-md-4">
                    <div class="card shadow-sm">

                        @if ($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}"
                                 alt="{{ $item->judul }}">
                        @endif

                        <div class="card-body">

                            <h5>{{ $item->judul }}</h5>

                            <p>{{ $item->deskripsi }}</p>

                        </div>
                    </div>
                </div>

            @empty

                <p class="text-center">
                    Belum ada foto galeri.
                </p>

            @endforelse

        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="container">

        <h5 class="fw-bold">
            Bukit Tirosoe
        </h5>

        <p class="mb-1">
            Desa Baebunta, Kecamatan Baebunta,
            Kabupaten Luwu Utara.
        </p>

        <p class="mb-3">
            Website Informasi Wisata dan Reservasi Camping.
        </p>

        <p class="mb-2">

            WhatsApp:

            <a href="https://wa.me/6281218987121"
               class="text-white fw-bold text-decoration-none"
               target="_blank">

                0812-1898-7121

            </a>

        </p>

        <p class="mb-0">

            Instagram:

            <a href="https://www.instagram.com/tirosoe_official/"
               class="text-white fw-bold text-decoration-none"
               target="_blank">

                @tirosoe_official

            </a>

        </p>

        <hr class="border-white">

        <small>
            &copy; {{ date('Y') }} Bukit Tirosoe.
            Semua Hak Dilindungi.
        </small>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
