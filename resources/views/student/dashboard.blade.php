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
                  <span class="badge bg-{{ $order->status == 'Served' ? "success text-white" : ($order->status == "Cancelled" ? "danger text-white" : "warning text-dark") }}">
                    {{ ucwords($order->status) }}
                  </span>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="3" class="text-center p-2"><i>You haven't made any order yet!</i></td>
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
          {{-- Meal Type --}}
          <div class="mb-3">
            <label for="meal_type" class="form-label fw-semibold">Meal Type</label>
            <select id="meal_type" name="meal_type" class="form-select" required>
              <option value="">-- Select Meal Type --</option>
              @foreach ($planData['meal'] as $meal => $status)
                <option value="{{ $meal }}" {{ $status ? '' : 'disabled' }}>
                  {{ ucfirst($meal) }}
                </option>
              @endforeach
            </select>
            <small class="text-muted d-block mt-1">
              Your plan: <strong>{{ $planData['tarrif'] ?? 'N/A' }}</strong>
            </small>
          </div>

          {{-- Meal Menu --}}
          <div class="mb-3">
            @if (empty($planData['menu']) || (is_countable($planData['menu']) && count($planData['menu']) === 0))
              <div class="alert alert-warning mb-0">
                No meal options available for tomorrow. Please check back later.
              </div>
            @else
              <label for="meal_menu" class="form-label fw-semibold">
                Meal Menu For <strong>{{ $planData['day'] ?? '' }}</strong>
              </label>
              <select id="meal_menu" name="meal_menu" class="form-select" required>
                <option value="">-- Select Menu --</option>
                @foreach ($planData['menu'] as $menu)
                  <option value="{{ $menu->id }}">{{ $menu->name }}</option>
                @endforeach
              </select>
            @endif
          </div>

          {{-- Pickup Time (dynamic) --}}
          <div class="mb-3" id="pickup_time_wrap">
            <label for="meal_time_id" class="form-label fw-semibold">Pickup Time</label>
            <select id="meal_time_id" name="meal_time_id" class="form-select" required disabled>
              <option value="">-- Select Meal Type First --</option>
            </select>
            <small class="text-muted d-block mt-1" id="meal_time_hint">
              Select meal type to load available pickup times.
            </small>
          </div>

          {{-- Extras --}}
          <div class="mb-3">
            <label for="extra_note" class="form-label fw-semibold">Extras & Notes (Optional)</label>
            <textarea
              id="extra_note"
              name="extra_note"
              class="form-control"
              rows="3"
              placeholder="e.g. No pepper, add extra bread..."
            >{{ old('extra_note') }}</textarea>
          </div>

          <input type="hidden" name="order_date" value="{{ $planData['date'] ?? '' }}">
        </div>

        <div class="modal-footer border-top-0 px-4 pb-4">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
            Cancel
          </button>

          <button
            type="submit"
            id="submitOrderBtn"
            class="btn btn-primary"
            {{ (empty($planData['menu']) || (is_countable($planData['menu']) && count($planData['menu']) === 0)) ? 'disabled' : '' }}
          >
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const orderForm = document.getElementById("orderForm");
  const spinner = document.getElementById("orderSpinner");
  const btnText = document.querySelector(".btn-text");
  const orderTable = document.getElementById("orderTable").querySelector("tbody");

  const mealTypeSelect = document.getElementById("meal_type");
  const mealTimeSelect = document.getElementById("meal_time_id");
  const mealTimeHint = document.getElementById("meal_time_hint");
  const submitBtn = document.getElementById("submitOrderBtn");

  // Dynamic route template: route('student.meal-times', ':mealType')
  const mealTimesUrlTemplate = @json(route('student.meal-times', ':mealType'));

  function setMealTimeLoading() {
    mealTimeSelect.innerHTML = `<option value="">Loading available times...</option>`;
    mealTimeSelect.disabled = true;
    mealTimeHint.textContent = "Loading available times...";
  }

  function setMealTimeEmpty(message) {
    mealTimeSelect.innerHTML = `<option value="">${message}</option>`;
    mealTimeSelect.disabled = true;
    mealTimeHint.textContent = message;
  }

  function setMealTimeReady(times) {
    mealTimeSelect.innerHTML = `<option value="">-- Select Pickup Time --</option>` +
      times.map(t => `<option value="${t.id}">${t.time_range} (${t.available} left)</option>`).join('');
    mealTimeSelect.disabled = false;
    mealTimeHint.textContent = "Pick a time that is still available.";
  }

  // Load meal times when meal type changes
  mealTypeSelect.addEventListener("change", () => {
    const mealType = mealTypeSelect.value;

    // Reset
    if (!mealType) {
      setMealTimeEmpty("-- Select Meal Type First --");
      return;
    }

    setMealTimeLoading();

    const url = mealTimesUrlTemplate.replace(':mealType', encodeURIComponent(mealType));

    fetch(url, {
      headers: {
        "Accept": "application/json",
        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
      }
    })
    .then(async (res) => {
      const data = await res.json().catch(() => ({}));
      if (!res.ok) throw data;
      return data;
    })
    .then((data) => {
      const times = data.times ?? data; // supports either {times:[...]} or plain array
      if (!Array.isArray(times) || times.length === 0) {
        setMealTimeEmpty("No available pickup times for tomorrow.");
        return;
      }
      setMealTimeReady(times);
    })
    .catch((err) => {
      console.error("Meal times error:", err);
      setMealTimeEmpty("Failed to load pickup times. Try again.");
    });
  });

  // Optional: prevent submit if pickup time not selected
  orderForm.addEventListener("submit", (e) => {
    if (mealTimeSelect.disabled || !mealTimeSelect.value) {
      e.preventDefault();
      Swal.fire({
        icon: "warning",
        title: "Select Pickup Time",
        text: "Please select an available pickup time before submitting.",
        confirmButtonColor: "#0d6efd"
      });
      return;
    }
  });

  // Existing submit logic (your AJAX order submit)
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
        Swal.fire({
          icon: "success",
          title: "Order Placed!",
          text: data.message || "Your order has been successfully placed for tomorrow.",
          confirmButtonColor: "#0d6efd"
        });

        const modal = bootstrap.Modal.getInstance(document.getElementById("orderModal"));
        modal.hide();

        orderForm.reset();
        setMealTimeEmpty("-- Select Meal Type First --");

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
