<?php
// app/Http/Controllers/Stylist/ReviewController.php

namespace App\Http\Controllers\Stylist;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $stylist = auth()->user()->stylist;

        if (!$stylist) {
            abort(403, 'Stylist profile not found');
        }

        $query = $stylist->reviews()->with('user');

        // Filter by rating
        if ($request->has('rating') && $request->rating != '') {
            $query->where('rating', $request->rating);
        }

        $reviews = $query->latest()->paginate(15);

        $stats = [
            'average_rating' => round($stylist->averageRating(), 2),
            'total_reviews' => $stylist->reviews()->count(),
            'five_star' => $stylist->reviews()->where('rating', 5)->count(),
            'four_star' => $stylist->reviews()->where('rating', 4)->count(),
            'three_star' => $stylist->reviews()->where('rating', 3)->count(),
            'two_star' => $stylist->reviews()->where('rating', 2)->count(),
            'one_star' => $stylist->reviews()->where('rating', 1)->count(),
        ];

        return view('stylist.reviews.index', compact('reviews', 'stats'));
    }
}