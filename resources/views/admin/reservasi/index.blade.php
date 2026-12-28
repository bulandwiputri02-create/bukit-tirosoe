@extends('layouts.admin')

@section('title', 'Data Reservasi')
@section('heading', 'Data Reservasi Camping')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Daftar Reservasi Camping</h5>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Kode Reservasi</th>
                        <th>Nama Pengunjung</th>
                        <th>No. HP</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Jumlah Pengunjung</th>
                        <th>Jumlah Tenda</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($reservasi as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kode_reservasi }}</td>
                        <td>{{ $item->nama_pengunjung }}</td>
                        <td>{{ $item->no_hp }}</td>
                        <td>{{ $item->tanggal_checkin }}</td>
                        <td>{{ $item->tanggal_checkout }}</td>
                        <td>{{ $item->jumlah_pengunjung }} orang</td>
                        <td>{{ $item->jumlah_tenda }} unit</td>
                        <td>
                            @if ($item->status == 'menunggu')
                                <span class="badge bg-warning text-dark">Menunggu</span>
                            @elseif ($item->status == 'dikonfirmasi')
                                <span class="badge bg-success">Dikonfirmasi</span>
                            @elseif ($item->status == 'ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                            @elseif ($item->status == 'selesai')
                                <span class="badge bg-secondary">Selesai</span>
                            @else
                                <span class="badge bg-light text-dark">{{ $item->status }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.reservasi.show', $item->id) }}"
                               class="btn btn-info btn-sm mb-1">
                                Detail
                            </a>

                            <form action="{{ route('admin.reservasi.destroy', $item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus reservasi ini?')">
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
                        <td colspan="10" class="text-center text-muted">
                            Belum ada data reservasi camping.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
