<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            AnggotaSeeder::class,  // Anggota harus sebelum User!
            UserSeeder::class,
            BukuSeeder::class,
        ]);
    }
}