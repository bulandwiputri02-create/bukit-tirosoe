<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bukit Tirosoe</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #123b32, #39765d);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .login-box {
            background: white;
            width: 100%;
            max-width: 420px;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(0,0,0,.2);
        }

        .logo {
            width: 65px;
            height: 65px;
            background: #e5f1e9;
            color: #245d47;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            font-size: 30px;
        }

        .btn-login {
            background: #245d47;
            color: white;
            padding: 12px;
            border: none;
        }

        .btn-login:hover {
            background: #174333;
            color: white;
        }

        a {
            color: #245d47;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-box">

    <div class="logo">🌿</div>

    <h3 class="text-center mt-3 fw-bold">
        Bukit Tirosoe
    </h3>

    <p class="text-center text-muted mb-4">
        Silakan login sebagai Admin atau Pengunjung
    </p>

    <!-- NOTIFIKASI BERHASIL LOGOUT -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show"
             role="alert">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Tutup">
            </button>

        </div>
    @endif

    <!-- NOTIFIKASI KESALAHAN VALIDASI -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show"
             role="alert">

            {{ $errors->first() }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Tutup">
            </button>

        </div>
    @endif

    <!-- NOTIFIKASI ERROR -->
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show"
             role="alert">

            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Tutup">
            </button>

        </div>
    @endif

    <!-- FORM LOGIN -->
    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   placeholder="Masukkan email"
                   value="{{ old('email') }}"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>

            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Masukkan password"
                   required>
        </div>

        <button type="submit" class="btn btn-login w-100">
            Login
        </button>
    </form>

    <!-- DAFTAR AKUN -->
    <div class="text-center mt-4">

        <p class="text-muted mb-2">
            Belum memiliki akun pengunjung?
        </p>

        <a href="{{ route('register') }}">
            Daftar Akun Pengunjung
        </a>

    </div>

    <!-- KEMBALI KE BERANDA -->
    <div class="text-center mt-3">

        <a href="{{ route('home') }}" class="text-muted">
            Kembali ke Beranda
        </a>

    </div>

    <p class="text-center text-muted mt-4 mb-0">
        &copy; {{ date('Y') }} Bukit Tirosoe
    </p>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
