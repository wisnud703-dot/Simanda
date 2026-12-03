<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleAndPermissionSeeder::class,
            ProfilDesaSeeder::class,
            PendudukSeeder::class,
            UserSeeder::class,
            JenisSuratSeeder::class,
            LokasiGisSeeder::class,
            KontenDesaSeeder::class,
            BeritaGaleriSeeder::class,
        ]);
    }
}
