<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MealTime;
use Illuminate\Http\Request;

class MealTimeController extends Controller
{
    /**
     * Display all meal times.
     */
    public function index()
    {
        $mealTimes = MealTime::orderBy('level')->get();
        return view('admin.mealtime.index', compact('mealTimes'));
    }

    /**
     * Update meal time for a specific level.
     */
    public function update(Request $request, MealTime $manage_meal_time)
    {
        $validated = $request->validate([
            'breakfast_start' => 'required|date_format:H:i',
            'breakfast_end'   => 'required|date_format:H:i|after:breakfast_start',
            'lunch_start'     => 'required|date_format:H:i',
            'lunch_end'       => 'required|date_format:H:i|after:lunch_start',
            'dinner_start'    => 'required|date_format:H:i',
            'dinner_end'      => 'required|date_format:H:i|after:dinner_start',
        ]);

        // Format the time ranges (e.g. "07:00 AM - 07:20 AM")
        $data = [
            'breakfast' => date('g:i A', strtotime($validated['breakfast_start'])) . ' - ' . date('g:i A', strtotime($validated['breakfast_end'])),
            'lunch'     => date('g:i A', strtotime($validated['lunch_start'])) . ' - ' . date('g:i A', strtotime($validated['lunch_end'])),
            'dinner'    => date('g:i A', strtotime($validated['dinner_start'])) . ' - ' . date('g:i A', strtotime($validated['dinner_end'])),
        ];

        $manage_meal_time->update($data);

        return back()->with('success', 'Meal time updated successfully.');
    }
}
