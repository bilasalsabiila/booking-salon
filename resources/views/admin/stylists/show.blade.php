@extends('layouts.admin')
@section('title', 'Detail Stylist')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">{{ $stylist->name }}</h2>
                <p class="text-gray-600">{{ $stylist->user->email }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.stylists.edit', $stylist) }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    ✏️ Edit
                </a>
                <a href="{{ route('admin.stylists.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    ← Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-blue-50 p-4 rounded">
                <p class="text-sm text-gray-600">Total Booking</p>
                <p class="text-2xl font-bold text-blue-600">{{ $stats['total_bookings'] }}</p>
            </div>
            <div class="bg-green-50 p-4 rounded">
                <p class="text-sm text-gray-600">Completed</p>
                <p class="text-2xl font-bold text-green-600">{{ $stats['completed_bookings'] }}</p>
            </div>
            <div class="bg-yellow-50 p-4 rounded">
                <p class="text-sm text-gray-600">Avg Rating</p>
                <p class="text-2xl font-bold text-yellow-600">{{ $stats['average_rating'] }}</p>
            </div>
            <div class="bg-purple-50 p-4 rounded">
                <p class="text-sm text-gray-600">Reviews</p>
                <p class="text-2xl font-bold text-purple-600">{{ $stats['total_reviews'] }}</p>
            </div>
        </div>

        <div class="mb-4">
            <h3 class="font-semibold text-gray-700 mb-2">Keahlian:</h3>
            <p class="text-gray-600">{{ $stylist->specialization ?? '-' }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h3 class="text-xl font-bold mb-4">Recent Bookings</h3>
        @forelse($stylist->bookings()->latest()->take(10)->get() as $booking)
            <div class="border-b py-3 flex justify-between">
                <div>
                    <p class="font-semibold">{{ $booking->user->name }}</p>
                    <p class="text-sm text-gray-600">{{ $booking->booking_start_time->format('d M Y, H:i') }}</p>
                </div>
                <span class="px-3 py-1 rounded text-sm
                    @if($booking->status == 'completed') bg-green-100 text-green-800
                    @elseif($booking->status == 'pending') bg-yellow-100 text-yellow-800
                    @else bg-blue-100 text-blue-800
                    @endif">
                    {{ ucfirst($booking->status) }}
                </span>
            </div>
        @empty
            <p class="text-gray-500 text-center py-4">Belum ada booking</p>
        @endforelse
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-bold mb-4">Recent Reviews</h3>
        @forelse($stylist->reviews()->latest()->take(5)->get() as $review)
            <div class="border-b py-3">
                <div class="flex items-center mb-2">
                    <span class="font-semibold mr-2">{{ $review->user->name }}</span>
                    <span class="text-yellow-500">⭐ {{ $review->rating }}/5</span>
                </div>
                <p class="text-gray-600 text-sm">{{ $review->comment ?? '-' }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ $review->created_at->diffForHumans() }}</p>
            </div>
        @empty
            <p class="text-gray-500 text-center py-4">Belum ada review</p>
        @endforelse
    </div>
</div>
@endsection