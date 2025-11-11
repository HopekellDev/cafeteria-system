@extends('layouts.app')
@section('title','Food Menu')

@section('content')
<div class="top-bar d-flex align-items-center justify-content-between mb-4">
  <button id="menu-toggle" class="menu-toggle btn btn-outline-primary d-md-none">
    <i class="bi bi-list fs-4"></i>
  </button>
  <h4 class="mb-0">{{ config('app.name') }}'s Meal Menu</h4>
</div>

<div class="row">
  @forelse($menus as $menu)
  <div class="col-md-4 mb-4">
    <div class="menu-card position-relative overflow-hidden shadow-sm rounded-3">
      <div class="image-wrapper">
        <img src="{{ $menu->image ? asset($menu->image) : 'https://placehold.co/400x300?text=No+Image' }}" 
             alt="{{ $menu->name }}" class="img-fluid w-100 menu-image">
      </div>
      <div class="menu-info p-3">
        <h5 class="mb-1 fw-bold text-dark">{{ $menu->name }}</h5>
        <span class="badge bg-secondary text-uppercase">{{ ucfirst($menu->type ?? 'Meal') }}</span>
      </div>
      <div class="menu-overlay d-flex align-items-center justify-content-center text-center p-3">
        <p class="text-white mb-0">{{ $menu->description ?? 'No description available.' }}</p>
      </div>
    </div>
  </div>
  @empty
  <div class="col-12 text-center py-5">
    <p class="text-muted">No menu items found yet.</p>
  </div>
  @endforelse
</div>

@endsection

@push('styles')
<style>
.menu-card {
  cursor: pointer;
  transition: transform 0.3s ease-in-out;
  background: #fff;
  position: relative;
}
.menu-card:hover {
  transform: translateY(-5px);
}
.image-wrapper {
  overflow: hidden;
}
.menu-image {
  transition: transform 0.5s ease;
  width: 100%;
  height: 250px;
  object-fit: cover;
}
.menu-card:hover .menu-image {
  transform: scale(1.1);
}
.menu-overlay {
  position: absolute;
  bottom: -100%;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.7);
  transition: bottom 0.4s ease;
  color: #fff;
}
.menu-card:hover .menu-overlay {
  bottom: 0;
}
.menu-info {
  background: #fff;
}
</style>
@endpush
