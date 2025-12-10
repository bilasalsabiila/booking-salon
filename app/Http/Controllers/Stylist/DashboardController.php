<?php
// app/Http/Controllers/Stylist/DashboardController.php

namespace App\Http\Controllers\Stylist;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stylist = auth()->user()->stylist;

        if (!$stylist) {
            abort(403, 'Stylist profile not found');
        }

        $stats = [
            'total_bookings' => $stylist->bookings()->count(),
            'today_bookings' => $stylist->bookings()
                ->whereDate('booking_start_time', Carbon::today())
                ->count(),
            'pending_bookings' => $stylist->bookings()
                ->where('status', 'pending')
                ->count(),
            'completed_bookings' => $stylist->bookings()
                ->where('status', 'completed')
                ->count(),
            'average_rating' => round($stylist->averageRating(), 2),
            'total_reviews' => $stylist->reviews()->count(),
        ];

        // Today's schedule
        $today_bookings = $stylist->bookings()
            ->with(['user', 'services'])
            ->whereDate('booking_start_time', Carbon::today())
            ->orderBy('booking_start_time', 'asc')
            ->get();

        // Upcoming bookings (next 7 days)
        $upcoming_bookings = $stylist->bookings()
            ->with(['user', 'services'])
            ->where('booking_start_time', '>', Carbon::now())
            ->where('booking_start_time', '<=', Carbon::now()->addDays(7))
            ->whereIn('status', ['confirmed', 'on_progress'])
            ->orderBy('booking_start_time', 'asc')
            ->get();

        // Recent reviews
        $recent_reviews = $stylist->reviews()
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('stylist.dashboard', compact(
            'stylist',
            'stats',
            'today_bookings',
            'upcoming_bookings',
            'recent_reviews'
        ));
    }
}