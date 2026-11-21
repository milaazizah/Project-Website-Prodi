<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;

class FasilitasController extends Controller
{
    public function index()
    {
        $daftar = Fasilitas::orderBy('kategori')->orderBy('nama')->get()->groupBy('kategori');
        return view('public_pages.fasilitas', compact('daftar'));
    }
}