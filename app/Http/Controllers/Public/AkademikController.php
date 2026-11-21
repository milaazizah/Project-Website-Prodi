<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Kurikulum; // Hubungkan ke model kurikulum database

class AkademikController extends Controller
{
    public function index()
    {
        $semesters = Kurikulum::orderBy('semester')->orderBy('kode')->get()
            ->groupBy('semester')
            ->map(fn ($g) => $g->map(fn ($m) => [
                'nama' => $m->nama,
                'kode' => $m->kode,
                'sks'  => $m->sks,
            ])->all())
            ->all();

        return view('public_pages.akademik', compact('semesters'));
    }
}
