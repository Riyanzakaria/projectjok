{{-- resources/views/kontak.blade.php --}}

@extends('layouts.app')

@section('title', 'Hubungi Kami')

@section('content')

    {{-- HEADER HALAMAN --}}
    <div class="bg-gray-900 text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Hubungi Kami</h1>
            <p class="text-lg md:text-xl text-gray-300">Kami siap menjawab pertanyaan Anda atau menjadwalkan konsultasi.</p>
        </div>
    </div>

    {{-- KONTEN FORM & PETA --}}
    <div class="container mx-auto px-4 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            
            {{-- Kolom 1: Form Kontak --}}
            <div class="bg-white p-8 rounded-lg shadow-xl">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Kirim Pesan</h2>
                <form action="#" method="POST" class="space-y-6">
                    {{-- @csrf --}} {{-- (Aktifkan ini nanti jika sudah pakai controller) --}}
                    
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                        <input type="text" name="name" id="name" required
                               class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" id="email" required
                               class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700">Nomor WhatsApp</label>
                        <input type="tel" name="phone" id="phone"
                               class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700">Pesan Anda</label>
                        <textarea name="message" id="message" rows="5" required
                                  class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                    </div>

                    <div>
                        <button type="submit"
                                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-8 rounded-lg shadow-lg transition duration-300 transform hover:scale-105">
                            Kirim Pesan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Kolom 2: Info & Peta --}}
            <div class="space-y-8">
                {{-- Info Kontak --}}
                <div class="bg-white p-8 rounded-lg shadow-xl">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Informasi Kontak</h2>
                    <ul class="space-y-4">
                        <li class="flex items-start">
                            <i data-lucide="map-pin" class="w-6 h-6 mr-4 text-indigo-600 mt-1"></i>
                            <div>
                                <h4 class="font-semibold text-gray-800">Alamat Bengkel</h4>
                                <p class="text-gray-600">Jl. Raya Madiun No. 123, Madiun, Jawa Timur 63111</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <i data-lucide="phone-call" class="w-6 h-6 mr-4 text-indigo-600 mt-1"></i>
                            <div>
                                <h4 class="font-semibold text-gray-800">Telepon / WA</h4>
                                <p class="text-gray-600">0812-3456-7890</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <i data-lucide="mail" class="w-6 h-6 mr-4 text-indigo-600 mt-1"></i>
                            <div>
                                <h4 class="font-semibold text-gray-800">Email</h4>
                                <p class="text-gray-600">info@jokauto.com</p>
                            </div>
                        </li>
                    </ul>
                </div>
                
                {{-- Peta --}}
                <div class="bg-white rounded-lg shadow-xl overflow-hidden">
                    {{-- Ganti iframe ini dengan Google Maps embed Anda --}}
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126567.13111246944!2d111.45865239726562!3d-7.62228309999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e79be1b2457a16d%3A0x3027a76e352bdf0!2sMadiun%2C%20Madiun%20City%2C%20East%20Java!5e0!3m2!1sen!2sid!4v1698512345678!5m2!1sen!2sid" 
                            width="100%" 
                            height="350" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>

        </div>
    </div>

@endsection