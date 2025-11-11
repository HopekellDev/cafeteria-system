@extends('layouts.app')
@section('title', 'My Orders')

@section('content')
<div class="top-bar d-flex align-items-center justify-content-between mb-4">
  <button id="menu-toggle" class="menu-toggle btn btn-outline-primary d-md-none">
    <i class="bi bi-list fs-4"></i>
  </button>
  <h4 class="mb-0">My Orders</h4>
</div>

@if($ordersByDate->isEmpty())
    <div class="alert alert-warning">No orders found.</div>
@else
    @foreach($ordersByDate as $date => $orders)
        <h6 class="mt-4 mb-2 text-end me-4">{{ \Carbon\Carbon::parse($date)->format('M d, Y') }}</h6>
        <div class="list-group mb-3">
            @foreach($orders as $order)
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <small>Order ID: #{{ $order->reference }}</small><br>
                        <strong>{{ $order->meal_type ?? 'Meal' }}</strong> | 
                        <i class="bi bi-clock"></i> {{ mealTime(auth()->user()->level, $order->meal_type) }}<br>
                        <strong class="text-primary">{{ $order->menu->name ?? 'Meal' }}</strong><br>
                        <small>Extras: {{ $order->extra_note ?? 'N/A' }}</small><br>
                        <small>
                            Status:
                            <span class="badge bg-{{ $order->status == 'Served' ? 'success text-white' : ($order->status == 'Cancelled' ? 'danger text-white' : 'warning text-dark') }}">
                                {{ ucwords($order->status ?? 'Pending') }}
                            </span>
                        </small>
                    </div>

                    @php
                        $imagePath = $order->menu->image
                            ? public_path($order->menu->image)
                            : null;

                        $imageUrl = ($imagePath && file_exists($imagePath))
                            ? asset($order->menu->image)
                            : asset("https://placehold.co/400?text= $order->meal_type");
                    @endphp

                    <img src="{{ $imageUrl }}" alt="Meal Image" class="img-fluid rounded" style="width: 80px; height: 80px; object-fit: cover;">
                </div>
            @endforeach
        </div>
    @endforeach
@endif
@endsection
