@extends('layouts.admin')

@section('title', 'Tambah Stylist')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Tambah Stylist Baru</h2>
        
        <form method="POST" action="{{ route('admin.stylists.store') }}">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nama <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" 
                       class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror" 
                       required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}" 
                       class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror" 
                       required>
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Email akan digunakan untuk login stylist</p>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Password <span class="text-red-500">*</span></label>
                <input type="password" name="password" 
                       class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('password') border-red-500 @enderror" 
                       required>
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter</p>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Konfirmasi Password <span class="text-red-500">*</span></label>
                <input type="password" name="password_confirmation" 
                       class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                       required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Keahlian</label>
                <textarea name="specialization" rows="3" 
                          class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          placeholder="Contoh: Potong rambut modern, Hair coloring, Smoothing">{{ old('specialization') }}</textarea>
                @error('specialization')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Opsional - Jelaskan keahlian stylist</p>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 font-semibold">
                    💾 Simpan
                </button>
                <a href="{{ route('admin.stylists.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600 font-semibold">
                    ← Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection