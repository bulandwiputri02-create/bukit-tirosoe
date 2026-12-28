@extends('layouts.admin')

@section('title', 'Data Wisata')
@section('heading', 'Data Wisata')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold">Data Wisata Bukit Tirosoe</h4>
        <p class="text-muted mb-0">
            Kelola informasi utama destinasi wisata.
        </p>
    </div>

    <a href="{{ route('admin.wisata.create') }}"
       class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Tambah Wisata
    </a>
</div>

@if($wisata->count() > 0)

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">

        <thead class="table-success">
            <tr>
                <th width="50">No</th>
                <th>Nama Wisata</th>
                <th>Lokasi</th>
                <th>Jam Operasional</th>
                <th>Gambar</th>
                <th width="160">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($wisata as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>{{ $item->nama_wisata }}</td>

                <td>{{ $item->lokasi }}</td>

                <td>{{ $item->jam_operasional }}</td>

                <td>
                    @if($item->gambar)
                        <img src="{{ asset('storage/'.$item->gambar) }}"
                             width="80"
                             height="60"
                             style="object-fit:cover;">
                    @else
                        <span class="text-muted">Tidak ada gambar</span>
                    @endif
                </td>

                <td>
                    <a href="{{ route('admin.wisata.edit', $item->id) }}"
                       class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i>
                    </a>

                    <form action="{{ route('admin.wisata.destroy', $item->id) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">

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
    <i class="bi bi-house-door fs-1 text-success"></i>
    <h5 class="mt-3">Belum Ada Data Wisata</h5>
    <p class="text-muted">
        Silakan tambahkan informasi wisata Bukit Tirosoe.
    </p>
</div>

@endif

@endsection
