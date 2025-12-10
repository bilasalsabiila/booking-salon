<?php
// app/Http/Controllers/Admin/StylistController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stylist;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class StylistController extends Controller
{
    public function index(Request $request)
    {
        $query = Stylist::with('user');

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('specialization', 'like', "%{$search}%");
            });
        }

        $stylists = $query->latest()->paginate(10);

        return view('admin.stylists.index', compact('stylists'));
    }

    public function create()
    {
        return view('admin.stylists.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'specialization' => 'nullable|string|max:255',
        ]);

        // Buat user account untuk stylist
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'stylist',
        ]);

        // Buat stylist profile
        Stylist::create([
            'name' => $request->name,
            'specialization' => $request->specialization,
            'user_id' => $user->id,
        ]);

        return redirect()->route('admin.stylists.index')
            ->with('success', 'Stylist berhasil ditambahkan!');
    }

    public function show(Stylist $stylist)
    {
        $stylist->load(['user', 'schedules', 'bookings.user', 'reviews.user']);
        
        $stats = [
            'total_bookings' => $stylist->bookings()->count(),
            'completed_bookings' => $stylist->bookings()->where('status', 'completed')->count(),
            'average_rating' => round($stylist->averageRating(), 2),
            'total_reviews' => $stylist->reviews()->count(),
        ];

        return view('admin.stylists.show', compact('stylist', 'stats'));
    }

    public function edit(Stylist $stylist)
    {
        return view('admin.stylists.edit', compact('stylist'));
    }

    public function update(Request $request, Stylist $stylist)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:255|unique:users,email,' . $stylist->user_id,
            'specialization' => 'nullable|string|max:255',
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        // Update stylist
        $stylist->update([
            'name' => $request->name,
            'specialization' => $request->specialization,
        ]);

        // Update user account
        $userData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $stylist->user->update($userData);

        return redirect()->route('admin.stylists.index')
            ->with('success', 'Stylist berhasil diupdate!');
    }

    public function destroy(Stylist $stylist)
    {
        // Cek apakah stylist masih memiliki booking aktif
        $activeBookings = $stylist->bookings()
            ->whereIn('status', ['pending', 'confirmed', 'on_progress'])
            ->count();

        if ($activeBookings > 0) {
            return redirect()->route('admin.stylists.index')
                ->with('error', 'Tidak dapat menghapus stylist yang masih memiliki booking aktif!');
        }

        $user = $stylist->user;
        $stylist->delete();
        
        if ($user) {
            $user->delete();
        }

        return redirect()->route('admin.stylists.index')
            ->with('success', 'Stylist berhasil dihapus!');
    }
}