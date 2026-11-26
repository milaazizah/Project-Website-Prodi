<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Akreditasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AkreditasiAdminController extends Controller
{
    public function index()
    {
        $akreditasis = Akreditasi::orderByDesc('is_aktif')->orderByDesc('tanggal')->get();
        return view('admin.akreditasi.index', compact('akreditasis'));
    }

    public function create()
    {
        return view('admin.akreditasi.create');
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request, true);
        $data['file']     = $request->file('file')->store('akreditasi', 'public');
        $data['is_aktif'] = $request->boolean('is_aktif');

        if ($data['is_aktif']) Akreditasi::query()->update(['is_aktif' => false]);
        Akreditasi::create($data);

        return redirect()->route('admin.akreditasi.index')->with('success', 'SK akreditasi berhasil ditambahkan.');
    }

    public function edit(Akreditasi $akreditasi)
    {
        return view('admin.akreditasi.edit', compact('akreditasi'));
    }

    public function update(Request $request, Akreditasi $akreditasi)
    {
        $data = $this->validasi($request, false);
        $data['is_aktif'] = $request->boolean('is_aktif');

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($akreditasi->file);
            $data['file'] = $request->file('file')->store('akreditasi', 'public');
        } else {
            unset($data['file']);
        }

        if ($data['is_aktif']) Akreditasi::where('id', '!=', $akreditasi->id)->update(['is_aktif' => false]);
        $akreditasi->update($data);

        return redirect()->route('admin.akreditasi.index')->with('success', 'SK akreditasi berhasil diperbarui.');
    }

    public function destroy(Akreditasi $akreditasi)
    {
        Storage::disk('public')->delete($akreditasi->file);
        $akreditasi->delete();

        return redirect()->route('admin.akreditasi.index')->with('success', 'SK akreditasi berhasil dihapus.');
    }

    private function validasi(Request $request, bool $wajibFile): array
    {
        return $request->validate([
            'judul'        => 'required|string|max:255',
            'lembaga'      => 'required|string|max:100',
            'peringkat'    => 'nullable|string|max:50',
            'nomor_sk'     => 'nullable|string|max:255',
            'tanggal'      => 'required|date|before_or_equal:today',
            'masa_berlaku' => 'nullable|string|max:100',
            'file'         => ($wajibFile ? 'required' : 'nullable') . '|file|mimes:pdf|max:10240',
        
        ]);
    }
}