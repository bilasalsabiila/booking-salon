<?php
// app/Http/Controllers/User/CartController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Service;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $carts = auth()->user()->carts()->with('service')->get();
        
        $total = $carts->sum(function($cart) {
            return $cart->subtotal();
        });

        $totalDuration = $carts->sum(function($cart) {
            return $cart->service->duration_minutes * $cart->quantity;
        });

        return view('user.cart.index', compact('carts', 'total', 'totalDuration'));
    }

    public function add(Service $service, Request $request)
    {
        $request->validate([
            'quantity' => 'nullable|integer|min:1|max:10',
        ]);

        $quantity = $request->get('quantity', 1);

        // Cek apakah service sudah ada di cart
        $existingCart = auth()->user()->carts()
            ->where('service_id', $service->id)
            ->first();

        if ($existingCart) {
            // Update quantity
            $existingCart->update([
                'quantity' => $existingCart->quantity + $quantity
            ]);
            
            return redirect()->back()
                ->with('success', 'Quantity service berhasil diupdate di keranjang!');
        }

        // Tambahkan ke cart
        Cart::create([
            'user_id' => auth()->id(),
            'service_id' => $service->id,
            'quantity' => $quantity,
        ]);

        return redirect()->back()
            ->with('success', 'Service berhasil ditambahkan ke keranjang!');
    }

    public function update(Cart $cart, Request $request)
    {
        // Check if cart belongs to current user
        if ($cart->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        $cart->update([
            'quantity' => $request->quantity
        ]);

        return redirect()->back()
            ->with('success', 'Keranjang berhasil diupdate!');
    }

    public function destroy(Cart $cart)
    {
        // Check if cart belongs to current user
        if ($cart->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $cart->delete();

        return redirect()->back()
            ->with('success', 'Item berhasil dihapus dari keranjang!');
    }
}