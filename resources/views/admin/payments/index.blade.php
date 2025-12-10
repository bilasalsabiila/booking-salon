@extends('layouts.admin')

@section('title', 'Kelola Pembayaran')

@section('content')
<div class="mb-4">
    <h2 class="text-2xl font-bold text-gray-800">Kelola Pembayaran</h2>
</div>

<!-- Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-green-50 rounded-lg shadow p-6">
        <h3 class="text-sm font-semibold text-gray-600 mb-2">Total Paid</h3>
        <p class="text-3xl font-bold text-green-600">Rp {{ number_format($stats['total_paid'], 0, ',', '.') }}</p>
    </div>
    <div class="bg-yellow-50 rounded-lg shadow p-6">
        <h3 class="text-sm font-semibold text-gray-600 mb-2">Total Pending</h3>
        <p class="text-3xl font-bold text-yellow-600">Rp {{ number_format($stats['total_pending'], 0, ',', '.') }}</p>
    </div>
    <div class="bg-red-50 rounded-lg shadow p-6">
        <h3 class="text-sm font-semibold text-gray-600 mb-2">Total Failed</h3>
        <p class="text-3xl font-bold text-red-600">Rp {{ number_format($stats['total_failed'], 0, ',', '.') }}</p>
    </div>
</div>

<!-- Filter -->
<div class="bg-white rounded-lg shadow p-4 mb-4">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <select name="status" class="border rounded px-4 py-2">
            <option value="">-- Semua Status --</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
            <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
        </select>
        
        <select name="method" class="border rounded px-4 py-2">
            <option value="">-- Semua Metode --</option>
            <option value="e_wallet" {{ request('method') == 'e_wallet' ? 'selected' : '' }}>E-Wallet</option>
            <option value="cash_on_site" {{ request('method') == 'cash_on_site' ? 'selected' : '' }}>Cash on Site</option>
            <option value="bank_transfer" {{ request('method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
        </select>
        
        <input type="date" name="date" value="{{ request('date') }}" class="border rounded px-4 py-2" placeholder="Tanggal">
        
        <input type="text" name="search" value="{{ request('search') }}" class="border rounded px-4 py-2" placeholder="Cari nama user...">
        
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                🔍 Filter
            </button>
            @if(request()->hasAny(['status', 'method', 'date', 'search']))
                <a href="{{ route('admin.payments.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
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
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stylist</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Metode</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($payments as $payment)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        #{{ $payment->id }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        #{{ $payment->booking_id }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $payment->booking->user->name }}</div>
                        <div class="text-xs text-gray-500">{{ $payment->booking->user->email }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $payment->booking->stylist->name }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                        Rp {{ number_format($payment->amount, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ str_replace('_', ' ', ucfirst($payment->method)) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            @if($payment->status == 'paid') bg-green-100 text-green-800
                            @elseif($payment->status == 'pending') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        @if($payment->status == 'pending')
                            <form method="POST" action="{{ route('admin.payments.confirm', $payment) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-green-600 hover:text-green-800 font-semibold">
                                    ✓ Konfirmasi
                                </button>
                            </form>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                        Tidak ada pembayaran
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="px-6 py-4 bg-gray-50">
        {{ $payments->links() }}
    </div>
</div>
@endsection