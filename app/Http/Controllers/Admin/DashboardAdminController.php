<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DashboardAdminController extends Controller
{
    public function index()
    {
        $total    = Berita::count();
        $perKat   = Berita::selectRaw('kategori, COUNT(*) as jumlah')->groupBy('kategori')->pluck('jumlah', 'kategori');
        $terbaru  = Berita::latest()->take(5)->get();
        

        return view('admin.dashboard', compact('total', 'perKat', 'terbaru'));
    }
}