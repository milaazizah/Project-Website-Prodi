<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';   // wajib: pluralisasi otomatis Laravel salah untuk kata ini
    protected $fillable = ['nama', 'kategori', 'deskripsi', 'gambar'];
}