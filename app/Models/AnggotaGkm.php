<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class AnggotaGkm extends Model
{
    protected $fillable = ['dosen_id', 'nama', 'keterangan', 'foto', 'jabatan'];

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class);
    }

    /** Nama tampil: dari dosen bila ada, kalau tidak dari isian manual. */
    public function getNamaTampilAttribute(): string
    {
        return $this->dosen->nama ?? $this->nama ?? '-';
    }

    public function getKeteranganTampilAttribute(): ?string
    {
        return $this->dosen ? $this->dosen->bidang_keahlian : $this->keterangan;
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->dosen) {
            return $this->dosen->foto_url;
        }
        if ($this->foto && Storage::disk('public')->exists($this->foto)) {
            return asset('storage/' . $this->foto);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->nama_tampil)
             . '&background=1D8FA6&color=fff&size=480';
    }

    /** Ketua, Sekretaris, lalu Anggota; sesama jabatan diurutkan abjad nama. */
    public function scopeUrutPrioritas($query)
    {
        return $query
            ->leftJoin('dosens', 'dosens.id', '=', 'anggota_gkms.dosen_id')
            ->orderByRaw("CASE anggota_gkms.jabatan
                WHEN 'Pengarah' THEN 1
                WHEN 'Penanggung Jawab' THEN 2
                WHEN 'Ketua' THEN 3
                WHEN 'Sekretaris' THEN 4
                ELSE 5 END")
            ->orderByRaw('COALESCE(dosens.nama, anggota_gkms.nama)')
            ->select('anggota_gkms.*');
    }
}