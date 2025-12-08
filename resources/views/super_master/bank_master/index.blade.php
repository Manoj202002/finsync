@extends('layouts.theme')

@section('content')

@php
    // Map numeric type → key
    $titles = [
        1 => 'bank_master',
        2 => 'co_op_master',
        3 => 'insurance_master',
        4 => 'security_master',
    ];

    $title = $titles[$type];

    // Pretty names
    $prettyTitles = [
        'bank_master'      => 'Bank Master',
        'co_op_master'     => 'Co-Op Master',
        'insurance_master' => 'Insurance',
        'security_master'  => 'Security',
    ];

    $pretty = $prettyTitles[$title];
@endphp


<div class="container-xxl flex-grow-1 container-p-y">

   
        <div class="d-flex justify-content-between align-item-center bd-container">
            <h5 class="card-title mb-0 d-flex">
                <span class="proicons--bank icon"></span>{{ $pretty }}
            </h5>

            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">{{ $pretty }}</li>
            </ul>
        </div>
    <div class="card">
        <div class="card-datatable table-responsive pt-0">
            <table class="datatables-basic table table-hover" id="simpleTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Is Nationalized</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($institutions as $inst)
                    <tr>
                        <td>{{ $inst->institution_name }}</td>
                        <td>{{ $inst->is_nationalized ? 'Yes' : 'No' }}</td>
                        <td>{{ $inst->is_active ? 'Active' : 'Inactive' }}</td>

                        <td>
                            <!-- EDIT BUTTON -->
                            <button type="button"
                                class="btn px-0 waves-effect waves-light item-edit"
                                data-id="{{ $inst->institution_id }}"
                                data-fetch-url="{{ route('institution.show', $inst->institution_id) }}"
                                data-bs-toggle="modal"
                                data-bs-target="#editBank">
                                <i class="icon-base ti tabler-pencil"></i>
                            </button>

                            <!-- DELETE BUTTON -->
                            <button type="button"
                                class="btn px-0 waves-effect waves-light item-delete"
                                data-id="{{ $inst->institution_id }}"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteConfirmModal">
                                <i class="icon-base ti tabler-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

    <hr class="my-12" />
</div>



<!-- ADD MODAL -->
<div class="modal fade" id="addBank" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xs modal-simple modal-edit-user">
    <div class="modal-content">

      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

      <div>
        <h4 class="modal-title">Add {{ $pretty }}</h4>
      </div>

      <div class="modal-body ">
        
        <form id="add_bank_form" class="row g-6"
              method="POST"
              action="{{ route($title . '.add') }}">
          @csrf

          <div class="col-12">
            <label class="form-label">Name</label>
            <input type="text" name="institution_name" class="form-control"
                   placeholder="Enter Name" required />
          </div>

          @if(in_array($type, [1,2]))
          <div class="col-12">
            <label class="form-label d-block">Is Nationalized?</label>

            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="is_nationalized" value="1" checked />
              <label class="form-check-label">Yes</label>
            </div>

            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="is_nationalized" value="0" />
              <label class="form-check-label">No</label>
            </div>
          </div>
          @endif

          <div class="col-12 text-center mt-4">
            <button type="submit" class="btn btn-primary me-3">Submit</button>
            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
          </div>

        </form>

      </div>
    </div>
  </div>
</div>

@if(session('SUCC'))
    <script>
        Swal.fire("Success!", "{{ session('SUCC') }}", "success");
    </script>
@endif

@if(session('ERROR'))
    <script>
        Swal.fire("Error!", "{{ session('ERROR') }}", "error");
    </script>
@endif


<!-- EDIT MODAL -->
<div class="modal fade" id="editBank" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xs modal-simple modal-edit-user">
    <div class="modal-content">

      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

      <div>
        <h4 class="modal-title">Edit {{ $pretty }}</h4>
      </div>

      <div class="modal-body">

        <form id="edit_bank_form" class="row g-6" method="POST" action="">
          @csrf
          @method('PUT')

          <input type="hidden" class="institution_id" name="institution_id">

          <div class="col-12">
            <label class="form-label">Name</label>
            <input type="text" id="editBankName" class="form-control institution_name"
                   name="institution_name" required>
          </div>

          @if(in_array($type, [1,2]))
          <div class="col-12">
            <label class="form-label d-block">Is Nationalized?</label>

            <div class="form-check form-check-inline">
              <input class="form-check-input" id="edit_nationalized_yes" type="radio" name="is_nationalized" value="1">
              <label class="form-check-label">Yes</label>
            </div>

            <div class="form-check form-check-inline">
              <input class="form-check-input" id="edit_nationalized_no" type="radio" name="is_nationalized" value="0">
              <label class="form-check-label">No</label>
            </div>
          </div>
          @endif

          <div class="col-12">
            <label class="form-label d-block">Enable or Disable</label>

            <div class="form-check form-check-inline">
              <input class="form-check-input" id="is_enable_edit" type="radio" name="is_active" value="1">
              <label class="form-check-label">Enable</label>
            </div>

            <div class="form-check form-check-inline">
              <input class="form-check-input" id="is_disable_edit" type="radio" name="is_active" value="0">
              <label class="form-check-label">Disable</label>
            </div>
          </div>

          <div class="col-12 text-center mt-4">
            <button type="submit" class="btn btn-primary me-3">Submit</button>
            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
          </div>

        </form>

      </div>
    </div>
  </div>
</div>



<!-- DELETE MODAL -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-simple modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body text-center">

        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

        <div class="mb-4">
          <h5 class="mb-2 text-danger">Confirm Deletion</h5>
          <p>Are you sure you want to delete this item?</p>
        </div>

        <form id="deleteForm" method="POST" action="">
            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-danger">Delete</button>
            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
        </form>

      </div>
    </div>
  </div>
</div>


@endsection



@section('scripts')

<script>
$(document).ready(function () {

    // DataTable init
 
      // Step 1: Initialize DataTable with hidden Excel button
    // 1. Load DataTable normally (NO dom, NO buttons UI)
    var table = $('#simpleTable').DataTable({
        order: [],
        pageLength: 25
    });

    // 2. Create hidden excel button using the Buttons API manually
    new $.fn.dataTable.Buttons(table, {
        buttons: [
            {
                extend: 'excelHtml5',
                title: "{{ $pretty }}",
                className: 'd-none',  // stay hidden
                exportOptions: {
                // Exclude Action column (assuming last column)
                columns: ':not(:last-child)',
            }
          }
        ]
    });

    // Attach hidden buttons to table (still invisible)
    table.buttons(0, null).container().appendTo('#hiddenExcelContainer');

    // 3. Add visible Excel button in your usual place (UI unchanged)
    $("div.dt-search").append(
        '<button type="button" id="excelBtn" class="btn btn-success waves-effect waves-light" style="margin-left:10px">Excel</button>'
    );

    // 4. Trigger Excel export
    $(document).on("click", "#excelBtn", function () {
        table.button('.buttons-excel').trigger();
    });


    // ADD BUTTON
    $("div.dt-search").append(
        `<button type="button" class="btn btn-primary waves-effect waves-light"
            data-bs-toggle="modal" data-bs-target="#addBank" style="margin-left:10px">
            Add New
        </button>`
    );


    // -------------------------
    // EDIT BUTTON CLICK
    // -------------------------
    $(document).on("click", ".item-edit", function () {

        let fetchUrl = $(this).data('fetch-url');

        $.get(fetchUrl, function (data) {

            $('#editBankName').val(data.institution_name);
            $('.institution_id').val(data.institution_id);

            // Set EDIT form action correctly
            $("#edit_bank_form").attr(
                "action",
                "{{ url('/super_master/update_bank') }}/" + data.institution_id
            );

            // Nationalized
            if (data.is_nationalized == 1) {
                $('#edit_nationalized_yes').prop('checked', true);
            } else {
                $('#edit_nationalized_no').prop('checked', true);
            }

            // Active / Disabled
            $('#is_enable_edit').prop('checked', data.is_active == 1);
            $('#is_disable_edit').prop('checked', data.is_active == 0);
        });
        

    });

    // -------------------------
    // DELETE BUTTON CLICK
    // -------------------------
    $(document).on("click", ".item-delete", function () {
        let id = $(this).data("id");

        $("#deleteForm").attr(
            "action",
            "{{ url('/super_master/delete_bank') }}/" + id
        );
    });
    // RESET ADD MODAL ON CLOSE
    $('#addBank').on('hidden.bs.modal', function () {
        $('#add_bank_form').trigger("reset");
    });


});
</script>
@endsection
