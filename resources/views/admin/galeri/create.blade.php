@extends('layouts.admin')

@section('title', 'Tambah Galeri')
@section('heading', 'Tambah Galeri Wisata')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Form Tambah Galeri</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.galeri.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Judul Foto</label>
                <input type="text" name="judul" class="form-control"
                       value="{{ old('judul') }}" required>
                @error('judul')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi Foto</label>
                <textarea name="deskripsi" class="form-control"
                          rows="4">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Upload Foto</label>
                <input type="file" name="gambar" class="form-control"
                       accept="image/*" required>
                @error('gambar')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('admin.galeri.index') }}"
               class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
