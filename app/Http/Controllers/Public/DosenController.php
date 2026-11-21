<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Dosen;

class DosenController extends Controller
{
    public function index()
    {
        // Mengambil semua data dosen dari database
        $dosens = Dosen::all();
        
        // Mengirim data ke view responsif Bootstrap yang sudah dibuat
        return view('public_pages.dosen', compact('dosens'));
    }
}
