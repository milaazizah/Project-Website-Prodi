<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Berita; // Aktifkan nanti jika model Berita sudah dibuat
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    private const KATEGORI = ['Penelitian', 'Akademik', 'Kemahasiswaan'];

    public function index(Request $request)
    {
        $kategori = in_array($request->query('kategori'), self::KATEGORI, true)
            ? $request->query('kategori')
            : null;

        $beritas = Berita::query()
            ->when($kategori, fn ($q) => $q->where('kategori', $kategori))
            ->when($request->filled('q'), fn ($q) => $q->where('juduls', 'like', '%' . $request->q . '%'))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        // Galeri otomatis dari gambar berita terbaru
        $galeri = Berita::whereNotNull('gambar')->latest()->take(6)->get();

        return view('public_pages.berita.index', [
            'beritas'        => $beritas,
            'galeri'         => $galeri,
            'daftarKategori' => self::KATEGORI,
            'kategoriAktif'  => $kategori,
        ]);
    }

    public function show(Berita $berita)
    {
        $terkait = Berita::where('id', '!=', $berita->id)
            ->where('kategori', $berita->kategori)
            ->latest()->take(3)->get();

        $sebelumnya = Berita::where('id', '<', $berita->id)->orderByDesc('id')->first();
        $berikutnya = Berita::where('id', '>', $berita->id)->orderBy('id')->first();

        return view('public_pages.berita.show', compact('berita', 'terkait', 'sebelumnya', 'berikutnya'));
    }
}