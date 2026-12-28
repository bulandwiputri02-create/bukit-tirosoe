@extends('layouts.admin')

@section('title', 'Edit Galeri')
@section('heading', 'Edit Galeri Wisata')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Form Edit Galeri</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.galeri.update', $galeri->id) }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Judul Foto</label>
                <input type="text" name="judul" class="form-control"
                       value="{{ old('judul', $galeri->judul) }}" required>
                @error('judul')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi Foto</label>
                <textarea name="deskripsi" class="form-control"
                          rows="4">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>
                @error('deskripsi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Foto Saat Ini</label>
                @if ($galeri->gambar)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $galeri->gambar) }}"
                             width="150" alt="Foto galeri">
                    </div>
                @else
                    <p class="text-muted">Belum ada foto.</p>
                @endif

                <label class="form-label">Ganti Foto (Opsional)</label>
                <input type="file" name="gambar" class="form-control"
                       accept="image/*">
                @error('gambar')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.galeri.index') }}"
               class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
