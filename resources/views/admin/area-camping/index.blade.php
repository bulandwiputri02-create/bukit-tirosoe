@extends('layouts.admin')

@section('title', 'Data Area Camping')
@section('heading', 'Data Area Camping')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Area Camping</h5>
        <a href="{{ route('admin.area-camping.create') }}" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah Area
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Nama Area</th>
                        <th>Deskripsi</th>
                        <th>Harga/Orang</th>
                        <th>Kapasitas</th>
                        <th>Status</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($areaCamping as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_area }}</td>
                        <td>{{ $item->deskripsi }}</td>
                        <td>Rp{{ number_format($item->harga_per_orang, 0, ',', '.') }}</td>
                        <td>{{ $item->kapasitas }} orang</td>
                        <td>
                            @if ($item->status == 'tersedia')
                                <span class="badge bg-success">Tersedia</span>
                            @else
                                <span class="badge bg-danger">Tidak Tersedia</span>
                            @endif
                        </td>
                        <td>
                            @if ($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}"
                                     width="80" height="60"
                                     style="object-fit: cover;"
                                     alt="Gambar area camping">
                            @else
                                <span class="text-muted">Belum ada gambar</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.area-camping.edit', $item->id) }}"
                               class="btn btn-warning btn-sm mb-1">
                                Edit
                            </a>

                            <form action="{{ route('admin.area-camping.destroy', $item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus area camping ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            Belum ada data area camping.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
