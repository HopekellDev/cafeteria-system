@extends('layouts.admin')
@section('title', 'Add Menu')

@section('content')
<div class="card">
  <div class="card-header">
    <h3 class="card-title">Add New Menu Item</h3>
  </div>

  <form action="{{ route('admin.manage-menu.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="card-body">
      <div class="row">

        <div class="col-md-6 mb-3">
          <label for="name">Meal Name</label>
          <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
          @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-6 mb-3">
          <label for="type">Meal Type</label>
          <select name="type" id="type" class="form-control" required>
            <option value="">Select Meal Type</option>
            <option value="breakfast" {{ old('type')=='breakfast' ? 'selected' : '' }}>Breakfast</option>
            <option value="lunch" {{ old('type')=='lunch' ? 'selected' : '' }}>Lunch</option>
            <option value="dinner" {{ old('type')=='dinner' ? 'selected' : '' }}>Dinner</option>
          </select>
          @error('type') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-12 mb-3">
          <label for="description">Description</label>
          <textarea name="description" id="description" class="form-control" rows="3">{{ old('description') }}</textarea>
          @error('description') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-6 mb-3">
          <label for="image">Meal Image (jpg, png)</label>
          <div class="custom-file">
                <input type="file" class="custom-file-input" name="image" id="image" accept="image/*">
                <label class="custom-file-label" for="image">Choose file</label>
          </div>
          @error('image') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-6 mb-3">
          <label>Preview</label>
          <div>
            <img id="image-preview" src="https://placehold.co/200x150" alt="preview" class="img-thumbnail" style="max-width:200px; max-height:150px;">
          </div>
        </div>
        <div class="col-sm-6">
          <h5 class="mb-3"><b>Days Available</b></h5>
          <!-- checkbox -->
          <div class="form-group clearfix">
            <div class="icheck-primary d-inline">
              <input type="checkbox" name="days_available[]" id="Monday" value="Monday">
              <label for="Monday">
                Monday
              </label>
            </div>
          </div>
          <!-- checkbox -->
          <div class="form-group clearfix">
            <div class="icheck-primary d-inline">
              <input type="checkbox" name="days_available[]" id="Tuesday" value="Tuesday">
              <label for="Tuesday">
                Tuesday
              </label>
            </div>
          </div>
          <!-- checkbox -->
          <div class="form-group clearfix">
            <div class="icheck-primary d-inline">
              <input type="checkbox" name="days_available[]" id="Wednesday" value="Wednesday">
              <label for="Wednesday">
                Wednesday
              </label>
            </div>
          </div>
          <!-- checkbox -->
          <div class="form-group clearfix">
            <div class="icheck-primary d-inline">
              <input type="checkbox" name="days_available[]" id="Thursday" value="Thursday">
              <label for="Thursday">
                Thursday
              </label>
            </div>
          </div>
          <!-- checkbox -->
          <div class="form-group clearfix">
            <div class="icheck-primary d-inline">
              <input type="checkbox" name="days_available[]" id="Friday" value="Friday">
              <label for="Friday">
                Friday
              </label>
            </div>
          </div>
          <!-- checkbox -->
          <div class="form-group clearfix">
            <div class="icheck-primary d-inline">
              <input type="checkbox" name="days_available[]" id="Saturday" value="Saturday">
              <label for="Saturday">
                Saturday
              </label>
            </div>
          </div>
          <!-- checkbox -->
          <div class="form-group clearfix">
            <div class="icheck-primary d-inline">
              <input type="checkbox" name="days_available[]" id="Sunday" value="Sunday">
              <label for="Sunday">
                Sunday
              </label>
            </div>
          </div>
        </div>

      </div>
    </div>

    <div class="card-footer text-end">
      <a href="{{ route('admin.manage-menu.index') }}" class="btn btn-secondary">Cancel</a>
      <button type="submit" class="btn btn-success">Save Menu</button>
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
