<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AreaCamping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AreaCampingController extends Controller
{
    public function index()
    {
        $areaCamping = AreaCamping::latest()->get();

        return view('admin.area-camping.index', compact('areaCamping'));
    }

    public function create()
    {
        return view('admin.area-camping.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_area' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga_per_orang' => 'required|numeric|min:0',
            'kapasitas' => 'required|integer|min:1',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:tersedia,tidak tersedia',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')
                ->store('area-camping', 'public');
        }

        AreaCamping::create($data);

        return redirect()->route('admin.area-camping.index')
            ->with('success', 'Area camping berhasil ditambahkan.');
    }

    public function edit(AreaCamping $areaCamping)
    {
        return view('admin.area-camping.edit', compact('areaCamping'));
    }

    public function update(Request $request, AreaCamping $areaCamping)
    {
        $data = $request->validate([
            'nama_area' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga_per_orang' => 'required|numeric|min:0',
            'kapasitas' => 'required|integer|min:1',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:tersedia,tidak tersedia',
        ]);

        if ($request->hasFile('gambar')) {
            if ($areaCamping->gambar) {
                Storage::disk('public')->delete($areaCamping->gambar);
            }

            $data['gambar'] = $request->file('gambar')
                ->store('area-camping', 'public');
        }

        $areaCamping->update($data);

        return redirect()->route('admin.area-camping.index')
            ->with('success', 'Area camping berhasil diperbarui.');
    }

    public function destroy(AreaCamping $areaCamping)
    {
        if ($areaCamping->gambar) {
            Storage::disk('public')->delete($areaCamping->gambar);
        }

        $areaCamping->delete();

        return redirect()->route('admin.area-camping.index')
            ->with('success', 'Area camping berhasil dihapus.');
    }
}
