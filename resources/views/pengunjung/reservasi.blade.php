33333<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Camping - Bukit Tirosoe</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8faf8;
        }

        .navbar { background-color: #14532d; }
        .navbar-brand, .navbar .nav-link { color: white !important; }
        .navbar-brand { font-weight: bold; }

        .header {
            background: linear-gradient(135deg, #14532d, #3f8f55);
            color: white;
            padding: 45px 20px;
            text-align: center;
        }

        .form-card { border: none; border-radius: 15px; }

        .form-label {
            font-weight: bold;
            color: #14532d;
        }

        .btn-green {
            background-color: #198754;
            color: white;
        }

        .btn-green:hover {
            background-color: #14532d;
            color: white;
        }

        .biaya-box {
            background-color: #eef8f0;
            border: 1px solid #cde5d2;
            border-radius: 10px;
            padding: 18px;
        }

        .ketersediaan-box {
            background-color: #f1f8f3;
            border: 1px solid #cde5d2;
            border-radius: 10px;
            padding: 18px;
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

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">BUKIT TIROSOE</a>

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
                    <a class="nav-link" href="{{ route('reservasi.cek') }}">Cek Reservasi</a>
                </li>
                <li class="nav-item">
                    <span class="nav-link">Halo, {{ auth()->user()->name }}</span>
                </li>
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm mt-1">
                            Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<section class="header">
    <div class="container">
        <h1 class="fw-bold">Reservasi Camping</h1>
        <p class="lead mb-0">Silakan isi formulir reservasi camping Bukit Tirosoe.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card form-card shadow-sm">
                    <div class="card-body p-4 p-md-5">

                        <h4 class="text-success fw-bold mb-4">
                            Formulir Reservasi Camping
                        </h4>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Periksa kembali data Anda:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('reservasi.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Nama Pengunjung</label>
                                <input type="text" class="form-control"
                                       value="{{ auth()->user()->name }}" readonly>
                                <small class="text-muted">
                                    Nama diambil otomatis dari akun pengunjung.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nomor WhatsApp</label>
                                <input type="text" name="no_hp" class="form-control"
                                       value="{{ old('no_hp') }}"
                                       placeholder="Contoh: 081234567890" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tanggal Check-in</label>
                                    <input type="date" name="tanggal_checkin"
                                           id="tanggal_checkin" class="form-control"
                                           value="{{ old('tanggal_checkin') }}"
                                           min="{{ date('Y-m-d') }}" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tanggal Check-out</label>
                                    <input type="date" name="tanggal_checkout"
                                           id="tanggal_checkout" class="form-control"
                                           value="{{ old('tanggal_checkout') }}"
                                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                           required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <button type="button"
                                        id="btnCekKetersediaan"
                                        class="btn btn-outline-success w-100">
                                    Cek Ketersediaan Camping
                                </button>

                                <div id="hasilKetersediaan" class="mt-3"></div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jumlah Pengunjung</label>
                                    <input type="number" name="jumlah_pengunjung"
                                           id="jumlah_pengunjung" class="form-control"
                                           value="{{ old('jumlah_pengunjung', 1) }}"
                                           min="1" max="{{ $areaCamping->kapasitas ?? 31 }}"
                                           required>
                                    <small class="text-muted">
                                        Kapasitas area: {{ $areaCamping->kapasitas ?? 31 }} orang.
                                    </small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jenis Tenda Sewa</label>
                                    <select name="tenda_id" id="tenda_id" class="form-select">
                                        <option value="">Tidak menyewa tenda</option>

                                        @foreach ($tenda as $item)
                                            <option value="{{ $item->id }}"
                                                data-harga="{{ $item->harga_sewa }}"
                                                data-stok="{{ $item->jumlah_stok }}"
                                                {{ old('tenda_id') == $item->id ? 'selected' : '' }}>
                                                {{ $item->nama_tenda }}
                                                - Rp{{ number_format($item->harga_sewa, 0, ',', '.') }}
                                                (Stok {{ $item->jumlah_stok }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jumlah Tenda yang Disewa</label>
                                <input type="number" name="jumlah_tenda_sewa"
                                       id="jumlah_tenda_sewa" class="form-control"
                                       value="{{ old('jumlah_tenda_sewa', 0) }}"
                                       min="0" required>
                                <small class="text-muted">
                                    Isi 0 jika membawa tenda sendiri dan tidak menyewa.
                                </small>
                            </div>

                            <div class="biaya-box mb-4">
                                <h5 class="text-success fw-bold mb-3">
                                    Estimasi Biaya Camping
                                </h5>

                                <div class="d-flex justify-content-between mb-2">
                                    <span>Jumlah malam</span>
                                    <strong id="jumlah_malam">0 malam</strong>
                                </div>

                                <div class="d-flex justify-content-between mb-2">
                                    <span>Biaya camping</span>
                                    <strong id="biaya_camping">Rp0</strong>
                                </div>

                                <div class="d-flex justify-content-between mb-2">
                                    <span>Biaya sewa tenda</span>
                                    <strong id="biaya_tenda">Rp0</strong>
                                </div>

                                <hr>

                                <div class="d-flex justify-content-between">
                                    <strong>Total Biaya</strong>
                                    <strong class="text-success fs-5" id="total_biaya">Rp0</strong>
                                </div>

                                <small class="text-muted d-block mt-2">
                                    Estimasi dihitung berdasarkan jumlah pengunjung,
                                    jumlah malam, dan jumlah tenda sewa.
                                </small>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Catatan Tambahan</label>
                                <textarea name="catatan" class="form-control" rows="3"
                                          placeholder="Tuliskan permintaan atau informasi tambahan">{{ old('catatan') }}</textarea>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-green btn-lg">
                                    Kirim Reservasi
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

<footer>
    <div class="container">
        <h5 class="fw-bold">Bukit Tirosoe</h5>
        <p class="mb-1">
            Desa Baebunta, Kecamatan Baebunta,
            Kabupaten Luwu Utara.
        </p>
        <p class="mb-2">Website Informasi Wisata dan Reservasi Camping.</p>
        <p class="mb-1">
            WhatsApp:
            <a href="https://wa.me/6281218987121"
               class="text-white text-decoration-none" target="_blank">
                0812-1898-7121
            </a>
        </p>
        <p class="mb-0">
            Instagram:
            <a href="https://www.instagram.com/tirosoe_official/"
               class="text-white text-decoration-none" target="_blank">
                @tirosoe_official
            </a>
        </p>
    </div>
</footer>

<script>
    const hargaCamping = {{ $areaCamping->harga_per_orang ?? 25000 }};

    const checkin = document.getElementById('tanggal_checkin');
    const checkout = document.getElementById('tanggal_checkout');
    const pengunjung = document.getElementById('jumlah_pengunjung');
    const pilihanTenda = document.getElementById('tenda_id');
    const jumlahTenda = document.getElementById('jumlah_tenda_sewa');

    function rupiah(angka) {
        return 'Rp' + Number(angka).toLocaleString('id-ID');
    }

    // Menghitung estimasi biaya
    function hitungBiaya() {
        let malam = 0;

        if (checkin.value && checkout.value) {
            const mulai = new Date(checkin.value + 'T00:00:00');
            const selesai = new Date(checkout.value + 'T00:00:00');

            malam = Math.max(
                0,
                Math.round((selesai - mulai) / 86400000)
            );
        }

        const orang = Number(pengunjung.value) || 0;
        const jumlah = Number(jumlahTenda.value) || 0;

        const opsi = pilihanTenda.options[pilihanTenda.selectedIndex];
        const hargaTenda = Number(opsi.dataset.harga) || 0;

        const biayaCamping = orang * hargaCamping * malam;
        const biayaSewa = jumlah * hargaTenda * malam;
        const total = biayaCamping + biayaSewa;

        document.getElementById('jumlah_malam').textContent = malam + ' malam';
        document.getElementById('biaya_camping').textContent = rupiah(biayaCamping);
        document.getElementById('biaya_tenda').textContent = rupiah(biayaSewa);
        document.getElementById('total_biaya').textContent = rupiah(total);
    }

    // Memeriksa pilihan tenda
    function perbaruiPilihanTenda() {
        if (Number(jumlahTenda.value) > 0 && !pilihanTenda.value) {
            pilihanTenda.setCustomValidity('Pilih jenis tenda yang ingin disewa.');
        } else {
            pilihanTenda.setCustomValidity('');
        }
    }

    // Tombol cek ketersediaan
    document.getElementById('btnCekKetersediaan')
        .addEventListener('click', function () {

        const tanggalCheckin = checkin.value;
        const tanggalCheckout = checkout.value;
        const hasil = document.getElementById('hasilKetersediaan');

        if (!tanggalCheckin || !tanggalCheckout) {
            hasil.innerHTML = `
                <div class="alert alert-warning">
                    Silakan pilih tanggal check-in dan check-out terlebih dahulu.
                </div>
            `;
            return;
        }

        if (tanggalCheckout <= tanggalCheckin) {
            hasil.innerHTML = `
                <div class="alert alert-danger">
                    Tanggal check-out harus setelah tanggal check-in.
                </div>
            `;
            return;
        }

        const tombol = this;
        tombol.disabled = true;
        tombol.textContent = 'Memeriksa Ketersediaan...';

        hasil.innerHTML = `
            <div class="alert alert-info">
                Sedang memeriksa ketersediaan camping...
            </div>
        `;

        const url = `{{ route('reservasi.ketersediaan') }}?tanggal_checkin=${encodeURIComponent(tanggalCheckin)}&tanggal_checkout=${encodeURIComponent(tanggalCheckout)}`;

        fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        })
        .then(async response => {
            const contentType = response.headers.get('content-type');

            if (!contentType || !contentType.includes('application/json')) {
                throw new Error(
                    'Server mengirim halaman HTML, bukan JSON. Silakan login kembali atau periksa route.'
                );
            }

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Tanggal yang dipilih tidak valid.');
            }

            return data;
        })
        .then(data => {
            if (!data.success) {
                throw new Error(data.message || 'Ketersediaan tidak dapat diperiksa.');
            }

            let html = `
                <div class="ketersediaan-box">
                    <h5 class="text-success fw-bold mb-3">
                        Hasil Ketersediaan Camping
                    </h5>

                    <p class="mb-2">
                        <strong>Periode:</strong>
                        ${data.tanggal_checkin} sampai ${data.tanggal_checkout}
                    </p>

                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>Kapasitas area</span>
                        <strong>${data.kapasitas_area} orang</strong>
                    </div>

                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>Pengunjung sudah memesan</span>
                        <strong>${data.pengunjung_terpesan} orang</strong>
                    </div>

                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>Sisa kuota area</span>
                        <strong class="${data.sisa_kapasitas > 0 ? 'text-success' : 'text-danger'}">
                            ${data.sisa_kapasitas} orang
                        </strong>
                    </div>

                    <hr>

                    <h6 class="fw-bold">Ketersediaan Tenda</h6>
            `;

            if (data.tenda.length === 0) {
                html += `
                    <div class="alert alert-warning mb-0">
                        Belum ada jenis tenda yang tersedia.
                    </div>
                `;
            } else {
                data.tenda.forEach(item => {
                    html += `
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <span>${item.nama}</span>
                            <strong class="${item.sisa > 0 ? 'text-success' : 'text-danger'}">
                                ${item.sisa} unit (${item.status})
                            </strong>
                        </div>
                    `;
                });
            }

            html += `</div>`;

            hasil.innerHTML = html;
        })
        .catch(error => {
            hasil.innerHTML = `
                <div class="alert alert-danger">
                    ${error.message}
                </div>
            `;
        })
        .finally(() => {
            tombol.disabled = false;
            tombol.textContent = 'Cek Ketersediaan Camping';
        });
    });

    [checkin, checkout, pengunjung, pilihanTenda, jumlahTenda].forEach(elemen => {
        elemen.addEventListener('input', hitungBiaya);
        elemen.addEventListener('change', hitungBiaya);
    });

    jumlahTenda.addEventListener('input', perbaruiPilihanTenda);
    pilihanTenda.addEventListener('change', perbaruiPilihanTenda);

    hitungBiaya();
    perbaruiPilihanTenda();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
