@extends('layouts.admin')

@section('title', 'Kelola Stylist')

@section('content')
<div class="mb-4 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-gray-800">Daftar Stylist</h2>
    <a href="{{ route('admin.stylists.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
        + Tambah Stylist
    </a>
</div>

<!-- Search Form -->
<div class="bg-white rounded-lg shadow p-4 mb-4">
    <form method="GET" class="flex gap-4">
        <input type="text" name="search" placeholder="Cari nama atau keahlian..." 
               value="{{ request('search') }}"
               class="flex-1 border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">
            🔍 Cari
        </button>
        @if(request('search'))
            <a href="{{ route('admin.stylists.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                Reset
            </a>
        @endif
    </form>
</div>

<!-- Table -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keahlian</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Booking</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rating</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($stylists as $stylist)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-medium text-gray-900">{{ $stylist->name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $stylist->user->email ?? '-' }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm text-gray-600">{{ $stylist->specialization ?? '-' }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $stylist->bookings()->count() }} booking
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <span class="text-yellow-500 mr-1">⭐</span>
                            <span class="text-sm font-medium">{{ number_format($stylist->averageRating(), 1) }}</span>
                            <span class="text-xs text-gray-500 ml-1">({{ $stylist->reviews()->count() }})</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="{{ route('admin.stylists.show', $stylist) }}" class="text-blue-600 hover:text-blue-800 mr-3">View</a>
                        <a href="{{ route('admin.stylists.edit', $stylist) }}" class="text-green-600 hover:text-green-800 mr-3">Edit</a>
                        <form method="POST" action="{{ route('admin.stylists.destroy', $stylist) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800" 
                                    onclick="return confirm('Yakin ingin menghapus stylist ini?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        Tidak ada data stylist
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="px-6 py-4 bg-gray-50">
        {{ $stylists->links() }}
    </div>
</div>
@endsection