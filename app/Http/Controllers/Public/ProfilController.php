<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Akreditasi;
use Illuminate\Support\Facades\Schema;

class ProfilController extends Controller
{
    public function index()
    {
        $semua = Schema::hasTable('akreditasis')
            ? Akreditasi::orderByDesc('is_aktif')->orderByDesc('tanggal')->get()
            : collect();

        return view('public_pages.profil', [
            'utama'   => $semua->first(),
            'riwayat' => $semua->skip(1)->values(),
        ]);
    }
}
