<?php
// app/Http/Controllers/Admin/BookingController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'stylist', 'services', 'payment']);

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter by stylist
        if ($request->has('stylist_id') && $request->stylist_id != '') {
            $query->where('stylist_id', $request->stylist_id);
        }

        // Filter by date
        if ($request->has('date') && $request->date != '') {
            $query->whereDate('booking_start_time', $request->date);
        }

        // Search by user name
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $bookings = $query->orderBy('booking_start_time', 'desc')->paginate(15);

        $stylists = \App\Models\Stylist::all();

        return view('admin.bookings.index', compact('bookings', 'stylists'));
    }

    public function approve(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Hanya booking dengan status pending yang bisa di-approve!');
        }

        $booking->update(['status' => 'confirmed']);

        return redirect()->back()
            ->with('success', 'Booking berhasil di-approve!');
    }

    public function decline(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Hanya booking dengan status pending yang bisa di-decline!');
        }

        $booking->update(['status' => 'declined']);

        return redirect()->back()
            ->with('success', 'Booking berhasil di-decline!');
    }

    public function complete(Booking $booking)
    {
        if (!in_array($booking->status, ['confirmed', 'on_progress'])) {
            return redirect()->back()
                ->with('error', 'Status booking tidak valid untuk diselesaikan!');
        }

        $booking->update(['status' => 'completed']);

        return redirect()->back()
            ->with('success', 'Booking berhasil diselesaikan!');
    }
}