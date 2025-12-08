@extends('layouts.theme')
@section('styles')
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
	<!-- Row Group CSS -->
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css') }}" />
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/@form-validation/form-validation.css') }}" />




@endsection
@section('content')
	<div class="container-xxl flex-grow-1 container-p-y">
	     <div class="d-flex justify-content-between align-item-center bd-container">
			<h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex"><span class="proicons--bank icon"></span> Client Code Master</h5> 
			
			<ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard.super_master') }}">Super Master</a>
                </li>
                <li class="breadcrumb-item active">Client's</li>
            </ul>
		    </div>

		    <div class="d-flex justify-content-between align-item-center">

        					    

		    </div>
		<!-- DataTable with Buttons -->
		<div class="card">
		    

			<div class="card-datatable table-responsive pt-0">
				<table class="datatables-basi table table-hover" id="simpleTable">
					<thead>
						<tr>
							<th>Prefix</th>
							<th>Sequence</th>
							<th>Incremental Sequence</th>
							<th>Start Date</th>
							<th>End Date</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($master_list as $row)
						<tr>
							<td>{{ $row->prefix }}</td>
							<td>{{ $row->increment }}</td>
							<td>{{ $row->auto_increment }}</td>
							<td>{{ $row->start }}</td>
							<td>{{ $row->end }}</td>
							<td>
								<a href="javascript:;" class="btn btn-icon item-edit" style="color: #7367f0;"  data-id="{{ $row->id }}"
								data-bs-toggle="modal" data-bs-target="#editClientCode"><i class="icon-base ti tabler-pencil"></i></a>
								<a type="button" class="btn delete-btn " data-bs-toggle="modal" data-bs-target="#deleteConfirmModal" 
								class="btn btn-icon item-delete" data-url="{{ route('client_code_master.delete_cli_seq', $row->id) }}"><i class="icon-base ti tabler-trash"></i></a>
							</td>
						</tr>
						@endforeach
					</tbody>
				</table>
			</div>
		</div>


  <hr class="my-12" />
	</div>
	<!-- Add User Modal -->
	<div class="modal fade" id="addClientCode" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-xs modal-simple modal-edit-user">
			<div class="modal-content">
			    	<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					<div class="">
					  <h4 class="">Client Code</h4>
					</div>
				<div class="modal-body">
				
					<form id="add_client_code" class="row g-6" method="post" action="{{route('client_code_master.add_cli_seq')}}">
						{{ csrf_field() }}
						<input type="hidden" id="institution_type" name="institution_type" value="1">
						<div class="col-12">
							<label class="form-label" for="modalEditUserName">Prefix</label>
							<input type="text" id="bank_branch" name="prefix" class="form-control" placeholder="Prefix" required />
						</div>
						<div class="col-12" >
							<label class="form-label" for="modalEditUserEmail">Sequence</label>
							<input type="text" id="bank_branch" name="increment" placeholder="Sequence" class="form-control" required />
						</div>
						<div class="col-12 text-center">
							<button type="submit" class="btn btn-primary me-3">Submit</button>
							<button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<!-- Add Client Code Modal -->
	<!-- Edit Client Code Modal -->
	<div class="modal fade" id="editClientCode" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-xs modal-simple modal-edit-user">
			<div class="modal-content">
			    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					<div >
					  <h4 >Edit ClientCode</h4>
					  <div id="edit_client_code_ackw"></div>
					</div>
				<div class="modal-body">
					
					<form id="edit_client_code" class="row g-6" method="post" action="{{route('client_code_master.update_cli_seq')}}">
						{{ csrf_field() }}
						<input type="hidden" class="increment" name="orig_seq"/>
						<input class="institution_id" type="hidden" name="id"/>
						<div class="col-12">
							<label class="form-label" for="modalEditUserName">Prefix</label>
							<input type="text" id="bank_branch" name="prefix" class="form-control institution_name" placeholder="Prefix" required />
						</div>
						<div class="col-12" >
							<label class="form-label" for="modalEditUserEmail">Sequence</label>
							<input type="text" id="bank_branch" name="increment" placeholder="Sequence" class="form-control increment" required />
						</div>
						<div class="col-12 text-center">
							<button type="submit" class="btn btn-primary me-3">Submit</button>
							<button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<!-- Edit User Modal -->
	
	<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog delete-modal modal-simple modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body text-center">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

        <div class="mb-4">
          <h5 class="mb-2 text-danger">Confirm Deletion</h5>
          <p>Are you sure you want to delete this item? This action cannot be undone.</p>
        </div>

        <div class="d-flex justify-content-center gap-3">
          <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection
@section('scripts')
 <script src="{{ asset('public/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
 <script src="{{ asset('public/assets/vendor/libs/moment/moment.js')}}"></script>
 <script src="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
 <script src="{{ asset('public/assets/vendor/libs/@form-validation/popular.js')}}"></script>
 <script src="{{ asset('public/assets/vendor/libs/@form-validation/bootstrap5.js')}}"></script>
 <script src="{{ asset('public/assets/vendor/libs/@form-validation/auto-focus.js')}}"></script>
 <script src="{{ asset('public/assets/js/tables-datatables-basic.js')}}"></script>
 <!--{{-- excel --}}-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>



 <script>
 	var csrf_token = '{{ csrf_token() }}';
	var mainurl = "{{url('/')}}";
	$(document).ready(function () {
		
// 		$('#simpleTable').DataTable({
// 				"order": [], // Order on init. # is the column, starting at 0
// 				"pageLength": 25
// 			});
            // Excel button script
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
                                title: "client-code-master",
                                className: 'd-none',  // stay hidden
                                exportOptions: {
                                    // Exclude Action column (assuming last column)
                                    columns: ':not(:last-child)'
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
                // End of Excel button script
    
		// Add button after search box
		$("div.dt-search").append('<button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#addClientCode" style="margin-left:10px">Add Client Code</button>');		
		$('#addClientCode').on('hidden.bs.modal', function () {
			$('#add_client_code').trigger("reset");
		});	
		$(document).on("click", ".item-edit", function () {
			let stmnt_id = $(this).data("id");
			$.ajax({
				url: mainurl +'/super_master/get_clicode_by_id/'+ stmnt_id,
				method: "GET",
				success: function (response) {
					if (response.success) {
						let c = response.data;

						$('.institution_id').val(c.id);
						$('.institution_name').val(c.prefix);
						$('.increment').val(c.increment);
						 
					} else {
						$("#edit_client_code_ackw").html('<div class="alert alert-danger">' + response.message + '</div>');
					}
				},
				error: function () {
					$("#edit_client_code_ackw").html('<div class="alert alert-danger">Unable to fetch user details.</div>');
				}
			});		
		});	
		//delete
		let deleteUrl = "";

		$(document).on("click", ".delete-btn", function () {
			deleteUrl = $(this).data("url");
		});

		$("#confirmDeleteBtn").click(function () {
			if (deleteUrl) {
				let form = document.getElementById('deleteForm');
				form.action = deleteUrl;
				form.submit();
			}
		});		
	});
</script>


@endsection