<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\Models\MealTime;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function dashboard()
    {
        // $planData =  planData();
        return view('student.dashboard',[
            'menus' => Menu::all(),
            'orders' => Order::whereUser_id(Auth::user()->id)->orderBy('id', 'desc')->limit(18)->get(),
            'planData' => planData()
        ]);
    }

    public function foodMenu()
    {
        return view('student.food-menu',[
            'menus' => Menu::all()
        ]);
    }

    public function getMealTime(Request $request, string $mealType)
    {
        $tomorrow = Carbon::tomorrow()->toDateString();

        $times = MealTime::query()
            ->where('meal_type', $mealType)
            ->withCount([
                'orders as orders_count' => function ($q) use ($tomorrow) {
                    $q->whereDate('order_date', $tomorrow); // change if your date column differs
                }
            ])
            ->get()
            ->filter(function ($t) {
                // capacity not filled
                return (int) $t->orders_count < (int) $t->number_of_students;
            })
            ->values()
            ->map(function ($t) {
                return [
                    'id' => $t->id,
                    'meal_type' => $t->meal_type,
                    'time_range' => $t->time_range,
                    'capacity' => (int) $t->number_of_students,
                    'booked' => (int) $t->orders_count,
                    'available' => (int) $t->number_of_students - (int) $t->orders_count,
                ];
            });

        return response()->json([
            'date' => $tomorrow,
            'meal_type' => $mealType,
            'times' => $times,
        ]);
    }
}
