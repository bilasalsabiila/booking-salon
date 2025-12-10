<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Adore Hair Studio</title>
    {{-- Memastikan Tailwind CSS dan Alpine.js dimuat --}}
    @vite(['resources/css/app.css', 'resources/js/app.js']) 
    
    {{-- Google Font: Inter --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        /* Terapkan font Inter ke seluruh body */
        body { 
            font-family: 'Inter', sans-serif; 
        }

       /* Gradient branding Adore Hair Studio */
        .aqua-gradient {
            background-image: linear-gradient(to right, #06b6d4, #0891b2);
        }

        /* Kartu layanan / box branding */
        .brand-card {
            transition: all 0.3s ease;
            border-bottom: 4px solid transparent;
        }

        .brand-card:hover {
            box-shadow: 
                0 10px 15px -3px rgba(6, 182, 212, 0.3),
               0 4px 6px -2px rgba(6, 182, 212, 0.1);
            border-bottom-color: #06b6d4;
            transform: translateY(-2px);
        }
    </style>


    {{-- CSS Kustom untuk Gradien Aqua --}}
    <style>
        .aqua-gradient {
            /* Warna dominan: Cyan/Aqua */
            background-image: linear-gradient(to right, #06b6d4, #0891b2); 
        }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased">
    
    {{-- Menggunakan warna latar belakang putih bersih untuk Navigasi --}}
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                
                {{-- Logo dengan Warna Cyan (Sesuai Branding Adore Hair Studio) --}}
                <div class="flex items-center">
                    {{-- PASTIKAN STRUKTUR INI SUDAH DITERAPKAN --}}
                    <a href="{{ route('user.services.index') }}" 
                        class="flex items-center gap-2 text-2xl font-bold text-cyan-600">
                        <img src="{{ asset('images/logo.png') }}"
                            alt="Adore Hair Studio Logo" 
                            class="w-8 h-8 object-contain p-0.5">     
                        Adore Hair Studio
                    </a>
                </div>
                
                {{-- Main Navigation, Cart, & User Dropdown --}}
                <div class="flex items-center">
                    
                    {{-- Nav Links (dengan penekanan warna Cyan) --}}
                    <div class="flex space-x-6 h-full mr-8"> 
                        <a href="{{ route('user.services.index') }}" 
                           class="text-gray-700 hover:text-cyan-600 flex items-center px-1 
                                 {{ request()->routeIs('user.services.*') ? 'text-cyan-600 font-semibold border-b-2 border-cyan-600' : '' }} transition duration-150">
                            Services
                        </a>
                        
                        {{-- Rute Jadwal Stylist --}}
                        <a href="{{ route('jadwalstylist.public') }}" 
                           class="text-gray-700 hover:text-cyan-600 flex items-center px-1 
                                 {{ request()->routeIs('jadwalstylist.public') ? 'text-cyan-600 font-semibold border-b-2 border-cyan-600' : '' }} transition duration-150">
                            Jadwal Stylist
                        </a>
                    </div>
                    
                    {{-- Cart Link (dengan penekanan warna Cyan) --}}
                    <a href="{{ route('user.cart.index') }}" 
                       class="text-gray-700 hover:text-cyan-600 flex items-center space-x-1 relative mr-6 transition duration-150">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        
                        {{-- Badge Jumlah Item di Keranjang (Warna Merah tetap untuk peringatan) --}}
                        @php
                            $cartCount = auth()->check() ? auth()->user()->carts()->count() : 0;
                        @endphp
                        @if($cartCount > 0)
                            <span class="absolute top-0 right-0 transform translate-x-1/2 -translate-y-1/2 bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    {{-- User Dropdown (Menggunakan Alpine.js) --}}
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        
                        {{-- Tombol Dropdown --}}
                        <button @click="open = ! open" 
                                class="flex items-center p-2 rounded-full border border-cyan-300 hover:bg-cyan-50 transition focus:outline-none focus:ring-2 focus:ring-cyan-500">
                            <span class="text-sm font-medium text-gray-700 mr-2">{{ auth()->user()->name }}</span>
                            <svg class="w-5 h-5 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>

                        {{-- Dropdown Menu (Menggunakan transisi Alpine.js) --}}
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50 origin-top-right">
                            <div class="py-1">
                                
                                {{-- Link Profile --}}
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-cyan-50 hover:text-cyan-600">
                                    Profile Saya
                                </a>
                                
                                {{-- Link Booking Saya --}}
                                <a href="{{ route('user.bookings.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-cyan-50 hover:text-cyan-600">
                                    Booking Saya
                                </a>

                                {{-- Separator --}}
                                <div class="border-t border-gray-100 my-1"></div>
                                
                                {{-- Logout Form --}}
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Alert Messages (Pesan Sukses Menggunakan Warna Cyan) --}}
            @if(session('success'))
                <div class="mb-4 bg-cyan-100 border border-cyan-400 text-cyan-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Alert Messages (Pesan Error tetap menggunakan warna Merah) --}}
            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    {{-- Footer dengan Latar Belakang Dark Grey yang Elegan --}}
    <footer class="bg-gray-800 text-white mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <p class="text-center text-gray-400">© {{ date('Y') }} Adore Hair Studio. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>