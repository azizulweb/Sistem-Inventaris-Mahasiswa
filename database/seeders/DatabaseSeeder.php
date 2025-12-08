<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\DataBarangSeeder;
use Database\Seeders\OrganisasiSeeder;
// use Database\Seeders\PeminjamanSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            OrganisasiSeeder::class,
            UserSeeder::class,
            DataBarangSeeder::class,
            PeminjamanSeeder::class,    
        ]);
    }
}
