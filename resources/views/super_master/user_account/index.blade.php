@extends('layouts.theme')
@section('styles')
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
	<!-- Row Group CSS -->
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css') }}" />
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/@form-validation/form-validation.css') }}" />
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/select2/select2.css') }}" />


@endsection
@section('content')
	<div class="container-xxl flex-grow-1 container-p-y">
	     <div class="d-flex justify-content-between align-item-center bd-container">
			<h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex"><span class="proicons--bank icon"></span> User Accounts Information</h5> 
				
			<ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard.super_master') }}">Super Master</a>
                </li>
                <li class="breadcrumb-item active">User Accounts</li>
            </ul>
		    </div>
		    

		<!-- DataTable with Buttons -->
		<div class="card">
		    
		   
		   
			<div class="card-datatable table-responsive pt-0">
				<table class="datatables-basi table table-hover" id="simpleTable">
					<thead>
						<tr>
							<th>Name</th>
							<th>Email</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($user_accounts_list as $row)
						<tr>
							<td>{{ $row->name }}</td>
							<td>{{ $row->email }}</td>
							<td>
								<a href="javascript:;" class="btn btn-icon item-edit" style="color: #7367f0;"  data-id="{{ $row->id }}"
								data-bs-toggle="modal" data-bs-target="#editUserAccount"><i class="icon-base ti tabler-pencil"></i></a>
								<a type="button" class="btn delete-btn " data-bs-toggle="modal" data-bs-target="#deleteConfirmModal" 
								class="btn btn-icon item-delete" data-url="{{ route('user_account.delete_user_acc', $row->id) }}"><i class="icon-base ti tabler-trash"></i></a>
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
	<div class="modal fade" id="addUserAccount" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-xs modal-simple modal-edit-user">
			<div class="modal-content">
			    	<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					<div class="">
					  <h4 class="">Add User Account</h4>
					</div>
				<div class="modal-body">
				
					<form id="add_user_account" class="row g-6" method="post" action="{{route('user_account.add_user_acc')}}">
						{{ csrf_field() }}
						<input type="hidden" id="institution_type" name="institution_type" value="1">
						<div class="col-12">
							<label class="form-label" for="modalEditUserName">Group</label>
							<select id="assessee_group" class="select2 form-select" data-allow-clear="true" name="assessee_group" required>
								<option value="">Select</option>
								<?php foreach($assesseegroupRecords as $grouprow){ 
									echo '<option value="'.$grouprow->group_code.'">'. $grouprow->group_name .'</option>';
								} ?>
							</select>
						</div>
						<div class="col-12">
							<label class="form-label" for="modalEditUserName">Email</label>
							<input type="email" id="bank_branch" name="email" class="form-control" placeholder="Email Address" required />
						</div>
						<div class="col-12" >
							<label class="form-label" for="modalEditTaxID">Password</label>
							<input type="password" id="a_password" name="password" class="form-control modal-edit-tax-id" placeholder="Password" required />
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
	<div class="modal fade" id="editUserAccount" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-xs modal-simple modal-edit-user">
			<div class="modal-content">
			    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					<div >
					  <h4 >Edit User Account</h4>
					  <div id="edit_user_account_ackw"></div>
					</div>
				<div class="modal-body">
					
					<form id="edit_user_account" class="row g-6" method="post" action="{{route('user_account.edit_user_acc')}}">
						{{ csrf_field() }}
						<input id="u_id" type="hidden" name="id"/>
						<div class="col-12">
							<label class="form-label" for="modalEditUserName">Group</label>
							<input type="text" id="u_name" name="assessee_group" class="form-control" readonly required />
						</div>
						<div class="col-12" >
							<label class="form-label" for="modalEditUserEmail">Email</label>
							<input type="email" id="u_email" name="email" placeholder="Email" class="form-control" required />
						</div>
						<div class="col-12" >
							<label class="form-label" for="modalEditTaxID">Password</label>
							<input type="password" id="password" name="password" class="form-control modal-edit-tax-id" placeholder="Password" />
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
 <script src="{{ asset('public/assets/vendor/libs/select2/select2.js')}}"></script>
 <script src="{{ asset('public/assets/js/forms-selects.js')}}"></script>

 <script>
 	var csrf_token = '{{ csrf_token() }}';
	var mainurl = "{{url('/')}}";
	$(document).ready(function () {
		
		$('#simpleTable').DataTable({
				"order": [], // Order on init. # is the column, starting at 0
				"pageLength": 25
			});
		// Add button after search box
		$("div.dt-search").append('<button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#addUserAccount" style="margin-left:10px">Add User Account</button>');		
		$('#addUserAccount').on('hidden.bs.modal', function () {
			$('#add_user_account').trigger("reset");
		});	
		$(document).on("click", ".item-edit", function () {
			let stmnt_id = $(this).data("id");
			$.ajax({
				url: mainurl +'/super_master/get_user_acc_id/'+ stmnt_id,
				method: "GET",
				success: function (response) {
					if (response.success) {
						let u = response.data;

						$('#u_id').val(u.id);
						$('#u_name').val(u.name);
						$('#u_email').val(u.email);
						 
					} else {
						$("#edit_user_account_ackw").html('<div class="alert alert-danger">' + response.message + '</div>');
					}
				},
				error: function () {
					$("#edit_user_account_ackw").html('<div class="alert alert-danger">Unable to fetch user details.</div>');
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