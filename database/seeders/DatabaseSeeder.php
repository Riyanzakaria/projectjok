<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema; // <-- WAJIB TAMBAHKAN INI

// Impor semua model Anda
use App\Models\Pricing;
use App\Models\Portfolio;
use App\Models\VehicleCategory;
use App\Models\ServiceType;
use App\Models\MaterialType;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Nonaktifkan pengecekan kunci asing
        Schema::disableForeignKeyConstraints();

        // 2. Kosongkan tabel (truncate) dalam urutan yang benar
        // Mulai dari tabel "anak" (yang memiliki foreign key)
        Pricing::truncate();
        Portfolio::truncate();
        
        // Baru kosongkan tabel "induk" (yang direferensikan)
        VehicleCategory::truncate();
        ServiceType::truncate();
        MaterialType::truncate();
        
        // 3. Aktifkan kembali pengecekan kunci asing
        Schema::enableForeignKeyConstraints();

        // 4. Panggil semua seeder Anda
        $this->call([
            VehicleCategorySeeder::class,
            ServiceTypeSeeder::class,
            MaterialTypeSeeder::class,
            PricingSeeder::class,
            // (Kita bisa tambahkan PortfolioSeeder di sini nanti)
        ]);
    }
}