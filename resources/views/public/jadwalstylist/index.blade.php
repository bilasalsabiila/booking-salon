@extends('layouts.user')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f7fafc;
    }
</style>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-16">

    <!-- Header -->
    <div class="text-center mb-12">
        <div class="w-20 h-20 mx-auto mb-4 bg-cyan-600 rounded-full flex items-center justify-center shadow-xl shadow-cyan-500/50 transform hover:scale-105 transition duration-300">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>

        <h2 class="text-5xl font-extrabold text-gray-900 mb-2">Jadwal Stylist</h2>
        <p class="text-xl text-gray-600 font-medium">Informasi kerja stylist Adore Hair Studio. Pesan slot Anda sekarang!</p>
    </div>

    <!-- Table -->
    <div class="flex justify-center">
        <div class="w-full lg:w-10/12 xl:w-8/12">
            <div class="bg-white rounded-2xl shadow-3xl shadow-gray-200 overflow-hidden border border-gray-100">

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-cyan-700">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-extrabold text-white uppercase tracking-wider rounded-tl-2xl">
                                    Stylist
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-extrabold text-white uppercase tracking-wider">
                                    Hari
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-extrabold text-white uppercase tracking-wider">
                                    Jam Mulai
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-extrabold text-white uppercase tracking-wider rounded-tr-2xl">
                                    Jam Selesai
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach($schedules as $schedule)
                            <tr class="hover:bg-cyan-50 transition duration-150">

                                <!-- Stylist -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-full bg-cyan-500 flex items-center justify-center text-white font-bold text-lg shadow-md">
                                            {{ strtoupper(substr($schedule->stylist->name, 0, 1)) }}
                                        </div>
                                        <span class="text-gray-900 font-semibold">{{ $schedule->stylist->name }}</span>
                                    </div>
                                </td>

                                <!-- Hari -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $dayClass = strtolower($schedule->day);
                                        $colorMap = [
                                            'senin' => 'bg-cyan-100 text-cyan-800', 
                                            'selasa' => 'bg-teal-100 text-teal-800', 
                                            'rabu' => 'bg-blue-100 text-blue-800',
                                            'kamis' => 'bg-green-100 text-green-800',
                                            'jumat' => 'bg-yellow-100 text-yellow-800',
                                            'sabtu' => 'bg-purple-100 text-purple-800',
                                            'minggu' => 'bg-red-100 text-red-800',
                                        ];
                                        $badgeClass = $colorMap[$dayClass] ?? 'bg-gray-200 text-gray-800';
                                    @endphp
                                    <span class="px-3 py-1 inline-flex text-sm font-bold rounded-full {{ $badgeClass }}">
                                        {{ $schedule->day }}
                                    </span>
                                </td>

                                <!-- Jam Mulai -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg bg-green-50 text-green-700 border-l-4 border-green-400 font-bold text-sm shadow-sm">
                                        {{ $schedule->start_time }}
                                    </span>
                                </td>

                                <!-- Jam Selesai -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg bg-red-50 text-red-700 border-l-4 border-red-400 font-bold text-sm shadow-sm">
                                        {{ $schedule->end_time }}
                                    </span>
                                </td>

                            </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>

    <!-- Booking Button -->
    <div class="text-center mt-12">
        <a href="{{ route('user.bookings.index') }}" 
            class="inline-block bg-cyan-600 text-white text-lg font-bold px-8 py-3 rounded-full shadow-lg shadow-cyan-300 hover:bg-cyan-700 transition duration-300 transform hover:scale-[1.02]">
            Pesan Slot Sekarang!
        </a>
    </div>

</div>

@endsection
