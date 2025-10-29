{{-- resources/views/beranda.blade.php --}}

@extends('layouts.app')

@section('title', 'Beranda - Jasa Jok Mobil Premium Madiun')

@section('content')

    {{-- 1. HERO SECTION (Upgrade v2) --}}
    <div class="container mx-auto px-4 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            {{-- Kolom Teks --}}
            <div class="text-center md:text-left">
                <span class="text-indigo-600 font-semibold uppercase tracking-wider">Kualitas Terbaik</span>
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 my-4 leading-tight">
                    Ubah Interior Mobil Anda Menjadi Mewah
                </h1>
                <p class="text-lg text-gray-600 mb-8">
                    Spesialis servis dan modifikasi jok, plafon, dan karpet mobil dengan bahan berkualitas dan pengerjaan presisi.
                </p>
                <div class="flex justify-center md:justify-start space-x-4">
                    <a href="#" 
                       class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-8 rounded-lg shadow-lg transition duration-300 transform hover:scale-105">
                        Lihat Harga
                    </a>
                    <a href="#" 
                       class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-3 px-8 rounded-lg shadow-lg transition duration-300">
                        Portofolio
                    </a>
                </div>
            </div>
            
            {{-- Kolom Gambar --}}
            <div class="hidden md:block">
                <img src="https://images.unsplash.com/photo-1551523957-81788015504d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" 
                     alt="Interior Jok Mobil Mewah" 
                     class="rounded-lg shadow-2xl object-cover w-full h-96">
            </div>
        </div>
    </div>

    {{-- 2. KATALOG LAYANAN (Upgrade v2) --}}
    <div class="bg-slate-50 py-20">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-4">Layanan Populer Kami</h2>
            <p class="text-lg text-gray-600 text-center mb-12">Dari perbaikan ringan hingga modifikasi total.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                
                {{-- Kartu 1 (Grup untuk hover) --}}
                <a href="#" class="group bg-white rounded-lg shadow-lg overflow-hidden transition duration-300 hover:shadow-2xl hover:-translate-y-2">
                    <div class="overflow-hidden">
                        <img src="https://via.placeholder.com/400x300.png?text=Jok+Mobil" 
                             alt="Jok Mobil" 
                             class="w-full h-48 object-cover transition duration-500 group-hover:scale-110">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Jok Mobil</h3>
                        <p class="text-gray-600 mb-4 h-20">Pembuatan dan servis jok baru untuk semua jenis mobil, dari City Car hingga Bus.</p>
                        <span class="font-semibold text-indigo-600 flex items-center">
                            Lihat Opsi
                            <i data-lucide="arrow-right" class="w-4 h-4 ml-2 transition-transform duration-300 group-hover:translate-x-1"></i>
                        </span>
                    </div>
                </a>

                {{-- Kartu 2 --}}
                <a href="#" class="group bg-white rounded-lg shadow-lg overflow-hidden transition duration-300 hover:shadow-2xl hover:-translate-y-2">
                    <div class="overflow-hidden">
                        <img src="https://via.placeholder.com/400x300.png?text=Plafon+Mobil" 
                             alt="Plafon Mobil" 
                             class="w-full h-48 object-cover transition duration-500 group-hover:scale-110">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Plafon Mobil</h3>
                        <p class="text-gray-600 mb-4 h-20">Perbaikan plafon kendor, kotor, atau ganti baru dengan bahan berkualitas.</p>
                        <span class="font-semibold text-indigo-600 flex items-center">
                            Lihat Opsi
                            <i data-lucide="arrow-right" class="w-4 h-4 ml-2 transition-transform duration-300 group-hover:translate-x-1"></i>
                        </span>
                    </div>
                </a>

                {{-- Kartu 3 --}}
                <a href="#" class="group bg-white rounded-lg shadow-lg overflow-hidden transition duration-300 hover:shadow-2xl hover:-translate-y-2">
                    <div class="overflow-hidden">
                        <img src="https://via.placeholder.com/400x300.png?text=Karpet+Dasar" 
                             alt="Karpet Mobil" 
                             class="w-full h-48 object-cover transition duration-500 group-hover:scale-110">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Karpet Dasar</h3>
                        <p class="text-gray-600 mb-4 h-20">Pemasangan karpet dasar peredam untuk interior yang lebih senyap dan mewah.</p>
                        <span class="font-semibold text-indigo-600 flex items-center">
                            Lihat Opsi
                            <i data-lucide="arrow-right" class="w-4 h-4 ml-2 transition-transform duration-300 group-hover:translate-x-1"></i>
                        </span>
                    </div>
                </a>

                {{-- Kartu 4 --}}
                <a href="#" class="group bg-white rounded-lg shadow-lg overflow-hidden transition duration-300 hover:shadow-2xl hover:-translate-y-2">
                    <div class="overflow-hidden">
                        <img src="https://via.placeholder.com/400x300.png?text=Portofolio" 
                             alt="Portofolio" 
                             class="w-full h-48 object-cover transition duration-500 group-hover:scale-110">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Galeri Portofolio</h3>
                        <p class="text-gray-600 mb-4 h-20">Lihat hasil pengerjaan terbaik kami yang telah memuaskan ratusan pelanggan.</p>
                        <span class="font-semibold text-indigo-600 flex items-center">
                            Lihat Galeri
                            <i data-lucide="arrow-right" class="w-4 h-4 ml-2 transition-transform duration-300 group-hover:translate-x-1"></i>
                        </span>
                    </div>
                </a>

            </div>
        </div>
    </div>
    
    {{-- 3. BAGIAN BARU: Kenapa Memilih Kami? (v2) --}}
    <div class="container mx-auto px-4 py-20">
        <h2 class="text-3xl font-bold text-center text-gray-900 mb-4">Kenapa Memilih Kami?</h2>
        <p class="text-lg text-gray-600 text-center mb-12">Kami memberikan lebih dari sekedar servis jok.</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center">
            
            {{-- Fitur 1 --}}
            <div>
                <div class="flex justify-center items-center mb-4">
                    <span class="bg-indigo-100 text-indigo-600 p-4 rounded-full">
                        <i data-lucide="award" class="w-8 h-8"></i>
                    </span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Bahan Premium</h3>
                <p class="text-gray-600">Kami hanya menggunakan bahan kulit sintetis dan kain orisinal terbaik yang terjamin kualitas dan keawetannya.</p>
            </div>

            {{-- Fitur 2 --}}
            <div>
                <div class="flex justify-center items-center mb-4">
                    <span class="bg-indigo-100 text-indigo-600 p-4 rounded-full">
                        <i data-lucide="users" class="w-8 h-8"></i>
                    </span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Tim Profesional</h3>
                <p class="text-gray-600">Pengerjaan dilakukan oleh tim ahli yang berpengalaman bertahun-tahun di bidang interior mobil.</p>
            </div>

            {{-- Fitur 3 --}}
            <div>
                <div class="flex justify-center items-center mb-4">
                    <span class="bg-indigo-100 text-indigo-600 p-4 rounded-full">
                        <i data-lucide="timer" class="w-8 h-8"></i>
                    </span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Tepat Waktu</h3>
                <p class="text-gray-600">Kami menghargai waktu Anda. Pengerjaan sesuai dengan estimasi waktu yang disepakati di awal.</p>
            </div>

        </div>
    </div>

@endsection