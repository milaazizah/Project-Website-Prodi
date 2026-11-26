<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Akreditasi extends Model
{
    protected $fillable = ['judul', 'lembaga', 'peringkat', 'nomor_sk', 'tanggal', 'masa_berlaku', 'file', 'is_aktif'];

    protected $casts = ['tanggal' => 'date', 'is_aktif' => 'boolean'];
}