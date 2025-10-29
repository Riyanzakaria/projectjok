<?php

namespace App\Http\Controllers;

use App\Models\MaterialType;
use App\Models\Pricing;
use App\Models\ServiceType;
use App\Models\VehicleCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // <-- Pastikan ini ada
use Illuminate\Support\Str; // <-- Tambahkan ini

class PricingController extends Controller
{
    public function index()
    {
        // 1. Ambil semua kategori untuk Tabs (urutkan berdasarkan ID agar konsisten)
        $vehicleCategories = VehicleCategory::orderBy('id')->get();

        // 2. Ambil semua jenis layanan umum (kecuali yang spesifik Bus di awal)
        $generalServiceTypes = ServiceType::whereNotIn('slug', [
                                    'jok-bus-seat-2-3',
                                    'jok-baru-bus-per-jok'
                                ])->orderBy('id')->get();

        // Ambil layanan spesifik bus
        $busServiceTypes = ServiceType::whereIn('slug', [
                                    'jok-bus-seat-2-3',
                                    'jok-baru-bus-per-jok'
                                ])->orderBy('id')->get();

        // 3. Ambil semua data harga dan ubah jadi format yang mudah dicari
        // Kuncinya akan jadi "kat_id-lay_id-bhn_id", contoh: "1-1-2"
        $allPricingsKeyed = Pricing::all()->keyBy(function ($item) {
            return $item->vehicle_category_id . '-' . $item->service_type_id . '-' . $item->material_type_id;
        });

        // 4. Siapkan data terstruktur untuk View (INI BAGIAN PENTING)
        $categoryData = [];
        foreach ($vehicleCategories as $category) {
            // ---> Ambil HANYA ID bahan yang MEMILIKI HARGA untuk KATEGORI INI <---
            $materialIdsForCategory = Pricing::where('vehicle_category_id', $category->id)
                                             ->distinct()
                                             ->pluck('material_type_id');

            // ---> Ambil data Model MaterialType HANYA untuk ID yang relevan <---
            $materialsForCategory = MaterialType::whereIn('id', $materialIdsForCategory)
                                                ->orderBy('id') // Urutkan kolom bahan berdasarkan ID
                                                ->get();

            // Tentukan layanan mana yang relevan untuk kategori ini
            $servicesForCategory = (Str::contains($category->slug, 'bus')) ? $busServiceTypes : $generalServiceTypes;

            // Simpan data spesifik kategori ini
            $categoryData[$category->slug] = [
                'category' => $category,
                'materials' => $materialsForCategory, // Ini hanya berisi bahan yg relevan
                'services' => $servicesForCategory,
            ];
        }

        // 5. Kirim semua data ke view
        return view('daftar-harga', compact(
            'vehicleCategories', // Untuk Tabs
            'categoryData',      // Data detail per kategori (bahan & layanan relevan)
            'allPricingsKeyed'   // Semua harga (untuk lookup cepat di view)
        ));
    }
}