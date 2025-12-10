<?php
// app/Models/Service.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'duration_minutes',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    // Relationships
    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_service')
                    ->withPivot('quantity');
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }
}