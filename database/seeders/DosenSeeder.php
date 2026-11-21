<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dosen;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        Dosen::insert([
            [
                'nama' => 'Dr. Ir. Kelautan, M.Si.',
                'bidang_keahlian' => 'Oseanografi Fisika',
                'email' => 'kelautan@untad.ac.id',
                'foto' => 'dosen/default.jpg'
            ],
            [
                'nama' => 'Prof. Dr. Bahari, M.Sc.',
                'bidang_keahlian' => 'Ekologi Laut & Pesisir',
                'email' => 'bahari@untad.ac.id',
                'foto' => 'dosen/default.jpg'
            ]
        ]);
    }
}