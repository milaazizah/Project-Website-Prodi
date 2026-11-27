<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kurikulum;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KurikulumAdminController extends Controller
{
    public function index(Request $request)
    {
        $semester = (int) $request->query('semester');

        $matkuls = Kurikulum::query()
            ->when($semester >= 1 && $semester <= 8, fn ($q) => $q->where('semester', $semester))
            ->when($request->filled('q'), function ($q) use ($request) {
                $kata = '%' . $request->q . '%';
                $q->where(fn ($w) => $w->where('nama', 'like', $kata)->orWhere('kode', 'like', $kata));
            })
            ->orderBy('semester')
            ->orderBy('kode')
            ->paginate(15)
            ->withQueryString();

        // Ringkasan per semester (jumlah mata kuliah dan total SKS)
        $ringkasan = Kurikulum::selectRaw('semester, COUNT(*) as jumlah, SUM(sks) as total')
            ->groupBy('semester')->orderBy('semester')->get();

        return view('admin.kurikulum.index', [
            'matkuls'   => $matkuls,
            'ringkasan' => $ringkasan,
            'semester'  => $semester >= 1 && $semester <= 8 ? $semester : null,
        ]);
    }

    public function create()
    {
        return view('admin.kurikulum.create');
    }

    public function store(Request $request)
    {
        Kurikulum::create($this->validasi($request));

        return redirect()->route('admin.kurikulum.index')->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function edit(Kurikulum $kurikulum)
    {
        return view('admin.kurikulum.edit', compact('kurikulum'));
    }

    public function update(Request $request, Kurikulum $kurikulum)
    {
        $kurikulum->update($this->validasi($request, $kurikulum->id));

        return redirect()->route('admin.kurikulum.index')->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(Kurikulum $kurikulum)
    {
        $kurikulum->delete();

        return redirect()->route('admin.kurikulum.index')->with('success', 'Mata kuliah berhasil dihapus.');
    }

    private function validasi(Request $request, ?int $abaikanId = null): array
    {
        return $request->validate([
            'kode'     => ['required', 'string', 'max:50', Rule::unique('kurikulums', 'kode')->ignore($abaikanId)],
            'nama'     => 'required|string|max:255',
            'semester' => 'required|integer|between:1,8',
            'sks'      => 'required|integer|between:1,10',
        ]);
    }
}