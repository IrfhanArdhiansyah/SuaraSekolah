<?php

namespace Database\Seeders;

use App\Models\UnitPenanganan;
use Illuminate\Database\Seeder;

class UnitPenangananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $units = [
            [
                'nama_unit' => 'Sarpras',
                'deskripsi' => 'Sarana dan prasarana sekolah seperti ruang kelas, listrik, AC, dan fasilitas fisik.',
            ],
            [
                'nama_unit' => 'Tim Kebersihan',
                'deskripsi' => 'Kebersihan lingkungan sekolah, taman, kantin, dan sanitasi toilet.',
            ],
            [
                'nama_unit' => 'OSIS',
                'deskripsi' => 'Kegiatan siswa, ekstrakurikuler, lomba, dan acara sekolah.',
            ],
            [
                'nama_unit' => 'Guru & Kurikulum',
                'deskripsi' => 'Kegiatan belajar mengajar, jadwal pelajaran, dan mutu akademik.',
            ],
            [
                'nama_unit' => 'Tim IT Sekolah',
                'deskripsi' => 'Jaringan Wi-Fi, komputer laboratorium, proyektor, dan perangkat digital.',
            ],
            [
                'nama_unit' => 'Bimbingan Konseling (BK)',
                'deskripsi' => 'Kenyamanan belajar, konseling siswa, dan pembinaan karakter.',
            ],
        ];

        foreach ($units as $unit) {
            UnitPenanganan::firstOrCreate(
                ['nama_unit' => $unit['nama_unit']],
                ['deskripsi' => $unit['deskripsi']]
            );
        }
    }
}
