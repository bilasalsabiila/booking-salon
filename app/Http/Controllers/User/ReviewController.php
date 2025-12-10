<?php
// app/Http/Controllers/User/ReviewController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Booking $booking, Request $request)
    {
        // Check if booking belongs to current user
        if ($booking->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        // Check if booking is completed
        if ($booking->status !== 'completed') {
            return redirect()->back()
                ->with('error', 'Hanya booking yang sudah selesai yang bisa direview!');
        }

        // Check if already reviewed
        $existingReview = Review::where('user_id', auth()->id())
            ->where('stylist_id', $booking->stylist_id)
            ->whereDate('created_at', $booking->updated_at)
            ->first();

        if ($existingReview) {
            return redirect()->back()
                ->with('error', 'Anda sudah memberikan review untuk booking ini!');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        Review::create([
            'user_id' => auth()->id(),
            'stylist_id' => $booking->stylist_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->route('user.bookings.show', $booking)
            ->with('success', 'Review berhasil dikirim! Terima kasih atas feedback Anda.');
    }
}