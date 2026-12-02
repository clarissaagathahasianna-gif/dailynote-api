<?php

namespace Database\Seeders;

use App\Models\Catatan;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['Belajar Flutter', 'Mempelajari RESTful API', '2026-11-25', 'Kuliah'],
            ['Tugas Database', 'Mengerjakan latihan SQL', '2026-11-25', 'Tugas'],
            ['Olahraga Pagi', 'Jogging selama 30 menit', '2026-11-26', 'Pribadi'],
            ['Rapat Kelompok', 'Membahas tugas akhir', '2026-11-27', 'Kuliah'],
            ['Belanja Bulanan', 'Membeli kebutuhan kos', '2026-11-28', 'Pribadi'],
        ];

        foreach ($rows as [$judul, $isi, $tanggal, $kategori]) {
            Catatan::create(compact('judul', 'isi', 'tanggal', 'kategori'));
        }
    }
}
