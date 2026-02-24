@extends('layouts.admin')
@section('title', 'Edit Menu')

@section('content')
@php
  // Use old input first (after validation error), otherwise use saved menu days
  $selectedDays = old('days_available', $menu->days_available ?? []);

  // Ensure it's an array
  if (is_string($selectedDays)) {
      $decoded = json_decode($selectedDays, true);
      $selectedDays = is_array($decoded) ? $decoded : array_filter(array_map('trim', explode(',', $selectedDays)));
  }
  if (!is_array($selectedDays)) $selectedDays = [];
@endphp

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Edit Menu Item</h3>
    <div class="card-tools">
        <a href="{{ route('admin.manage-menu.index') }}" class="btn btn-primary btn-sm"><i class="fa fa-arrow-left"></i> Go back</a>
    </div>
  </div>

  <form action="{{ route('admin.manage-menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="card-body">
      <div class="row">

        <div class="col-md-6 mb-3">
          <label for="name">Meal Name</label>
          <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $menu->name) }}" required>
          @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-6 mb-3">
          <label for="image">Meal Image (jpg, png) — leave empty to retain existing</label>
          <div class="custom-file">
                <input type="file" class="custom-file-input" name="image" id="image" accept="image/*">
                <label class="custom-file-label" for="image">Choose file</label>
          </div>
          @error('image') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-12 mb-3">
          <label for="description">Description</label>
          <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $menu->description) }}</textarea>
          @error('description') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-6 mb-3">
          <label>Current / Preview</label>
          <div>
            @if($menu->image)
              <img id="image-preview" src="{{ asset($menu->image) }}" alt="current" class="img-thumbnail" style="max-width:200px; max-height:150px;">
            @else
              <img id="image-preview" src="https://placehold.co/200x150" alt="preview" class="img-thumbnail" style="max-width:200px; max-height:150px;">
            @endif
          </div>
        </div>

        <div class="col-sm-6">
          <h5 class="mb-3"><b>Days Available</b></h5>

          <div class="form-group clearfix">
            <div class="icheck-primary d-inline">
              <input type="checkbox" name="days_available[]" id="Monday" value="Monday"
                {{ in_array('Monday', $selectedDays, true) ? 'checked' : '' }}>
              <label for="Monday">Monday</label>
            </div>
          </div>

          <div class="form-group clearfix">
            <div class="icheck-primary d-inline">
              <input type="checkbox" name="days_available[]" id="Tuesday" value="Tuesday"
                {{ in_array('Tuesday', $selectedDays, true) ? 'checked' : '' }}>
              <label for="Tuesday">Tuesday</label>
            </div>
          </div>

          <div class="form-group clearfix">
            <div class="icheck-primary d-inline">
              <input type="checkbox" name="days_available[]" id="Wednesday" value="Wednesday"
                {{ in_array('Wednesday', $selectedDays, true) ? 'checked' : '' }}>
              <label for="Wednesday">Wednesday</label>
            </div>
          </div>

          <div class="form-group clearfix">
            <div class="icheck-primary d-inline">
              <input type="checkbox" name="days_available[]" id="Thursday" value="Thursday"
                {{ in_array('Thursday', $selectedDays, true) ? 'checked' : '' }}>
              <label for="Thursday">Thursday</label>
            </div>
          </div>

          <div class="form-group clearfix">
            <div class="icheck-primary d-inline">
              <input type="checkbox" name="days_available[]" id="Friday" value="Friday"
                {{ in_array('Friday', $selectedDays, true) ? 'checked' : '' }}>
              <label for="Friday">Friday</label>
            </div>
          </div>

          <div class="form-group clearfix">
            <div class="icheck-primary d-inline">
              <input type="checkbox" name="days_available[]" id="Saturday" value="Saturday"
                {{ in_array('Saturday', $selectedDays, true) ? 'checked' : '' }}>
              <label for="Saturday">Saturday</label>
            </div>
          </div>

          <div class="form-group clearfix">
            <div class="icheck-primary d-inline">
              <input type="checkbox" name="days_available[]" id="Sunday" value="Sunday"
                {{ in_array('Sunday', $selectedDays, true) ? 'checked' : '' }}>
              <label for="Sunday">Sunday</label>
            </div>
          </div>

          @error('days_available') <small class="text-danger d-block">{{ $message }}</small> @enderror
        </div>

      </div>
    </div>

    <div class="card-footer text-end">
      <a href="{{ route('admin.manage-menu.index') }}" class="btn btn-secondary">Cancel</a>
      <button type="submit" class="btn btn-primary">Update Menu</button>
    </div>
  </form>
</div>

@push('scripts')
<!-- bs-custom-file-input -->
<script src="/plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<script>
document.getElementById('image').addEventListener('change', function(e){
  const file = e.target.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = function(ev){
    document.getElementById('image-preview').src = ev.target.result;
  }
  reader.readAsDataURL(file);
});
$(function () {
  bsCustomFileInput.init();
});
</script>
@endpush
@endsection
