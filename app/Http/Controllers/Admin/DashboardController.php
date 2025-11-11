<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard',[
            'eligibleStudents' => User::where('on_campus', true)->count(),
            'servedMeals' => Order::whereStatus('Served')->count(),
            'pendingOrders' => Order::whereStatus('Pending')->count(),
            'cancelledOrders' => Order::whereStatus('Cancelled')->count(),
            'latestOrders' => Order::latest()->limit(20)->get()
        ]);
    }
}
