<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Mengembalikan tampilan home yang sudah dibuat sebelumnya
        return view('public_pages.home');
    }
}