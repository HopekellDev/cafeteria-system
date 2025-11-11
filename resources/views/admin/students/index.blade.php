@extends('layouts.admin')
@section('title', 'Manage Students')

@section('content')
<div class="card">
  <div class="card-header">
    <h4 class="card-title">List of Eligible students</h4>
    <div class="card-tools">
      <a href="" class="btn btn-primary btn-sm">Add new student</a>
    </div>
  </div>
  <div class="card-body table-responsive p-0">
    <table class="table table-hover text-nowrap">
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Matric</th>
          <th>Level</th>
          <th>Email</th>
          <th class="text-right">Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($students as $student)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $student->name }}</td>
          <td>{{ $student->matric_no }}</td>
          <td>{{ $student->level }}</td>
          <td>{{ $student->email }}</td>
          <td class="text-right">
            <form action="{{ route('admin.manage-students.destroy', $student->id) }}" method="POST" style="display:inline-block;">
              @csrf @method('DELETE')

              <a href="{{ route('admin.manage-students.edit', $student->id) }}" class="btn btn-sm btn-success mr-3">
                <i class="fa fa-edit"></i>
              </a>
              <button class="btn btn-sm btn-danger" onclick="return confirm('Remove this student?')">
                <i class="fas fa-trash"></i>
              </button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
    <div class="p-3 border-top">
        {!! $students->links('pagination::bootstrap-5') !!}
    </div>
  </div>
</div>
@endsection
