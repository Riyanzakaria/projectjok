<?php

namespace Database\Seeders;

use App\Models\VehicleCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VehicleCategorySeeder extends Seeder
{
    public function run(): void
    {

        VehicleCategory::create([
            'name' => 'Mobil 2 Baris (Brio, Jazz)', // ID = 1
            'slug' => Str::slug('Mobil 2 Baris (Brio, Jazz)'),
            'description' => 'Contoh: Brio, Jazz, Agya, Ayla, dll.'
        ]);
        
        VehicleCategory::create([
            'name' => 'Mobil Pick Up 1 Baris (L300)', // ID = 2
            'slug' => Str::slug('Mobil Pick Up 1 Baris (L300)'),
            'description' => 'Contoh: L300, New Carry, dll.'
        ]);

        VehicleCategory::create([
            'name' => 'Mobil Besar 2 Baris (Strada)', // ID = 3
            'slug' => Str::slug('Mobil Besar 2 Baris (Strada)'),
            'description' => 'Contoh: Strada, Triton, Hilux Single Cabin, dll.'
        ]);
        
        VehicleCategory::create([
            'name' => 'Mobil Truk 1 Baris (Canter, Elf)', // ID = 4
            'slug' => Str::slug('Mobil Truk 1 Baris (Canter, Elf)'),
            'description' => 'Contoh: Canter, Elf, Dyna, dll.'
        ]);
        
        VehicleCategory::create([
            'name' => 'Mobil Besar 3 Baris (Fortuner, Pajero)', // ID = 5
            'slug' => Str::slug('Mobil Besar 3 Baris (Fortuner, Pajero)'),
            'description' => 'Contoh: Fortuner, Pajero, CRV, dll.'
        ]);
        
        VehicleCategory::create([
            'name' => 'Mobil HiAce', // ID = 6
            'slug' => Str::slug('Mobil HiAce'),
            'description' => 'Contoh: HiAce Commuter, Premio, dll.'
        ]);
        
        VehicleCategory::create([
            'name' => 'Mobil 3 Baris (Xpander, Ertiga)', // ID = 7
            'slug' => Str::slug('Mobil 3 Baris (Xpander, Ertiga)'),
            'description' => 'Contoh: Xpander, Ertiga, Avanza, Xenia, dll.'
        ]);
        
        VehicleCategory::create([
            'name' => 'Bus', // ID = 8
            'slug' => Str::slug('Bus'),
            'description' => 'Contoh: Big Bus, Medium Bus.'
        ]);
    }
}