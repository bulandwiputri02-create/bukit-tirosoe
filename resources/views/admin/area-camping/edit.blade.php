@extends('layouts.admin')

@section('title', 'Edit Area Camping')
@section('heading', 'Edit Area Camping')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Form Edit Area Camping</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.area-camping.update', $areaCamping->id) }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Area Camping</label>
                <input type="text"
                       name="nama_area"
                       class="form-control"
                       value="{{ old('nama_area', $areaCamping->nama_area) }}"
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
                          required>{{ old('deskripsi', $areaCamping->deskripsi) }}</textarea>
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
                       value="{{ old('harga_per_orang', $areaCamping->harga_per_orang) }}"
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
                       value="{{ old('kapasitas', $areaCamping->kapasitas) }}"
                       required>
                @error('kapasitas')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Status Area Camping</label>
                <select name="status" class="form-select" required>
                    <option value="tersedia"
                        {{ old('status', $areaCamping->status) == 'tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>

                    <option value="tidak tersedia"
                        {{ old('status', $areaCamping->status) == 'tidak tersedia' ? 'selected' : '' }}>
                        Tidak Tersedia
                    </option>
                </select>
                @error('status')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Area Camping Saat Ini</label>

                @if($areaCamping->gambar)
                    <div class="mb-2">
                        <img src="{{ asset('storage/'.$areaCamping->gambar) }}"
                             width="180"
                             class="rounded"
                             alt="Gambar area camping">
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

                <a href="{{ route('admin.area-camping.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
