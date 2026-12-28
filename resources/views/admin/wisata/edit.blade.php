@extends('layouts.admin')

@section('title', 'Edit Data Wisata')
@section('heading', 'Edit Data Wisata')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Form Edit Informasi Wisata</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.wisata.update', $wisata->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Wisata</label>
                <input type="text"
                       name="nama_wisata"
                       class="form-control"
                       value="{{ old('nama_wisata', $wisata->nama_wisata) }}"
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
                          required>{{ old('deskripsi', $wisata->deskripsi) }}</textarea>
                @error('deskripsi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text"
                       name="lokasi"
                       class="form-control"
                       value="{{ old('lokasi', $wisata->lokasi) }}">
                @error('lokasi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Jam Operasional</label>
                <input type="text"
                       name="jam_operasional"
                       class="form-control"
                       value="{{ old('jam_operasional', $wisata->jam_operasional) }}">
                @error('jam_operasional')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Wisata Saat Ini</label>
                @if($wisata->gambar)
                    <div class="mb-2">
                        <img src="{{ asset('storage/'.$wisata->gambar) }}"
                             width="180"
                             class="rounded"
                             alt="Gambar wisata">
                    </div>
                @else
                    <p class="text-muted">Belum ada gambar.</p>
                @endif

                <label class="form-label">Ganti Gambar (Opsional)</label>
                <input type="file"
                       name="gambar"
                       class="form-control"
                       accept="image/*">
                @error('gambar')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save"></i> Simpan Perubahan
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
