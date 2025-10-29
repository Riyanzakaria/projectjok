{{-- resources/views/portofolio.blade.php --}}

@extends('layouts.app')

@section('title', 'Portofolio Hasil Kerja')

@section('content')

    {{-- HEADER HALAMAN --}}
    <div class="bg-gray-900 text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Portofolio Kami</h1>
            <p class="text-lg md:text-xl text-gray-300">Kumpulan hasil pengerjaan terbaik kami.</p>
        </div>
    </div>

    {{-- KONTEN GALERI (DENGAN MODAL) --}}
    {{-- 
        x-data="{ showModal: false, modalImage: '' }"
        @keydown.escape.window="showModal = false"
    --}}
    <div class="container mx-auto px-4 py-16" 
         x-data="{ showModal: false, modalImage: '' }"
         @keydown.escape.window="showModal = false">
        
        {{-- Grid Galeri --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            
            {{-- Contoh Gambar 1 (Ganti URL gambarnya nanti) --}}
            <div @click="showModal = true; modalImage = 'https://images.unsplash.com/photo-1519245659620-e8c915f9d7d4?w=600&h=400&fit=crop'"
                 class="group bg-white rounded-lg shadow-lg overflow-hidden cursor-pointer transition duration-300 hover:shadow-2xl hover:-translate-y-2">
                <div class="overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1519245659620-e8c915f9d7d4?w=600&h=400&fit=crop" 
                         alt="Portofolio Jok Mobil" 
                         class="w-full h-64 object-cover transition duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition duration-300 flex items-center justify-center">
                        <i data-lucide="zoom-in" class="w-12 h-12 text-white opacity-0 group-hover:opacity-100 transition duration-300"></i>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Jok Custom Pajero</h3>
                    <p class="text-indigo-600 font-semibold">Kategori: Jok Mobil</p>
                </div>
            </div>

            {{-- Contoh Gambar 2 --}}
            <div @click="showModal = true; modalImage = 'https://images.unsplash.com/photo-1621295201084-3652e27c00e1?w=600&h=400&fit=crop'"
                 class="group bg-white rounded-lg shadow-lg overflow-hidden cursor-pointer transition duration-300 hover:shadow-2xl hover:-translate-y-2">
                <div class="overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1621295201084-3652e27c00e1?w=600&h=400&fit=crop" 
                         alt="Portofolio Plafon Mobil" 
                         class="w-full h-64 object-cover transition duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition duration-300 flex items-center justify-center">
                        <i data-lucide="zoom-in" class="w-12 h-12 text-white opacity-0 group-hover:opacity-100 transition duration-300"></i>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Plafon Bintang HiAce</h3>
                    <p class="text-indigo-600 font-semibold">Kategori: Plafon</p>
                </div>
            </div>

            {{-- Contoh Gambar 3 --}}
            <div @click="showModal = true; modalImage = 'https://images.unsplash.com/photo-1563273930-369434ea9ade?w=600&h=400&fit=crop'"
                 class="group bg-white rounded-lg shadow-lg overflow-hidden cursor-pointer transition duration-300 hover:shadow-2xl hover:-translate-y-2">
                <div class="overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1563273930-369434ea9ade?w=600&h=400&fit=crop" 
                         alt="Portofolio Karpet Mobil" 
                         class="w-full h-64 object-cover transition duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition duration-300 flex items-center justify-center">
                        <i data-lucide="zoom-in" class="w-12 h-12 text-white opacity-0 group-hover:opacity-100 transition duration-300"></i>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Karpet Dasar Peredam</h3>
                    <p class="text-indigo-600 font-semibold">Kategori: Karpet</p>
                </div>
            </div>

            {{-- Tambahkan gambar lain di sini --}}

        </div>

        {{-- MODAL (POP-UP GAMBAR) --}}
        <div x-show="showModal" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-75"
             style="display: none;">
            
            <div @click.outside="showModal = false" class="relative bg-white rounded-lg shadow-2xl max-w-4xl max-h-full overflow-hidden">
                <button @click="showModal = false" class="absolute top-2 right-2 text-white bg-gray-800 bg-opacity-50 rounded-full p-1 hover:bg-opacity-75 z-10">
                    <i data-lucide="x" class="w-8 h-8"></i>
                </button>
                <img :src="modalImage" alt="Portofolio Detail" class="w-full h-auto object-contain max-h-[85vh]">
            </div>
        </div>
        
    </div>
@endsection