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
			<h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex"><span class="proicons--bank icon"></span> Group's List</h5> 
				
			<ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Group's List</li>
            </ul>
		    </div>
		    
		     <div class="d-flex justify-content-between align-item-center">
		         
		        <!--@if (session('SUCC'))
				<div class="alert alert-success"   >
					{{ session('SUCC') }}
				</div>
				@endif
				@if (session('ERROR'))
					<div class="alert alert-danger"   >
						{{ session('ERROR') }}
					</div>
				@endif
				@if ($errors->any())
					<div class="alert alert-danger"  >
						{{ $errors->first() }}
					</div>
				@endif	 -->
			</div>
		<!-- DataTable with Buttons -->
		<div class="card">
		    
		   
		   
			<div class="card-datatable table-responsive pt-0">
				<table class="datatables-basi table table-hover" id="simpleTable">
					<thead>
						<tr>
							<th>Group Code</th>
							<th>Group Name</th>
							<th>Status</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($get_groups as $row)
						<tr>
							<td><?php echo $row->group_code; ?></td>
							<td><?php echo $row->group_name; ?></td>
							<td> <?php if($row->is_activated == "1"){  echo "Active";} else { echo "Deactivated"; } ?></td>
							@if(Auth::user()->user_role == 'admin')
								<td>
								<?php if($row->is_activated == "1"){  ?>
									<a href="javascript:;" class="btn btn-icon deactivate-btn" data-id="<?php echo $row->group_sys_id; ?>"
									data-bs-toggle="modal" data-bs-target="#deactivateConfirmModal">
									<i class="icon-base ti tabler-ban" style="color: red;"></i></a>
								<?php } else { ?>
									<a href="javascript:;" class="btn btn-icon activate-btn"  data-id="<?php echo $row->group_sys_id; ?>"
									data-bs-toggle="modal" data-bs-target="#activateConfirmModal">
									<i class="icon-base ti tabler-caret-right" style="color: green;"></i></a>
								<?php } ?>
								</td>
							@else
								<td></td>
							@endif
						</tr>
						@endforeach
					</tbody>
				</table>
			</div>
		</div>


  <hr class="my-12" />
	</div>
	<!-- Add User Modal -->
	<div class="modal fade" id="addGroup" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-xs modal-simple modal-edit-user">
			<div class="modal-content">
			    	<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					<div class="">
					  <h4 class="">Add Group</h4>
					</div>
				<div class="modal-body">
				
					<form id="add_group" class="row g-6" method="post" action="{{route('group.add_group')}}">
						{{ csrf_field() }}
						<input type="hidden" id="created_by" name="created_by" value="1">
						<input type="hidden" id="group_desc" name="group_desc" value="">
						<div class="col-12">
							<label class="form-label" for="modalEditUserName">Group Name</label>
							<input type="text" id="group_name" name="group_name" class="form-control" placeholder="Enter Group Name" required />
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

	
	<!-- Deactivate Confirmation Modal -->
<div class="modal fade" id="deactivateConfirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog delete-modal modal-simple modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body text-center">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

        <div class="mb-4">
          <h5 class="mb-2 text-danger">Confirm Deactivate</h5>
          <p>Are you sure you want to deactivate this group? </p>
        </div>

        <div class="d-flex justify-content-center gap-3">
          <button type="button" class="btn btn-danger" id="confirmDeactivateBtn">Confirm</button>
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
	<!-- Deactivate Confirmation Modal -->
<div class="modal fade" id="activateConfirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog delete-modal modal-simple modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body text-center">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

        <div class="mb-4">
          <h5 class="mb-2 text-success">Confirm Activate</h5>
          <p>Are you sure you want to activate this group? </p>
        </div>

        <div class="d-flex justify-content-center gap-3">
          <button type="button" class="btn btn-success" id="confirmActivateBtn">Confirm</button>
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
<form id="deactivateForm" method="POST" action="{{ route('group.deactivate_group') }}" style="display: none;">
    @csrf
    <input type="hidden" id="deact_group_sys_id" name="group_sys_id">
	<input type="hidden" id="deact_updated_by" name="updated_by" value="{{ Auth::user()->email }}">
</form>
<form id="activateForm" method="POST" action="{{ route('group.activate_group') }}" style="display: none;">
    @csrf
    <input type="hidden" id="act_group_sys_id" name="group_sys_id">
	<input type="hidden" id="act_updated_by" name="updated_by" value="{{ Auth::user()->email }}">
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
		@if(Auth::user()->user_role  == "admin")
		$("div.dt-search").append(
			'<a href="{{ route("group.act_deact_histry") }}" class="btn btn-primary waves-effect waves-light" style="margin-left:10px">Activation/Deactivation history</a>'+
			'<button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#addGroup" style="margin-left:10px">Add</button>' 
		);		
		$('#addGroup').on('hidden.bs.modal', function () {
			$('#add_internal_user_account').trigger("reset");
		});	
		@endif
		//delete
		let deleteUrl = "";

		$(document).on("click", ".deactivate-btn", function () {
			$("#deact_group_sys_id").val($(this).data("id"));
		});
		$(document).on("click", ".activate-btn", function () {
			$("#act_group_sys_id").val($(this).data("id"));
		});		

		$("#confirmDeactivateBtn").click(function () {
			let form = document.getElementById('deactivateForm');
			form.submit();
		});	
		$("#confirmActivateBtn").click(function () {
			let form = document.getElementById('activateForm');
			form.submit();
		});		
	});
</script>

@endsection