<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\DokumenMutu;
use Illuminate\Support\Facades\Schema;

class MutuController extends Controller
{
    public function index()
    {
        $dokumen = DokumenMutu::orderBy('kategori')->orderByDesc('tahun')->orderBy('judul')
                    ->get()->groupBy('kategori');

        $pimpinan = collect();
        $anggota  = collect();
        if (Schema::hasTable('anggota_gkms')) {
            $semua    = \App\Models\AnggotaGkm::with('dosen')->urutPrioritas()->get();
            $pimpinan = $semua->where('jabatan', '!=', 'Anggota')->values();
            $anggota  = $semua->where('jabatan', 'Anggota')->values();
        }
        return view('public_pages.mutu', compact('dokumen', 'pimpinan', 'anggota'));
    }
}