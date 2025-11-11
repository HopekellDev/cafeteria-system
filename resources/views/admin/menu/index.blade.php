@extends('layouts.admin')
@section('title', 'Manage Menu')

@section('content')
<div class="card">
  <div class="card-header">
    <a href="{{ route('admin.manage-menu.create') }}" class="btn btn-primary">
      <i class="fas fa-plus"></i> Add New Menu
    </a>
  </div>
  <div class="card-body table-responsive p-0">
    <table class="table table-hover text-nowrap">
      <thead>
        <tr>
          <th>#</th>
          <th>Image</th>
          <th>Name</th>
          <th>Description</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse($menus as $menu)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>
            <img src="{{ $menu->image ? asset($menu->image) : 'https://placehold.co/80x80' }}"
                 class="img-thumbnail" style="width:60px;height:60px;">
          </td>
          <td>{{ $menu->name }}</td>
          <td>{{ $menu->description ?? '—' }}</td>
          <td>
            <a href="{{ route('admin.manage-menu.edit', $menu->id) }}" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
            <form action="{{ route('admin.manage-menu.destroy', $menu->id) }}" method="POST" style="display:inline-block;">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this menu?')">
                <i class="fas fa-trash"></i>
              </button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center">No menus found</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
