@extends('layouts.admin')
@section('title', 'Edit Student')

@section('content')
<div class="container-fluid">
  <div class="card shadow-sm">
    <div class="card-header">
      <h5 class="card-title">Edit Student</h5>
      <div class="card-tools">
        <a href="{{ route('admin.manage-students.index') }}" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
      </div>
    </div>

    <div class="card-body">
      <form action="{{ route('admin.manage-students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
          {{-- Name --}}
          <div class="col-md-6">
            <div class="form-group">
              <label for="name">Full Name</label>
              <input type="text" name="name" id="name" class="form-control"
                     value="{{ old('name', $student->name) }}" required>
              @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>

          {{-- Email --}}
          <div class="col-md-6">
            <div class="form-group">
              <label for="email">Email Address</label>
              <input type="email" name="email" id="email" class="form-control"
                     value="{{ old('email', $student->email) }}" required>
              @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>

          {{-- Matric No --}}
          <div class="col-md-4">
            <div class="form-group">
              <label for="matric_no">Matric Number</label>
              <input type="text" name="matric_no" id="matric_no" class="form-control"
                     value="{{ old('matric_no', $student->matric_no) }}">
              @error('matric_no') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>

          {{-- Course --}}
          <div class="col-md-4">
            <div class="form-group">
              <label for="course">Course</label>
              <input type="text" name="course" id="course" class="form-control"
                     value="{{ old('course', $student->course) }}">
              @error('course') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>

          {{-- Level --}}
          <div class="col-md-4">
            <div class="form-group">
              <label for="level">Level</label>
              <select name="level" id="level" class="form-control">
                <option value="">-- Select Level --</option>
                @foreach(['100','200','300','400','500','600'] as $lvl)
                  <option value="{{ $lvl }}" {{ old('level', $student->level) == $lvl ? 'selected' : '' }}>
                    {{ $lvl }}
                  </option>
                @endforeach
              </select>
              @error('level') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>

          {{-- On Campus --}}
          <div class="col-md-12">
            <div class="form-group form-check">
              <input type="checkbox" name="on_campus" id="on_campus" class="form-check-input"
                     {{ old('on_campus', $student->on_campus) ? 'checked' : '' }}>
              <label for="on_campus" class="form-check-label">Resides On Campus</label>
            </div>
          </div>
        </div>

        <div class="text-right">
          <button type="submit" class="btn btn-success">
            <i class="fas fa-save mr-1"></i> Update Student
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
