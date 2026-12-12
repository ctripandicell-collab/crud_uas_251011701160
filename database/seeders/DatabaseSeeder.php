<?php

namespace Database\Seeders;

use App\Models\Hewan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            ['name' => 'Wahyudin (251011701160)', 'password' => 'admin123']
        );

        User::updateOrCreate(
            ['username' => '251011701160'],
            ['name' => 'Wahyudin', 'password' => 'wahyudin123']
        );

        $data = [
            ['Mimi', 'Kucing', 2, 'Budi Santoso', 'Persia'],
            ['Bruno', 'Anjing', 4, 'Siti Aminah', 'Golden Retriever'],
            ['Kicau', 'Burung', 1, 'Andi Wijaya', 'Lovebird'],
            ['Cotton', 'Kelinci', 2, 'Dewi Lestari', 'Holland Lop'],
            ['Rex', 'Anjing', 3, 'Rudi Hartono', 'Siberian Husky'],
            ['Luna', 'Kucing', 1, 'Rina Marlina', 'Anggora'],
            ['Greeny', 'Reptil', 5, 'Fajar Nugroho', 'Iguana Hijau'],
            ['Nemo', 'Ikan', 1, 'Maya Putri', 'Ikan Badut'],
        ];

        foreach ($data as [$nama, $jenis, $usia, $pemilik, $ras]) {
            Hewan::firstOrCreate(
                ['nama_hewan' => $nama, 'pemilik' => $pemilik],
                ['jenis' => $jenis, 'usia' => $usia, 'ras_spesies' => $ras]
            );
        }
    }
}
