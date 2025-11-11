@extends('layouts.admin')
@section('title', 'Manage Orders')

@section('content')
<div class="card">
  <div class="card-body table-responsive p-0">
    <table class="table table-hover text-nowrap">
      <thead>
        <tr>
          <th>#</th>
          <th>Student</th>
          <th>Meal</th>
          <th>Date</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($orders as $order)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $order->user->name ?? 'N/A' }}</td>
          <td>{{ $order->menu->name ?? '—' }}</td>
          <td>{{ $order->order_date }}</td>
          <td>
            <span class="badge bg-{{ $order->status == 'Served' ? 'success' : ($order->status == 'Cancelled' ? 'danger' : 'warning') }}">
              {{ $order->status }}
            </span>
          </td>
          <td>
            <form method="POST" action="{{ route('admin.manage-orders.update', $order->id) }}" style="display:inline-block;">
              @csrf @method('PUT')
              <select name="status" class="form-control form-control-sm d-inline w-auto">
                <option {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option {{ $order->status == 'Served' ? 'selected' : '' }}>Served</option>
                <option {{ $order->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
              </select>
              <button class="btn btn-sm btn-success mt-1">Update</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
