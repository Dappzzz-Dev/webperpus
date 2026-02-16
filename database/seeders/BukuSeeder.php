<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $bukus = [
            [
                'judul' => 'Laskar Pelangi',
                'pengarang' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2005,
                'stok' => 5,
                'isbn' => '9789793062792',
                'kategori' => 'Fiksi',
                'deskripsi' => 'Novel tentang perjuangan anak-anak di Belitung',
            ],
            [
                'judul' => 'Bumi Manusia',
                'pengarang' => 'Pramoedya Ananta Toer',
                'penerbit' => 'Hasta Mitra',
                'tahun_terbit' => 1980,
                'stok' => 3,
                'isbn' => '9789799731234',
                'kategori' => 'Sejarah',
                'deskripsi' => 'Novel sejarah Indonesia',
            ],
            [
                'judul' => 'Ronggeng Dukuh Paruk',
                'pengarang' => 'Ahmad Tohari',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 1982,
                'stok' => 4,
                'isbn' => '9789792202182',
                'kategori' => 'Fiksi',
                'deskripsi' => 'Trilogi tentang kehidupan ronggeng',
            ],
            [
                'judul' => 'Matematika SMA Kelas X',
                'pengarang' => 'Tim Guru Indonesia',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => 2023,
                'stok' => 10,
                'isbn' => '9786024865429',
                'kategori' => 'Pelajaran',
                'deskripsi' => 'Buku pelajaran matematika',
            ],
            [
                'judul' => 'Fisika untuk SMA',
                'pengarang' => 'Marthen Kanginan',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => 2023,
                'stok' => 8,
                'isbn' => '9786024865436',
                'kategori' => 'Pelajaran',
                'deskripsi' => 'Buku pelajaran fisika',
            ],
            [
                'judul' => 'Bahasa Indonesia SMA',
                'pengarang' => 'Tim Kemdikbud',
                'penerbit' => 'Kemdikbud',
                'tahun_terbit' => 2024,
                'stok' => 12,
                'isbn' => '9786028319446',
                'kategori' => 'Pelajaran',
                'deskripsi' => 'Buku pelajaran Bahasa Indonesia',
            ],
            [
                'judul' => 'Sapiens',
                'pengarang' => 'Yuval Noah Harari',
                'penerbit' => 'KPG',
                'tahun_terbit' => 2018,
                'stok' => 6,
                'isbn' => '9786024811235',
                'kategori' => 'Sejarah',
                'deskripsi' => 'Riwayat Singkat Umat Manusia',
            ],
            [
                'judul' => 'Atomic Habits',
                'pengarang' => 'James Clear',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2019,
                'stok' => 7,
                'isbn' => '9786020633176',
                'kategori' => 'Self-Help',
                'deskripsi' => 'Cara Mudah dan Terbukti untuk Membentuk Kebiasaan Baik',
            ],
        ];

        foreach ($bukus as $buku) {
            Buku::create($buku);
        }
    }
}