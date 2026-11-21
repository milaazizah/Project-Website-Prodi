<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kurikulum extends Model
{
    protected $fillable = ['semester', 'kode', 'nama', 'sks'];
}
