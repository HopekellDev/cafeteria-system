@extends('layouts.app')
@section('title', 'Next Day Order')

@section('content')
<div class="top-bar d-flex align-items-center justify-content-between mb-4">
  <button id="menu-toggle" class="menu-toggle btn btn-outline-primary d-md-none">
    <i class="bi bi-list fs-4"></i>
  </button>
  <h4 class="mb-0">
    Tomorrow's Orders ({{ date('M d, Y', strtotime($next_day)) }})
  </h4>
</div>

@if($orders->isEmpty())
  <div class="alert alert-warning">No orders found for tomorrow.</div>
@else
  <div class="list-group">
    @foreach($orders as $order)
      <div class="list-group-item d-flex justify-content-between align-items-center">
        <div>
          <strong>{{ $order->meal_type ?? 'Meal' }}</strong> | <i class="bi bi-clock"></i> {{ mealTime($user->level,$order->meal_type) }}<br>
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
@endif
@endsection
