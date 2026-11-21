<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $fillable = ['juduls', 'slug', 'kategori', 'konten', 'gambar'];
}