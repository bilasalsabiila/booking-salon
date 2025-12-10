@extends('layouts.user')

@section('title', 'Browse Services')

@section('content')

<!-- TAILWIND + STYLE KHUSUS -->
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">

<style>
    body { font-family: 'Inter', sans-serif; }
    .aqua-gradient {
        background-image: linear-gradient(to right, #06b6d4, #0891b2);
    }
    .service-card {
        transition: all 0.3s ease;
        border-bottom: 4px solid transparent;
    }
    .service-card:hover {
        box-shadow: 0 10px 15px -3px rgba(6, 182, 212, 0.3),
                    0 4px 6px -2px rgba(6, 182, 212, 0.1);
        border-bottom-color: #06b6d4;
        transform: translateY(-2px);
    }
</style>

<div class="max-w-6xl mx-auto p-4 md:p-0">

    <div class="mb-10">
        <h1 class="text-4xl font-extrabold text-gray-800 mb-2">Layanan Salon Kami</h1>
        <p class="text-gray-500 text-lg">Pilih layanan premium yang Anda inginkan untuk booking.</p>
    </div>

    <!-- FILTER FORM -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-10 border border-gray-100">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">

            <input type="text" name="search" placeholder="Cari service..." 
                value="{{ request('search') }}"
                class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2
                focus:ring-cyan-500">

            <input type="number" name="min_price" placeholder="Harga min" 
                value="{{ request('min_price') }}"
                class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2
                focus:ring-cyan-500">

            <input type="number" name="max_price" placeholder="Harga max" 
                value="{{ request('max_price') }}"
                class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2
                focus:ring-cyan-500">

            <select name="sort_by" 
                class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2
                focus:ring-cyan-500">
                <option value="latest" {{ request('sort_by') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                <option value="price_low" {{ request('sort_by') == 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                <option value="price_high" {{ request('sort_by') == 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
                <option value="duration" {{ request('sort_by') == 'duration' ? 'selected' : '' }}>Durasi Tercepat</option>
            </select>

            <div class="md:col-span-4 flex gap-3 mt-2">

                <button type="submit"
                    class="aqua-gradient text-white px-6 py-2 rounded-lg shadow-md">
                    Filter Layanan
                </button>

                @if(request()->hasAny(['search','min_price','max_price','sort_by']))
                <a href="{{ route('user.services.index') }}"
                    class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">
                    Reset
                </a>
                @endif

            </div>
        </form>
    </div>

    <!-- SERVICES GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

        @forelse($services as $service)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden service-card">
            <div class="p-6">

                <div class="text-3xl mb-2"></div>

                <h3 class="text-xl font-extrabold text-gray-800 mb-2">{{ $service->name }}</h3>

                <p class="text-gray-500 mb-4 text-sm line-clamp-3">{{ $service->description }}</p>

                <div class="flex items-center justify-between mb-4 border-t pt-4">
                    <p class="text-2xl font-bold text-cyan-600">
                        Rp {{ number_format($service->price,0,',','.') }}
                    </p>

                    <div class="text-right">
                        <p class="text-sm text-gray-400">Durasi</p>
                        <p class="font-semibold text-gray-700">{{ $service->duration_minutes }} menit</p>
                    </div>
                </div>

                <div class="flex gap-2">

                    <a href="{{ route('user.services.show', $service) }}"
                        class="flex-1 bg-gray-100 text-gray-700 text-center px-4 py-2 rounded-lg hover:bg-gray-200">
                        Detail
                    </a>

                    <form method="POST" action="{{ route('user.cart.add', $service) }}" class="flex-1">
                        @csrf
                        <button type="submit"
                            class="w-full aqua-gradient text-white px-4 py-2 rounded-lg shadow-md">
                            Tambah
                        </button>
                    </form>

                </div>

            </div>
        </div>
        @empty
        
        <div class="col-span-4 bg-white p-12 rounded-xl shadow text-center text-gray-500">
            Tidak ada layanan ditemukan
        </div>

        @endforelse

    </div>

    <!-- PAGINATION -->
    <div class="mt-12">
        {{ $services->links() }}
    </div>

</div>

@endsection
