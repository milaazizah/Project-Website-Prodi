<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnggotaGkm;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class GkmAdminController extends Controller
{
    public const JABATAN = ['Pengarah', 'Penanggung Jawab', 'Ketua', 'Sekretaris', 'Anggota'];

    public function index(Request $request)
    {
        $daftar = AnggotaGkm::with('dosen')
            ->urutPrioritas()
            ->when($request->filled('q'), fn ($q) => $q->where(
                fn ($w) => $w->where('anggota_gkms.nama', 'like', '%' . $request->q . '%')
                             ->orWhereHas('dosen', fn ($d) => $d->where('nama', 'like', '%' . $request->q . '%'))
            ))
            ->paginate(10)->withQueryString();

        return view('admin.gkm.index', compact('daftar'));
    }

    public function create()
    {
        $dosens = Dosen::orderBy('nama')->get();

        return view('admin.gkm.create', compact('dosens'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('gkm', 'public');
        }
        AnggotaGkm::create($data);

        return redirect()->route('admin.gkm.index')->with('success', 'Anggota GKM berhasil ditambahkan.');
    }

    public function edit(AnggotaGkm $anggota)
    {
        $dosens = Dosen::orderBy('nama')->get();

        return view('admin.gkm.edit', compact('anggota', 'dosens'));
    }

    public function update(Request $request, AnggotaGkm $anggota)
    {
        $data = $this->validasi($request, $anggota->id);

        if ($request->hasFile('foto')) {
            if ($anggota->foto) {
                Storage::disk('public')->delete($anggota->foto);
            }
            $data['foto'] = $request->file('foto')->store('gkm', 'public');
        } else {
            unset($data['foto']);
        }
        $anggota->update($data);

        return redirect()->route('admin.gkm.index')->with('success', 'Anggota GKM berhasil diperbarui.');
    }

    public function destroy(AnggotaGkm $anggota)
    {
        if ($anggota->foto) {
            Storage::disk('public')->delete($anggota->foto);
        }
        $anggota->delete();

        return redirect()->route('admin.gkm.index')->with('success', 'Anggota dikeluarkan dari GKM.');
    }

    private function validasi(Request $request, ?int $abaikanId = null): array
    {
        return $request->validate([
            'dosen_id'   => ['nullable', 'exists:dosens,id', 'required_without:nama',
                            Rule::unique('anggota_gkms', 'dosen_id')->ignore($abaikanId)],
            'nama'       => 'nullable|required_without:dosen_id|string|max:255',
            'keterangan' => 'nullable|string|max:255',
            'foto'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'jabatan'    => 'required|in:' . implode(',', self::JABATAN),
        ]);
    }
}
