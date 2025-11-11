@extends('layouts.admin')
@section('title', 'Manage Meal Time')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Meal Time Management</h5>
  </div>

  <div class="card-body table-responsive p-0">
    <table class="table table-hover text-nowrap align-middle">
      <thead class="table-light">
        <tr>
          <th>Level</th>
          <th>Time</th>
          <th class="text-center">Action</th>
        </tr>
      </thead>

      <tbody>
        @foreach($mealTimes as $time)
        @php
          // Split each time range into start and end times (if available)
          [$b_start, $b_end] = explode(' - ', $time->breakfast ?? ' - ');
          [$l_start, $l_end] = explode(' - ', $time->lunch ?? ' - ');
          [$d_start, $d_end] = explode(' - ', $time->dinner ?? ' - ');
        @endphp

        <tr>
          <form method="POST" action="{{ route('admin.manage-meal-time.update', $time->id) }}">
            @csrf
            @method('PUT')

            <td><strong>{{ $time->level }} Level</strong></td>

            <td class="d-flex gap-2">
                <span class="mr-3">Breakfast</span> 
              <input type="time" name="breakfast_start" value="{{ old('breakfast_start', date('H:i', strtotime($b_start))) }}" class="form-control form-control-sm">
              <input type="time" name="breakfast_end" value="{{ old('breakfast_end', date('H:i', strtotime($b_end))) }}" class="form-control form-control-sm">
            </td>

            <td class="d-flex gap-2">
                <span class="mr-3">Lunch</span> 
              <input type="time" name="lunch_start" value="{{ old('lunch_start', date('H:i', strtotime($l_start))) }}" class="form-control form-control-sm">
              <input type="time" name="lunch_end" value="{{ old('lunch_end', date('H:i', strtotime($l_end))) }}" class="form-control form-control-sm">
            </td>

            <td class="d-flex gap-2">
                <span class="mr-3">Dinner</span> 
              <input type="time" name="dinner_start" value="{{ old('dinner_start', date('H:i', strtotime($d_start))) }}" class="form-control form-control-sm">
              <input type="time" name="dinner_end" value="{{ old('dinner_end', date('H:i', strtotime($d_end))) }}" class="form-control form-control-sm">
            </td>

            <td class="text-center">
              <button type="submit" class="btn btn-success btn-sm">
                <i class="bi bi-check-circle me-1"></i> Update
              </button>
            </td>
          </form>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
