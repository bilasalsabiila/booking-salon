@extends('layouts.admin')

@section('title', 'Kelola Booking')

@section('content')
<div class="mb-4">
    <h2 class="text-2xl font-bold text-gray-800">Kelola Booking</h2>
</div>

<!-- Filter -->
<div class="bg-white rounded-lg shadow p-4 mb-4">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <select name="status" class="border rounded px-4 py-2">
            <option value="">-- Semua Status --</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
            <option value="on_progress" {{ request('status') == 'on_progress' ? 'selected' : '' }}>On Progress</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            <option value="declined" {{ request('status') == 'declined' ? 'selected' : '' }}>Declined</option>
        </select>
        
        <select name="stylist_id" class="border rounded px-4 py-2">
            <option value="">-- Semua Stylist --</option>
            @foreach($stylists as $stylist)
                <option value="{{ $stylist->id }}" {{ request('stylist_id') == $stylist->id ? 'selected' : '' }}>
                    {{ $stylist->name }}
                </option>
            @endforeach
        </select>
        
        <input type="date" name="date" value="{{ request('date') }}" class="border rounded px-4 py-2" placeholder="Tanggal">
        
        <input type="text" name="search" value="{{ request('search') }}" class="border rounded px-4 py-2" placeholder="Cari nama user...">
        
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                🔍 Filter
            </button>
            @if(request()->hasAny(['status', 'stylist_id', 'date', 'search']))
                <a href="{{ route('admin.bookings.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Table -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stylist</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Services</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($bookings as $booking)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        #{{ $booking->id }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $booking->user->name }}</div>
                        <div class="text-xs text-gray-500">{{ $booking->user->email }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $booking->stylist->name }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $booking->booking_start_time->format('d M Y, H:i') }}
                    </td>
                    <td class="px-6 py-4">
                        @foreach($booking->services as $service)
                            <div class="text-sm text-gray-600">• {{ $service->name }}</div>
                        @endforeach
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                        Rp {{ number_format($booking->totalPrice(), 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            @if($booking->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($booking->status == 'confirmed') bg-blue-100 text-blue-800
                            @elseif($booking->status == 'on_progress') bg-indigo-100 text-indigo-800
                            @elseif($booking->status == 'completed') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        @if($booking->status == 'pending')
                            <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-green-600 hover:text-green-800 mr-2">
                                    ✓ Approve
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.bookings.decline', $booking) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    ✗ Decline
                                </button>
                            </form>
                        @elseif(in_array($booking->status, ['confirmed', 'on_progress']))
                            <form method="POST" action="{{ route('admin.bookings.complete', $booking) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-blue-600 hover:text-blue-800">
                                    ✓ Complete
                                </button>
                            </form>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                        Tidak ada booking
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="px-6 py-4 bg-gray-50">
        {{ $bookings->links() }}
    </div>
</div>
@endsection