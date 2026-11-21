<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Dosen extends Model
{
    protected $fillable = ['nama', 'bidang_keahlian', 'email', 'foto'];

    /** URL foto; bila kosong atau file hilang, pakai avatar inisial. */
    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && $this->foto !== 'dosen/default.jpg'
            && Storage::disk('public')->exists($this->foto)) {
            return asset('storage/' . $this->foto);
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->nama)
             . '&background=1D8FA6&color=fff&size=220';
    }
}