{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Jasa Jok Mobil')</title>

    {{-- KITA PAKAI CDN (Seperti sebelumnya) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    
    {{-- BARU: Kita tambahkan Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <script>
        // Kustomisasi warna default Tailwind
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        indigo: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1', // Warna primer kita
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                            950: '#1e1b4b',
                        },
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-white text-gray-800 antialiased">

    {{-- 1. TOP BAR (Tetap sama) --}}
    <header class="bg-gray-800 text-white p-2 text-sm hidden md:block">
        <div class="container mx-auto flex justify-between">
            <span><i data-lucide="phone" class="inline w-4 h-4 mr-1"></i> Kontak: 0812-3456-7890</span>
            <span><i data-lucide="map-pin" class="inline w-4 h-4 mr-1"></i> Lokasi: Madiun, Jawa Timur</span>
        </div>
    </header>

    {{-- 2. MAIN NAVBAR (Upgrade v2) --}}
    <nav x-data="{ open: false }" 
         class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            
            {{-- Logo (Link ke Beranda) --}}
            <a href="{{ route('beranda') }}" class="text-2xl font-bold text-indigo-600">
                JOK<span class="font-light text-gray-700">AUTO</span>
            </a>

            {{-- Menu Desktop (SUDAH DIPERBARUI) --}}
            <div class="hidden md:flex items-center space-x-6">
                <a href="{{ route('beranda') }}" class="text-gray-700 hover:text-indigo-600 font-medium">Beranda</a>
                <a href="{{ route('daftar-harga') }}" class="text-gray-700 hover:text-indigo-600 font-medium">Daftar Harga</a>
                <a href="{{ route('portofolio') }}" class="text-gray-700 hover:text-indigo-600 font-medium">Portofolio</a>
                <a href="{{ route('tentang-kami') }}" class="text-gray-700 hover:text-indigo-600 font-medium">Tentang Kami</a>
                <a href="{{ route('kontak') }}" 
                   class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-5 rounded-lg shadow-md transition duration-300">
                    Hubungi Kami
                </a>
            </div>

            {{-- Tombol Menu Mobile --}}
            <div class="md:hidden">
                <button @click="open = !open" class="text-gray-700 focus:outline-none">
                    <i x-show="!open" data-lucide="menu" class="w-7 h-7"></i>
                    <i x-show="open" data-lucide="x" class="w-7 h-7"></i>
                </button>
            </div>
        </div>

        {{-- Menu Dropdown Mobile (SUDAH DIPERBARUI) --}}
        <div :class="{'block': open, 'hidden': !open}" class="md:hidden bg-white shadow-lg border-t">
            <a href="{{ route('beranda') }}" class="block px-5 py-3 text-gray-700 hover:bg-indigo-50">Beranda</a>
            <a href="{{ route('daftar-harga') }}" class="block px-5 py-3 text-gray-700 hover:bg-indigo-50">Daftar Harga</a>
            <a href="{{ route('portofolio') }}" class="block px-5 py-3 text-gray-700 hover:bg-indigo-50">Portofolio</a>
            <a href="{{ route('tentang-kami') }}" class="block px-5 py-3 text-gray-700 hover:bg-indigo-50">Tentang Kami</a>
            <a href="{{ route('kontak') }}" class="block px-5 py-4 bg-indigo-50 text-indigo-700 font-semibold text-center">Hubungi Kami</a>
        </div>
    </nav>

    {{-- 3. KONTEN HALAMAN UTAMA --}}
    <main>
        @yield('content')
    </main>

    {{-- 4. FOOTER (Upgrade v2) --}}
    <footer class="bg-gray-900 text-gray-300 p-10 mt-10">
        <div class="container mx-auto grid grid-cols-1 md:grid-cols-4 gap-8">
            {{-- Kolom 1: About (Link ke Beranda) --}}
            <div>
                <a href="{{ route('beranda') }}" class="text-xl font-bold text-white mb-4 inline-block">
                    JOK<span class="font-light">AUTO</span>
                </a>
                <p class="text-gray-400">
                    Spesialis servis dan modifikasi jok mobil dengan kualitas premium dan harga terjangkau.
                </p>
            </div>
            
            {{-- Kolom 2: Layanan (SUDAH DIPERBARUI) --}}
            <div>
                <h4 class="text-lg font-semibold text-white mb-4">Layanan</h4>
                <ul class="space-y-2">
                    {{-- Anda bisa tautkan ini ke bagian spesifik di halaman daftar harga nanti --}}
                    <li><a href="{{ route('daftar-harga') }}" class="hover:text-indigo-400">Jok Mobil</a></li>
                    <li><a href="{{ route('daftar-harga') }}" class="hover:text-indigo-400">Plafon Mobil</a></li>
                    <li><a href="{{ route('daftar-harga') }}" class="hover:text-indigo-400">Karpet Dasar</a></li>
                    <li><a href="{{ route('portofolio') }}" class="hover:text-indigo-400">Modifikasi Custom</a></li>
                </ul>
            </div>

            {{-- Kolom 3: Tautan Cepat (SUDAH DIPERBARUI) --}}
            <div>
                <h4 class="text-lg font-semibold text-white mb-4">Tautan</h4>
                <ul class="space-y-2">
                    <li><a href="{{ route('beranda') }}" class="hover:text-indigo-400">Beranda</a></li>
                    <li><a href="{{ route('daftar-harga') }}" class="hover:text-indigo-400">Daftar Harga</a></li>
                    <li><a href="{{ route('portofolio') }}" class="hover:text-indigo-400">Portofolio</a></li>
                    <li><a href="{{ route('tentang-kami') }}" class="hover:text-indigo-400">Tentang Kami</a></li>
                </ul>
            </div>

            {{-- Kolom 4: Kontak (Link ke Halaman Kontak) --}}
            <div>
                <h4 class="text-lg font-semibold text-white mb-4">Hubungi Kami</h4>
                <ul class="space-y-3">
                    <li class="flex items-center">
                        <i data-lucide="map-pin" class="w-5 h-5 mr-3 text-indigo-400"></i>
                        Madiun, Jawa Timur
                    </li>
                    <li class="flex items-center">
                        <i data-lucide="phone" class="w-5 h-5 mr-3 text-indigo-400"></i>
                        0812-3456-7890
                    </li>
                    <li class="flex items-center">
                        <i data-lucide="mail" class="w-5 h-5 mr-3 text-indigo-400"></i>
                        info@jokauto.com
                    </li>
                </ul>
                <a href="{{ route('kontak') }}" class="inline-block mt-4 text-indigo-400 hover:text-indigo-300 font-semibold">
                    Kirim Pesan &raquo;
                </a>
            </div>
        </div>
        <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-500">
            <p>&copy; {{ date('Y') }} Jasa Jok Mobil. All Rights Reserved.</p>
        </div>
    </footer>

    {{-- BARU: Perintah untuk merender Ikon Lucide --}}
    <script>
        lucide.createIcons();
    </script>
</body>
</html>