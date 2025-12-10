@extends('layouts.user') {{-- Pastikan konsisten dengan layout Service/Jadwal --}}

@section('title', 'Profile Saya')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">


<div class="max-w-4xl mx-auto py-8 sm:py-12 px-4 sm:px-6 lg:px-8">
    
    {{-- Header Section (Cyan/Aqua Branding) --}}
    <header class="mb-10 text-center">
        {{-- Ikon Pengaturan --}}
        <div class="inline-flex items-center justify-center p-3 rounded-full bg-cyan-100 shadow-lg mb-3">
            <svg class="w-10 h-10 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        </div>
        <h1 class="text-4xl font-extrabold text-cyan-700">Pengaturan Profile</h1>
        <p class="text-lg text-gray-500 mt-1">Kelola informasi akun, kata sandi, dan privasi Anda.</p>
    </header>
    
    {{-- Kotak utama menampung tiga form berbeda --}}
    <div class="space-y-6">
        
        {{-- 1. Update Profile Information --}}
        <div class="p-6 bg-white shadow-xl rounded-xl border border-cyan-100">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        {{-- 2. Update Password --}}
        <div class="p-6 bg-white shadow-xl rounded-xl border border-cyan-100">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        {{-- 3. Delete Account (Tetap menggunakan skema warna bahaya/merah) --}}
        <div class="p-6 bg-white shadow-xl rounded-xl border border-red-100">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
        
    </div>
</div>
@endsection