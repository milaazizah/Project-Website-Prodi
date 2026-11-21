<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DosenAdminController extends Controller
{
    public function index(Request $request)
    {
        $dosens = Dosen::query()
            ->when($request->filled('q'), function ($q) use ($request) {
                $kata = '%' . $request->q . '%';
                $q->where(fn ($w) => $w->where('nama', 'like', $kata)
                                       ->orWhere('bidang_keahlian', 'like', $kata)
                                       ->orWhere('email', 'like', $kata));
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.dosen.index', compact('dosens'));
    }

    public function create()
    {
        return view('admin.dosen.create');
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        $data['foto'] = $request->hasFile('foto')
            ? $request->file('foto')->store('dosen', 'public')
            : null;

        Dosen::create($data);

        return redirect()->route('admin.dosen.index')->with('success', 'Data dosen berhasil ditambahkan.');
    }

    public function edit(Dosen $dosen)
    {
        return view('admin.dosen.edit', compact('dosen'));
    }

    public function update(Request $request, Dosen $dosen)
    {
        $data = $this->validasi($request, $dosen->id);

        if ($request->hasFile('foto')) {
            $this->hapusFoto($dosen);
            $data['foto'] = $request->file('foto')->store('dosen', 'public');
        } else {
            unset($data['foto']);   // tidak upload baru: pertahankan foto lama
        }

        $dosen->update($data);

        return redirect()->route('admin.dosen.index')->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function destroy(Dosen $dosen)
    {
        $this->hapusFoto($dosen);
        $dosen->delete();

        return redirect()->route('admin.dosen.index')->with('success', 'Data dosen berhasil dihapus.');
    }

    private function validasi(Request $request, ?int $abaikanId = null): array
    {
        return $request->validate([
            'nama'            => 'required|string|max:255',
            'bidang_keahlian' => 'required|string|max:255',
            'email'           => ['required', 'email', 'max:255', Rule::unique('dosens', 'email')->ignore($abaikanId)],
            'foto'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
    }

    private function hapusFoto(Dosen $dosen): void
    {
        if ($dosen->foto && $dosen->foto !== 'dosen/default.jpg') {
            Storage::disk('public')->delete($dosen->foto);
        }
    }
}