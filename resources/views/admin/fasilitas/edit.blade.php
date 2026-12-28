@extends('layouts.admin')

@section('title', 'Edit Fasilitas')
@section('heading', 'Edit Fasilitas')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Form Edit Fasilitas</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.fasilitas.update', ['fasilita' => $fasilitas->id]) }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Fasilitas</label>
                <input type="text"
                       name="nama_fasilitas"
                       class="form-control"
                       value="{{ old('nama_fasilitas', $fasilitas->nama_fasilitas) }}"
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
                          required>{{ old('deskripsi', $fasilitas->deskripsi) }}</textarea>
                @error('deskripsi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Status Fasilitas</label>
                <select name="status" class="form-select" required>
                    <option value="tersedia"
                        {{ old('status', $fasilitas->status) == 'tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>

                    <option value="tidak tersedia"
                        {{ old('status', $fasilitas->status) == 'tidak tersedia' ? 'selected' : '' }}>
                        Tidak Tersedia
                    </option>
                </select>
                @error('status')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Fasilitas Saat Ini</label>

                @if($fasilitas->gambar)
                    <div class="mb-2">
                        <img src="{{ asset('storage/'.$fasilitas->gambar) }}"
                             width="180"
                             class="rounded"
                             alt="Gambar fasilitas">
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

                <a href="{{ route('admin.fasilitas.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
