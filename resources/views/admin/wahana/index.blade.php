@extends('layouts.admin')

@section('title', 'Data Wahana')
@section('heading', 'Data Wahana')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold">Data Wahana Bukit Tirosoe</h4>
        <p class="text-muted mb-0">
            Kelola informasi dan harga wahana wisata.
        </p>
    </div>

    <a href="{{ route('admin.wahana.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Tambah Wahana
    </a>
</div>

@if($wahana->count() > 0)
<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-success">
            <tr>
                <th>No</th>
                <th>Nama Wahana</th>
                <th>Deskripsi</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($wahana as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>{{ $item->nama_wahana }}</td>

                <td>{{ $item->deskripsi }}</td>

                <td>
                    Rp{{ number_format($item->harga, 0, ',', '.') }}
                </td>

                <td>
                    @if($item->status == 'tersedia')
                        <span class="badge bg-success">Tersedia</span>
                    @else
                        <span class="badge bg-secondary">Tidak Tersedia</span>
                    @endif
                </td>

                <td>
                    @if($item->gambar)
                        <img src="{{ asset('storage/'.$item->gambar) }}"
                             width="80"
                             height="60"
                             style="object-fit: cover;"
                             class="rounded"
                             alt="Gambar wahana">
                    @else
                        <span class="text-muted">Tidak ada gambar</span>
                    @endif
                </td>

                <td>
                    <a href="{{ route('admin.wahana.edit', $item->id) }}"
                       class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i>
                    </a>

                    <form action="{{ route('admin.wahana.destroy', $item->id) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Yakin ingin menghapus wahana ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@else
<div class="text-center py-5">
    <i class="bi bi-ticket-perforated fs-1 text-success"></i>
    <h5 class="mt-3">Belum Ada Data Wahana</h5>
    <p class="text-muted">
        Silakan tambahkan data wahana Bukit Tirosoe.
    </p>
</div>
@endif
@endsection
