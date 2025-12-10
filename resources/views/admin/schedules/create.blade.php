@extends('layouts.admin')

@section('title', 'Tambah Jadwal')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Tambah Jadwal Baru</h2>
        
        <form method="POST" action="{{ route('admin.schedules.store') }}">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Stylist <span class="text-red-500">*</span></label>
                <select name="stylist_id" class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('stylist_id') border-red-500 @enderror" required>
                    <option value="">-- Pilih Stylist --</option>
                    @foreach($stylists as $stylist)
                        <option value="{{ $stylist->id }}" {{ old('stylist_id') == $stylist->id ? 'selected' : '' }}>
                            {{ $stylist->name }}
                        </option>
                    @endforeach
                </select>
                @error('stylist_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Tanggal <span class="text-red-500">*</span></label>
                <input type="date" name="date" value="{{ old('date') }}" 
                       min="{{ date('Y-m-d') }}"
                       class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('date') border-red-500 @enderror" 
                       required>
                @error('date')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Waktu Mulai <span class="text-red-500">*</span></label>
                    <input type="time" name="start_time" value="{{ old('start_time') }}" 
                           class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('start_time') border-red-500 @enderror" 
                           required>
                    @error('start_time')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Waktu Selesai <span class="text-red-500">*</span></label>
                    <input type="time" name="end_time" value="{{ old('end_time') }}" 
                           class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('end_time') border-red-500 @enderror" 
                           required>
                    @error('end_time')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_available" value="1" {{ old('is_available', 1) ? 'checked' : '' }} class="mr-2">
                    <span class="text-gray-700">Available (centang jika jadwal tersedia untuk booking)</span>
                </label>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 font-semibold">
                    💾 Simpan
                </button>
                <a href="{{ route('admin.schedules.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600 font-semibold">
                    ← Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection