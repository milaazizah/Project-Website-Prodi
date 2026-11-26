<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class DokumenMutu extends Model
{
    protected $fillable = ['judul', 'kategori', 'tahun', 'deskripsi', 'file'];

    public function getUkuranAttribute(): string
    {
        if (!Storage::disk('public')->exists($this->file)) return '-';
        $kb = Storage::disk('public')->size($this->file) / 1024;
        return $kb >= 1024 ? number_format($kb / 1024, 1) . ' MB' : round($kb) . ' KB';
    }
}
