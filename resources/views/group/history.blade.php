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
                <li class="breadcrumb-item">
                    <a href="{{ route('group.index') }}">Group's List</a>
                </li>				
                <li class="breadcrumb-item active">Activation/Deactivaton History</li>
            </ul>
		    </div>
		<!-- DataTable with Buttons -->
		<div class="card">
		    
		   
		   
			<div class="card-datatable table-responsive pt-0">
				<table class="datatables-basi table table-hover" id="simpleTable">
					<thead>
						<tr>
							<th>Group Code</th>
							<th>Group Name</th>
							<th>Action</th>
							<th>Date</th>
							<th>Updated by</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach($all_grp_hstry as $row) { ?>
						<tr>
							<td><?php echo $row->group_code; ?></td>
							<td><?php echo $row->group_name; ?></td>
							<td><?php echo $row->status; ?></td>
							<td><?php echo $row->date; ?></td>
							<td><?php echo $row->updated_by; ?></td>
						</tr>
						<?php } ?>
					</tbody>
				</table>
			</div>
		</div>


  <hr class="my-12" />
	</div>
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
	});
</script>
@endsection