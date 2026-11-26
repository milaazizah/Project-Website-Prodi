<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DokumenMutu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumenMutuAdminController extends Controller
{
    public const KATEGORI = [
        'Kebijakan Mutu', 'Manual Mutu', 'Standar Mutu', 'SOP',
        'Formulir', 'Laporan AMI & RTM', 'Survei Kepuasan', 'Lainnya',
    ];

    public function index(Request $request)
    {
        $daftar = DokumenMutu::query()
            ->when($request->filled('q'), fn ($q) => $q->where('judul', 'like', '%' . $request->q . '%'))
            ->orderBy('kategori')->orderByDesc('tahun')
            ->paginate(10)->withQueryString();

        return view('admin.dokumen-mutu.index', compact('daftar'));
    }

    public function create()
    {
        return view('admin.dokumen-mutu.create');
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request, true);
        $data['file'] = $request->file('file')->store('mutu', 'public');

        DokumenMutu::create($data);
        return redirect()->route('admin.dokumen-mutu.index')->with('success', 'Dokumen berhasil diunggah.');
    }

    public function edit(DokumenMutu $dokumen)
    {
        return view('admin.dokumen-mutu.edit', compact('dokumen'));
    }

    public function update(Request $request, DokumenMutu $dokumen)
    {
        $data = $this->validasi($request, false);

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($dokumen->file);
            $data['file'] = $request->file('file')->store('mutu', 'public');
        } else {
            unset($data['file']);
        }

        $dokumen->update($data);
        return redirect()->route('admin.dokumen-mutu.index')->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(DokumenMutu $dokumen)
    {
        Storage::disk('public')->delete($dokumen->file);
        $dokumen->delete();
        return redirect()->route('admin.dokumen-mutu.index')->with('success', 'Dokumen berhasil dihapus.');
    }

    private function validasi(Request $request, bool $wajibFile): array
    {
        return $request->validate([
            'judul'     => 'required|string|max:255',
            'kategori'  => 'required|in:' . implode(',', self::KATEGORI),
            'tahun'     => 'nullable|integer|between:2000,2100',
            'deskripsi' => 'nullable|string|max:1000',
            'file'      => ($wajibFile ? 'required' : 'nullable') . '|file|mimes:pdf|max:10240',
        ]);
    }
}