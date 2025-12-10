@extends('layouts.user')

@section('title', 'Keranjang Saya')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">

<div class="mb-8 text-center">
    <h1 class="text-4xl font-extrabold text-cyan-700 mb-2 drop-shadow-sm">🛒 Keranjang Saya</h1>
    <p class="text-gray-600 text-lg">Review service yang akan Anda booking</p>
</div>

@if($carts->count() > 0)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Cart Items -->
        <div class="lg:col-span-2 space-y-5">
            @foreach($carts as $cart)
                <div class="bg-white rounded-2xl shadow-lg border border-cyan-100 p-6 transition hover:shadow-cyan-200/60">

                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-cyan-700">{{ $cart->service->name }}</h3>
                            <p class="text-gray-600 mt-1">{{ $cart->service->description }}</p>

                            <div class="mt-4 flex items-center gap-6">
                                <div>
                                    <p class="text-sm text-gray-500">Harga Satuan</p>
                                    <p class="text-xl font-extrabold text-cyan-600">
                                        Rp {{ number_format($cart->service->price, 0, ',', '.') }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Durasi</p>
                                    <p class="text-lg font-semibold text-gray-700">
                                        {{ $cart->service->duration_minutes }} mnt
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Hapus -->
                        <form method="POST" action="{{ route('user.cart.destroy', $cart) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 ml-4">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 
                                          1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                    </path>
                                </svg>
                            </button>
                        </form>
                    </div>

                    <!-- Subtotal + Qty -->
                    <div class="mt-5 flex items-center justify-between border-t pt-5">

                        <div class="flex items-center gap-3">
                            <label class="text-gray-700 font-medium">Jumlah:</label>

                            <form method="POST" action="{{ route('user.cart.update', $cart) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')

                                <input type="number"
                                       name="quantity"
                                       value="{{ $cart->quantity }}"
                                       min="1" max="10"
                                       class="w-20 border border-cyan-300 rounded-lg px-3 py-1 text-center focus:ring-cyan-400 focus:border-cyan-400"
                                       onchange="this.form.submit()">
                            </form>
                        </div>

                        <div class="text-right">
                            <p class="text-sm text-gray-600">Subtotal</p>
                            <p class="text-2xl font-extrabold text-cyan-700">
                                Rp {{ number_format($cart->subtotal(), 0, ',', '.') }}
                            </p>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        <!-- Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-xl border border-cyan-100 p-6 sticky top-4">

                <h3 class="text-2xl font-bold text-cyan-700 mb-5">Ringkasan</h3>

                <div class="space-y-4 mb-8">
                    <div class="flex justify-between text-gray-700">
                        <span>Total Items</span>
                        <span class="font-semibold">{{ $carts->sum('quantity') }}</span>
                    </div>

                    <div class="flex justify-between text-gray-700">
                        <span>Total Durasi</span>
                        <span class="font-semibold">{{ $totalDuration }} menit</span>
                    </div>

                    <div class="border-t pt-4 flex justify-between">
                        <span class="text-xl font-bold text-gray-900">Total Harga</span>
                        <span class="text-3xl font-extrabold text-cyan-600">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <!-- Booking Button -->
                <a href="{{ route('user.booking.create') }}"
                   class="block w-full bg-gradient-to-r from-cyan-500 to-cyan-600 text-white text-center 
                          px-6 py-3 rounded-xl hover:from-cyan-600 hover:to-cyan-700 font-bold text-lg shadow-md">
                    Lanjut ke Booking →
                </a>

                <a href="{{ route('user.services.index') }}"
                   class="block w-full text-center text-cyan-700 hover:text-cyan-900 mt-4 font-semibold">
                    ← Tambah Service Lainnya
                </a>
            </div>
        </div>

    </div>

@else
    <div class="bg-white rounded-2xl shadow-lg border border-cyan-100 p-12 text-center">
        <div class="text-6xl mb-4">🛒</div>
        <h2 class="text-2xl font-bold text-cyan-700 mb-2">Keranjang Kosong</h2>
        <p class="text-gray-600 mb-6">Belum ada service yang ditambahkan</p>

        <a href="{{ route('user.services.index') }}"
           class="inline-block bg-gradient-to-r from-cyan-500 to-cyan-600 text-white px-8 py-3 rounded-xl 
                  hover:from-cyan-600 hover:to-cyan-700 font-bold shadow-md">
            Browse Services
        </a>
    </div>
@endif

@endsection
