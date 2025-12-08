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
			<h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex"><span class="proicons--bank icon"></span> Partner Information</h5> 
			
			<ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="https://sigmadigitec.in/finsync/home/">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Partner and Document type</li>
            </ul>
		    </div>
	
		<!-- DataTable with Buttons -->
		<div class="card p-40">
		    	
		    
		    
		    <div class="row d-flex gap-3 align-items-start flex-nowrap">
		        
		        <div class="col-md-6 card-border-box">
		            <h6 class="card-title mb-30 text-md-start text-center align-items-center justify-content-between d-flex">  Partner Information   <a  data-bs-toggle="modal" data-bs-target="#addUdin" class="btn btn-primary waves-effect waves-light ">
                                 Add
                            </a></h6>
		            <div class="card-datatable table-responsive pt-0">
				<table class="datatables-basi table table-hover" id="simpleTable">
					<thead>
						<tr>
							<th>Name</th>
							<th>Status</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($partner_master_list as $row)
						<tr>
							<td>{{ $row->name }}</td>
							<td>
								<?php if($row->is_active == 1){	echo 'Enable';	
										} else {	echo 'Disable';	}
								?>
							</td>
							<td>
								<a href="javascript:;" class="btn btn-icon item-edit" style="color: #7367f0;"  data-id="{{ $row->id }}"
								data-bs-toggle="modal" data-bs-target="#editUdin"><i class="icon-base ti tabler-pencil"></i></a>
								<a type="button" class="btn delete-btn " data-bs-toggle="modal" data-url="{{ route('udin.delete_parner', $row->id) }}" 
								data-bs-target="#deleteConfirmModal" class="btn btn-icon item-delete" ><i class="icon-base ti tabler-trash"></i></a>
							</td>
						</tr>
						@endforeach
					</tbody>
				</table>
			</div>
		            
		        </div>
		        
		        <div class="col-md-6 card-border-box">
		             <h6 class="card-title mb-30 text-md-start text-center align-items-center justify-content-between d-flex">Document Type   <a data-bs-toggle="modal" data-bs-target="#addUdinDoc" class="btn btn-primary waves-effect waves-light ">
                                 Add
                            </a></h6>
		            
		            <div class="card-datatable table-responsive pt-0">
				<table class="datatables-basi table table-hover" id="simpleTableDoc">
					<thead>
						<tr>
							<th>Name</th>
							<th>Status</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($doc_type_master_list as $row)
						<tr>
							<td>{{ $row->name }}</td>
							<td>
								<?php if($row->is_active == 1){	echo 'Enable';	
										} else {	echo 'Disable';	}
								?>
							</td>
							<td>
								<a href="javascript:;" class="btn btn-icon item-edit-doc" style="color: #7367f0;"  data-id="{{ $row->id }}"
								data-bs-toggle="modal" data-bs-target="#editUdinDoc"><i class="icon-base ti tabler-pencil"></i></a>
								<a type="button" class="btn delete-btn-doc" data-bs-toggle="modal" data-url="{{ route('udin.delete_doc', $row->id) }}" style="color: #e64449;"
								data-bs-target="#deleteConfirmModalDoc" class="btn btn-icon item-delete-doc" ><i class="icon-base ti tabler-trash"></i></a>
							</td>
						</tr>
						@endforeach
					</tbody>
				</table>
			</div></div>
			
				
		         
		    </div>
		   
		   
					
		</div>


  <hr class="my-12" />
	</div>
	<!-- Add User Modal -->
	<div class="modal fade" id="addUdin" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-xs modal-simple modal-edit-user">
			<div class="modal-content">
			    	<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					<div class="">
					  <h4 class="">Add Partner</h4>
					</div>
				<div class="modal-body">
				
					<form id="add_udin" class="row g-6" method="post" action="{{route('udin.add_partner')}}">
						{{ csrf_field() }}
						<div class="col-12">
							<label class="form-label" for="modalEditUserName">Name</label>
							<input type="text" id="a_name" name="name" class="form-control" placeholder="Name" required />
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
	<div class="modal fade" id="editUdin" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-xs modal-simple modal-edit-user">
			<div class="modal-content">
			    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					<div >
					  <h4 >Edit Partner</h4>
					  <div id="edit_udin_ackw"></div>
					</div>
				<div class="modal-body">
					
					<form id="edit_udin" class="row g-6" method="post" action="{{route('udin.edit_partner')}}">
						{{ csrf_field() }}
						<input type="hidden" id="partner_id" name="id">
						<div class="col-12">
							<label class="form-label" for="modalEditUserName">Name</label>
							<input type="text" id="partner_name" name="name" class="form-control" placeholder="Name" required />
						</div>
						<div class="col-12" >
							<label class="form-label" for="modalEditTaxID">Enable or Disable the User</label>
							<div class="form-check radios mt-1">
							     <div><input name="partner_is_active" class="form-check-input" type="radio" value="1" id="e_is_active" />
								<label class="form-check-label" for="defaultRadio1"> Enable </label></div>
							    
							<div>
							    <input name="partner_is_active" class="form-check-input" type="radio" value="2" id="e_is_disable" />
								<label class="form-check-label" for="defaultRadio1"> Disable </label>
							</div>
								
							</div>							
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
	
	<!-- Add User Modal -->
	<div class="modal fade" id="addUdinDoc" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-xs modal-simple modal-edit-user">
			<div class="modal-content">
			    	<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					<div class="">
					  <h4 class="">Add Document type</h4>
					</div>
				<div class="modal-body">
				
					<form id="add_udin_doc" class="row g-6" method="post" action="{{route('udin.add_doc')}}">
						{{ csrf_field() }}
						<div class="col-12">
							<label class="form-label" for="modalEditUserName">Name</label>
							<input type="text" id="a_name" name="name" class="form-control" placeholder="Name" required />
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
	<div class="modal fade" id="editUdinDoc" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-xs modal-simple modal-edit-user">
			<div class="modal-content">
			    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					<div >
					  <h4 >Edit Document type</h4>
					  <div id="edit_udin_doc_ackw"></div>
					</div>
				<div class="modal-body">
					
					<form id="edit_udin" class="row g-6" method="post" action="{{route('udin.edit_doc')}}">
						{{ csrf_field() }}
						<input type="hidden" id="doc_id" name="id">
						<div class="col-12">
							<label class="form-label" for="modalEditUserName">Name</label>
							<input type="text" id="doc_name" name="name" class="form-control" placeholder="Name" required />
						</div>
						<div class="col-12" >
							<label class="form-label" for="modalEditTaxID">Enable or Disable the User</label>
							<div class="form-check radios mt-1">
							     <div><input name="doc_is_active" class="form-check-input" type="radio" value="1" id="e_is_active" />
								<label class="form-check-label" for="defaultRadio1"> Enable </label></div>
							    
							<div>
							    <input name="doc_is_active" class="form-check-input" type="radio" value="2" id="e_is_disable" />
								<label class="form-check-label" for="defaultRadio1"> Disable </label>
							</div>
								
							</div>							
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

	<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModalDoc" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog delete-modal modal-simple modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body text-center">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

        <div class="mb-4">
          <h5 class="mb-2 text-danger">Confirm Deletion</h5>
          <p>Are you sure you want to delete this item? This action cannot be undone.</p>
        </div>

        <div class="d-flex justify-content-center gap-3">
          <button type="button" class="btn btn-danger" id="confirmDeleteBtnDoc">Delete</button>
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
<form id="deleteFormDoc" method="POST" style="display: none;">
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

 <script>
 	var csrf_token = '{{ csrf_token() }}';
	var mainurl = "{{url('/')}}";
	$(document).ready(function () {
		
		$('#simpleTable').DataTable({
				"order": [], // Order on init. # is the column, starting at 0
				"pageLength": 25
		});
		$('#simpleTableDoc').DataTable({
				"order": [], // Order on init. # is the column, starting at 0
				"pageLength": 25
		});		
		// Add button after search box
// 		$("#simpleTable_wrapper div.dt-search").append('<button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#addUdin" style="margin-left:10px">Add</button>');		
		
		$('#addUdin').on('hidden.bs.modal', function () {
			$('#add_udin').trigger("reset");
		});
		
		$(document).on("click", ".item-edit", function () {
			let stmnt_id = $(this).data("id");
			$.ajax({
				url: mainurl +'/super_master/get_partner_by_id/'+ stmnt_id,
				method: "GET",
				success: function (response) {
					if (response.success) {
						let u = response.data;

						$('#partner_id').val(u.id);
						$('#partner_name').val(u.name);
						$('input[name="partner_is_active"][value="' + u.is_active + '"]').prop('checked', true);
						
					} else {
						$("#edit_udin_ackw").html('<div class="alert alert-danger">' + response.message + '</div>');
					}
				},
				error: function () {
					$("#edit_udin_ackw").html('<div class="alert alert-danger">Unable to fetch user details.</div>');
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
		
		//Document type
// 		$("#simpleTableDoc_wrapper div.dt-search").append('<button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#addUdinDoc" style="margin-left:10px">Add</button>');		
		$('#addUdinDoc').on('hidden.bs.modal', function () {
			$('#add_udin_doc').trigger("reset");
		});

		$(document).on("click", ".item-edit-doc", function () {
			let stmnt_id = $(this).data("id");
			$.ajax({
				url: mainurl +'/super_master/get_partner_by_id/'+ stmnt_id,
				method: "GET",
				success: function (response) {
					if (response.success) {
						let u = response.data;

						$('#doc_id').val(u.id);
						$('#doc_name').val(u.name);
						$('input[name="doc_is_active"][value="' + u.is_active + '"]').prop('checked', true);
						
					} else {
						$("#edit_udin_doc_ackw").html('<div class="alert alert-danger">' + response.message + '</div>');
					}
				},
				error: function () {
					$("#edit_udin_doc_ackw").html('<div class="alert alert-danger">Unable to fetch user details.</div>');
				}
			});		
		});	
		//delete
		let deleteUrlDoc = "";

		$(document).on("click", ".delete-btn-doc", function () {
			deleteUrlDoc = $(this).data("url");
		});

		$("#confirmDeleteBtnDoc").click(function () {
			if (deleteUrlDoc) {
				let form = document.getElementById('deleteFormDoc');
				form.action = deleteUrlDoc;
				form.submit();
			}
		});		
	});
</script>

@endsection