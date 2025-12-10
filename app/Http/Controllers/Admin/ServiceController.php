<?php
// app/Http/Controllers/Admin/ServiceController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::query();

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by price
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $services = $query->latest()->paginate(10);

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
        ]);

        Service::create($request->all());

        return redirect()->route('admin.services.index')
            ->with('success', 'Service berhasil ditambahkan!');
    }

    public function show(Service $service)
    {
        $service->load('bookings.user');
        
        $stats = [
            'total_bookings' => $service->bookings()->count(),
            'total_revenue' => $service->bookings()
                ->whereHas('payment', function($q) {
                    $q->where('status', 'paid');
                })
                ->get()
                ->sum(function($booking) use ($service) {
                    return $booking->services()
                        ->where('service_id', $service->id)
                        ->first()
                        ->pivot
                        ->quantity * $service->price;
                }),
        ];

        return view('admin.services.show', compact('service', 'stats'));
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
        ]);

        $service->update($request->all());

        return redirect()->route('admin.services.index')
            ->with('success', 'Service berhasil diupdate!');
    }

    public function destroy(Service $service)
    {
        // Cek apakah service masih digunakan dalam booking aktif
        $activeBookings = $service->bookings()
            ->whereIn('status', ['pending', 'confirmed', 'on_progress'])
            ->count();

        if ($activeBookings > 0) {
            return redirect()->route('admin.services.index')
                ->with('error', 'Tidak dapat menghapus service yang masih digunakan dalam booking aktif!');
        }

        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Service berhasil dihapus!');
    }
}