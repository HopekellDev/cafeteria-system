@extends('layouts.admin')
@section('title', 'Order Details')

@section('content')
<div class="container-fluid">

  <div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Order #{{ $order->id }}</h5>
      <a href="{{ route('admin.manage-orders.index') }}" class="btn btn-sm btn-secondary">
        <i class="fas fa-arrow-left"></i> Back
      </a>
    </div>

    <div class="card-body">

      {{-- Student & Order Info --}}
      <div class="row mb-4">
        <div class="col-md-6">
          <h6 class="text-muted">Student Information</h6>
          <p class="mb-1"><strong>Name:</strong> {{ $order->user->name ?? 'N/A' }}</p>
          <p class="mb-1"><strong>Matric No:</strong> {{ $order->user->matric_no ?? 'N/A' }}</p>
          <p class="mb-1"><strong>Level:</strong> {{ $order->user->level ?? 'N/A' }}</p>
        </div>
        <div class="col-md-6">
          <h6 class="text-muted">Order Information</h6>
          <p class="mb-1"><strong>Meal Type:</strong> {{ ucfirst($order->meal_type) }}</p>
          <p class="mb-1"><strong>Order Date:</strong> {{ date('M d, Y', strtotime($order->order_date)) }}</p>
          <p class="mb-1"><strong>Pickup Time:</strong> {{ mealTime($order->user->level ?? '', $order->meal_type) }}</p>
        </div>
      </div>

      <hr>

      {{-- Meal Details --}}
      <div class="row align-items-center">
        <div class="col-md-4 text-center mb-3 mb-md-0">
          <img 
            src="{{ $order->menu->image ? asset($order->menu->image) : 'https://placehold.co/400x300?text=Meal+Image' }}" 
            alt="{{ $order->menu->name ?? 'Meal' }}" 
            class="img-fluid rounded shadow-sm" 
            style="max-height: 220px; object-fit: cover;"
          >
        </div>

        <div class="col-md-8">
          <h5 class="font-weight-bold">{{ $order->menu->name ?? 'Unknown Meal' }}</h5>
          <p class="text-muted mb-2">{{ $order->menu->description ?? 'No description available for this meal.' }}</p>
          <p><strong>Extras:</strong> {{ $order->extra_note ?? 'None' }}</p>

          {{-- Update Order Status --}}
          <form method="POST" action="{{ route('admin.manage-orders.update', $order->id) }}" class="mt-3">
            @csrf
            @method('PUT')

            <div class="form-group">
              <label for="status" class="font-weight-semibold">Update Order Status:</label>
              <div class="input-group input-group-sm" style="max-width: 280px;">
                <select name="status" id="status" class="form-control">
                  <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                  <option value="Served" {{ $order->status == 'Served' ? 'selected' : '' }}>Served</option>
                  <option value="Cancelled" {{ $order->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <div class="input-group-append">
                  <button type="submit" class="btn btn-success">
                    <i class="fas fa-check-circle mr-1"></i> Update
                  </button>
                </div>
              </div>
            </div>
          </form>

        </div>
      </div>

      <hr>

      {{-- Footer --}}
      <div class="text-right text-muted small">
        <p class="mb-0">Created: {{ $order->created_at->format('M d, Y h:i A') }}</p>
        <p class="mb-0">Last Updated: {{ $order->updated_at->format('M d, Y h:i A') }}</p>
      </div>
    </div>
  </div>

</div>
@endsection
