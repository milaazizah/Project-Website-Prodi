<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnggotaGkm extends Model
{
    protected $fillable = ['dosen_id', 'jabatan'];

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class);
    }

    public function scopeUrutPrioritas($query)
    {
        return $query
            ->join('dosens', 'dosens.id', '=', 'anggota_gkms.dosen_id')
            ->orderByRaw("CASE anggota_gkms.jabatan WHEN 'Ketua' THEN 1 WHEN 'Sekretaris' THEN 2 ELSE 3 END")
            ->orderBy('dosens.nama')
            ->select('anggota_gkms.*');
    }
}