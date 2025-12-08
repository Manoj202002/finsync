@extends('layouts.front')
@section('styles')
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
	<!-- Row Group CSS -->
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css') }}" />
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/@form-validation/form-validation.css') }}" />
@endsection
@section('content')
	<div class="container-xxl flex-grow-1 container-p-y">
	    <div class="top-bar-ab-table d-flex justify-content-between align-items-center">
        <div class="title-wi-br">
            <h5 class="card-header  text-md-start text-center">Internal Users Accounts Information</h5>
            <ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="https://sigmadigitec.in/finsync/home/">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Internal Users Master</li>
            </ul>
        </div>

    </div>
		<!-- DataTable with Buttons -->
		<div class="card">
			<div class="card-datatable table-responsive pt-0">
				<table class="datatables-basi table table-hover" id="simpleTable">
					<thead>
						<tr>
							<th>S.No</th>
							<th>Name of User</th>
							<th>User Type</th>
							<th>Email</th>
							<th>User Status</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						<?php
							$status = array('1'=>'Active','2'=>'Inactive')
						?>
						@foreach ($users as $user)
						<tr>
						    <td>{{ $user->id }}</td>
							<td>{{ $user->name }}</td>
							<td>{{ $user->role_name }}</td>
							<td>{{ $user->email }}</td>
							<td>{{ $status[$user->uStatus] }}</td>
							<td>
								<a href="javascript:;" class="btn btn-icon item-edit"   data-id="{{ $user->id }}"
								data-fetch-url="{{ route('super_master.getUser', $user->id) }}"
								data-bs-toggle="modal" data-bs-target="#editUser"><i class="icon-base ti tabler-pencil"></i></a>
								
								
								
								
								<a type="button" class="btn " data-bs-toggle="modal" data-bs-target="#deleteConfirmModal" class="btn btn-icon item-delete" style="color: #ff4c51;"><i class="icon-base ti tabler-trash"></i></a>
								</a>
							</td>
						</tr>
						@endforeach
					</tbody>
				</table>
			</div>
		</div>



	</div>
	<!-- Add User Modal -->
	<div class="modal fade" id="addUser" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-xs modal-simple modal-edit-user">
			<div class="modal-content">
				<div class="modal-body">
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					<div class="text-center mb-6">
					  <h4 class="mb-2">Add Internal User Account</h4>
					  <div id="add_internal_user_ackw"></div>
					</div>
					<form id="add_internal_user" class="row g-6" method="post" action="{{route('super_master.addProcess')}}">
						{{ csrf_field() }}
						<div class="col-12">
							<label class="form-label" for="modalEditUserName">Name Of the User</label>
							<input type="text" id="a_name" name="name" class="form-control" placeholder="" required />
						</div>
						<div class="col-12 ">
							<label class="form-label" for="modalEditUserStatus">User Type</label>
							<select id="a_role_name" name="user_role" class="form-select" aria-label="Default select example" required>
								<option value="">Select</option>
								<option value="admin">Admin</option>
								<option value="first_reviewer">First reviewer</option>
								<option value="second_reviewer">Second reviewer</option>
								<option value="staff">Staff</option>
							</select>
						</div>
						<div class="col-12 ">
							<label class="form-label" for="modalEditUserEmail">Email</label>
							<input type="text" id="a_email" name="email" class="form-control" required />
						</div>			  
						<div class="col-12 ">
							<label class="form-label" for="modalEditTaxID">Password</label>
							<input type="text" id="a_password" name="password" class="form-control modal-edit-tax-id" required />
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
	<!-- Add User Modal -->
	<!-- Edit User Modal -->
	<div class="modal fade" id="editUser" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-xs modal-simple modal-edit-user">
			<div class="modal-content">
				<div class="modal-body">
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					<div class="text-center mb-6">
					  <h4 class="mb-2">Edit System User Account</h4>
					  <div id="edit_internal_user_ackw"></div>
					</div>
					<form id="edit_internal_user" class="row g-6" method="post" action="{{route('super_master.updateProcess')}}">
						{{ csrf_field() }}
						<input type="hidden" id="e_user_id" name="id">
						<div class="col-12 ">
							<label class="form-label" for="modalEditUserName">Name Of the User</label>
							<input type="text" id="e_name" name="name" class="form-control" placeholder="" required />
						</div>
						<div class="col-12 ">
							<label class="form-label" for="modalEditUserStatus">User Type</label>
							<select id="e_role_name" name="user_role" class="form-select" aria-label="Default select example" required>
								<option value="">Select</option>
								<option value="admin">Admin</option>
								<option value="first_reviewer">First reviewer</option>
								<option value="second_reviewer">Second reviewer</option>
								<option value="staff">Staff</option>
							</select>
						</div>
						<div class="col-12" >
							<label class="form-label" for="modalEditUserEmail">Email</label>
							<input type="text" id="e_email" name="email" class="form-control" required />
						</div>			  
						<div class="col-12" >
							<label class="form-label" for="modalEditTaxID">Password (Please leave blank if not changed.)</label>
							<input type="text" id="e_password" name="password" class="form-control modal-edit-tax-id"  />
						</div>
						<div class="col-12" >
							<label class="form-label" for="modalEditTaxID">Enable or Disable the User</label>
							<div class="form-check mt-4">
							    
							    
								<input name="uStatus" class="form-check-input" type="radio" value="1" id="e_is_active" />
								<label class="form-check-label" for="defaultRadio1"> Enable </label>
								<input name="uStatus" class="form-check-input" type="radio" value="2" id="e_is_disable" />
								<label class="form-check-label" for="defaultRadio1"> Disable </label>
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
	
	
<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-simple modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body text-center">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

        <div class="mb-4">
          <h4 class="mb-2 text-danger">Confirm Deletion</h4>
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



	<!-- Edit User Modal -->	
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
$(document).ready(function () {
    $('#simpleTable').DataTable({
			"order": [], // Order on init. # is the column, starting at 0
			"pageLength": 25
		});
    // Add button after search box
    $("div.dt-search").append('<button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#addUser" style="margin-left:10px">Add Internal Users Account</button>');		
	jQuery('#add_internal_user').submit(function(e){
		e.preventDefault();
		var fd = new FormData(this);			
		jQuery.ajax({
			url: jQuery(this).prop('action'),			
			method: "POST",
			contentType: false,
			cache: false,
			processData: false,				
			data:fd,
			beforeSend: function() { 
				jQuery("#add_internal_user_ackw").html('<div class="alert alert-info" role="alert">Please wait. Processing!...</div>');
			},
			success: function(data){ //alert(data);
				if (data.success){
					jQuery("#add_internal_user_ackw").html('<div class="alert alert-success" role="alert">Register Success! Login and continue</div>');
					$('#add_internal_user').trigger("reset");
					// Close modal
					

					// Reload page
					setTimeout(function() {
						$('#addUser').modal('hide');
						location.reload();
					}, 2000);					
				} else {
					jQuery("#add_internal_user_ackw").html('<div class="alert alert-danger" role="alert">'+ data.error +'</div>');
					//$('#userLogin').trigger("reset");						
				}
			}
		});
	});
	$('#addUser').on('hidden.bs.modal', function () {
		$('#add_internal_user').trigger("reset");
	});
	$(document).on("click", ".item-edit", function () {
		let userId = $(this).data("id");
		var fetchUrl = $(this).data('fetch-url');
		jQuery("#edit_internal_user_ackw").html('<div class="alert alert-info" role="alert">Please wait. Processing!...</div>');
		$.ajax({
			url: fetchUrl,
			method: "GET",
			success: function (response) {
				if (response.success) {
					let u = response.data;

					$("#e_user_id").val(u.id);
					$("#e_name").val(u.name);
					$("#e_email").val(u.email);
					$("#e_role_name").val(u.role_name);
					$('input[name="uStatus"][value="' + u.uStatus + '"]').prop('checked', true);
					$("#edit_internal_user_ackw").html("");
					//$("#editUser").modal("show");
				} else {
					$("#edit_internal_user_ackw").html('<div class="alert alert-danger">' + response.message + '</div>');
				}
			},
			error: function () {
				$("#edit_internal_user_ackw").html('<div class="alert alert-danger">Unable to fetch user details.</div>');
			}
		});		
	});	
	jQuery('#edit_internal_user').submit(function(e){
		e.preventDefault();
		var fd = new FormData(this);			
		jQuery.ajax({
			url: jQuery(this).prop('action'),			
			method: "POST",
			contentType: false,
			cache: false,
			processData: false,				
			data:fd,
			beforeSend: function() { 
				jQuery("#edit_internal_user_ackw").html('<div class="alert alert-info" role="alert">Please wait. Processing!...</div>');
			},
			success: function(data){ //alert(data);
				if (data.success){
					jQuery("#edit_internal_user_ackw").html('<div class="alert alert-success" role="alert">User updated successfully</div>');
					//$('#edit_internal_user').trigger("reset");
					// Close modal
					

					// Reload page
					setTimeout(function() {
						$('#editUser').modal('hide');
						location.reload();
					}, 2000);					
				} else {
					jQuery("#edit_internal_user_ackw").html('<div class="alert alert-danger" role="alert">'+ data.error +'</div>');
					//$('#userLogin').trigger("reset");						
				}
			}
		});
	});	
});
</script>
@endsection