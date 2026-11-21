<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;

class ProfilController extends Controller
{
    public function index()
    {
        return view('public_pages.profil'); // Buat file profil.blade.php nanti
    }
}
