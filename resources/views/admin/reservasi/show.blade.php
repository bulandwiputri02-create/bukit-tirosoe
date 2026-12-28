@extends('layouts.admin')

@section('title', 'Detail Reservasi')
@section('heading', 'Detail Reservasi Camping')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Informasi Reservasi</h5>
    </div>

    <div class="card-body">

        <table class="table table-bordered">
            <tr>
                <th width="30%">Kode Reservasi</th>
                <td>{{ $reservasi->kode_reservasi }}</td>
            </tr>
            <tr>
                <th>Nama Pengunjung</th>
                <td>{{ $reservasi->nama_pengunjung }}</td>
            </tr>
            <tr>
                <th>Nomor HP</th>
                <td>{{ $reservasi->no_hp }}</td>
            </tr>
            <tr>
                <th>Tanggal Check-in</th>
                <td>{{ $reservasi->tanggal_checkin }}</td>
            </tr>
            <tr>
                <th>Tanggal Check-out</th>
                <td>{{ $reservasi->tanggal_checkout }}</td>
            </tr>
            <tr>
                <th>Jumlah Pengunjung</th>
                <td>{{ $reservasi->jumlah_pengunjung }} orang</td>
            </tr>
            <tr>
                <th>Jumlah Tenda</th>
                <td>{{ $reservasi->jumlah_tenda }} unit</td>
            </tr>
            <tr>
                <th>Catatan</th>
                <td>{{ $reservasi->catatan ?? '-' }}</td>
            </tr>
            <tr>
                <th>Status Reservasi</th>
                <td>{{ ucfirst($reservasi->status) }}</td>
            </tr>
        </table>

        <hr>

        <h5 class="mb-3">Ubah Status Reservasi</h5>

        <form action="{{ route('admin.reservasi.update', $reservasi->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Status Reservasi</label>
                <select name="status" class="form-select" required>
                    <option value="menunggu"
                        {{ $reservasi->status == 'menunggu' ? 'selected' : '' }}>
                        Menunggu
                    </option>

                    <option value="dikonfirmasi"
                        {{ $reservasi->status == 'dikonfirmasi' ? 'selected' : '' }}>
                        Dikonfirmasi
                    </option>

                    <option value="ditolak"
                        {{ $reservasi->status == 'ditolak' ? 'selected' : '' }}>
                        Ditolak
                    </option>

                    <option value="selesai"
                        {{ $reservasi->status == 'selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">
                Simpan Status
            </button>

            <a href="{{ route('admin.reservasi.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </form>

    </div>
</div>
@endsection
