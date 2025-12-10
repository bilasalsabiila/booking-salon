<?php
// app/Http/Controllers/Api/ScheduleController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    /**
     * Get available schedules for a stylist
     * Used for AJAX call when user selects stylist
     */
    public function getAvailableSchedules(Request $request)
    {
        $stylistId = $request->get('stylist_id');
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));

        if (!$stylistId) {
            return response()->json([
                'success' => false,
                'message' => 'Stylist ID required'
            ], 400);
        }

        $schedules = Schedule::where('stylist_id', $stylistId)
            ->where('date', $date)
            ->where('is_available', true)
            ->orderBy('start_time', 'asc')
            ->get(['id', 'date', 'start_time', 'end_time']);

        return response()->json([
            'success' => true,
            'data' => $schedules
        ]);
    }

    /**
     * Get available time slots for a specific date and stylist
     */
    public function getTimeSlots(Request $request)
    {
        $stylistId = $request->get('stylist_id');
        $date = $request->get('date');
        $duration = $request->get('duration', 60); // default 60 minutes

        if (!$stylistId || !$date) {
            return response()->json([
                'success' => false,
                'message' => 'Stylist ID and date required'
            ], 400);
        }

        $schedules = Schedule::where('stylist_id', $stylistId)
            ->where('date', $date)
            ->where('is_available', true)
            ->orderBy('start_time', 'asc')
            ->get();

        $timeSlots = [];

        foreach ($schedules as $schedule) {
            $startTime = Carbon::parse($schedule->date . ' ' . $schedule->start_time);
            $endTime = Carbon::parse($schedule->date . ' ' . $schedule->end_time);

            // Generate time slots with 30-minute intervals
            $currentTime = $startTime->copy();
            
            while ($currentTime->copy()->addMinutes($duration) <= $endTime) {
                $timeSlots[] = [
                    'time' => $currentTime->format('H:i'),
                    'display' => $currentTime->format('H:i') . ' - ' . $currentTime->copy()->addMinutes($duration)->format('H:i'),
                ];
                
                $currentTime->addMinutes(30); // 30-minute intervals
            }
        }

        return response()->json([
            'success' => true,
            'data' => $timeSlots
        ]);
    }
}