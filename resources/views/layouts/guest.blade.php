<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gray-100">
        
        <nav class="bg-white shadow-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <a href="{{ url('/') }}" class="flex-shrink-0 flex items-center text-lg font-bold text-gray-800">
                            {{ config('app.name', 'Salon Booking') }}
                        </a>
                    </div>
                    
                    <div class="hidden sm:flex sm:items-center sm:ml-6 space-x-4">
                        
                        @guest
                            <a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600">
                                Log in
                            </a>
                            <a href="{{ route('register') }}" class="text-white bg-indigo-600 hover:bg-indigo-700 py-2 px-3 rounded-md font-medium">
                                Register
                            </a>
                        @endguest
                        
                        @auth
                            <a href="{{ route('user.services.index') }}" class="text-gray-700 hover:text-indigo-600">Services</a>
                            
                            <a href="{{ route('user.cart.index') }}" class="text-gray-700 hover:text-indigo-600 flex items-center space-x-1">
                                <span>Keranjang</span>
                                @if(auth()->user()->carts()->count() > 0)
                                    <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1">
                                        {{ auth()->user()->carts()->count() }}
                                    </span>
                                @endif
                            </a>
                            
                            <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-indigo-600">Dashboard</a>
                        @endauth
                        
                    </div>
                </div>
            </div>
        </nav>

        <div class="min-h-screen flex flex-col pt-6 sm:pt-0 items-center">
            
            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>