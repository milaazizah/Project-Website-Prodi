<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BeritaAdminController extends Controller
{
    private const KATEGORI = ['Penelitian', 'Akademik', 'Kemahasiswaan'];

    public function index(Request $request)
    {
        $beritas = Berita::query()
            ->when($request->filled('q'), fn ($q) => $q->where('juduls', 'like', '%' . $request->q . '%'))
            ->when($request->filled('kategori'), fn ($q) => $q->where('kategori', $request->kategori))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Mengambil berita yang memiliki gambar untuk galeri (atau ganti sesuai Model Galeri Anda)
        $galeri = Berita::whereNotNull('gambar')->latest()->take(6)->get();

        return view('admin.berita.index', [
            'beritas'        => $beritas,
            'daftarKategori' => self::KATEGORI,
            'kategoriAktif'  => $request->query('kategori', ''),
            'galeri'         => $galeri, // <--- TAMBAHKAN BARIS INI!
        ]);
    }

    public function create()
    {
        return view('admin.berita.create', ['daftarKategori' => self::KATEGORI]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        $data['slug']   = $this->slugUnik($data['juduls']);
        $data['gambar'] = $request->hasFile('gambar')
            ? $request->file('gambar')->store('berita', 'public')
            : null;

        Berita::create($data);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan!');
    }

    public function edit(Berita $berita)
    {
        return view('admin.berita.edit', ['berita' => $berita, 'daftarKategori' => self::KATEGORI]);
    }

    public function update(Request $request, Berita $berita)
    {
        $data = $this->validasi($request);

        if ($data['juduls'] !== $berita->juduls) {
            $data['slug'] = $this->slugUnik($data['juduls'], $berita->id);
        }

        if ($request->hasFile('gambar')) {
            if ($berita->gambar) {
                Storage::disk('public')->delete($berita->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('berita', 'public');
        } else {
            unset($data['gambar']);   // tidak upload baru: pertahankan gambar lama
        }

        $berita->update($data);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui!');
    }

    public function destroy(Berita $berita)
    {
        if ($berita->gambar) {
            Storage::disk('public')->delete($berita->gambar);
        }
        $berita->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus!');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'juduls'   => 'required|string|max:255',
            'kategori' => 'required|in:' . implode(',', self::KATEGORI),
            'konten'   => 'required|string',
            'gambar'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
    }

    /** Slug unik: judul, judul-2, judul-3, ... (abaikan record sendiri saat edit) */
    private function slugUnik(string $judul, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($judul) ?: Str::lower(Str::random(8));
        $slug  = $dasar;
        $i     = 2;

        while (Berita::where('slug', $slug)->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))->exists()) {
            $slug = $dasar . '-' . $i++;
        }
        return $slug;
    }
}