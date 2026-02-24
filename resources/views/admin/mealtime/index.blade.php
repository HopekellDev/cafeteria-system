@extends('layouts.admin')

@section('title', 'Manage Meal Times')

@section('content')

  <section class="content">
    <div class="container-fluid">

      @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="row">
        {{-- LEFT: LIST --}}
        <div class="col-lg-7">
          <div class="card card-outline card-primary">
            <div class="card-header">
              <h3 class="card-title">Meal Times</h3>
            </div>

            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-hover mb-0">
                  <thead>
                    <tr>
                      <th style="width: 60px;">#</th>
                      <th>Meal Type</th>
                      <th>Time Range</th>
                      <th class="text-right">Students</th>
                      <th style="width: 140px;" class="text-right">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($mealTimes as $index => $item)
                      <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="text-capitalize">{{ $item->meal_type }}</td>
                        <td>{{ $item->time_range ?: '—' }}</td>

                        {{-- ✅ FIX: handle null safely + format nicely --}}
                        <td class="text-right">
                          {{ is_null($item->number_of_students) ? '—' : number_format((int) $item->number_of_students) }}
                        </td>

                        <td class="text-right">
                          <button
                            type="button"
                            class="btn btn-sm btn-info"
                            data-toggle="modal"
                            data-target="#editMealTimeModal"
                            data-id="{{ $item->id }}"
                            data-meal_type="{{ $item->meal_type }}"
                            data-time_range="{{ $item->time_range }}"
                            data-number_of_students="{{ $item->number_of_students }}"
                            title="Edit"
                          >
                            <i class="fas fa-edit"></i>
                          </button>

                          <button
                            type="button"
                            class="btn btn-sm btn-danger js-delete"
                            data-id="{{ $item->id }}"
                            data-name="{{ ucfirst($item->meal_type) }}"
                            title="Delete"
                          >
                            <i class="fas fa-trash"></i>
                          </button>

                          {{-- Hidden delete form --}}
                          <form id="delete-form-{{ $item->id }}"
                                action="{{ route('admin.manage-meal-time.destroy', $item->id) }}"
                                method="POST"
                                class="d-none">
                            @csrf
                            @method('DELETE')
                          </form>
                        </td>
                      </tr>
                    @empty
                      <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                          No meal times yet.
                        </td>
                      </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>

            @if(method_exists($mealTimes, 'links'))
              <div class="card-footer">
                {{ $mealTimes->links() }}
              </div>
            @endif
          </div>
        </div>

        {{-- RIGHT: CREATE FORM --}}
        <div class="col-lg-5">
          <div class="card card-outline card-success">
            <div class="card-header">
              <h3 class="card-title">Create Meal Time</h3>
            </div>

            <form action="{{ route('admin.manage-meal-time.store') }}" method="POST" autocomplete="off">
              @csrf
              <div class="card-body">
                <div class="form-group">
                  <label for="meal_type">Meal Type</label>
                  <select name="meal_type" id="meal_type" class="form-control" required>
                    <option value="" disabled {{ old('meal_type') ? '' : 'selected' }}>Select...</option>
                    <option value="breakfast" {{ old('meal_type') === 'breakfast' ? 'selected' : '' }}>Breakfast</option>
                    <option value="lunch" {{ old('meal_type') === 'lunch' ? 'selected' : '' }}>Lunch</option>
                    <option value="dinner" {{ old('meal_type') === 'dinner' ? 'selected' : '' }}>Dinner</option>
                  </select>
                </div>

                <div class="form-group">
                  <label for="time_range">Time Range</label>
                  <input
                    type="text"
                    name="time_range"
                    id="time_range"
                    class="form-control"
                    value="{{ old('time_range') }}"
                    placeholder="e.g. 07:00 - 10:00"
                  >
                  <small class="text-muted">Use any format you prefer (e.g. 7am - 10am).</small>
                </div>

                <div class="form-group">
                  <label for="number_of_students">Number of Students</label>
                  {{-- ✅ FIX: use number input + numeric old value --}}
                  <input
                    type="number"
                    name="number_of_students"
                    id="number_of_students"
                    class="form-control"
                    value="{{ old('number_of_students') }}"
                    placeholder="e.g. 500"
                    min="0"
                    step="1"
                  >
                  <small class="text-muted">Add number of students for this time.</small>
                </div>
              </div>

              <div class="card-footer d-flex justify-content-end">
                <button type="submit" class="btn btn-success">
                  <i class="fas fa-plus"></i> Create
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      {{-- EDIT MODAL --}}
      <div class="modal fade" id="editMealTimeModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
          <div class="modal-content">
            <form id="editMealTimeForm" method="POST" action="#" autocomplete="off">
              @csrf
              @method('PUT')

              <div class="modal-header">
                <h5 class="modal-title">Edit Meal Time</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>

              <div class="modal-body">
                <div class="form-group">
                  <label for="edit_meal_type">Meal Type</label>
                  <select name="meal_type" id="edit_meal_type" class="form-control" required>
                    <option value="breakfast">Breakfast</option>
                    <option value="lunch">Lunch</option>
                    <option value="dinner">Dinner</option>
                  </select>
                </div>

                <div class="form-group">
                  <label for="edit_time_range">Time Range</label>
                  <input
                    type="text"
                    name="time_range"
                    id="edit_time_range"
                    class="form-control"
                    placeholder="e.g. 07:00 - 10:00"
                  >
                </div>

                <div class="form-group">
                  <label for="edit_number_of_students">Number of Students</label>
                  {{-- ✅ FIX: number input --}}
                  <input
                    type="number"
                    name="number_of_students"
                    id="edit_number_of_students"
                    class="form-control"
                    placeholder="e.g. 500"
                    min="0"
                    step="1"
                  >
                  <small class="text-muted">Add number of students for this time.</small>
                </div>
              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">
                  <i class="fas fa-save"></i> Save Changes
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

    </div>
  </section>
@endsection

@push('scripts')
<script>
  // ✅ Keep this dynamic route approach
  const updateRouteTemplate = @json(route('admin.manage-meal-time.update', ['manage_meal_time' => '__ID__']));

  $('#editMealTimeModal').on('show.bs.modal', function (event) {
    const button = $(event.relatedTarget);

    const id = button.data('id');
    const mealType = button.data('meal_type');
    const timeRange = button.data('time_range');
    const students = button.data('number_of_students');

    const updateUrl = updateRouteTemplate.replace('__ID__', id);

    $('#editMealTimeForm').attr('action', updateUrl);
    $('#edit_meal_type').val(mealType);
    $('#edit_time_range').val(timeRange ?? '');

    // ✅ FIX: fill students properly (numeric)
    $('#edit_number_of_students').val(students ?? '');
  });

  // Delete confirmation (SweetAlert2)
  $(document).on('click', '.js-delete', function () {
    const id = $(this).data('id');
    const name = $(this).data('name') || 'this item';

    Swal.fire({
      title: 'Delete?',
      text: `You are about to delete ${name}. This cannot be undone.`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, delete',
      cancelButtonText: 'Cancel',
      reverseButtons: true
    }).then((result) => {
      if (result.isConfirmed) {
        document.getElementById('delete-form-' + id).submit();
      }
    });
  });
</script>
@endpush
