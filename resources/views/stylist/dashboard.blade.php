@extends('layouts.stylist')

@section('title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Total Bookings</p>
                <p class="text-3xl font-bold text-indigo-600">{{ $stats['total_bookings'] }}</p>
            </div>
            <div class="bg-indigo-100 p-3 rounded-full">
                <svg class="h-8 w-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Hari Ini</p>
                <p class="text-3xl font-bold text-blue-600">{{ $stats['today_bookings'] }}</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
                <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Rating Rata-rata</p>
                <p class="text-3xl font-bold text-yellow-600">{{ $stats['average_rating'] }} ⭐</p>
                <p class="text-xs text-gray-500">{{ $stats['total_reviews'] }} reviews</p>
            </div>
            <div class="bg-yellow-100 p-3 rounded-full">
                <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Today's Schedule -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h3 class="text-xl font-bold text-gray-800 mb-4">📅 Jadwal Hari Ini</h3>
    @if($today_bookings->count() > 0)
        <div class="space-y-4">
            @foreach($today_bookings as $booking)
                <div class="border-l-4 @if($booking->status == 'completed') border-green-500 @elseif($booking->status == 'on_progress') border-blue-500 @else border-yellow-500 @endif pl-4 py-3">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $booking->user->name }}</p>
                            <p class="text-sm text-gray-600">{{ $booking->booking_start_time->format('H:i') }} WIB</p>
                            <div class="mt-2">
                                @foreach($booking->services as $service)
                                    <span class="inline-block bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded mr-1">
                                        {{ $service->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            @if($booking->status == 'completed') bg-green-100 text-green-800
                            @elseif($booking->status == 'on_progress') bg-blue-100 text-blue-800
                            @else bg-yellow-100 text-yellow-800
                            @endif">
                            {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-500 text-center py-8">Tidak ada jadwal hari ini 🎉</p>
    @endif
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Upcoming Bookings -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">🔜 Upcoming Bookings (7 Hari Ke Depan)</h3>
        @if($upcoming_bookings->count() > 0)
            <div class="space-y-3">
                @foreach($upcoming_bookings as $booking)
                    <div class="border-b pb-3">
                        <p class="font-semibold text-gray-900">{{ $booking->user->name }}</p>
                        <p class="text-sm text-gray-600">{{ $booking->booking_start_time->format('d M Y, H:i') }}</p>
                        <p class="text-xs text-gray-500 mt-1">
                            @foreach($booking->services as $service)
                                {{ $service->name }}@if(!$loop->last), @endif
                            @endforeach
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 text-center py-4">Belum ada booking</p>
        @endif
    </div>

    <!-- Recent Reviews -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">⭐ Review Terbaru</h3>
        @if($recent_reviews->count() > 0)
            <div class="space-y-3">
                @foreach($recent_reviews as $review)
                    <div class="border-b pb-3">
                        <div class="flex items-center justify-between mb-2">
                            <p class="font-semibold text-gray-900">{{ $review->user->name }}</p>
                            <span class="text-yellow-500 font-semibold">⭐ {{ $review->rating }}/5</span>
                        </div>
                        <p class="text-sm text-gray-600">{{ $review->comment ?? '-' }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ $review->created_at->diffForHumans() }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 text-center py-4">Belum ada review</p>
        @endif
    </div>
</div>
@endsection