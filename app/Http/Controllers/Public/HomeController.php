<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Dosen;
use App\Models\Fasilitas;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
     public function index()
    {
        $akreditasi = Schema::hasTable('akreditasis')
            ? \App\Models\Akreditasi::orderByDesc('is_aktif')->orderByDesc('tanggal')->value('peringkat')
            : null;

        return view('public_pages.home', [
            'beritas'    => Berita::latest()->take(3)->get(),
            'fasilitas'  => Fasilitas::latest()->take(3)->get(),
            'akreditasi' => $akreditasi,
            'totalDosen' => Dosen::count(),
        ]);
    }
}