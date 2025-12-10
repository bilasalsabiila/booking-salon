@extends('layouts.admin')

@section('title', 'Kelola Jadwal')

@section('content')
<div class="mb-4 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-gray-800">Kelola Jadwal Stylist</h2>
    <a href="{{ route('admin.schedules.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
        + Tambah Jadwal
    </a>
</div>

<!-- Filter -->
<div class="bg-white rounded-lg shadow p-4 mb-4">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <select name="stylist_id" class="border rounded px-4 py-2">
            <option value="">-- Semua Stylist --</option>
            @foreach($stylists as $stylist)
                <option value="{{ $stylist->id }}" {{ request('stylist_id') == $stylist->id ? 'selected' : '' }}>
                    {{ $stylist->name }}
                </option>
            @endforeach
        </select>
        
        <input type="date" name="date" value="{{ request('date') }}" class="border rounded px-4 py-2">
        
        <select name="is_available" class="border rounded px-4 py-2">
            <option value="">-- Semua Status --</option>
            <option value="1" {{ request('is_available') === '1' ? 'selected' : '' }}>Available</option>
            <option value="0" {{ request('is_available') === '0' ? 'selected' : '' }}>Not Available</option>
        </select>
        
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                🔍 Filter
            </button>
            @if(request()->hasAny(['stylist_id', 'date', 'is_available']))
                <a href="{{ route('admin.schedules.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Table -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stylist</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($schedules as $schedule)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900">{{ $schedule->stylist->name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        {{ \Carbon\Carbon::parse($schedule->date)->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - 
                        {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($schedule->is_available)
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                Available
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                Not Available
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="{{ route('admin.schedules.edit', $schedule) }}" class="text-green-600 hover:text-green-800 mr-3">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.schedules.destroy', $schedule) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800" 
                                    onclick="return confirm('Yakin hapus jadwal ini?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                        Tidak ada jadwal
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="px-6 py-4 bg-gray-50">
        {{ $schedules->links() }}
    </div>
</div>
@endsection