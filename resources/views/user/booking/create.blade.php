@extends('layouts.user')

@section('title', 'Buat Booking')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-4xl font-bold text-gray-900 mb-8">Buat Booking</h1>

    @if($carts->isEmpty())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            Keranjang kosong! <a href="{{ route('user.services.index') }}" class="font-bold underline">Tambahkan service terlebih dahulu</a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Form -->
            <div class="lg:col-span-2">
                <form method="POST" action="{{ route('user.booking.store') }}" id="bookingForm">
                    @csrf
                    
                    <div class="bg-white rounded-lg shadow p-6 mb-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">1. Pilih Stylist</h2>
                        
                        <div class="grid grid-cols-1 gap-4">
                            @foreach($stylists as $stylist)
                                <label class="flex items-center p-4 border-2 rounded-lg cursor-pointer hover:border-indigo-500 transition
                                    {{ old('stylist_id') == $stylist->id ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200' }}">
                                    <input type="radio" name="stylist_id" value="{{ $stylist->id }}" 
                                           class="mr-3" 
                                           {{ old('stylist_id') == $stylist->id ? 'checked' : '' }}
                                           onchange="loadSchedules({{ $stylist->id }})"
                                           required>
                                    <div class="flex-1">
                                        <p class="font-bold text-gray-900">{{ $stylist->name }}</p>
                                        <p class="text-sm text-gray-600">{{ $stylist->specialization ?? 'Stylist profesional' }}</p>
                                        <p class="text-sm text-yellow-600 mt-1">⭐ {{ number_format($stylist->averageRating(), 1) }} ({{ $stylist->reviews()->count() }} reviews)</p>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('stylist_id')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="bg-white rounded-lg shadow p-6 mb-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">2. Pilih Tanggal & Waktu</h2>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Tanggal <span class="text-red-500">*</span></label>
                            <input type="date" name="booking_date" 
                                   value="{{ old('booking_date') }}"
                                   min="{{ date('Y-m-d') }}"
                                   class="w-full border rounded px-4 py-2 @error('booking_date') border-red-500 @enderror"
                                   required>
                            @error('booking_date')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Waktu <span class="text-red-500">*</span></label>
                            <input type="time" name="booking_time" 
                                   value="{{ old('booking_time') }}"
                                   class="w-full border rounded px-4 py-2 @error('booking_time') border-red-500 @enderror"
                                   required>
                            @error('booking_time')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            <p class="text-sm text-gray-500 mt-1">Format: HH:MM (contoh: 09:00)</p>
                        </div>

                        <div class="bg-blue-50 border-l-4 border-blue-500 p-4">
                            <p class="text-sm text-blue-800">
                                💡 <strong>Tips:</strong> Pastikan waktu yang dipilih sesuai dengan jadwal stylist yang tersedia.
                            </p>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 text-white px-6 py-4 rounded-lg hover:bg-indigo-700 font-bold text-lg">
                        📅 Buat Booking
                    </button>
                </form>
            </div>

            <!-- Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow p-6 sticky top-4">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Services yang dipilih</h3>
                    
                    <div class="space-y-3 mb-4">
                        @foreach($carts as $cart)
                            <div class="border-b pb-3">
                                <p class="font-semibold text-gray-900">{{ $cart->service->name }}</p>
                                <p class="text-sm text-gray-600">Qty: {{ $cart->quantity }} × Rp {{ number_format($cart->service->price, 0, ',', '.') }}</p>
                                <p class="text-sm text-gray-600">Durasi: {{ $cart->service->duration_minutes * $cart->quantity }} menit</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t pt-4 space-y-2">
                        <div class="flex justify-between text-gray-700">
                            <span>Total Durasi</span>
                            <span class="font-semibold">{{ $totalDuration }} menit</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-lg font-bold text-gray-900">Total Harga</span>
                            <span class="text-2xl font-bold text-indigo-600">Rp {{ number_format($carts->sum(fn($c) => $c->subtotal()), 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
function loadSchedules(stylistId) {
    // Optional: Implementasi AJAX untuk load jadwal real-time
    console.log('Selected stylist:', stylistId);
}
</script>
@endsection