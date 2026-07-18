<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * DatabaseSeeder - titik masuk semua seeder.
 * Jalankan: php artisan migrate:fresh --seed
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class, // Harus dijalankan pertama (role & user)
            PoliSeeder::class,
            DiagnosaSeeder::class,
            ObatSeeder::class,
        ]);
    }
}
