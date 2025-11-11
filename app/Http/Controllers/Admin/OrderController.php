<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'menu'])->latest()->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function edit(Order $manage_order)
    {
        
    }

    public function show(Order $manage_order)
    {
        return view('admin.orders.show', ['order' => $manage_order]);
    }

    public function update(Request $request, Order $manage_order)
    {
        $request->validate(['status' => 'required|string|in:Pending,Served,Cancelled']);
        $manage_order->update(['status' => $request->status]);

        return back()->with('success', 'Order status updated.');
    }

    public function destroy(Order $manage_order)
    {
        $manage_order->delete();
        return back()->with('success', 'Order deleted.');
    }
}
