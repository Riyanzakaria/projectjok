{{-- resources/views/tentang-kami.blade.php --}}

@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')

    {{-- HEADER HALAMAN --}}
    <div class="bg-gray-900 text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Tentang JokAuto</h1>
            <p class="text-lg md:text-xl text-gray-300">Ahli interior mobil kepercayaan Anda di Madiun.</p>
        </div>
    </div>

    {{-- BAGIAN SEJARAH/MISI --}}
    <div class="container mx-auto px-4 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            {{-- Kolom Gambar --}}
            <div>
                <img src="https://images.unsplash.com/photo-1599493356643-03b6334da468?w=1170&h=800&fit=crop" 
                     alt="Tim JokAuto sedang bekerja" 
                     class="rounded-lg shadow-2xl object-cover w-full h-96">
            </div>
            
            {{-- Kolom Teks --}}
            <div class="text-left">
                <span class="text-indigo-600 font-semibold uppercase tracking-wider">Misi Kami</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 my-4 leading-tight">
                    Memberikan Kenyamanan & Estetika Terbaik
                </h2>
                <p class="text-lg text-gray-600 mb-6">
                    Berdiri sejak tahun 2010, JokAuto berawal dari sebuah bengkel kecil dengan mimpi besar: mengubah setiap interior mobil menjadi sebuah karya seni yang nyaman. Kami percaya bahwa kenyamanan di perjalanan adalah kunci kebahagiaan.
                </p>
                <p class="text-lg text-gray-600">
                    Dengan dedikasi pada pengerjaan detail (presisi) dan hanya menggunakan bahan baku berkualitas, kami telah melayani ratusan pelanggan di Madiun dan sekitarnya. Visi kami adalah menjadi standar emas untuk modifikasi interior mobil di Jawa Timur.
                </p>
            </div>
        </div>
    </div>

    {{-- BAGIAN KENAPA MEMILIH KAMI (Re-use dari beranda) --}}
    <div class="bg-slate-50 py-20">
        <div class="container mx-auto px-4">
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
    </div>

@endsection