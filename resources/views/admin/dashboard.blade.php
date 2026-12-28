
@extends('layouts.admin')

@section('title', 'Dashboard Admin - Bukit Tirosoe')
@section('heading', 'Dashboard Admin')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Selamat Datang, Admin!</h4>
    <p class="text-muted">
        Selamat datang di Sistem Informasi Pengelolaan Destinasi Wisata
        dan Reservasi Camping Bukit Tirosoe.
    </p>
</div>

<div class="row g-3">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Data Wahana</p>
                        <h3 class="fw-bold">{{ $totalWahana }}</h3>
                    </div>
                    <i class="bi bi-water fs-1 text-success"></i>
                </div>
                <a href="{{ route('admin.wahana.index') }}" class="text-success text-decoration-none">
                    Lihat Data →
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Data Fasilitas</p>
                        <h3 class="fw-bold">{{ $totalFasilitas }}</h3>
                    </div>
                    <i class="bi bi-building fs-1 text-success"></i>
                </div>
                <a href="{{ route('admin.fasilitas.index') }}" class="text-success text-decoration-none">
                    Lihat Data →
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Area Camping</p>
                        <h3 class="fw-bold">{{ $totalAreaCamping }}</h3>
                    </div>
                    <i class="bi bi-tree fs-1 text-success"></i>
                </div>
                <a href="{{ route('admin.area-camping.index') }}" class="text-success text-decoration-none">
                    Lihat Data →
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Data Tenda</p>
                        <h3 class="fw-bold">{{ $totalTenda }}</h3>
                    </div>
                    <i class="bi bi-house-door fs-1 text-success"></i>
                </div>
                <a href="{{ route('admin.tenda.index') }}" class="text-success text-decoration-none">
                    Lihat Data →
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Galeri Wisata</p>
                        <h3 class="fw-bold">{{ $totalGaleri }}</h3>
                    </div>
                    <i class="bi bi-images fs-1 text-success"></i>
                </div>
                <a href="{{ route('admin.galeri.index') }}" class="text-success text-decoration-none">
                    Lihat Data →
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Reservasi Camping</p>
                        <h3 class="fw-bold">{{ $totalReservasi }}</h3>
                    </div>
                    <i class="bi bi-calendar-check fs-1 text-success"></i>
                </div>
                <a href="{{ route('admin.reservasi.index') }}" class="text-success text-decoration-none">
                    Lihat Data →
                </a>
            </div>
        </div>
    </div>

</div>

<div class="mt-4 p-4 rounded" style="background:#eaf4ec;">
    <h5 class="fw-bold text-success">
        <i class="bi bi-info-circle"></i> Informasi Sistem
    </h5>
    <p class="mb-0">
        Melalui halaman admin ini, pengelola dapat mengatur informasi
        wisata, wahana, fasilitas, area camping, penyewaan tenda,
        galeri, dan reservasi pengunjung Bukit Tirosoe.
    </p>
</div>

@endsection
