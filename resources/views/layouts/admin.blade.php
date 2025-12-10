<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-800 text-white flex-shrink-0">
            <div class="p-4">
                <h2 class="text-2xl font-bold">Admin Panel</h2>
                <p class="text-sm text-gray-400">{{ auth()->user()->name }}</p>
            </div>
            
            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 hover:bg-gray-700 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700' : '' }}">
                    📊 Dashboard
                </a>
                <a href="{{ route('admin.stylists.index') }}" class="block px-4 py-3 hover:bg-gray-700 {{ request()->routeIs('admin.stylists.*') ? 'bg-gray-700' : '' }}">
                    👨‍💼 Kelola Stylist
                </a>
                <a href="{{ route('admin.services.index') }}" class="block px-4 py-3 hover:bg-gray-700 {{ request()->routeIs('admin.services.*') ? 'bg-gray-700' : '' }}">
                    ✂️ Kelola Services
                </a>
                <a href="{{ route('admin.schedules.index') }}" class="block px-4 py-3 hover:bg-gray-700 {{ request()->routeIs('admin.schedules.*') ? 'bg-gray-700' : '' }}">
                    📅 Kelola Jadwal
                </a>
                <a href="{{ route('admin.bookings.index') }}" class="block px-4 py-3 hover:bg-gray-700 {{ request()->routeIs('admin.bookings.*') ? 'bg-gray-700' : '' }}">
                    📋 Kelola Booking
                </a>
                <a href="{{ route('admin.payments.index') }}" class="block px-4 py-3 hover:bg-gray-700 {{ request()->routeIs('admin.payments.*') ? 'bg-gray-700' : '' }}">
                    💰 Kelola Pembayaran
                </a>
                <a href="{{ route('admin.jadwalstylist.index') }}" class="block px-4 py-3 hover:bg-gray-700 {{ request()->routeIs('admin.jadwalstylist.*') ? 'bg-gray-700' : '' }}">
                    📅 Lihat Jadwal Stylist
                </a>
                
                <hr class="my-4 border-gray-700">
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-4 py-3 hover:bg-gray-700">
                        🚪 Logout
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm">
                <div class="px-6 py-4 flex justify-between items-center">
                    <h1 class="text-2xl font-semibold text-gray-800">@yield('title')</h1>
                    <div class="text-sm text-gray-600">
                        {{ now()->format('l, d F Y') }}
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 p-6">
                @if(session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>