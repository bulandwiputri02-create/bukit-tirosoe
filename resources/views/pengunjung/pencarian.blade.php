<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian Wisata - Bukit Tirosoe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f8f5;
        }
        .navbar {
            background-color: #176b3a;
        }
        .navbar-brand, .nav-link {
            color: white !important;
        }
        .search-box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 3px 12px rgba(0,0,0,.08);
        }
        .card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            height: 100%;
        }
        .card img {
            height: 190px;
            object-fit: cover;
        }
        .section-title {
            color: #176b3a;
            font-weight: bold;
        }
        footer {
            background: #176b3a;
            color: white;
            margin-top: 60px;
            padding: 25px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            Bukit Tirosoe
        </a>

        <button class="navbar-toggler bg-light" type="button"
            data-bs-toggle="collapse" data-bs-target="#menuNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuNavbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('reservasi.create') }}">Reservasi Camping</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('reservasi.cek') }}">Cek Reservasi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">Login Admin</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="search-box mb-5">
        <h2 class="section-title text-center mb-3">Pencarian Informasi Wisata</h2>
        <p class="text-center text-muted">
            Cari informasi wahana, fasilitas, area camping, dan tenda Bukit Tirosoe.
        </p>

        <form action="{{ route('pengunjung.pencarian') }}" method="GET">
            <div class="input-group input-group-lg">
                <input type="text"
                    name="keyword"
                    class="form-control"
                    placeholder="Masukkan nama wahana, fasilitas, atau camping..."
                    value="{{ $keyword ?? request('keyword') }}"
                    required>
                <button class="btn btn-success" type="submit">
                    Cari
                </button>
            </div>
        </form>
    </div>

    <h4 class="section-title mb-4">
        Hasil pencarian: "{{ $keyword }}"
    </h4>

    @php
        $jumlahHasil = $wahana->count()
            + $fasilitas->count()
            + $areaCamping->count()
            + $tenda->count();
    @endphp

    @if($jumlahHasil == 0)
        <div class="alert alert-warning text-center">
            Informasi yang Anda cari belum ditemukan.
            Silakan gunakan kata kunci yang berbeda.
        </div>
    @else
        <p class="text-muted">Ditemukan {{ $jumlahHasil }} informasi.</p>

        {{-- HASIL WAHANA --}}
        @if($wahana->count() > 0)
            <h5 class="section-title mt-4 mb-3">Wahana Wisata</h5>
            <div class="row g-4">
                @foreach($wahana as $item)
                    <div class="col-md-4">
                        <div class="card shadow-sm">
                            @if($item->gambar)
                                <img src="{{ asset('storage/'.$item->gambar) }}" class="card-img-top" alt="{{ $item->nama_wahana }}">
                            @endif
                            <div class="card-body">
                                <h5>{{ $item->nama_wahana }}</h5>
                                <p>{{ $item->deskripsi }}</p>
                                <p class="mb-1"><strong>Harga:</strong> Rp{{ number_format($item->harga, 0, ',', '.') }}</p>
                                <span class="badge bg-success">{{ ucfirst($item->status) }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- HASIL FASILITAS --}}
        @if($fasilitas->count() > 0)
            <h5 class="section-title mt-5 mb-3">Fasilitas Wisata</h5>
            <div class="row g-4">
                @foreach($fasilitas as $item)
                    <div class="col-md-4">
                        <div class="card shadow-sm">
                            @if($item->gambar)
                                <img src="{{ asset('storage/'.$item->gambar) }}" class="card-img-top" alt="{{ $item->nama_fasilitas }}">
                            @endif
                            <div class="card-body">
                                <h5>{{ $item->nama_fasilitas }}</h5>
                                <p>{{ $item->deskripsi }}</p>
                                <span class="badge bg-success">{{ ucfirst($item->status) }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- HASIL AREA CAMPING --}}
        @if($areaCamping->count() > 0)
            <h5 class="section-title mt-5 mb-3">Area Camping</h5>
            <div class="row g-4">
                @foreach($areaCamping as $item)
                    <div class="col-md-4">
                        <div class="card shadow-sm">
                            @if($item->gambar)
                                <img src="{{ asset('storage/'.$item->gambar) }}" class="card-img-top" alt="{{ $item->nama_area }}">
                            @endif
                            <div class="card-body">
                                <h5>{{ $item->nama_area }}</h5>
                                <p>{{ $item->deskripsi }}</p>
                                <p><strong>Harga per orang:</strong> Rp{{ number_format($item->harga_per_orang, 0, ',', '.') }}</p>
                                <p><strong>Kapasitas:</strong> {{ $item->kapasitas }} orang</p>
                                <span class="badge bg-success">{{ ucfirst($item->status) }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- HASIL TENDA --}}
        @if($tenda->count() > 0)
            <h5 class="section-title mt-5 mb-3">Penyewaan Tenda</h5>
            <div class="row g-4">
                @foreach($tenda as $item)
                    <div class="col-md-4">
                        <div class="card shadow-sm">
                            @if($item->gambar)
                                <img src="{{ asset('storage/'.$item->gambar) }}" class="card-img-top" alt="{{ $item->nama_tenda }}">
                            @endif
                            <div class="card-body">
                                <h5>{{ $item->nama_tenda }}</h5>
                                <p>{{ $item->deskripsi }}</p>
                                <p><strong>Harga sewa:</strong> Rp{{ number_format($item->harga_sewa, 0, ',', '.') }}</p>
                                <p><strong>Stok:</strong> {{ $item->jumlah_stok }}</p>
                                <span class="badge bg-success">{{ ucfirst($item->status) }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    @endif

    <div class="text-center mt-5">
        <a href="{{ route('home') }}" class="btn btn-outline-success">
            Kembali ke Beranda
        </a>
    </div>

</div>

<footer class="text-center">
    <h5>Bukit Tirosoe</h5>
    <p class="mb-0">Desa Baebunta, Kecamatan Baebunta, Kabupaten Luwu Utara.</p>
    <small>Website Informasi Wisata dan Reservasi Camping</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
