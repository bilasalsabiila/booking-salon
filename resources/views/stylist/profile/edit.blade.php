@extends('layouts.stylist')

@section('title', 'Edit Profil')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit Profil Saya</h2>
        
        <form method="POST" action="{{ route('stylist.profile.update') }}">
            @csrf
            @method('PATCH')
            
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nama</label>
                <input type="text" value="{{ auth()->user()->name }}" class="w-full border rounded px-4 py-2 bg-gray-100" disabled>
                <p class="text-xs text-gray-500 mt-1">Hubungi admin untuk mengubah nama</p>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Email</label>
                <input type="email" value="{{ auth()->user()->email }}" class="w-full border rounded px-4 py-2 bg-gray-100" disabled>
                <p class="text-xs text-gray-500 mt-1">Hubungi admin untuk mengubah email</p>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Keahlian / Spesialisasi</label>
                <textarea name="specialization" rows="4" 
                          class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                          placeholder="Contoh: Ahli dalam potong rambut modern, hair coloring, smoothing, dan rebonding">{{ old('specialization', $stylist->specialization) }}</textarea>
                <p class="text-xs text-gray-500 mt-1">Jelaskan keahlian Anda untuk ditampilkan ke customer</p>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-indigo-500 text-white px-6 py-2 rounded hover:bg-indigo-600 font-semibold">
                    💾 Update Profil
                </button>
                <a href="{{ route('stylist.dashboard') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600 font-semibold">
                    ← Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection