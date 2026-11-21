<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FasilitasAdminController extends Controller
{
    public const KATEGORI = ['Laboratorium', 'Peralatan', 'Ruang Kuliah', 'Lainnya'];

    public function index()
    {
        $daftar = Fasilitas::orderBy('kategori')->orderBy('nama')->paginate(10);
        return view('admin.fasilitas.index', compact('daftar'));
    }

    public function create()
    {
        return view('admin.fasilitas.create');
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['gambar'] = $request->hasFile('gambar')
            ? $request->file('gambar')->store('fasilitas', 'public') : null;

        Fasilitas::create($data);
        return redirect()->route('admin.fasilitas.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Fasilitas $fasilitas)
    {
        return view('admin.fasilitas.edit', compact('fasilitas'));
    }

    public function update(Request $request, Fasilitas $fasilitas)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            if ($fasilitas->gambar) Storage::disk('public')->delete($fasilitas->gambar);
            $data['gambar'] = $request->file('gambar')->store('fasilitas', 'public');
        } else {
            unset($data['gambar']);
        }

        $fasilitas->update($data);
        return redirect()->route('admin.fasilitas.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Fasilitas $fasilitas)
    {
        if ($fasilitas->gambar) Storage::disk('public')->delete($fasilitas->gambar);
        $fasilitas->delete();
        return redirect()->route('admin.fasilitas.index')->with('success', 'Fasilitas berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama'      => 'required|string|max:255',
            'kategori'  => 'required|in:' . implode(',', self::KATEGORI),
            'deskripsi' => 'nullable|string|max:2000',
            'gambar'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);
    }
}