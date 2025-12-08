@extends('layouts.theme') 
@section('styles')
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
<!-- Row Group CSS -->
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/@form-validation/form-validation.css') }}" /> 
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/select2/select2.css') }}" />
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.css') }}" />
<style>
.disable_drpdwn {
    pointer-events: none;
}
</style>
@endsection 

@section('content')
@php
    $userOptions = '';
    foreach ($users as $user) {
        $userOptions .= "<option value='{$user->email}'>{$user->email}</option>";
    }
@endphp
<?php $user_role = Auth::user()->user_role; ?>
<div class="container-xxl flex-grow-1 container-p-y">

    <div class="d-flex justify-content-between align-items-center bd-container">

        <div class="d-flex justify-content-between flex-column">
            <h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex">
            <span class="proicons--bank icon"></span> UDIN Tracker Information
          </h5>
			@if (session('SUCC'))
				<div class="alert alert-success"  style="text-align: center;width: 45%;display: block;margin: auto;">
					{{ session('SUCC') }}
				</div>
			@endif
			@if (session('ERROR'))
				<div class="alert alert-danger"  style="text-align: center;width: 45%;display: block;margin: auto;">
					{{ session('ERROR') }}
				</div>
			@endif
			@if ($errors->any())
				<div class="alert alert-danger" style="text-align: center;width: 45%;display: block;margin: auto;">
					{{ $errors->first() }}
				</div>
			@endif			  
            <ul class="breadcrumb mt-1">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">UDIN-Tracker-Information</li>
            </ul>
        </div>
		<div class="d-flex justify-content-between align-items-center gap-4">
		    <button type="button" class="btn btn-success waves-effect waves-light" id="excelBtn" >Excel</button>
        <button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#addUdin" >Add</button>
        </div>
		
		<button class="btn btn-primary btn-ontop-filter" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasTop" aria-controls="offcanvasTop">Filter</button>
    </div>

    <div class="card">
        <div class="card-datatable table-responsive pt-0">
			<div class="alert  alert-center pt-10" role="alert">Please wait. Processing...</div>
        </div>
    </div>

    <hr class="my-12" />
</div>
<div class="offcanvas offcanvas-top" tabindex="-1" id="offcanvasTop" aria-labelledby="offcanvasTopLabel">
	<div class="offcanvas-header p-0"></div>
	<div class="offcanvas-body ">
		<div class="container">
			<form class="row g-4" id="udinTrackerFilter" action="" method="POST">
				<!-- User who created -->
				<div class="col-md-3">
					<label class="form-label">User who created</label>
					<select class="form-control select2" id="who_created" name="who_created">
						<option value="">Select</option>
						{!! $userOptions !!}
					</select>
				</div>

				<!-- Partner -->
				<div class="col-md-3">
					<label class="form-label">Partner</label>
					<select class="form-control filters" id="partner" name="partner">
						<option value="" selected="">Select</option>
						<?php foreach ($partners_list as $value): ?>
						<option value="<?php echo $value->name; ?>"><?php echo $value->name; ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<!-- Select Field -->
				<div class="col-md-3">
					<label class="form-label">Search Date Range In</label>
					<select class="form-control filters" id="date_range" name="date_range">
						<option>Select</option>
						<option value="3">UDIN Generation Date</option>
						<option value="8">Date of report/certificate</option>
						<option value="9">Date of revocation, if revoked</option>
						<option value="11">UDIN Creation - Updation Date</option>
						<option value="12">UDIN Revocation - Updation Date</option>
					</select>
				</div>


				<!-- From Date -->
				<div class="col-md-3">
					<label class="form-label">From</label>
					<input type="text" id="filter_from" name="from_date" class="form-control flatpickr-input">
				</div>

				<!-- To Date -->
				<div class="col-md-3">
					<label class="form-label">To</label>
					<input type="text" id="filter_to" name="to_date" class="form-control flatpickr-input">
				</div>
				
				<div class="col-md-3">
					<label class="form-label">User who revoked</label>
					<select class="form-control select2" id="who_revoked" name="who_revoked">
						<option value="">Select</option>
						{!! $userOptions !!}
					</select>
				</div>				
				<div class="col-md-6 d-flex align-items-end justify-content-start gap-4">
					@if($user_role == 'admin')
					<button type="submit" class="btn btn-success waves-effect waves-light">Search UDIN</button>
					@endif
					<button type="button" id="filter_reset" class="btn btn-warning waves-effect waves-light "  >Reset Filter</button>
					<button  type="button" id="hide_filter" class="btn btn-danger waves-effect waves-light"   data-bs-dismiss="offcanvas">Hide Filter</button>
				</div>

				<!-- User who revoked -->
         	</form>
		</div>
    </div>
</div>
<div class="modal fade" id="addUdin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-simple modal-edit-user">
        <div class="modal-content">

            <div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <h4>Add UDIN</h4>
            </div>

            <div class="modal-body">

                <form id="addUdinForm" action="{{ route('udin_tracker.udin_trkr_add') }}" class="row g-6" enctype="multipart/form-data" method="POST" accept-charset="utf-8">
					{{ csrf_field() }}
                    <div class="col-6">
                        <label class="form-label">E-mail of User who created UDIN</label>
                        <input class="form-control" name="email_udin_create" value="{{ Auth::user()->email }}" readonly>
                    </div>

                    <div class="col-6">
                        <label class="form-label">Name of Partner</label>
                        <select class="form-select" name="parner_name" required>
                            <option value="" selected="">Select</option>
							<?php foreach ($partners_list as $value): ?>
							<option value="<?php echo $value->name; ?>"><?php echo $value->name; ?></option>
							<?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-6">
                        <label class="form-label">UDIN</label>
                        <input class="form-control" name="udin" type="text" required minlength="18" maxlength="18" autocomplete="off">
                    </div>

                    <div class="col-6">
                        <label class="form-label">UDIN Generation Date</label>
                        <input class="form-control req_readonly" id="udin_gen_date" name="udin_gen_date" type="text" required autocomplete="off">
                    </div>

                    <div class="col-6">
                        <label class="form-label">Client Name & ID</label>
                        <select id="client_name" name="client_name" class="select2 form-select" data-allow-clear="true" required>
                            <option value="">Select Type</option>
							<?php foreach($assessee_list as $row){ 
								echo '<option value="'.$row->assessee_name.' - '.$row->client_id.'">'.$row->assessee_name.' - '.$row->client_id.'</option>';
							}
							?>
                        </select>						
					</div>

                    <div class="col-6">
                        <label class="form-label">Document Type</label>
                        <select class="form-select" name="doc_type" required>
							<option value="" selected="">Select</option>
							<?php foreach ($doctype_list as $value): ?>
							<option value="<?php echo $value->name; ?>"><?php echo $value->name; ?></option>
							<?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Nature of report/certificate</label>
                        <input class="form-control" name="nature_of_report" type="text" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Date of report/certificate</label>
                        <input class="form-control req_readonly" id="date_of_report" name="date_of_report" type="text" required autocomplete="off">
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

<div class="modal fade" id="editUdin" tabindex="-1" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-lg modal-simple modal-edit-user">
        <div class="modal-content">

            <div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <h4>Edit UDIN</h4>
				<div id="edit_udin_ackw"></div>
            </div>

            <div class="modal-body">
				
                <form id="editUdinForm" action="{{ route('udin_tracker.udin_trkr_edit') }}" class="row g-6" enctype="multipart/form-data" method="post" accept-charset="utf-8">
					{{ csrf_field() }}
                    <input type="hidden" class="udin_id" name="id">
                    <input type="hidden" class="revoke_date" name="pre_revoke_date">
                    <input type="hidden" class="parner_name" name="pre_parner_name">
                    <input type="hidden" class="udin" name="pre_udin">
                    <input type="hidden" class="udin_gen_date" name="pre_udin_gen_date">
                    <input type="hidden" class="client_name" name="pre_client_name">
                    <input type="hidden" class="doc_type" name="pre_doc_type">
                    <input type="hidden" class="nature_of_report" name="pre_nature_of_report">
                    <input type="hidden" class="date_of_report" name="pre_date_of_report">
                    <input type="hidden" class="pre_revoke_email" name="pre_revoke_email" value="{{ Auth::user()->email }}">

                    <div class="col-6">
                        <label class="form-label">E-mail of User who created UDIN</label>
                        <input class="form-control email_udin_create" name="email_udin_create" readonly style="background-color: #e9ecef;">
                    </div>

                    <div class="col-6">
                        <label class="form-label">Name of Partner</label>
                        <select class="form-select parner_name <?php if($user_role != 'admin'){ echo 'disable_drpdwn'; } ?>" name="parner_name" required="" <?php if($user_role != 'admin'){ echo 'readonly=""';}?>>
                            <option value="" selected="">Select</option>
							<?php foreach ($partners_list as $value): ?>
							<option value="<?php echo $value->name; ?>"><?php echo $value->name; ?></option>
							<?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-6">
                        <label class="form-label">UDIN</label>
                        <input class="form-control udin" name="udin" type="text" required="" minlength="18" maxlength="18" autocomplete="off" <?php if($user_role != 'admin'){ echo 'readonly=""';}?>>
                    </div>

                    <div class="col-6">
                        <label class="form-label">UDIN Generation Date</label>
                        <input class="form-control req_readonly udin_gen_date <?php if($user_role != 'admin'){ echo 'disable_drpdwn'; } ?>" id="edit_udin_gen_date" name="udin_gen_date" type="text" required="" autocomplete="off">
                    </div>

                    <div class="col-6">
                        <label class="form-label">Client Name & ID</label>
                        <select id="edit_client_name" name="client_name" class="select2 form-select client_name" data-allow-clear="true" required <?php if($user_role != 'admin'){ echo 'readonly=""'; } ?>>
                            <option value="">Select Type</option>
							<?php foreach($assessee_list as $row){ 
								echo '<option value="'.$row->assessee_name.' - '.$row->client_id.'">'.$row->assessee_name.' - '.$row->client_id.'</option>';
							}
							?>
                        </select>
                    </div>

                    <div class="col-6">
                        <label class="form-label">Document Type</label>
                        <select class="form-select doc_type <?php if($user_role != 'admin'){ echo 'disable_drpdwn';}?>" name="doc_type" required <?php if($user_role != 'admin'){ echo 'readonly=""';}?>>
							<option value="" selected="">Select</option>
							<?php foreach ($doctype_list as $value): ?>
							<option value="<?php echo $value->name; ?>"><?php echo $value->name; ?></option>
							<?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Nature of report/certificate</label>
                        <input class="form-control nature_of_report" name="nature_of_report" type="text" required <?php if($user_role != 'admin'){ echo 'readonly=""';}?>>
                    </div>

                    <div class="col-6">
                        <label class="form-label">Date of report/certificate</label>
                        <input class="form-control req_readonly date_of_report" id="edit_date_of_report" name="date_of_report" type="text" required autocomplete="off">
                    </div>

                    <div class="col-6">
                        <label class="form-label">Date of revocation (if revoked)</label>
                        <input class="form-control req_readonly revoke_date" id="edit_revoke_date" name="revoke_date" type="text" autocomplete="off">
                    </div>

                    <div class="col-12">
                        <label class="form-label">E-mail ID of person who revoked UDIN</label>
                        <input class="form-control revoke_email_dis" name="revoke_email" readonly style="background-color: #e9ecef;">
                    </div>

                    <div class="col-12 text-center mt-4">
                        <button type="submit" class="btn btn-primary me-3 waves-effect waves-light myvalidate">Submit</button>
                        <button type="button" class="btn btn-label-secondary waves-effect" data-bs-dismiss="modal">Cancel</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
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
	$(document).ready(function () {udinTrackerFilter
		$('#addUdin').on('hidden.bs.modal', function () {
			$('#addUdinForm').trigger("reset");
			$('#client_name').val('').change();
			$('.revoke_email_dis').val('');
		});	
		$(document).on("click", ".item-edit", function () {
			let stmnt_id = $(this).data("id");
			$.ajax({
				url: mainurl +'/udin_tracker/get_udin_by_id/'+ stmnt_id,
				method: "GET",
				success: function (response) {
					if (response.success) {
						let u = response.data;

						$('.udin_id').val(u.id);
						$('.email_udin_create').val(u.email_udin_create);
						$('.parner_name').val(u.parner_name);
						$('.udin').val(u.udin);
						$('.udin_gen_date').val(u.udin_gen_date);
						$('.client_name').val(u.client_name).change();
						$('.client_id').val(u.client_id);
						$('.doc_type').val(u.doc_type);
						$('.nature_of_report').val(u.nature_of_report);
						$('.date_of_report').val(u.date_of_report);
						$('.revoke_date').val(u.revoke_date);
						$('.revoke_email').val(u.revoke_email);
						
						if(u.revoke_email != ''){
							$('.revoke_email_dis').val(u.revoke_email);
						}						
						
						//var date=u.udin_gen_date;
						//var newdate = date.split("/").reverse().join("-");						
						const parts = u.udin_gen_date.split('/');
						const newDateObj = new Date(parseInt(parts[2], 10), parseInt(parts[1], 10) - 1, parseInt(parts[0], 10));						
						//revoke_date.set('minDate', newDateObj); alert(newDateObj);
						//edit_date_of_report.set('maxDate', newDateObj);
						
						edit_date_of_report = flatpickr("#edit_date_of_report", {
							dateFormat: "d/m/Y",
							allowInput: false,
							maxDate: newDateObj
						});
						edit_revoke_date = flatpickr("#edit_revoke_date", {
							dateFormat: "d/m/Y",
							allowInput: false,
							minDate: newDateObj,
							maxDate: "today",            // equivalent of maxDate: '0'
							onChange: function(selectedDates, dateStr, instance) {
								document.querySelectorAll('.revoke_email_dis').forEach(function(el) {
									//el.disabled = false;
									el.value = "<?php echo Auth::user()->email; ?>";
								});
							}
						});						
					} else {
						$("#edit_internal_user_account_ackw").html('<div class="alert alert-danger">' + response.message + '</div>');
					}
				},
				error: function () {
					$("#edit_internal_user_account_ackw").html('<div class="alert alert-danger">Unable to fetch user details.</div>');
				}
			});		
		});		
	});
    /*document.addEventListener("DOMContentLoaded", function () {
    
      function attachPicker(selector) {
        flatpickr(selector, {
          dateFormat: "d/m/Y",
          allowInput: true,
          static: true,
          position: "auto center",
          onReady: function (selectedDates, dateStr, instance) {
            instance.calendarContainer.style.zIndex = 999999;
          }
        });
      }
    
      attachPicker("#datepicker");
      attachPicker("#datepicker1");
    
      attachPicker("#edit_datepicker");
      attachPicker("#edit_datepicker1");
      attachPicker("#edit_datepicker2");
    
    });*/
	let udin_gen_date, date_of_report, edit_udin_gen_date, edit_date_of_report, edit_revoke_date;
	document.addEventListener("DOMContentLoaded", function() {
		udin_gen_date = flatpickr("#udin_gen_date", {
			dateFormat: "d/m/Y",
			allowInput: false,
			maxDate: "today",
			// When udin_gen_date is selected
			onChange: function(selectedDates, dateStr) {
				if (selectedDates.length > 0) {
					const selected = selectedDates[0];   // Date object

					// Set max date for date_of_report
					if (date_of_report) {
						date_of_report.set("maxDate", selected);
					}

					// Also clear report date if it exceeds new max
					if (date_of_report?.selectedDates[0] > selected) {
						date_of_report.clear();
					}
				}
			}		  
		});
		date_of_report = flatpickr("#date_of_report", {
		  dateFormat: "d/m/Y",
		  allowInput: false
		});	
		edit_udin_gen_date = flatpickr("#edit_udin_gen_date", {
			dateFormat: "d/m/Y",
			allowInput: false,
			maxDate: "today",
			onChange: function(selectedDates, dateStr) {
				if (selectedDates.length > 0) {
					const selected = selectedDates[0];   // Date object

					// Set max date for date_of_report
					if (edit_date_of_report) {
						edit_date_of_report.set("maxDate", selected);
					}

					// Also clear report date if it exceeds new max
					if (edit_date_of_report?.selectedDates[0] > selected) {
						edit_date_of_report.clear();
					}
				}
			}		  
		});
		filter_from = flatpickr("#filter_from", {
			dateFormat: "d/m/Y",
			allowInput: false,
			onChange: function(selectedDates) {
				if (selectedDates.length > 0) {
					filter_to.set('minDate', selectedDates[0]);
				}
			}		  
		});	
		filter_to = flatpickr("#filter_to", {
			dateFormat: "d/m/Y",
			allowInput: false,
			onChange: function(selectedDates) {
				if (selectedDates.length > 0) {
					filter_from.set('maxDate', selectedDates[0]);
				}
			}			
		});		
	});	
	$(document).ready(function () {
		$("#udinTrackerFilter").on('submit', function(e){
			e.preventDefault();
			$("#hide_filter").trigger('click');
			jQuery(".card-datatable").html('<div class="alert alert-center" role="alert">Please wait. Processing...</div>');
			jQuery.post(
					mainurl +'/udin_tracker/render_table',
					{
						_token: csrf_token,
						who_created: jQuery('#who_created').val(),
						partner: jQuery('#partner').val(),
						date_range: jQuery('#date_range').val(),
						filter_from: $("#filter_from").val(),
						filter_to: $("#filter_to").val(),
						who_revoked: $("#who_revoked").val()						
					}, function (data) {
					jQuery(".card-datatable").html(data);
			}, "html"
					);			
		});

	});
	renderUdinTrackers();
	function renderUdinTrackers () {
		jQuery(".card-datatable").html('<div class="alert alert-center " role="alert">Please wait. Processing...</div>');
		jQuery.post(
				mainurl +'/udin_tracker/render_table',
				{
					_token: csrf_token
				}, function (data) {
				jQuery(".card-datatable").html(data);
		}, "html"
				);			
	}	
	$(document).on('click', '#filter_reset', function () {
		$("#hide_filter").trigger('click');
		// Reset the form fields
		$('#udinTrackerFilter').trigger("reset");

		// Clear flatpickr selected dates
		filter_from.clear();
		filter_to.clear();

		// Remove min/max restrictions
		filter_from.set('maxDate', null);
		filter_to.set('minDate', null);

		// Reload data
		renderUdinTrackers();
	});	
</script>

@endsection