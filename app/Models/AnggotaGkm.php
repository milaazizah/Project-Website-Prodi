<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AnggotaGkm extends Model
{
    protected $fillable = ['nama', 'jabatan', 'nip', 'email', 'foto', 'urutan'];

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && Storage::disk('public')->exists($this->foto)) {
            return asset('storage/' . $this->foto);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->nama)
             . '&background=1D8FA6&color=fff&size=480';
    }
}
