@extends('layouts.user')

@section('title', 'Detail Booking')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">

<style>
    /* Menggunakan font Inter secara default */
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f7fafc; 
    }
    /* Warna kustom untuk hover radio button payment */
    .payment-method-label:hover {
        border-color: #06b6d4; /* hover:border-cyan-500 */
    }
    .payment-method-input:checked + span {
        border-color: #06b6d4; /* checked:border-cyan-500 */
        background-color: #ecfeff; /* checked:bg-cyan-50 */
    }
    /* Gaya untuk checked radio input review */
    .peer:checked ~ .text-3xl { /* Ukuran bintang review dikecilkan menjadi text-3xl */
        color: #f59e0b; /* text-yellow-500 */
    }
</style>

<div class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8"> 
    
    <a href="{{ route('user.bookings.index') }}" class="text-cyan-600 hover:text-cyan-800 mb-4 inline-flex items-center gap-1 text-sm font-semibold transition duration-150">
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Kembali ke Daftar Booking
    </a>

    <div class="bg-white rounded-xl shadow-xl p-6 mb-5 border-t-4 border-cyan-500">
        
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-5">
            <div>
                <p class="text-xs text-gray-500">BOOKING ID</p>
                <h1 class="text-3xl font-extrabold text-gray-900">#{{ $booking->id }}</h1>
            </div>
            <span class="mt-3 sm:mt-0 px-4 py-2 rounded-full text-md font-bold shadow-sm
                @if($booking->status == 'pending') bg-yellow-100 text-yellow-800 border border-yellow-300
                @elseif($booking->status == 'confirmed') bg-cyan-100 text-cyan-800 border border-cyan-300
                @elseif($booking->status == 'on_progress') bg-teal-100 text-teal-800 border border-teal-300
                @elseif($booking->status == 'completed') bg-green-100 text-green-800 border border-green-300
                @else bg-red-100 text-red-800 border border-red-300
                @endif">
                {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5 border-t border-b border-gray-100 py-4">
            <div>
                <p class="text-xs text-gray-500 mb-1 font-medium">Stylist</p>
                <p class="text-xl font-extrabold text-gray-900">{{ $booking->stylist->name }}</p>
                @if($booking->stylist->specialization)
                    <p class="text-sm text-cyan-600 font-semibold mt-0.5">{{ $booking->stylist->specialization }}</p>
                @endif
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1 font-medium">Waktu Janji Temu</p>
                <p class="text-xl font-bold text-gray-900">{{ $booking->booking_start_time->format('l, d F Y') }}</p>
                <p class="text-md text-gray-700 font-semibold">Pukul {{ $booking->booking_start_time->format('H:i') }} WIB</p>
            </div>
        </div>

        <div class="mb-5">
            <h3 class="text-xl font-bold text-gray-800 mb-3 border-l-4 border-cyan-400 pl-3">Daftar Layanan</h3>
            <div class="space-y-2"> @foreach($booking->services as $service)
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg shadow-sm border border-gray-100 hover:bg-cyan-50 transition duration-150">
                        <div>
                            <p class="font-bold text-gray-900 text-base">{{ $service->name }}</p>
                            <p class="text-xs text-gray-600">Qty: {{ $service->pivot->quantity }} × Rp {{ number_format($service->price, 0, ',', '.') }}</p>
                        </div>
                        <p class="text-lg font-extrabold text-gray-900">Rp {{ number_format($service->price * $service->pivot->quantity, 0, ',', '.') }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="border-t border-gray-200 pt-4 mb-5"> <div class="flex justify-between items-center">
                <span class="text-xl font-extrabold text-gray-900">GRAND TOTAL</span>
                <span class="text-4xl font-extrabold text-cyan-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </div>

        @if($booking->payment)
            <div class="bg-cyan-50 border-2 border-cyan-200 rounded-xl p-5 mb-5 shadow-md">
                <h3 class="text-lg font-bold text-cyan-800 mb-3">💰 Status Pembayaran</h3>
                <div class="flex justify-between items-center text-sm"> <div>
                        <p class="text-gray-700 font-medium">Metode: <span class="font-bold text-gray-900">{{ str_replace('_', ' ', ucfirst($booking->payment->method)) }}</span></p>
                        <p class="text-gray-700 font-medium">Status: 
                            <span class="font-extrabold {{ $booking->payment->status == 'paid' ? 'text-green-600' : 'text-yellow-600' }}">
                                {{ ucfirst($booking->payment->status) }}
                            </span>
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-600">Amount Paid</p>
                        <p class="text-xl font-extrabold text-gray-900">Rp {{ number_format($booking->payment->amount, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        @else
            @if(in_array($booking->status, ['pending', 'confirmed']))
                <div class="bg-yellow-50 border-2 border-yellow-300 rounded-xl p-5 shadow-md">
                    <h3 class="text-lg font-bold text-yellow-800 mb-4">💳 Lakukan Pembayaran</h3>
                    <form method="POST" action="{{ route('user.payment.process', $booking) }}">
                        @csrf
                        
                        <div class="mb-4"> <label class="block text-gray-700 font-bold mb-3 text-sm">Pilih Metode Pembayaran</label>
                            <div class="space-y-2"> <label class="payment-method-label flex items-center p-3 border-2 border-gray-200 rounded-lg cursor-pointer transition duration-150">
                                    <input type="radio" name="method" value="e_wallet" class="hidden payment-method-input" required>
                                    <span class="font-semibold text-md text-gray-800 ml-3">💳 E-Wallet (Gopay, OVO, Dana)</span>
                                </label>
                                <label class="payment-method-label flex items-center p-3 border-2 border-gray-200 rounded-lg cursor-pointer transition duration-150">
                                    <input type="radio" name="method" value="bank_transfer" class="hidden payment-method-input" required>
                                    <span class="font-semibold text-md text-gray-800 ml-3">🏦 Transfer Bank</span>
                                </label>
                                <label class="payment-method-label flex items-center p-3 border-2 border-gray-200 rounded-lg cursor-pointer transition duration-150">
                                    <input type="radio" name="method" value="cash_on_site" class="hidden payment-method-input" required>
                                    <span class="font-semibold text-md text-gray-800 ml-3">💵 Cash on Site (Bayar di tempat)</span>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-green-600 text-white px-5 py-3 rounded-xl hover:bg-green-700 font-extrabold text-lg shadow-lg shadow-green-300 transition duration-150">
                            ✅ Konfirmasi Pembayaran
                        </button>
                    </form>
                </div>
            @endif
        @endif

        @if($canReview)
            <div class="bg-cyan-50 border-2 border-cyan-200 rounded-xl p-5 mt-5 shadow-md">
                <h3 class="text-lg font-bold text-cyan-800 mb-4">⭐ Beri Rating & Review</h3>
                <form method="POST" action="{{ route('user.review.store', $booking) }}">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2 text-sm">Rating</label>
                        <div class="flex gap-1"> @for($i = 1; $i <= 5; $i++)
                                <label class="cursor-pointer">
                                    <input type="radio" name="rating" value="{{ $i }}" class="hidden peer" required>
                                    <span class="text-3xl peer-checked:text-yellow-500 text-gray-300 hover:text-yellow-400 transition duration-150">⭐</span>
                                </label>
                            @endfor
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="block text-gray-700 font-bold mb-2 text-sm">Komentar (Opsional)</label>
                        <textarea name="comment" rows="3" 
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-cyan-500 focus:border-cyan-500 transition duration-150"
                                    placeholder="Bagaimana pengalaman Anda?"></textarea>
                    </div>

                    <button type="submit" class="bg-cyan-600 text-white px-5 py-2.5 rounded-xl hover:bg-cyan-700 font-bold shadow-lg shadow-cyan-300 transition duration-150">
                        📝 Kirim Review
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection