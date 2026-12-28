<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wahana;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WahanaController extends Controller
{
    public function index()
    {
        $wahana = Wahana::latest()->get();

        return view('admin.wahana.index', compact('wahana'));
    }

    public function create()
    {
        return view('admin.wahana.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_wahana' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:tersedia,tidak tersedia',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')
                ->store('wahana', 'public');
        }

        Wahana::create($data);

        return redirect()->route('admin.wahana.index')
            ->with('success', 'Data wahana berhasil ditambahkan.');
    }

    public function edit(Wahana $wahana)
    {
        return view('admin.wahana.edit', compact('wahana'));
    }

    public function update(Request $request, Wahana $wahana)
    {
        $data = $request->validate([
            'nama_wahana' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:tersedia,tidak tersedia',
        ]);

        if ($request->hasFile('gambar')) {
            if ($wahana->gambar) {
                Storage::disk('public')->delete($wahana->gambar);
            }

            $data['gambar'] = $request->file('gambar')
                ->store('wahana', 'public');
        }

        $wahana->update($data);

        return redirect()->route('admin.wahana.index')
            ->with('success', 'Data wahana berhasil diperbarui.');
    }

    public function destroy(Wahana $wahana)
    {
        if ($wahana->gambar) {
            Storage::disk('public')->delete($wahana->gambar);
        }

        $wahana->delete();

        return redirect()->route('admin.wahana.index')
            ->with('success', 'Data wahana berhasil dihapus.');
    }
}
