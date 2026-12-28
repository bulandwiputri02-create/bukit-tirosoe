@extends('layouts.admin')

@section('title', 'Tambah Fasilitas')
@section('heading', 'Tambah Fasilitas')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Form Tambah Fasilitas</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.fasilitas.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Fasilitas</label>
                <input type="text"
                       name="nama_fasilitas"
                       class="form-control"
                       value="{{ old('nama_fasilitas') }}"
                       placeholder="Contoh: Gazebo"
                       required>
                @error('nama_fasilitas')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi Fasilitas</label>
                <textarea name="deskripsi"
                          class="form-control"
                          rows="4"
                          placeholder="Masukkan deskripsi fasilitas"
                          required>{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Status Fasilitas</label>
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
                <label class="form-label">Gambar Fasilitas</label>
                <input type="file"
                       name="gambar"
                       class="form-control"
                       accept="image/*">
                <small class="text-muted">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </small>
                @error('gambar')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save"></i> Simpan Fasilitas
                </button>

                <a href="{{ route('admin.fasilitas.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
