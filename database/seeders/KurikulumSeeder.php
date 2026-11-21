<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kurikulum;

class KurikulumSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Format: semester => [ [nama, kode, sks], ... ]  (DATA CONTOH)
        $data = [
            1 => [
                ['Pendidikan Agama', 'PCR412201', 2], ['Pancasila', 'PCR412202', 2],
                ['Bahasa Indonesia', 'PCR422202', 2], ['Bahasa Inggris 1', 'PCR422201', 2],
                ['Matematika Dasar', 'KLT432201', 2], ['Fisika Dasar', 'KLT432202', 2],
                ['Kimia Dasar', 'KLT432203', 2], ['Biologi Dasar', 'KLT432204', 2],
                ['Pengantar Ilmu Kelautan', 'KLT432205', 2], ['Praktikum Kimia Dasar', 'KLT432206', 1],
            ],
            2 => [
                ['Kewarganegaraan', 'PCR412203', 2], ['Statistika Dasar', 'KLT432207', 2],
                ['Oseanografi Umum', 'KLT432208', 3], ['Biologi Laut', 'KLT432209', 3],
                ['Praktikum Biologi Laut', 'KLT432210', 1], ['Kimia Laut', 'KLT432211', 3],
                ['Praktikum Kimia Laut', 'KLT432212', 1], ['Geologi Laut', 'KLT432213', 2],
                ['Ekologi Perairan', 'KLT432214', 3],
            ],
            3 => [
                ['Oseanografi Fisika', 'KLT432301', 3], ['Praktikum Oseanografi Fisika', 'KLT432302', 1],
                ['Ekologi Laut Tropis', 'KLT432303', 3], ['Planktonologi', 'KLT432304', 3],
                ['Praktikum Planktonologi', 'KLT432305', 1], ['Sedimentologi Laut', 'KLT432306', 2],
                ['Meteorologi Maritim', 'KLT432307', 2], ['Sistem Informasi Geografis', 'KLT432308', 3],
            ],
            4 => [
                ['Gelombang dan Pasang Surut', 'KLT432401', 3], ['Ekosistem Terumbu Karang', 'KLT432402', 3],
                ['Ekosistem Mangrove dan Lamun', 'KLT432403', 3], ['Ikhtiologi', 'KLT432404', 3],
                ['Penginderaan Jauh Kelautan', 'KLT432405', 3], ['Praktikum Penginderaan Jauh', 'KLT432406', 1],
                ['Metode Penelitian Kelautan', 'KLT432407', 2],
            ],
            5 => [
                ['Pengelolaan Wilayah Pesisir Terpadu', 'KLT432501', 3], ['Konservasi Sumber Daya Laut', 'KLT432502', 3],
                ['Pencemaran Laut', 'KLT432503', 3], ['Akuakultur', 'KLT432504', 3],
                ['Pemodelan Numerik Laut', 'KLT432505', 3], ['Teknik Survei dan Pemetaan Laut', 'KLT432506', 2],
                ['Mata Kuliah Pilihan 1', 'KLT432507', 2],
            ],
            6 => [
                ['Mitigasi Bencana Pesisir', 'KLT432601', 2], ['Ekonomi Sumber Daya Pesisir', 'KLT432602', 2],
                ['Hukum dan Kebijakan Kelautan', 'KLT432603', 2], ['Bioteknologi Kelautan', 'KLT432604', 3],
                ['Praktik Kerja Lapang', 'KLT432605', 2], ['Seminar Proposal', 'KLT432606', 2],
                ['Mata Kuliah Pilihan 2', 'KLT432607', 3], ['Mata Kuliah Pilihan 3', 'KLT432608', 2],
            ],
            7 => [
                ['Kuliah Kerja Nyata (KKN)', 'PCR432701', 3], ['Kewirausahaan Kelautan', 'KLT432701', 2],
                ['Etika Profesi', 'KLT432702', 2], ['Mata Kuliah Pilihan 4', 'KLT432703', 3],
                ['Penelitian Skripsi', 'KLT432704', 4],
            ],
            8 => [
                ['Seminar Hasil', 'KLT432801', 2], ['Skripsi', 'KLT432802', 6],
                ['Ujian Komprehensif', 'KLT432803', 2],
            ],
        ];

        foreach ($data as $semester => $daftar) {
            foreach ($daftar as [$nama, $kode, $sks]) {
                Kurikulum::updateOrCreate(
                    ['kode' => $kode],
                    ['semester' => $semester, 'nama' => $nama, 'sks' => $sks]
                );
            }
        }
    }
}
