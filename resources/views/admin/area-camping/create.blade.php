@extends('layouts.admin')

@section('title', 'Tambah Area Camping')
@section('heading', 'Tambah Area Camping')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Form Tambah Area Camping</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.area-camping.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Area Camping</label>
                <input type="text"
                       name="nama_area"
                       class="form-control"
                       value="{{ old('nama_area') }}"
                       placeholder="Contoh: Area Camping Bukit Tirosoe"
                       required>
                @error('nama_area')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi Area Camping</label>
                <textarea name="deskripsi"
                          class="form-control"
                          rows="4"
                          placeholder="Masukkan deskripsi area camping"
                          required>{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Harga per Orang (Rp)</label>
                <input type="number"
                       name="harga_per_orang"
                       class="form-control"
                       min="0"
                       value="{{ old('harga_per_orang') }}"
                       placeholder="Contoh: 25000"
                       required>
                @error('harga_per_orang')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kapasitas Pengunjung</label>
                <input type="number"
                       name="kapasitas"
                       class="form-control"
                       min="1"
                       value="{{ old('kapasitas') }}"
                       placeholder="Masukkan kapasitas pengunjung"
                       required>
                @error('kapasitas')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Status Area Camping</label>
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
                <label class="form-label">Gambar Area Camping</label>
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
                    <i class="bi bi-save"></i> Simpan Area Camping
                </button>

                <a href="{{ route('admin.area-camping.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
