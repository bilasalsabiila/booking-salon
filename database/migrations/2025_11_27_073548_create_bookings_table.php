<?php
// database/migrations/2025_11_19_044242_create_bookings_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('stylist_id')->constrained()->onDelete('cascade');
            $table->dateTime('booking_start_time');
            $table->enum('status', ['pending', 'confirmed', 'on_progress', 'completed', 'cancelled', 'declined'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};