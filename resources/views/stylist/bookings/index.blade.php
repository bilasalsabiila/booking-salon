@extends('layouts.stylist')

@section('title', 'Jadwal Booking Saya')

@section('content')
<div class="mb-4">
    <h2 class="text-2xl font-bold text-gray-800">Jadwal Booking Saya</h2>
</div>

<!-- Filter -->
<div class="bg-white rounded-lg shadow p-4 mb-4">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <select name="status" class="border rounded px-4 py-2">
            <option value="">-- Semua Status --</option>
            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
            <option value="on_progress" {{ request('status') == 'on_progress' ? 'selected' : '' }}>On Progress</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
        </select>
        
        <input type="date" name="date" value="{{ request('date') }}" class="border rounded px-4 py-2">
        
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-indigo-500 text-white px-4 py-2 rounded hover:bg-indigo-600">
                🔍 Filter
            </button>
            @if(request()->hasAny(['status', 'date']))
                <a href="{{ route('stylist.bookings.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Bookings List -->
<div class="space-y-4">
    @forelse($bookings as $booking)
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-xl font-bold text-gray-800">{{ $booking->user->name }}</h3>
                    <p class="text-sm text-gray-600">{{ $booking->user->email }}</p>
                    <p class="text-sm text-gray-500 mt-1">📅 {{ $booking->booking_start_time->format('d M Y, H:i') }} WIB</p>
                </div>
                <span class="px-4 py-2 rounded-full text-sm font-semibold
                    @if($booking->status == 'confirmed') bg-blue-100 text-blue-800
                    @elseif($booking->status == 'on_progress') bg-indigo-100 text-indigo-800
                    @else bg-green-100 text-green-800
                    @endif">
                    {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                </span>
            </div>

            <div class="mb-4">
                <p class="text-sm font-semibold text-gray-700 mb-2">Services:</p>
                <div class="flex flex-wrap gap-2">
                    @foreach($booking->services as $service)
                        <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">
                            {{ $service->name }} ({{ $service->duration_minutes }} mnt)
                        </span>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-between items-center">
                <p class="text-lg font-bold text-gray-900">
                    Total: Rp {{ number_format($booking->totalPrice(), 0, ',', '.') }}
                </p>
                
                <div class="flex gap-2">
                    @if($booking->status == 'confirmed')
                        <form method="POST" action="{{ route('stylist.bookings.start', $booking) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="bg-indigo-500 text-white px-4 py-2 rounded hover:bg-indigo-600">
                                ▶️ Mulai
                            </button>
                        </form>
                    @elseif($booking->status == 'on_progress')
                        <form method="POST" action="{{ route('stylist.bookings.complete', $booking) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                                ✅ Selesai
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <p class="text-gray-500 text-lg">Belum ada booking 📭</p>
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $bookings->links() }}
</div>
@endsection