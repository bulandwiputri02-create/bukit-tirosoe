@extends('layouts.admin')

@section('title', 'Edit Wahana')
@section('heading', 'Edit Wahana')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Form Edit Wahana</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.wahana.update', $wahana->id) }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Wahana</label>
                <input type="text" name="nama_wahana"
                       class="form-control"
                       value="{{ old('nama_wahana', $wahana->nama_wahana) }}"
                       required>
                @error('nama_wahana')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi Wahana</label>
                <textarea name="deskripsi" class="form-control"
                          rows="4" required>{{ old('deskripsi', $wahana->deskripsi) }}</textarea>
                @error('deskripsi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Harga Wahana (Rp)</label>
                <input type="number" name="harga"
                       class="form-control"
                       min="0"
                       value="{{ old('harga', $wahana->harga) }}"
                       required>
                @error('harga')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Status Wahana</label>
                <select name="status" class="form-select" required>
                    <option value="tersedia"
                        {{ old('status', $wahana->status) == 'tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>

                    <option value="tidak tersedia"
                        {{ old('status', $wahana->status) == 'tidak tersedia' ? 'selected' : '' }}>
                        Tidak Tersedia
                    </option>
                </select>
                @error('status')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Wahana Saat Ini</label>

                @if($wahana->gambar)
                    <div class="mb-2">
                        <img src="{{ asset('storage/'.$wahana->gambar) }}"
                             width="180"
                             class="rounded"
                             alt="Gambar wahana">
                    </div>
                @else
                    <p class="text-muted">Belum ada gambar.</p>
                @endif

                <label class="form-label">Ganti Gambar (Opsional)</label>
                <input type="file" name="gambar"
                       class="form-control" accept="image/*">
                @error('gambar')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>

                <a href="{{ route('admin.wahana.index') }}"
                   class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
