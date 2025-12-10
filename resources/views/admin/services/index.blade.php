@extends('layouts.admin')
@section('title', 'Kelola Services')

@section('content')
<div class="mb-4 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-gray-800">Daftar Services</h2>
    <a href="{{ route('admin.services.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
        + Tambah Service
    </a>
</div>

<div class="bg-white rounded-lg shadow p-4 mb-4">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <input type="text" name="search" placeholder="Cari service..." 
               value="{{ request('search') }}"
               class="border rounded px-4 py-2">
        <input type="number" name="min_price" placeholder="Harga min" 
               value="{{ request('min_price') }}"
               class="border rounded px-4 py-2">
        <input type="number" name="max_price" placeholder="Harga max" 
               value="{{ request('max_price') }}"
               class="border rounded px-4 py-2">
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                🔍 Filter
            </button>
            @if(request()->hasAny(['search', 'min_price', 'max_price']))
                <a href="{{ route('admin.services.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($services as $service)
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $service->name }}</h3>
            <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $service->description }}</p>
            <div class="flex justify-between items-center mb-4">
                <span class="text-2xl font-bold text-blue-600">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                <span class="text-sm text-gray-500">⏱️ {{ $service->duration_minutes }} menit</span>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.services.edit', $service) }}" class="flex-1 bg-green-500 text-white text-center px-4 py-2 rounded hover:bg-green-600">
                    Edit
                </a>
                <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600" 
                            onclick="return confirm('Yakin hapus service ini?')">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="col-span-3 text-center py-12 text-gray-500">
            Tidak ada service
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $services->links() }}
</div>
@endsection