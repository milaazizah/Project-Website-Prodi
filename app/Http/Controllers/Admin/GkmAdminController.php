<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnggotaGkm;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GkmAdminController extends Controller
{
    public const JABATAN = ['Ketua', 'Sekretaris', 'Anggota'];

    public function index(Request $request)
    {
        $daftar = AnggotaGkm::with('dosen')
            ->urutPrioritas()
            ->when($request->filled('q'), fn ($q) => $q->where('dosens.nama', 'like', '%' . $request->q . '%'))
            ->paginate(10)->withQueryString();

        return view('admin.gkm.index', compact('daftar'));
    }

    public function store(Request $request)
    {
        AnggotaGkm::create($this->validasi($request));
        return redirect()->route('admin.gkm.index')->with('success', 'Anggota GKM berhasil ditambahkan.');
    }

    private function validasi(Request $request, ?int $abaikanId = null): array
    {
        return $request->validate([
            'dosen_id' => ['required', 'exists:dosens,id', Rule::unique('anggota_gkms', 'dosen_id')->ignore($abaikanId)],
            'jabatan'  => 'required|in:' . implode(',', self::JABATAN),
        ]);
    }

    public function create()
    {
        $dosens = Dosen::whereDoesntHave('anggotaGkm')->orderBy('nama')->get();

        return view('admin.gkm.create', compact('dosens'));
    }

    public function edit(AnggotaGkm $anggota)
    {
        $dosens = Dosen::whereDoesntHave('anggotaGkm')
                    ->orWhere('id', $anggota->dosen_id)
                    ->orderBy('nama')->get();

        return view('admin.gkm.edit', compact('anggota', 'dosens'));
    }

    public function update(Request $request, AnggotaGkm $anggota)
    {
        $anggota->update($this->validasi($request, $anggota->id));
        return redirect()->route('admin.gkm.index')->with('success', 'Anggota GKM berhasil diperbarui.');
    }

    public function destroy(AnggotaGkm $anggota)
    {
        // Hanya mengeluarkan dari GKM. Data dan foto dosen tidak ikut terhapus.
        $anggota->delete();
        return redirect()->route('admin.gkm.index')->with('success', 'Dosen dikeluarkan dari GKM.');
    }
}