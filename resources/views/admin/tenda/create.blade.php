@extends('layouts.admin')

@section('title', 'Tambah Tenda')
@section('heading', 'Tambah Data Tenda')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Form Tambah Tenda</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.tenda.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Tenda</label>
                <input type="text" name="nama_tenda" class="form-control"
                       value="{{ old('nama_tenda') }}" required>
                @error('nama_tenda')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Harga Sewa (Rp)</label>
                <input type="number" name="harga_sewa" class="form-control"
                       value="{{ old('harga_sewa') }}" min="0" required>
                @error('harga_sewa')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Stok</label>
                <input type="number" name="jumlah_stok" class="form-control"
                       value="{{ old('jumlah_stok') }}" min="0" required>
                @error('jumlah_stok')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="tersedia" {{ old('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="tidak tersedia" {{ old('status') == 'tidak tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                </select>
                @error('status')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Tenda</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
                @error('gambar')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('admin.tenda.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
