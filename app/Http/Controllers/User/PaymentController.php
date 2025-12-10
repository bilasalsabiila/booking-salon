<?php
// app/Http/Controllers/User/PaymentController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function process(Booking $booking, Request $request)
    {
        // Check if booking belongs to current user
        if ($booking->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        // Check if booking already has payment
        if ($booking->payment) {
            return redirect()->route('user.bookings.show', $booking)
                ->with('error', 'Booking ini sudah memiliki pembayaran!');
        }

        // Check booking status
        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return redirect()->route('user.bookings.show', $booking)
                ->with('error', 'Status booking tidak valid untuk pembayaran!');
        }

        $request->validate([
            'method' => 'required|in:e_wallet,cash_on_site,bank_transfer',
        ]);

        // Calculate total amount
        $amount = $booking->totalPrice();

        // Create payment
        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => $amount,
            'method' => $request->method,
            'status' => $request->method === 'cash_on_site' ? 'pending' : 'paid',
        ]);

        // Update booking status based on payment method
        if ($request->method === 'cash_on_site') {
            // Cash on site - payment pending, waiting for admin confirmation
            $message = 'Booking berhasil! Silakan bayar di tempat saat datang.';
        } else {
            // E-wallet or bank transfer - assume instant payment (in real app, integrate with payment gateway)
            $booking->update(['status' => 'confirmed']);
            $message = 'Pembayaran berhasil! Booking Anda telah dikonfirmasi.';
        }

        return redirect()->route('user.bookings.show', $booking)
            ->with('success', $message);
    }
}