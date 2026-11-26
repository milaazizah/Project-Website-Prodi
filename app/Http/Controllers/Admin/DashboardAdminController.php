<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Dosen;
use App\Models\Kurikulum;
use Illuminate\Support\Facades\Schema;

class DashboardAdminController extends Controller
{
    /** Hitung jumlah data model opsional; null bila tabelnya belum ada. */
    private function hitung(string $model, string $tabel): ?int
    {
        return Schema::hasTable($tabel) ? $model::count() : null;
    }

    public function index()
    {
        $perKat = Berita::selectRaw('kategori, COUNT(*) as jumlah')
                    ->groupBy('kategori')->pluck('jumlah', 'kategori');

        return view('admin.dashboard', [
            'total'           => Berita::count(),
            'perKat'          => $perKat,
            'terbaru'         => Berita::latest()->take(5)->get(),
            'totalDosen'      => Dosen::count(),
            'dosenTerbaru'    => Dosen::latest()->take(5)->get(),
            'totalMatkul'     => Kurikulum::count(),
            'totalSks'        => (int) Kurikulum::sum('sks'),
            'totalFasilitas'  => $this->hitung(\App\Models\Fasilitas::class, 'fasilitas'),
            'totalAkreditasi' => $this->hitung(\App\Models\Akreditasi::class, 'akreditasis'),
            'totalGkm'        => $this->hitung(\App\Models\AnggotaGkm::class, 'anggota_gkms'),
            'totalDokumen'    => $this->hitung(\App\Models\DokumenMutu::class, 'dokumen_mutus'),
        ]);
    }
}