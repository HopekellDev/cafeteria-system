<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MealTime;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MealTimeController extends Controller
{
    /**
     * Display a listing of meal times.
     */
    public function index()
    {
        $mealTimes = MealTime::query()
            ->orderByRaw("FIELD(meal_type,'breakfast','lunch','dinner')")
            ->orderBy('time_range')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.mealtime.index', compact('mealTimes'));
    }

    /**
     * Store a newly created meal time.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'meal_type' => ['required', Rule::in(['breakfast', 'lunch', 'dinner'])],
            'time_range' => ['required', 'string', 'max:255'],
            'number_of_students' => ['required', 'integer', 'min:0'],
        ]);

        MealTime::create($validated);

        return back()->with('success', 'Meal time created successfully.');
    }

    /**
     * Update the specified meal time.
     * Route model binding param name matches resource: {manage_meal_time}
     */
    public function update(Request $request, MealTime $manage_meal_time)
    {
        $validated = $request->validate([
            'meal_type' => ['required', Rule::in(['breakfast', 'lunch', 'dinner'])],
            'time_range' => ['required', 'string', 'max:255'],
            'number_of_students' => ['required', 'integer', 'min:0'],
        ]);

        $manage_meal_time->update($validated);


        return back()->with('success', 'Meal time updated successfully.');
    }

    /**
     * Remove the specified meal time.
     */
    public function destroy(MealTime $manage_meal_time)
    {
        $manage_meal_time->delete();

        return back()->with('success', 'Meal time deleted successfully.');
    }

    /**
     * Not used in this UI (create is on index).
     */
    public function create()
    {
        return redirect()->route('admin.manage-meal-time.index');
    }

    /**
     * Not used in this UI (edit is via modal on index).
     */
    public function edit(MealTime $manage_meal_time)
    {
        return redirect()->route('admin.manage-meal-time.index');
    }

    /**
     * Not used unless you later build a show page.
     */
    public function show(MealTime $manage_meal_time)
    {
        return redirect()->route('admin.manage-meal-time.index');
    }
}
