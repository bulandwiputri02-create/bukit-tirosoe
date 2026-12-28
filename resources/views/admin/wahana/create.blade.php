@extends('layouts.admin')

@section('title', 'Tambah Wahana')
@section('heading', 'Tambah Wahana')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Form Tambah Wahana</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.wahana.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Wahana</label>
                <input type="text" name="nama_wahana"
                       class="form-control"
                       value="{{ old('nama_wahana') }}"
                       placeholder="Contoh: Flying Fox" required>
                @error('nama_wahana')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi Wahana</label>
                <textarea name="deskripsi" class="form-control"
                          rows="4" required>{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Harga Wahana (Rp)</label>
                <input type="number" name="harga"
                       class="form-control"
                       value="{{ old('harga') }}"
                       min="0" required>
                @error('harga')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Status Wahana</label>
                <select name="status" class="form-select" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="tersedia"
                        {{ old('status') == 'tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>
                    <option value="tidak tersedia"
                        {{ old('status') == 'tidak tersedia' ? 'selected' : '' }}>
                        Tidak Tersedia
                    </option>
                </select>
                @error('status')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Gambar Wahana</label>
                <input type="file" name="gambar"
                       class="form-control" accept="image/*">
                <small class="text-muted">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </small>
                @error('gambar')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save"></i> Simpan Wahana
                </button>

                <a href="{{ route('admin.wahana.index') }}"
                   class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
