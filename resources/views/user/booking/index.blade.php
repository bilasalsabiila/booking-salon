@extends('layouts.user')

@section('title', 'Booking Saya')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">

<style>
    /* Menggunakan font Inter secara default */
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f7fafc; 
    }
    /* Definisi custom gradien untuk CTA */
    .aqua-gradient {
        background-image: linear-gradient(to right, #06b6d4, #0891b2); 
    }
</style>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10">
    
    <div class="mb-8">
        <h1 class="text-4xl font-extrabold text-gray-900 mb-2">Booking Saya</h1>
        <p class="text-lg text-gray-600">Lihat dan kelola semua janji temu Anda dengan stylist Adore Hair Studio.</p>
    </div>
    
    ---

    <div class="bg-white rounded-xl shadow-lg p-5 mb-8 border border-gray-100">
        <form method="GET" class="flex flex-wrap items-center gap-4">
            <select name="status" class="border border-gray-300 rounded-lg px-4 py-2 focus:border-cyan-500 focus:ring focus:ring-cyan-200/50 transition duration-150">
                <option value="">-- Semua Status --</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="on_progress" {{ request('status') == 'on_progress' ? 'selected' : '' }}>On Progress</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                <option value="declined" {{ request('status') == 'declined' ? 'selected' : '' }}>Declined</option>
            </select>
            
            <button type="submit" class="bg-cyan-600 text-white px-6 py-2 rounded-lg font-semibold shadow-md shadow-cyan-200 hover:bg-cyan-700 transition duration-150">
                Filter
            </button>
            
            @if(request('status'))
                <a href="{{ route('user.bookings.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition duration-150">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div class="space-y-6">
        @forelse($bookings as $booking)
            <div class="bg-white rounded-xl shadow-xl p-6 border-l-4 border-cyan-500 hover:shadow-2xl transition duration-300">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4">
                    <div class="mb-4 sm:mb-0">
                        <p class="text-sm text-gray-500 font-medium">Booking #{{ $booking->id }}</p>
                        <h3 class="text-3xl font-extrabold text-gray-900">{{ $booking->stylist->name }}</h3>
                        <p class="text-gray-600 font-semibold mt-1">
                            <span class="text-cyan-600">📅</span> {{ $booking->booking_start_time->format('d M Y, H:i') }} WIB
                        </p>
                    </div>
                    
                    <span class="px-4 py-2 rounded-full text-sm font-bold shadow-sm whitespace-nowrap
                        @if($booking->status == 'pending') bg-yellow-100 text-yellow-800 border border-yellow-300
                        @elseif($booking->status == 'confirmed') bg-cyan-100 text-cyan-800 border border-cyan-300
                        @elseif($booking->status == 'on_progress') bg-teal-100 text-teal-800 border border-teal-300
                        @elseif($booking->status == 'completed') bg-green-100 text-green-800 border border-green-300
                        @else bg-red-100 text-red-800 border border-red-300
                        @endif">
                        {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                    </span>
                </div>

                <div class="border-t border-b border-gray-100 py-4 mb-4">
                    <p class="font-bold text-gray-800 mb-3 text-lg">Layanan yang Dipesan:</p>
                    <div class="space-y-2">
                        @foreach($booking->services as $service)
                            <div class="flex justify-between text-gray-700 items-center border-l-2 border-cyan-300 pl-3 py-1 bg-gray-50 rounded">
                                <span class="font-medium text-base">{{ $service->name }}</span>
                                <span class="font-semibold text-gray-900">Rp {{ number_format($service->price * $service->pivot->quantity, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end">
                    <div class="mb-4 sm:mb-0">
                        <p class="text-sm text-gray-600">Total Pembayaran</p>
                        <p class="text-4xl font-extrabold text-cyan-600">Rp {{ number_format($booking->totalPrice(), 0, ',', '.') }}</p>
                        @if($booking->payment)
                            <p class="text-sm text-gray-600 mt-2">
                                Status Pembayaran: 
                                <span class="font-bold {{ $booking->payment->status == 'paid' ? 'text-green-600' : 'text-yellow-600' }}">
                                    {{ ucfirst($booking->payment->status) }}
                                </span>
                            </p>
                        @endif
                    </div>
                    
                    <div class="flex gap-2">
                        <a href="{{ route('user.bookings.show', $booking) }}" 
                            class="bg-cyan-600 text-white px-6 py-2.5 rounded-lg shadow-lg shadow-cyan-200 hover:bg-cyan-700 font-bold transition duration-150">
                            Lihat Detail →
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl shadow-lg p-12 text-center border border-gray-100">
                <p class="text-gray-500 text-xl mb-6">Belum ada janji temu yang tercatat.</p>
                <a href="{{ route('user.services.index') }}" 
                    class="inline-block aqua-gradient text-white px-10 py-4 rounded-full shadow-2xl shadow-cyan-300 hover:opacity-95 font-bold transition duration-300 transform hover:scale-[1.02]">
                    Buat Booking Pertama Sekarang!
                </a>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $bookings->links() }}
    </div>
</div>
@endsection