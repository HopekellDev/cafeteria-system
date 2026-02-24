<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\MealTime;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function index()
    {
        $ordersByDate = Order::where('user_id', auth()->user()->id)
            ->orderBy('order_date', 'desc')
            ->get()
            ->groupBy(function($order) {
                return $order->order_date->format('Y-m-d'); // group by date string
            });

        return view('student.orders', compact('ordersByDate'));
    }

    public function create()
    {

    }

    /**
     * Store a new meal order.
     */
    public function store(Request $request)
    {
        $request->validate([
            // ✅ your form values are lowercase
            'meal_type' => 'required|in:breakfast,lunch,dinner',

            'meal_menu' => 'required|exists:menus,id',

            // ✅ new field from the pickup time dropdown
            'meal_time_id' => 'required|exists:meal_times,id',

            'extra_note' => 'nullable|string|max:255',
        ]);

        // Log::info('Order request', $request->all());

        try {
            $tomorrow = now()->addDay()->toDateString();

            $menu = Menu::findOrFail($request->meal_menu);
            $mealTime = MealTime::findOrFail($request->meal_time_id);

            // ✅ Ensure selected time matches meal type
            if ($mealTime->meal_type !== $request->meal_type) {
                return response()->json([
                    'success' => false,
                    'message' => 'Selected pickup time does not match the chosen meal type.',
                ], 422);
            }

            // ✅ Prevent duplicate orders for same meal type + date
            $existing = Order::where('user_id', Auth::id())
                ->where('meal_type', $request->meal_type)
                ->where('order_date', $tomorrow)
                ->first();

            if ($existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already placed a ' . strtolower($request->meal_type) . ' order for tomorrow.',
                ], 409);
            }

            // ✅ Capacity check: orders for that meal_time_id tomorrow
            $booked = Order::where('meal_time_id', $mealTime->id)
                ->where('order_date', $tomorrow)
                ->count();

            if ($booked >= (int) $mealTime->number_of_students) {
                return response()->json([
                    'success' => false,
                    'message' => 'This pickup time is already full. Please select another time.',
                ], 409);
            }

            // ✅ Create order (keeps your fields, adds new ones)
            $order = Order::create([
                'reference'=> time(),
                'user_id' => Auth::id(),
                'menu_id' => $menu->id,
                'meal_time_id' => $mealTime->id,      // NEW
                'meal_type' => $request->meal_type,
                'order_date' => $tomorrow,
                'extra_note' => $request->extra_note, // NEW
                'status' => 'Pending',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully for tomorrow!',
                'order' => [
                    'date' => now()->addDay()->format('M d, Y'),
                    'meal_type' => ucfirst($order->meal_type),
                    'menu' => $menu->name,
                    'pickup_time' => $mealTime->time_range,
                    'status' => $order->status,
                ],
            ]);

        } catch (\Throwable $e) {
            Log::error('Order store error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while placing your order. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function nextDayOrder()
    {
        $user = request()->user();

        // Get next calendar day
        $nextDay = now()->addDay()->toDateString();

        $orders = Order::where('user_id', $user->id)
                    ->whereDate('order_date', $nextDay)
                    ->get();

        // Pass data directly (no response()->json)
        return view('student.next-day-order', [
            'next_day' => $nextDay,
            'orders' => $orders,
            'user' => $user
        ]);
    }

}
