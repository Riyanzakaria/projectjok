{{-- resources/views/daftar-harga.blade.php --}}

@extends('layouts.app')

@section('title', 'Daftar Harga Layanan')

{{-- Tambahkan style untuk animasi fade-in sederhana --}}
@push('styles')
<style>
    .animate-fadeIn { animation: fadeIn 0.5s ease-out; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    /* Style untuk sticky header/column jika diperlukan */
    .sticky-col { position: sticky; left: 0; z-index: 10; background-color: inherit; } /* Kolom Layanan */
    .sticky-th { position: sticky; top: 0; z-index: 20; } /* Header Tabel */
</style>
@endpush

@section('content')

    {{-- HEADER HALAMAN (Tetap sama) --}}
    <div class="bg-gray-900 text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Daftar Harga Layanan</h1>
            <p class="text-lg md:text-xl text-gray-300">Transparan, kompetitif, dan sesuai dengan kualitas bahan.</p>
        </div>
    </div>

    {{-- KONTEN DAFTAR HARGA (KOLOM & BARIS DINAMIS) --}}
    @if($vehicleCategories->isNotEmpty())
        <div class="container mx-auto px-4 py-16" x-data="{ tab: '{{ $vehicleCategories->first()->slug }}' }">

            {{-- Tombol Tabs (DINAMIS) --}}
            <div class="flex flex-wrap justify-center border-b border-gray-200 mb-12">
                @foreach($vehicleCategories as $category)
                    <button @click="tab = '{{ $category->slug }}'"
                            :class="tab === '{{ $category->slug }}' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                            class="py-4 px-6 font-semibold text-lg border-b-4 focus:outline-none transition duration-300 whitespace-nowrap">
                        {{-- Nama kategori sedikit dipendekkan untuk tab --}}
                        {{ Str::before($category->name, ' (') }}
                    </button>
                @endforeach
            </div>

            {{-- Konten Tabs (DINAMIS) --}}
            @foreach($vehicleCategories as $category)
                {{-- Ambil data spesifik untuk kategori ini dari $categoryData --}}
                @php
                    $currentCategoryData = $categoryData[$category->slug] ?? null; // Gunakan null coalescing
                    if (!$currentCategoryData) continue; // Lewati jika data tidak ada

                    // ---> Ini adalah daftar bahan YANG RELEVAN SAJA untuk kategori ini <---
                    $materials = $currentCategoryData['materials'];
                    $services = $currentCategoryData['services'];
                @endphp

                {{-- Kontainer untuk setiap tab, gunakan x-show --}}
                <div x-show="tab === '{{ $category->slug }}'" class="animate-fadeIn" style="display: none;">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2 text-center">{{ $category->name }}</h3>
                    <p class="text-gray-600 text-center mb-8">{{ $category->description }}</p>

                    {{-- Hanya tampilkan tabel jika ada bahan yang relevan untuk kategori ini --}}
                    @if($materials->isNotEmpty())
                        <div class="overflow-x-auto bg-white rounded-lg shadow-xl relative"> {{-- Tambah relative --}}
                            <table class="w-full table-auto min-w-[800px]">
                                <thead class="bg-gray-100 border-b border-gray-300 sticky-th"> {{-- Sticky header --}}
                                    <tr>
                                        {{-- Kolom Layanan dibuat sticky --}}
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider sticky-col bg-gray-100">Layanan</th>

                                        {{-- ---> KOLOM BAHAN DINAMIS (HANYA YANG RELEVAN) <--- --}}
                                        @foreach($materials as $material)
                                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                                {{ $material->name }}
                                            </th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    {{-- ---> BARIS LAYANAN DINAMIS (HANYA YANG RELEVAN) <--- --}}
                                    @foreach($services as $service)
                                        @php
                                            // Cek apakah ada setidaknya satu harga untuk layanan ini di bahan yang relevan
                                            $hasPriceForService = false;
                                            foreach ($materials as $material) { // Loop hanya pada bahan relevan
                                                $key = $category->id . '-' . $service->id . '-' . $material->id;
                                                if (isset($allPricingsKeyed[$key])) {
                                                    $hasPriceForService = true;
                                                    break;
                                                }
                                            }
                                        @endphp

                                        {{-- Hanya tampilkan baris jika ada harga untuk layanan ini --}}
                                        @if($hasPriceForService)
                                            <tr>
                                                {{-- Kolom Layanan dibuat sticky --}}
                                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-800 sticky-col bg-white">{{ $service->name }}</td>

                                                {{-- ---> SEL HARGA DINAMIS (HANYA UNTUK BAHAN RELEVAN) <--- --}}
                                                @foreach($materials as $material)
                                                    <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                                        @php
                                                            $key = $category->id . '-' . $service->id . '-' . $material->id;
                                                        @endphp

                                                        @if(isset($allPricingsKeyed[$key]))
                                                            Rp {{ number_format($allPricingsKeyed[$key]->price, 0, ',', '.') }}
                                                        @else
                                                            - {{-- Tampilkan strip jika bahan relevan tapi tak ada harga layanan ini --}}
                                                        @endif
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        {{-- Tampilan jika kategori ini sama sekali tidak punya data harga --}}
                        <div class="text-center p-10 bg-white rounded-lg shadow-xl">
                             <p class="text-gray-600">Tidak ada data harga detail yang tersedia untuk kategori ini.</p>
                        </div>
                    @endif
                </div>
            @endforeach

        </div>
    @else
        {{-- Tampilan jika tidak ada data kategori sama sekali --}}
        <div class="container mx-auto px-4 py-16 text-center">
            <p class="text-gray-600 text-lg">Data kategori harga belum tersedia.</p>
        </div>
    @endif

@endsection

{{-- Tambahkan script untuk memastikan Alpine.js berjalan setelah DOM siap --}}
@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        // Logika JS tambahan bisa ditaruh di sini jika perlu
    });
</script>
@endpush