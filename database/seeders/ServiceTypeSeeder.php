<?php

namespace Database\Seeders;

use App\Models\ServiceType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ServiceType::create(['name' => 'Jok', 'slug' => Str::slug('Jok')]); // ID = 1
        ServiceType::create(['name' => 'Plafon', 'slug' => Str::slug('Plafon')]); // ID = 2
        ServiceType::create(['name' => 'Karpet', 'slug' => Str::slug('Karpet')]); // ID = 3
        ServiceType::create(['name' => 'Jok Bus Seat 2-3', 'slug' => Str::slug('Jok Bus Seat 2-3')]); // ID = 4
        ServiceType::create(['name' => 'Jok Baru Bus (Per Jok)', 'slug' => Str::slug('Jok Baru Bus (Per Jok)')]); // ID = 5
        ServiceType::create(['name' => 'Dek Pintu Tipis', 'slug' => Str::slug('Dek Pintu Tipis')]); // ID = 6 (Pick Up)
        ServiceType::create(['name' => 'Dek Pintu Tebal', 'slug' => Str::slug('Dek Pintu Tebal')]); // ID = 7 (Pick Up)
        ServiceType::create(['name' => 'Headrest', 'slug' => Str::slug('Headrest')]); // ID = 8 (Pick Up, Truk?) - Harga Satuan
        ServiceType::create(['name' => 'Dinding', 'slug' => Str::slug('Dinding')]); // ID = 9 (Truk)
        ServiceType::create(['name' => 'Cover Jok', 'slug' => Str::slug('Cover Jok')]); // ID = 10 (Mobil 2 Baris)
        ServiceType::create(['name' => 'Doortrim', 'slug' => Str::slug('Doortrim')]); // ID = 11 (Mobil 2 Baris)
    }
}