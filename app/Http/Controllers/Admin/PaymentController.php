<?php
// app/Http/Controllers/Admin/PaymentController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['booking.user', 'booking.stylist']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        
        // Filter by method  
        if ($request->filled('method')) {
            $query->where('method', $request->input('method'));
        }

        // Filter by date
        if ($request->has('date') && $request->date != '') {
            $query->whereDate('created_at', $request->date);
        }

        // Search by user name
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('booking.user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $payments = $query->orderBy('created_at', 'desc')->paginate(15);

        // Statistics
        $stats = [
            'total_paid' => Payment::where('status', 'paid')->sum('amount'),
            'total_pending' => Payment::where('status', 'pending')->sum('amount'),
            'total_failed' => Payment::where('status', 'failed')->sum('amount'),
        ];

        return view('admin.payments.index', compact('payments', 'stats'));
    }

    public function confirm(Payment $payment)
    {
        if ($payment->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Hanya payment dengan status pending yang bisa dikonfirmasi!');
        }

        $payment->update(['status' => 'paid']);

        // Update booking status to confirmed if still pending
        if ($payment->booking->status === 'pending') {
            $payment->booking->update(['status' => 'confirmed']);
        }

        return redirect()->back()
            ->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }
}