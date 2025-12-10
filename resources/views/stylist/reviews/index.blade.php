@extends('layouts.stylist')

@section('title', 'Review & Rating')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Review & Rating Saya</h2>
</div>

<!-- Stats -->
<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
    <div class="bg-yellow-50 rounded-lg shadow p-4 text-center">
        <p class="text-sm text-gray-600">Rata-rata</p>
        <p class="text-3xl font-bold text-yellow-600">{{ $stats['average_rating'] }}</p>
        <p class="text-xs text-gray-500">dari {{ $stats['total_reviews'] }} review</p>
    </div>
    <div class="bg-green-50 rounded-lg shadow p-4 text-center">
        <p class="text-sm text-gray-600">⭐⭐⭐⭐⭐</p>
        <p class="text-2xl font-bold text-green-600">{{ $stats['five_star'] }}</p>
    </div>
    <div class="bg-blue-50 rounded-lg shadow p-4 text-center">
        <p class="text-sm text-gray-600">⭐⭐⭐⭐</p>
        <p class="text-2xl font-bold text-blue-600">{{ $stats['four_star'] }}</p>
    </div>
    <div class="bg-indigo-50 rounded-lg shadow p-4 text-center">
        <p class="text-sm text-gray-600">⭐⭐⭐</p>
        <p class="text-2xl font-bold text-indigo-600">{{ $stats['three_star'] }}</p>
    </div>
    <div class="bg-gray-50 rounded-lg shadow p-4 text-center">
        <p class="text-sm text-gray-600">⭐⭐ / ⭐</p>
        <p class="text-2xl font-bold text-gray-600">{{ $stats['two_star'] + $stats['one_star'] }}</p>
    </div>
</div>

<!-- Filter -->
<div class="bg-white rounded-lg shadow p-4 mb-4">
    <form method="GET" class="flex gap-4">
        <select name="rating" class="border rounded px-4 py-2">
            <option value="">-- Semua Rating --</option>
            <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>⭐ 5</option>
            <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>⭐ 4</option>
            <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>⭐ 3</option>
            <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>⭐ 2</option>
            <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>⭐ 1</option>
        </select>
        <button type="submit" class="bg-indigo-500 text-white px-6 py-2 rounded hover:bg-indigo-600">
            🔍 Filter
        </button>
        @if(request('rating'))
            <a href="{{ route('stylist.reviews.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                Reset
            </a>
        @endif
    </form>
</div>

<!-- Reviews List -->
<div class="space-y-4">
    @forelse($reviews as $review)
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <p class="font-bold text-gray-900">{{ $review->user->name }}</p>
                    <p class="text-sm text-gray-500">{{ $review->created_at->format('d M Y, H:i') }}</p>
                </div>
                <span class="text-yellow-500 font-bold text-lg">⭐ {{ $review->rating }}/5</span>
            </div>
            <p class="text-gray-700">{{ $review->comment ?? '(Tidak ada komentar)' }}</p>
        </div>
    @empty
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <p class="text-gray-500 text-lg">Belum ada review 😊</p>
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $reviews->links() }}
</div>
@endsection