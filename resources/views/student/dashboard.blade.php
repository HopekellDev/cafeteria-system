@extends('layouts.app')
@section('title','Dashboard')

@section('content')
<div class="top-bar d-flex align-items-center justify-content-between mb-4">
  <button id="menu-toggle" class="menu-toggle btn btn-outline-primary d-md-none">
    <i class="bi bi-list fs-4"></i>
  </button>
  <h4 class="mb-0">Welcome, {{ auth()->user()->name }}</h4>
</div>

<div class="row g-3">
  <!-- Order for Tomorrow -->
  <div class="col-md-4">
    <div class="card meal-card text-center shadow-sm border-0">
      <div class="card-body">
        <h5>Order for Tomorrow</h5>
        <p class="text-muted mb-3">Select your meal options for tomorrow.</p>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#orderModal">
          Order Now
        </button>
      </div>
    </div>
  </div>

  <!-- Order List -->
  <div class="col-md-8">
    <div class="card shadow-sm border-0">
      <div class="card-header bg-primary text-white d-flex align-items-center">
        <i class="bi bi-card-list me-2"></i>
        <h6 class="mb-0 text-white">Your Latest Meal Order List</h6>
      </div>
      <div class="card-body">
        <table class="table table-hover align-middle mb-0" id="orderTable">
          <thead>
            <tr>
              <th>Date</th>
              <th>Meal</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($orders as $order)
              <tr>
                <td>{{ $order->order_date->format("M d, Y") }}</td>
                <td>{!! "$order->meal_type &mdash; {$order->menu->name}" !!}</td>
                <td>
                  <span class="badge bg-{{ $order->status == 'Served' ? "success text-white" : ($order->status == "Cancelled" ? "danger text-white" : "warning text-dark") }}">{{ ucwords($order->status) }}</span>
                </td>
              </tr>
            @empty
              <tr>
                <td class="text-center p-2"><i>You haven't made any order yet!</i></td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- ========== ORDER MODAL ========== -->
<div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title text-white" id="orderModalLabel">
          <i class="bi bi-clipboard-check me-2"></i>Place New Order
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form id="orderForm">
        @csrf
        <div class="modal-body p-4">
          <div class="mb-3">
            <label for="meal_type" class="form-label fw-semibold">Meal Type</label>
            <select id="meal_type" name="meal_type" class="form-select" required>
              <option value="">-- Select Meal Type --</option>
              <option value="Breakfast">Breakfast</option>
              <option value="Lunch">Lunch</option>
              <option value="Dinner">Dinner</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="meal_menu" class="form-label fw-semibold">Meal Menu</label>
            <select id="meal_menu" name="meal_menu" class="form-select" required>
              <option value="">-- Select Menu --</option>
              @forelse ($menus as $menu)
                <option value="{{ $menu->id }}">{{ $menu->name }}</option>
              @empty
                
              @endforelse
            </select>
          </div>

          <div class="mb-3">
            <label for="extra_note" class="form-label fw-semibold">Extras & Notes (Optional)</label>
            <textarea id="extra_note" name="extra_note" class="form-control" rows="3" placeholder="e.g. No pepper, add extra bread..."></textarea>
          </div>
        </div>

        <div class="modal-footer border-top-0 px-4 pb-4">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
            Cancel
          </button>
          <button type="submit" class="btn btn-primary">
            <span class="spinner-border spinner-border-sm d-none" id="orderSpinner" role="status" aria-hidden="true"></span>
            <span class="btn-text">Submit Order</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const orderForm = document.getElementById("orderForm");
  const spinner = document.getElementById("orderSpinner");
  const btnText = document.querySelector(".btn-text");
  const orderTable = document.getElementById("orderTable").querySelector("tbody");

  orderForm.addEventListener("submit", (e) => {
    e.preventDefault();

    spinner.classList.remove("d-none");
    btnText.textContent = "Submitting...";

    const formData = new FormData(orderForm);

    fetch("{{ route('student.order.store') }}", {
      method: "POST",
      headers: {
        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
        "Accept": "application/json"
      },
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      spinner.classList.add("d-none");
      btnText.textContent = "Submit Order";

      if (data.success) {
        // SweetAlert success
        Swal.fire({
          icon: "success",
          title: "Order Placed!",
          text: data.message || "Your order has been successfully placed for tomorrow.",
          confirmButtonColor: "#0d6efd"
        });

        // Hide modal
        const modal = bootstrap.Modal.getInstance(document.getElementById("orderModal"));
        modal.hide();

        // Reset form
        orderForm.reset();

        // Add new row to order table (latest first)
        const newRow = document.createElement("tr");
        newRow.innerHTML = `
          <td>${data.order.date || new Date().toLocaleDateString()}</td>
          <td>${data.order.meal_type} – ${data.order.menu}</td>
          <td><span class="badge bg-warning text-dark">Pending</span></td>
        `;
        orderTable.prepend(newRow);
      } else {
        Swal.fire({
          icon: "error",
          title: "Error",
          text: data.message || "Failed to place your order.",
          confirmButtonColor: "#dc3545"
        });
      }
    })
    .catch(err => {
      spinner.classList.add("d-none");
      btnText.textContent = "Submit Order";
      Swal.fire({
        icon: "error",
        title: "Server Error",
        text: "Something went wrong. Please try again later.",
        confirmButtonColor: "#dc3545"
      });
      console.error("Order error:", err);
    });
  });
});
</script>
@endpush
