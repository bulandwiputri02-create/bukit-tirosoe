<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Bukit Tirosoe')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7f2;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #174d35;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
            color: white;
        }

        .brand {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid #47745c;
        }

        .brand h5 {
            margin-top: 10px;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            color: #e8f3eb;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2f7651;
            color: white;
        }

        .sidebar i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: 250px;
            padding: 25px;
        }

        .topbar {
            background: white;
            padding: 18px 22px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }

            .topbar {
                flex-wrap: wrap;
                gap: 15px;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <div class="brand">
        <i class="bi bi-tree-fill fs-1"></i>
        <h5>BUKIT TIROSOE</h5>
        <small>Panel Administrator</small>
    </div>

    <div class="mt-4">
        <a href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="{{ route('admin.wisata.index') }}">
            <i class="bi bi-house"></i> Data Wisata
        </a>

        <a href="{{ route('admin.wahana.index') }}">
            <i class="bi bi-water"></i> Data Wahana
        </a>

        <a href="{{ route('admin.fasilitas.index') }}">
            <i class="bi bi-building"></i> Data Fasilitas
        </a>

        <a href="{{ route('admin.area-camping.index') }}">
            <i class="bi bi-tree"></i> Area Camping
        </a>

        <a href="{{ route('admin.tenda.index') }}">
            <i class="bi bi-house-door"></i> Data Tenda
        </a>

        <a href="{{ route('admin.galeri.index') }}">
            <i class="bi bi-images"></i> Galeri Wisata
        </a>

        <a href="{{ route('admin.reservasi.index') }}">
            <i class="bi bi-calendar-check"></i> Reservasi
        </a>
    </div>

    <hr>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger w-100">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
    </form>
</div>

<div class="main-content">

    <div class="topbar d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">@yield('heading', 'Dashboard')</h5>
            <small class="text-muted">Sistem Informasi Bukit Tirosoe</small>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div>
                <i class="bi bi-person-circle fs-4 text-success"></i>
                <span>{{ auth()->user()->name }}</span>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="content-card">
        @yield('content')
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
