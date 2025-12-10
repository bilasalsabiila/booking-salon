<?php
// app/Models/Booking.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'stylist_id',
        'booking_start_time',
        'status',
    ];

    protected $casts = [
        'booking_start_time' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function stylist()
    {
        return $this->belongsTo(Stylist::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'booking_service')
                    ->withPivot('quantity');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // Helper method untuk total harga
    public function totalPrice()
    {
        return $this->services->sum(function ($service) {
            return $service->price * $service->pivot->quantity;
        });
    }
}