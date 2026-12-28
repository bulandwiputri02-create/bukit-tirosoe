<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    // Menampilkan semua reservasi
    public function index()
    {
        $reservasi = Reservasi::latest()->get();

        return view('admin.reservasi.index', compact('reservasi'));
    }

    // Melihat detail reservasi
    public function show(Reservasi $reservasi)
    {
        return view('admin.reservasi.show', compact('reservasi'));
    }

    // Mengubah status reservasi
    public function update(Request $request, Reservasi $reservasi)
    {
        $data = $request->validate([
            'status' => 'required|in:menunggu,dikonfirmasi,ditolak,selesai',
        ]);

        $reservasi->update($data);

        return redirect()->route('admin.reservasi.index')
            ->with('success', 'Status reservasi berhasil diperbarui.');
    }

    // Menghapus reservasi
    public function destroy(Reservasi $reservasi)
    {
        $reservasi->delete();

        return redirect()->route('admin.reservasi.index')
            ->with('success', 'Data reservasi berhasil dihapus.');
    }
}
