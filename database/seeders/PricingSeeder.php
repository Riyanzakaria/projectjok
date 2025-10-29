<?php

namespace Database\Seeders;

use App\Models\Pricing;
use Illuminate\Database\Seeder;

class PricingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // --------------------------------------------------------------------
        // ID Kategori Mobil:
        // 1: Mobil 2 Baris (Brio, Jazz)
        // 2: Pick Up 1 Baris (L300)
        // 3: Besar 2 Baris (Strada)
        // 4: Truk 1 Baris (Canter, Elf)
        // 5: Besar 3 Baris (Fortuner, Pajero)
        // 6: HiAce
        // 7: Mobil 3 Baris (Xpander, Ertiga)
        // 8: Bus
        // --------------------------------------------------------------------
        // ID Jenis Layanan:
        // 1: Jok, 2: Plafon, 3: Karpet, 4: Jok Bus Seat 2-3, 5: Jok Baru Bus (Per Jok),
        // 6: Dek Pintu Tipis, 7: Dek Pintu Tebal, 8: Headrest, 9: Dinding,
        // 10: Cover Jok, 11: Doortrim
        // --------------------------------------------------------------------
        // ID Jenis Bahan:
        // 1: Oscar, 2: Cherokee, 3: Myo, 4: Lederlux, 5: MBTech Camaro,
        // 6: MBTech Superior, 7: MBTech Carrera, 8: AP Force, 9: Total
        // --------------------------------------------------------------------

        // === KATEGORI 1: Mobil 2 Baris (Brio, Jazz) === ID=1
        Pricing::create(['vehicle_category_id' => 1, 'service_type_id' => 1, 'material_type_id' => 1, 'price' => 1300000]); // Jok Oscar
        Pricing::create(['vehicle_category_id' => 1, 'service_type_id' => 1, 'material_type_id' => 2, 'price' => 1700000]); // Jok Cherokee
        Pricing::create(['vehicle_category_id' => 1, 'service_type_id' => 1, 'material_type_id' => 3, 'price' => 1700000]); // Jok Myo
        Pricing::create(['vehicle_category_id' => 1, 'service_type_id' => 1, 'material_type_id' => 4, 'price' => 2800000]); // Jok Lederlux
        Pricing::create(['vehicle_category_id' => 1, 'service_type_id' => 1, 'material_type_id' => 5, 'price' => 2000000]); // Jok MBTech Camaro
        Pricing::create(['vehicle_category_id' => 1, 'service_type_id' => 1, 'material_type_id' => 6, 'price' => 2000000]); // Jok MBTech Superior
        Pricing::create(['vehicle_category_id' => 1, 'service_type_id' => 1, 'material_type_id' => 7, 'price' => 2800000]); // Jok MBTech Carrera
        Pricing::create(['vehicle_category_id' => 1, 'service_type_id' => 1, 'material_type_id' => 8, 'price' => 1700000]); // Jok AP Force
        Pricing::create(['vehicle_category_id' => 1, 'service_type_id' => 1, 'material_type_id' => 9, 'price' => 2000000]); // Jok Total
        Pricing::create(['vehicle_category_id' => 1, 'service_type_id' => 2, 'material_type_id' => 1, 'price' => 700000]); // Plafon Oscar
        Pricing::create(['vehicle_category_id' => 1, 'service_type_id' => 3, 'material_type_id' => 1, 'price' => 450000]); // Karpet Oscar
        Pricing::create(['vehicle_category_id' => 1, 'service_type_id' => 10, 'material_type_id' => 1, 'price' => 700000]); // Cover Jok Oscar
        Pricing::create(['vehicle_category_id' => 1, 'service_type_id' => 10, 'material_type_id' => 2, 'price' => 1100000]); // Cover Jok Cherokee
        Pricing::create(['vehicle_category_id' => 1, 'service_type_id' => 11, 'material_type_id' => 1, 'price' => 300000]); // Doortrim Oscar

        // === KATEGORI 2: Mobil Pick Up 1 Baris (L300) === ID=2
        Pricing::create(['vehicle_category_id' => 2, 'service_type_id' => 1, 'material_type_id' => 1, 'price' => 700000]);  // Jok Oscar
        Pricing::create(['vehicle_category_id' => 2, 'service_type_id' => 1, 'material_type_id' => 2, 'price' => 900000]);  // Jok Cherokee
        Pricing::create(['vehicle_category_id' => 2, 'service_type_id' => 1, 'material_type_id' => 3, 'price' => 900000]);  // Jok Myo
        Pricing::create(['vehicle_category_id' => 2, 'service_type_id' => 1, 'material_type_id' => 4, 'price' => 1600000]); // Jok Lederlux
        Pricing::create(['vehicle_category_id' => 2, 'service_type_id' => 1, 'material_type_id' => 5, 'price' => 1100000]); // Jok MBTech Camaro
        Pricing::create(['vehicle_category_id' => 2, 'service_type_id' => 1, 'material_type_id' => 6, 'price' => 1100000]); // Jok MBTech Superior
        Pricing::create(['vehicle_category_id' => 2, 'service_type_id' => 1, 'material_type_id' => 7, 'price' => 1600000]); // Jok MBTech Carrera
        Pricing::create(['vehicle_category_id' => 2, 'service_type_id' => 1, 'material_type_id' => 8, 'price' => 900000]);  // Jok AP Force
        Pricing::create(['vehicle_category_id' => 2, 'service_type_id' => 1, 'material_type_id' => 9, 'price' => 1100000]); // Jok Total
        Pricing::create(['vehicle_category_id' => 2, 'service_type_id' => 3, 'material_type_id' => 1, 'price' => 250000]); // Karpet Oscar
        Pricing::create(['vehicle_category_id' => 2, 'service_type_id' => 6, 'material_type_id' => 1, 'price' => 150000]); // Dek Pintu Tipis Oscar
        Pricing::create(['vehicle_category_id' => 2, 'service_type_id' => 7, 'material_type_id' => 1, 'price' => 300000]); // Dek Pintu Tebal Oscar
        Pricing::create(['vehicle_category_id' => 2, 'service_type_id' => 8, 'material_type_id' => 1, 'price' => 200000]); // Headrest Oscar

        // === KATEGORI 3: Mobil Besar 2 Baris (Strada) === ID=3
        Pricing::create(['vehicle_category_id' => 3, 'service_type_id' => 1, 'material_type_id' => 1, 'price' => 1500000]); // Jok Oscar
        Pricing::create(['vehicle_category_id' => 3, 'service_type_id' => 1, 'material_type_id' => 2, 'price' => 1900000]); // Jok Cherokee
        Pricing::create(['vehicle_category_id' => 3, 'service_type_id' => 1, 'material_type_id' => 3, 'price' => 1900000]); // Jok Myo
        Pricing::create(['vehicle_category_id' => 3, 'service_type_id' => 1, 'material_type_id' => 4, 'price' => 3000000]); // Jok Lederlux
        Pricing::create(['vehicle_category_id' => 3, 'service_type_id' => 1, 'material_type_id' => 5, 'price' => 2200000]); // Jok MBTech Camaro
        Pricing::create(['vehicle_category_id' => 3, 'service_type_id' => 1, 'material_type_id' => 6, 'price' => 2200000]); // Jok MBTech Superior
        Pricing::create(['vehicle_category_id' => 3, 'service_type_id' => 1, 'material_type_id' => 7, 'price' => 3000000]); // Jok MBTech Carrera
        Pricing::create(['vehicle_category_id' => 3, 'service_type_id' => 1, 'material_type_id' => 8, 'price' => 1900000]); // Jok AP Force
        Pricing::create(['vehicle_category_id' => 3, 'service_type_id' => 1, 'material_type_id' => 9, 'price' => 2200000]); // Jok Total
        Pricing::create(['vehicle_category_id' => 3, 'service_type_id' => 2, 'material_type_id' => 1, 'price' => 800000]); // Plafon Oscar
        Pricing::create(['vehicle_category_id' => 3, 'service_type_id' => 3, 'material_type_id' => 1, 'price' => 500000]); // Karpet Oscar

        // === KATEGORI 4: Mobil Truk 1 Baris (Canter, Elf) === ID=4
        Pricing::create(['vehicle_category_id' => 4, 'service_type_id' => 1, 'material_type_id' => 1, 'price' => 1300000]); // Jok Oscar
        Pricing::create(['vehicle_category_id' => 4, 'service_type_id' => 1, 'material_type_id' => 2, 'price' => 1600000]); // Jok Cherokee
        Pricing::create(['vehicle_category_id' => 4, 'service_type_id' => 1, 'material_type_id' => 3, 'price' => 1600000]); // Jok Myo
        Pricing::create(['vehicle_category_id' => 4, 'service_type_id' => 1, 'material_type_id' => 4, 'price' => 2600000]); // Jok Lederlux
        Pricing::create(['vehicle_category_id' => 4, 'service_type_id' => 1, 'material_type_id' => 5, 'price' => 1900000]); // Jok MBTech Camaro
        Pricing::create(['vehicle_category_id' => 4, 'service_type_id' => 1, 'material_type_id' => 6, 'price' => 1900000]); // Jok MBTech Superior
        Pricing::create(['vehicle_category_id' => 4, 'service_type_id' => 1, 'material_type_id' => 7, 'price' => 2600000]); // Jok MBTech Carrera
        Pricing::create(['vehicle_category_id' => 4, 'service_type_id' => 1, 'material_type_id' => 8, 'price' => 1600000]); // Jok AP Force
        Pricing::create(['vehicle_category_id' => 4, 'service_type_id' => 1, 'material_type_id' => 9, 'price' => 1900000]); // Jok Total
        Pricing::create(['vehicle_category_id' => 4, 'service_type_id' => 2, 'material_type_id' => 1, 'price' => 800000]); // Plafon Oscar
        Pricing::create(['vehicle_category_id' => 4, 'service_type_id' => 9, 'material_type_id' => 1, 'price' => 600000]); // Dinding Oscar
        Pricing::create(['vehicle_category_id' => 4, 'service_type_id' => 8, 'material_type_id' => 1, 'price' => 200000]); // Headrest Oscar

        // === KATEGORI 5: Mobil Besar 3 Baris (Fortuner, Pajero) === ID=5
        Pricing::create(['vehicle_category_id' => 5, 'service_type_id' => 1, 'material_type_id' => 1, 'price' => 1900000]); // Jok Oscar
        Pricing::create(['vehicle_category_id' => 5, 'service_type_id' => 1, 'material_type_id' => 2, 'price' => 2500000]); // Jok Cherokee
        Pricing::create(['vehicle_category_id' => 5, 'service_type_id' => 1, 'material_type_id' => 3, 'price' => 2500000]); // Jok Myo
        Pricing::create(['vehicle_category_id' => 5, 'service_type_id' => 1, 'material_type_id' => 4, 'price' => 4000000]); // Jok Lederlux
        Pricing::create(['vehicle_category_id' => 5, 'service_type_id' => 1, 'material_type_id' => 5, 'price' => 2800000]); // Jok MBTech Camaro
        Pricing::create(['vehicle_category_id' => 5, 'service_type_id' => 1, 'material_type_id' => 6, 'price' => 2800000]); // Jok MBTech Superior
        Pricing::create(['vehicle_category_id' => 5, 'service_type_id' => 1, 'material_type_id' => 7, 'price' => 4000000]); // Jok MBTech Carrera
        Pricing::create(['vehicle_category_id' => 5, 'service_type_id' => 1, 'material_type_id' => 8, 'price' => 2500000]); // Jok AP Force
        Pricing::create(['vehicle_category_id' => 5, 'service_type_id' => 1, 'material_type_id' => 9, 'price' => 2800000]); // Jok Total
        Pricing::create(['vehicle_category_id' => 5, 'service_type_id' => 2, 'material_type_id' => 1, 'price' => 1000000]); // Plafon Oscar
        Pricing::create(['vehicle_category_id' => 5, 'service_type_id' => 3, 'material_type_id' => 1, 'price' => 600000]); // Karpet Oscar

        // === KATEGORI 6: Mobil HiAce === ID=6
        Pricing::create(['vehicle_category_id' => 6, 'service_type_id' => 1, 'material_type_id' => 1, 'price' => 3000000]); // Jok Oscar
        Pricing::create(['vehicle_category_id' => 6, 'service_type_id' => 1, 'material_type_id' => 2, 'price' => 3800000]); // Jok Cherokee
        Pricing::create(['vehicle_category_id' => 6, 'service_type_id' => 1, 'material_type_id' => 3, 'price' => 3800000]); // Jok Myo
        Pricing::create(['vehicle_category_id' => 6, 'service_type_id' => 1, 'material_type_id' => 4, 'price' => 6500000]); // Jok Lederlux
        Pricing::create(['vehicle_category_id' => 6, 'service_type_id' => 1, 'material_type_id' => 5, 'price' => 4500000]); // Jok MBTech Camaro
        Pricing::create(['vehicle_category_id' => 6, 'service_type_id' => 1, 'material_type_id' => 6, 'price' => 4500000]); // Jok MBTech Superior
        Pricing::create(['vehicle_category_id' => 6, 'service_type_id' => 1, 'material_type_id' => 7, 'price' => 6500000]); // Jok MBTech Carrera
        Pricing::create(['vehicle_category_id' => 6, 'service_type_id' => 1, 'material_type_id' => 8, 'price' => 3800000]); // Jok AP Force
        Pricing::create(['vehicle_category_id' => 6, 'service_type_id' => 1, 'material_type_id' => 9, 'price' => 4500000]); // Jok Total
        Pricing::create(['vehicle_category_id' => 6, 'service_type_id' => 2, 'material_type_id' => 1, 'price' => 1300000]); // Plafon Oscar
        Pricing::create(['vehicle_category_id' => 6, 'service_type_id' => 3, 'material_type_id' => 1, 'price' => 800000]); // Karpet Oscar

        // === KATEGORI 7: Mobil 3 Baris (Xpander, Ertiga) === ID=7
        Pricing::create(['vehicle_category_id' => 7, 'service_type_id' => 1, 'material_type_id' => 1, 'price' => 1600000]); // Jok Oscar
        Pricing::create(['vehicle_category_id' => 7, 'service_type_id' => 1, 'material_type_id' => 2, 'price' => 2200000]); // Jok Cherokee
        Pricing::create(['vehicle_category_id' => 7, 'service_type_id' => 1, 'material_type_id' => 3, 'price' => 2200000]); // Jok Myo
        Pricing::create(['vehicle_category_id' => 7, 'service_type_id' => 1, 'material_type_id' => 4, 'price' => 3700000]); // Jok Lederlux
        Pricing::create(['vehicle_category_id' => 7, 'service_type_id' => 1, 'material_type_id' => 5, 'price' => 2500000]); // Jok MBTech Camaro
        Pricing::create(['vehicle_category_id' => 7, 'service_type_id' => 1, 'material_type_id' => 6, 'price' => 2500000]); // Jok MBTech Superior
        Pricing::create(['vehicle_category_id' => 7, 'service_type_id' => 1, 'material_type_id' => 7, 'price' => 3700000]); // Jok MBTech Carrera
        Pricing::create(['vehicle_category_id' => 7, 'service_type_id' => 1, 'material_type_id' => 8, 'price' => 2200000]); // Jok AP Force
        Pricing::create(['vehicle_category_id' => 7, 'service_type_id' => 1, 'material_type_id' => 9, 'price' => 2500000]); // Jok Total
        Pricing::create(['vehicle_category_id' => 7, 'service_type_id' => 2, 'material_type_id' => 1, 'price' => 900000]); // Plafon Oscar
        Pricing::create(['vehicle_category_id' => 7, 'service_type_id' => 3, 'material_type_id' => 1, 'price' => 550000]); // Karpet Oscar

        // === KATEGORI 8: Bus === ID=8
        // Layanan: Jok Bus Seat 2-3 (ID=4) - Tersedia semua bahan
        Pricing::create(['vehicle_category_id' => 8, 'service_type_id' => 4, 'material_type_id' => 1, 'price' => 1300000]); // Oscar
        Pricing::create(['vehicle_category_id' => 8, 'service_type_id' => 4, 'material_type_id' => 2, 'price' => 1500000]); // Cherokee
        Pricing::create(['vehicle_category_id' => 8, 'service_type_id' => 4, 'material_type_id' => 3, 'price' => 1500000]); // Myo
        Pricing::create(['vehicle_category_id' => 8, 'service_type_id' => 4, 'material_type_id' => 4, 'price' => 2500000]); // Lederlux
        Pricing::create(['vehicle_category_id' => 8, 'service_type_id' => 4, 'material_type_id' => 5, 'price' => 1700000]); // MBTech Camaro
        Pricing::create(['vehicle_category_id' => 8, 'service_type_id' => 4, 'material_type_id' => 6, 'price' => 1700000]); // MBTech Superior
        Pricing::create(['vehicle_category_id' => 8, 'service_type_id' => 4, 'material_type_id' => 7, 'price' => 2500000]); // MBTech Carrera
        Pricing::create(['vehicle_category_id' => 8, 'service_type_id' => 4, 'material_type_id' => 8, 'price' => 1500000]); // AP Force
        Pricing::create(['vehicle_category_id' => 8, 'service_type_id' => 4, 'material_type_id' => 9, 'price' => 1700000]); // Total
        // Layanan: Jok Baru Bus (Per Jok) (ID=5) - Hanya Oscar
        Pricing::create(['vehicle_category_id' => 8, 'service_type_id' => 5, 'material_type_id' => 1, 'price' => 1300000]); // Oscar (Harga Per Jok)
    }
}