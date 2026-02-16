<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Anggota;

class AnggotaSeeder extends Seeder
{
    public function run(): void
    {
        $anggotas = [
            [
                'nama' => 'Adolf Huda',
                'kelas' => 'X IPS 1',
                'no_induk' => '2024001',
                'email' => 'adolf@gmail.com',
                'telepon' => '081234567890',
                'alamat' => 'Jl. Merdeka No. 10, Jakarta',
            ],
            [
                'nama' => 'Jepri Epstin',
                'kelas' => 'X IPA 2',
                'no_induk' => '2024002',
                'email' => 'jepri@gmail.com',
                'telepon' => '081234567891',
                'alamat' => 'Jl. Sudirman No. 20, Jakarta',
            ],
            [
                'nama' => 'Musol lini',
                'kelas' => 'XI IPS 1',
                'no_induk' => '2023001',
                'email' => 'musol@gmail.com',
                'telepon' => '081234567892',
                'alamat' => 'Jl. Diponegoro No. 15, Jakarta',
            ],
            [
                'nama' => 'Evi Dewi',
                'kelas' => 'XI IPA 1',
                'no_induk' => '2023002',
                'email' => 'dewi@gmail.com',
                'telepon' => '081234567893',
                'alamat' => 'Jl. Gatot Subroto No. 25, Jakarta',
            ],
            [
                'nama' => 'Joseph Rudi',
                'kelas' => 'XII IPA 1',
                'no_induk' => '2022001',
                'email' => 'rudi@gmail.com',
                'telepon' => '081234567894',
                'alamat' => 'Jl. Ahmad Yani No. 30, Jakarta',
            ],
        ];

        foreach ($anggotas as $anggota) {
            Anggota::create($anggota);
        }
    }
}