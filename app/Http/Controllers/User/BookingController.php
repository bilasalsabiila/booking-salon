<?php
// app/Http/Controllers/User/BookingController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Stylist;
use App\Models\Schedule;
use App\Models\Cart;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        // Get cart items
        $carts = auth()->user()->carts()->with('service')->get();

        if ($carts->isEmpty()) {
            return redirect()->route('user.services.index')
                ->with('error', 'Keranjang kosong! Silakan tambahkan service terlebih dahulu.');
        }

        // Calculate total duration
        $totalDuration = $carts->sum(function($cart) {
            return $cart->service->duration_minutes * $cart->quantity;
        });

        // Get all stylists
        $stylists = Stylist::all();

        // Get selected stylist's available schedules if stylist is selected
        $availableSchedules = [];
        if ($request->has('stylist_id') && $request->stylist_id != '') {
            $stylistId = $request->stylist_id;
            
            // Get schedules for next 30 days
            $availableSchedules = Schedule::where('stylist_id', $stylistId)
                ->where('is_available', true)
                ->where('date', '>=', Carbon::today())
                ->where('date', '<=', Carbon::today()->addDays(30))
                ->orderBy('date', 'asc')
                ->orderBy('start_time', 'asc')
                ->get();
        }

        return view('user.booking.create', compact('carts', 'totalDuration', 'stylists', 'availableSchedules'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'stylist_id' => 'required|exists:stylists,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required|date_format:H:i',
        ]);

        // Get cart items
        $carts = auth()->user()->carts()->with('service')->get();

        if ($carts->isEmpty()) {
            return redirect()->route('user.services.index')
                ->with('error', 'Keranjang kosong!');
        }

        // Calculate total duration
        $totalDuration = $carts->sum(function($cart) {
            return $cart->service->duration_minutes * $cart->quantity;
        });

        // Combine date and time
        $bookingStartTime = Carbon::parse($request->booking_date . ' ' . $request->booking_time);

        // Check if stylist is available at this time
        $schedule = Schedule::where('stylist_id', $request->stylist_id)
            ->where('date', $request->booking_date)
            ->where('is_available', true)
            ->where('start_time', '<=', $request->booking_time)
            ->where('end_time', '>=', $bookingStartTime->copy()->addMinutes($totalDuration)->format('H:i:s'))
            ->first();

        if (!$schedule) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Stylist tidak tersedia pada waktu yang dipilih atau durasi service melebihi jadwal stylist!');
        }

        // Check for conflicting bookings
        $conflict = Booking::where('stylist_id', $request->stylist_id)
            ->whereDate('booking_start_time', $request->booking_date)
            ->whereIn('status', ['pending', 'confirmed', 'on_progress'])
            ->where(function($query) use ($bookingStartTime, $totalDuration) {
                $endTime = $bookingStartTime->copy()->addMinutes($totalDuration);
                $query->whereBetween('booking_start_time', [$bookingStartTime, $endTime])
                    ->orWhere(function($q) use ($bookingStartTime, $endTime) {
                        // Check if existing booking overlaps with new booking
                        $q->where('booking_start_time', '<=', $bookingStartTime)
                          ->whereRaw('DATE_ADD(booking_start_time, INTERVAL ? MINUTE) > ?', [60, $bookingStartTime]);
                    });
            })
            ->exists();

        if ($conflict) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Waktu booking bentrok dengan booking lain!');
        }

        // Create booking
        $booking = Booking::create([
            'user_id' => auth()->id(),
            'stylist_id' => $request->stylist_id,
            'booking_start_time' => $bookingStartTime,
            'status' => 'pending',
        ]);

        // Attach services from cart
        foreach ($carts as $cart) {
            $booking->services()->attach($cart->service_id, [
                'quantity' => $cart->quantity
            ]);
        }

        // Clear cart
        auth()->user()->carts()->delete();

        return redirect()->route('user.booking.show', $booking)
            ->with('success', 'Booking berhasil dibuat! Silakan lakukan pembayaran.');
    }

    public function index(Request $request)
    {
        $query = auth()->user()->bookings()->with(['stylist', 'services', 'payment']);

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $bookings = $query->orderBy('booking_start_time', 'desc')->paginate(10);

        return view('user.booking.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        // Check if booking belongs to current user
        if ($booking->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $booking->load(['stylist', 'services', 'payment']);

        // Calculate total
        $total = $booking->totalPrice();

        // Check if can review (booking completed and no review yet)
        $canReview = $booking->status === 'completed' && 
                     !auth()->user()->reviews()
                         ->where('stylist_id', $booking->stylist_id)
                         ->whereDate('created_at', $booking->updated_at)
                         ->exists();

        return view('user.booking.show', compact('booking', 'total', 'canReview'));
    }
}