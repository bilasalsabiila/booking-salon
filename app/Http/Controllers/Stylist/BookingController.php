<?php
// app/Http/Controllers/Stylist/BookingController.php

namespace App\Http\Controllers\Stylist;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $stylist = auth()->user()->stylist;

        if (!$stylist) {
            abort(403, 'Stylist profile not found');
        }

        $query = $stylist->bookings()->with(['user', 'services', 'payment']);

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter by date
        if ($request->has('date') && $request->date != '') {
            $query->whereDate('booking_start_time', $request->date);
        }

        // Default: show upcoming and active bookings
        if (!$request->has('status') && !$request->has('date')) {
            $query->whereIn('status', ['confirmed', 'on_progress'])
                ->where('booking_start_time', '>=', Carbon::now());
        }

        $bookings = $query->orderBy('booking_start_time', 'asc')->paginate(15);

        return view('stylist.bookings.index', compact('bookings'));
    }

    public function start(Booking $booking)
    {
        // Check if this booking belongs to this stylist
        if ($booking->stylist_id !== auth()->user()->stylist->id) {
            abort(403, 'Unauthorized');
        }

        if ($booking->status !== 'confirmed') {
            return redirect()->back()
                ->with('error', 'Hanya booking dengan status confirmed yang bisa dimulai!');
        }

        $booking->update(['status' => 'on_progress']);

        return redirect()->back()
            ->with('success', 'Booking dimulai! Status: On Progress');
    }

    public function complete(Booking $booking)
    {
        // Check if this booking belongs to this stylist
        if ($booking->stylist_id !== auth()->user()->stylist->id) {
            abort(403, 'Unauthorized');
        }

        if ($booking->status !== 'on_progress') {
            return redirect()->back()
                ->with('error', 'Hanya booking dengan status on progress yang bisa diselesaikan!');
        }

        $booking->update(['status' => 'completed']);

        return redirect()->back()
            ->with('success', 'Booking berhasil diselesaikan!');
    }
}