@extends('layouts.admin')

@section('title', 'Tambah Data Wisata')
@section('heading', 'Tambah Data Wisata')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Form Tambah Informasi Wisata</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.wisata.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Wisata</label>
                <input type="text"
                       name="nama_wisata"
                       class="form-control"
                       value="{{ old('nama_wisata') }}"
                       placeholder="Contoh: Bukit Tirosoe"
                       required>
                @error('nama_wisata')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi Wisata</label>
                <textarea name="deskripsi"
                          class="form-control"
                          rows="4"
                          placeholder="Masukkan deskripsi wisata"
                          required>{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text"
                       name="lokasi"
                       class="form-control"
                       value="{{ old('lokasi') }}"
                       placeholder="Desa Baebunta, Kabupaten Luwu Utara">
                @error('lokasi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Jam Operasional</label>
                <input type="text"
                       name="jam_operasional"
                       class="form-control"
                       value="{{ old('jam_operasional') }}"
                       placeholder="Contoh: 07.30–22.30 WITA">
                @error('jam_operasional')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Gambar Wisata</label>
                <input type="file"
                       name="gambar"
                       class="form-control"
                       accept="image/*">
                <small class="text-muted">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </small>
                @error('gambar')
                    <small class="text-danger d-block">{{ $message }}</small>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save"></i> Simpan Data
                </button>

                <a href="{{ route('admin.wisata.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>
@endsection
