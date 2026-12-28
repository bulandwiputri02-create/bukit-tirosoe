<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TendaController extends Controller
{
    public function index()
    {
        $tenda = Tenda::latest()->get();

        return view('admin.tenda.index', compact('tenda'));
    }

    public function create()
    {
        return view('admin.tenda.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_tenda' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga_sewa' => 'required|numeric|min:0',
            'jumlah_stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:tersedia,tidak tersedia',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')
                ->store('tenda', 'public');
        }

        Tenda::create($data);

        return redirect()->route('admin.tenda.index')
            ->with('success', 'Data tenda berhasil ditambahkan.');
    }

    public function edit(Tenda $tenda)
    {
        return view('admin.tenda.edit', compact('tenda'));
    }

    public function update(Request $request, Tenda $tenda)
    {
        $data = $request->validate([
            'nama_tenda' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga_sewa' => 'required|numeric|min:0',
            'jumlah_stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:tersedia,tidak tersedia',
        ]);

        if ($request->hasFile('gambar')) {
            if ($tenda->gambar) {
                Storage::disk('public')->delete($tenda->gambar);
            }

            $data['gambar'] = $request->file('gambar')
                ->store('tenda', 'public');
        }

        $tenda->update($data);

        return redirect()->route('admin.tenda.index')
            ->with('success', 'Data tenda berhasil diperbarui.');
    }

    public function destroy(Tenda $tenda)
    {
        if ($tenda->gambar) {
            Storage::disk('public')->delete($tenda->gambar);
        }

        $tenda->delete();

        return redirect()->route('admin.tenda.index')
            ->with('success', 'Data tenda berhasil dihapus.');
    }
}
