<?php

namespace Database\Seeders;

use App\Models\MaterialType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MaterialTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Daftar ini mencakup SEMUA bahan dari 10 gambar Anda
        MaterialType::create(['name' => 'Oscar', 'slug' => Str::slug('Oscar')]);                         // ID = 1
        MaterialType::create(['name' => 'Cherokee', 'slug' => Str::slug('Cherokee')]);                   // ID = 2
        MaterialType::create(['name' => 'Myo', 'slug' => Str::slug('Myo')]);                            // ID = 3
        MaterialType::create(['name' => 'Lederlux', 'slug' => Str::slug('Lederlux')]);                   // ID = 4
        MaterialType::create(['name' => 'MBTech Camaro', 'slug' => Str::slug('MBTech Camaro')]);         // ID = 5
        MaterialType::create(['name' => 'MBTech Superior', 'slug' => Str::slug('MBTech Superior')]);     // ID = 6
        MaterialType::create(['name' => 'MBTech Carrera', 'slug' => Str::slug('MBTech Carrera')]);       // ID = 7
        MaterialType::create(['name' => 'AP Force', 'slug' => Str::slug('AP Force')]);                    // ID = 8
        MaterialType::create(['name' => 'Total', 'slug' => Str::slug('Total')]);                        // ID = 9
    }
}