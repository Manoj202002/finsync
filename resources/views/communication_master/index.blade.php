@extends('layouts.theme') 
@section('styles')
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
<!-- Row Group CSS -->
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/@form-validation/form-validation.css') }}" />
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/select2/select2.css') }}" />
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.css') }}" /> 
@endsection 
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-item-center bd-container">

        <div class="d-flex justify-content-between align-item-center flex-column gap-1">
            <h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex">
                <span class="proicons--bank icon"></span>   Communication Master Information
            </h5>

            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Communication Master</li>
            </ul>
        </div>
        <div class="d-flex justify-content-between gap-5 align-items-center">
            <button data-bs-toggle="modal" data-bs-target="#sendUpdates" type="button" class="btn btn-danger waves-effect waves-light">Send Updates</button>
            <a href="{{ route('communication.view_recrds') }}" class="btn btn-success waves-effect waves-light">View Records</a>
            <button data-bs-toggle="modal" data-bs-target="#addEmail" type="button" class="btn btn-primary waves-effect waves-light">Add Email</button>
        </div>



    </div>


    <div class="card">
        <div class="card-datatable table-responsive text-nowrap ">
            <table class="datatables-basi table table-hover" id="simpleTable" >
                <thead>
                    <tr>
                        <th>E-mail ID</th>
                        <th>Whatsapp Number</th>
                        <th>Subscriber Name</th>
                        <th>Entity Name</th>
                        <th>General Updates</th>
                        <th>Budget Updates</th>
                        <th>Corporate Law Updates</th>
                        <th>IT Updates</th>
                        <th>TDS Updates</th>
                        <th>GST Updates</th>
                        <th>Fin Sector Updates</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
					@foreach ($communication_list as $row) 
                    <tr>
						<td><?php echo $row->email_id ?></td>
						<td><?php echo $row->whatsapp_num ?></td>
						<td><?php echo $row->sub_name ?></td>
						<td><?php echo $row->ent_name ?></td>
						<td><?php echo $row->general_updts ?></td>
						<td><?php echo $row->budgt_updts ?></td>
						<td><?php echo $row->corpt_law_updts ?></td>
						<td><?php echo $row->it_updts ?></td>
						<td><?php echo $row->tds_updts ?></td>
						<td><?php echo $row->gst_updts ?></td>
						<td><?php echo $row->fin_sctor_updts ?></td>
						<td class="actions">
							<a href="javascript:;" class="btn btn-icon item-edit" data-id="{{ $row->id }}" data-bs-toggle="modal" data-bs-target="#editCommunication">
								<i class="icon-base ti tabler-pencil"></i>
							</a>
							<a class="btn delete-btn btn-icon item-delete" data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
								data-url="{{ route('communication.del_communi_id', $row->id) }}">
								<i class="icon-base ti tabler-trash"></i>
							</a>
						</td>
					</tr>
					@endforeach
                </tbody>
            </table>
        </div>
    </div>


</div>


<div class="modal fade" id="addEmail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xs modal-simple modal-edit-user">
        <div class="modal-content">

            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

            <div>
                <h4>Add Email</h4>
            </div>

            <div class="modal-body">
                <form class="row g-6" id="add_email" method="post" action="{{route('communication.sent_email_communi')}}">
                    {{ csrf_field() }}
                    <input type="hidden" name="institution_type" value="1">

                    <!-- Subscriber Name -->
                    <div class="col-12">
                        <div class="d-flex justify-content-between form-label-wrap">
                            <label class="form-label">Subscriber Name</label>
                        </div>
                        <input type="text" class="form-control" id="sub_name" name="sub_name" required>
                    </div>

                    <!-- Entity Name -->
                    <div class="col-12">
                        <div class="d-flex justify-content-between form-label-wrap">
                            <label class="form-label">Entity Name (if any)</label>
                        </div>
                        <input type="text" class="form-control" id="ent_name" name="ent_name">
                    </div>

                    <!-- Email ID -->
                    <div class="col-12">
                        <div class="d-flex justify-content-between form-label-wrap">
                            <label class="form-label">E-mail ID</label>
                            <span class="error-text" id="add_err_email_id"></span>
                        </div>
                        <input type="text" class="form-control" id="add_email_id" name="email_id" required>
                    </div>

                    <!-- WhatsApp -->
                    <div class="col-12">
                        <div class="d-flex justify-content-between form-label-wrap">
                            <label class="form-label">Whatsapp Number</label>
                            <span class="error-text" id="err_whatsapp"></span>
                        </div>
                        <input type="text" class="form-control" id="whatsapp_num" name="whatsapp_num">
                    </div>

                    <!-- Checkbox Validation Title -->
                    <div class="col-12 mt-4">
                        <div class="d-flex justify-content-between form-label-wrap">
                            <label class="form-label">Select Updates</label>
                            <span class="error-text" id="add_err_update" > </span>
                        </div>
                    </div>

                    <!-- CHECKBOXES -->
                    <div class="check-boxes-d-r row mt-2">

                        <div class="col-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-addemail-input" id="general_updts" name="general_updts">
                                <label class="form-check-label" for="general_updts">General Updates</label>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-addemail-input" id="budgt_updts" name="budgt_updts">
                                <label class="form-check-label" for="budgt_updts">Budget Updates</label>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-addemail-input" id="corpt_law_updts" name="corpt_law_updts">
                                <label class="form-check-label" for="corpt_law_updts">Corporate Law Updates</label>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-addemail-input" id="it_updts" name="it_updts">
                                <label class="form-check-label" for="it_updts">IT Updates</label>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-addemail-input" id="tds_updts" name="tds_updts">
                                <label class="form-check-label" for="tds_updts">TDS Updates</label>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-addemail-input" id="gst_updts" name="gst_updts">
                                <label class="form-check-label" for="gst_updts">GST Updates</label>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-addemail-input" id="fin_sctor_updts" name="fin_sctor_updts">
                                <label class="form-check-label" for="fin_sctor_updts">Fin Sector Updates</label>
                            </div>
                        </div>

                        <div class="col-12 text-center mt-4">
                            <button type="submit" class="btn btn-primary me-3">Submit</button>
                            <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                        </div>

                    </div>
                </form>
            </div>

        </div>
    </div>
</div>





<div class="modal fade" id="editCommunication" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xs modal-simple modal-edit-user">
        <div class="modal-content">

            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

            <div>
                <h4>Edit Details</h4>
                <div id="edit_email_ackw"></div>
            </div>

            <div class="modal-body">
                <form id="edit_email" class="row g-6" method="post" action="{{route('communication.edit_master')}}">
                    {{ csrf_field() }}
                    <input type="hidden" id="edit_id" name="id" class="id">

                    <!-- Subscriber Name -->
                    <div class="col-12">
                        <div class="d-flex justify-content-between form-label-wrap">
                            <label class="form-label">Subscriber Name</label>
                        </div>
                        <input type="text" class="form-control" id="edit_sub_name" name="sub_name" required>
                    </div>

                    <!-- Entity Name -->
                    <div class="col-12">
                        <div class="d-flex justify-content-between form-label-wrap">
                            <label class="form-label">Entity Name (if any)</label>
                            <span class="error-text" ></span>
                        </div>
                        <input type="text" class="form-control" id="edit_ent_name" name="ent_name" >
                    </div>

                    <!-- Email -->
                    <div class="col-12">
                        <div class="d-flex justify-content-between form-label-wrap">
                            <label class="form-label">E-mail ID</label>
                            <span class="error-text" id="edit_err_email_id"> </span>
                        </div>
                        <input type="text" class="form-control" id="edit_email_id" name="email_id" required>
                    </div>

                    <!-- WhatsApp -->
                    <div class="col-12">
                        <div class="d-flex justify-content-between form-label-wrap">
                            <label class="form-label">Whatsapp Number</label>
                            <span class="error-text" id="err_edit_whatsapp"></span>
                        </div>
                        <input type="text" class="form-control" id="edit_whatsapp_num" name="whatsapp_num">
                    </div>

                    <!-- Checkbox validation title -->
                    <div class="col-12 mt-4">
                        <div class="d-flex justify-content-between form-label-wrap">
                            <label class="form-label">Select at least one update</label>
                            <span class="error-text" id="edit_err_update"> </span>
                        </div>
                    </div>

                    <!-- CHECKBOXES -->
                    <div class="check-boxes-d-r row mt-2">

                        <div class="col-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-editemail-input" id="edit_general_updts" name="general_updts">
                                <label class="form-check-label" for="edit_general_updts">General Updates</label>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-editemail-input" id="edit_budgt_updts" name="budgt_updts">
                                <label class="form-check-label" for="edit_budgt_updts">Budget Updates</label>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-editemail-input" id="edit_corpt_law_updts" name="corpt_law_updts">
                                <label class="form-check-label" for="edit_corpt_law_updts">Corporate Law Updates</label>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-editemail-input" id="edit_it_updts" name="it_updts">
                                <label class="form-check-label" for="edit_it_updts">IT Updates</label>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-editemail-input" id="edit_tds_updts" name="tds_updts">
                                <label class="form-check-label" for="edit_tds_updts">TDS Updates</label>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-editemail-input" id="edit_gst_updts" name="gst_updts">
                                <label class="form-check-label" for="edit_gst_updts">GST Updates</label>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-editemail-input" id="edit_fin_sctor_updts" name="fin_sctor_updts">
                                <label class="form-check-label" for="edit_fin_sctor_updts">Fin Sector Updates</label>
                            </div>
                        </div>

                        <div class="col-12 text-center mt-4">
                            <button type="submit" class="btn btn-primary me-3">Submit</button>
                            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                        </div>

                    </div>

                </form>
            </div>

        </div>
    </div>
</div>








<div class="modal fade" id="sendUpdates" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-simple modal-edit-user">
        <div class="modal-content">

            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

            <div>
                <h4>Send Updates</h4>
            </div>

            <div class="modal-body">
                <form id="send_updates_master" enctype="multipart/form-data" method="post" action="{{route('communication.send_updates_master')}}" >
                    {{ csrf_field() }}
					<input type="hidden" value="1" name="institution_type">
					
                    <div class="mb-3">
                        <label class="form-label">Update Type</label>
                        <select class="form-select" name="type_updts" required>
                            <option selected>Select</option>
                            <option value="general_updts">General Updates</option>
                            <option value="budgt_updts">Budget Updates</option>
                            <option value="corpt_law_updts">Corporate Law Updates</option>
                            <option value="it_updts">IT Updates</option>
                            <option value="tds_updts">TDS Updates</option>
                            <option value="gst_updts">GST Updates</option>
                            <option value="fin_sctor_updts">Fin Sector Updates</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" class="form-control" name="subj" id="subj" placeholder="" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" id="msg" name="msg" rows="3"></textarea>
                    </div>

                    <div class="mb-3 mt-5">
                        <div class="d-flex  justify-content-between mb-2">
                            
                         <label class="form-label d-flex flex-column ">Attachment<small class="text-muted green">Allowed : doc | pdf | txt</small></label>
                         <button type="button" class="btn btn-primary btn-sm mt-2" id="add-more-docs">
                            + Add More
                        </button>
                        </div>
                      	
						<div id="doc-file-input-container">
							<div class="file-row">
							    
								
								<input type="file" class="form-control userfile" id="userfile1" name="userfile[]" onchange="validateImage(this,'userfile1');">
								
							</div>
						</div>
						
                       					
                    </div>

                    <div class="text-center  mt-4">
                        <button type="submit" class="btn btn-primary myvalidate2 mr-20">Submit</button>
                        <button type="button" class="btn btn-label-secondary me-3" data-bs-dismiss="modal">Cancel</button>

                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

<!-- ----------------------------------------------------------- -->
<!-- DELETE CONFIRM MODAL -->
<!-- ----------------------------------------------------------- -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog delete-modal modal-simple modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center">
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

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
<form id="deleteEmailForm" method="POST" style="display: none;">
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
<script src="{{ asset('public/assets/js/tables-datatables-extensions.js')}}"></script>
<script src="{{ asset('public/assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{ asset('public/assets/js/forms-selects.js')}}"></script>

<script>
 	var csrf_token = '{{ csrf_token() }}';
	var mainurl = "{{url('/')}}";
    $(document).ready(function () {
		var table = $('#simpleTable').DataTable({
			"order": [], // Order on init. # is the column, starting at 0
			"pageLength": 25,
			scrollX: true,
			scrollCollapse: true,
			paging: true,
			fixedColumns: {
				leftColumns: 1,   // Fix first column
				rightColumns: 1   // Fix last column (Action buttons)
			}			
		});
		// 2. Create hidden excel button using the Buttons API manually
		new $.fn.dataTable.Buttons(table, {
			buttons: [
				{
					extend: 'excelHtml5',
					title: "communication-master",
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
		
		$(document).on("click", "#excelBtn", function () {
			table.button('.buttons-excel').trigger();
		});		
		$('#addEmail').on('hidden.bs.modal', function () {
			$('#add_email').trigger("reset");
		});	
		$('#sendUpdates').on('hidden.bs.modal', function () {
			$('#send_updates_master').trigger("reset");
		});		
		$(document).on("click", ".item-edit", function () {
			let stmnt_id = $(this).data("id");
			$.ajax({
				url: mainurl +'/communication_master/get_communi_id/'+ stmnt_id,
				method: "GET",
				success: function (response) {
					if (response.success) {
						let c = response.data;

						$('#edit_id').val(c.id);  
						$('#edit_sub_name').val(c.sub_name);
						$('#edit_ent_name').val(c.ent_name);
						$('#edit_email_id').val(c.email_id);
						$('#edit_whatsapp_num').val(c.whatsapp_num);

						if(c.general_updts === 'Yes'){
							$('#edit_general_updts').prop("checked", true);
						}else{
							$('#edit_general_updts').prop("checked", false);
						}

						if(c.budgt_updts === 'Yes'){
							$('#edit_budgt_updts').prop("checked", true);
						}else{
							$('#edit_budgt_updts').prop("checked", false);
						}


						if(c.corpt_law_updts === 'Yes'){
							$('#edit_corpt_law_updts').prop("checked", true);
						}else{
							$('#edit_corpt_law_updts').prop("checked", false);
						}


						if(c.it_updts === 'Yes'){
							$('#edit_it_updts').prop("checked", true);
						}else{
							$('#edit_it_updts').prop("checked", false);
						}


						if(c.tds_updts === 'Yes'){
							$('#edit_tds_updts').prop("checked", true);
						}else{
							$('#edit_tds_updts').prop("checked", false);
						}


						if(c.gst_updts === 'Yes'){
							$('#edit_gst_updts').prop("checked", true);
						}else{
							$('#edit_gst_updts').prop("checked", false);
						}


						if(c.fin_sctor_updts === 'Yes'){
							$('#edit_fin_sctor_updts').prop("checked", true);
						}else{
							$('#edit_fin_sctor_updts').prop("checked", false);
						}
						
					} else {
						$("#edit_email_ackw").html('<div class="alert alert-danger">' + response.message + '</div>');
					}
				},
				error: function () {
					$("#edit_email_ackw").html('<div class="alert alert-danger">Unable to fetch user details.</div>');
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
				let form = document.getElementById('deleteEmailForm');
				form.action = deleteUrl;
				form.submit();
			}
		});		
		
	
        $("#add_email").on("submit", function(e) {
			// Check if at least one checkbox is selected
			if ($('.form-check-addemail-input:checked').length === 0) {
				//alert("Please select at least one update type.");
				$('#add_err_update').text('Please select at least one update type');
				e.preventDefault();
			}
			
			//Email Validation
			let input = document.getElementById("add_email_id").value.trim();

			// Split by comma and remove empty entries
			let emails = input.split(",").map(e => e.trim()).filter(e => e !== "");

			// Email validation regex
			let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

			// Check each email
			for (let email of emails) {
				if (!emailPattern.test(email)) {
					//alert("Invalid email detected: " + email);
					$('#add_err_email_id').text("Invalid email detected: " + email);
					e.preventDefault();
					return;
				}
			}			
		});
		$("#edit_email").on("submit", function(e) {
			// Check if at least one checkbox is selected
			if ($('.form-check-editemail-input:checked').length === 0) {
				//alert("Please select at least one update type.");
				$('#edit_err_update').text('Please select at least one update type');
				e.preventDefault();
			}
			
			//Email Validation
			let input = document.getElementById("edit_email_id").value.trim();

			// Split by comma and remove empty entries
			let emails = input.split(",").map(e => e.trim()).filter(e => e !== "");

			// Email validation regex
			let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

			// Check each email
			for (let email of emails) {
				if (!emailPattern.test(email)) {
					//alert("Invalid email detected: " + email);
					$('#edit_err_email_id').text("Invalid email detected: " + email);
					e.preventDefault();
					return;
				}
			}			
		});		
    });
	// Add More Docs in Documents Modal
	let docFileRows = 1;
	$(document).on('click', '#add-more-docs', function() {
		docFileRows++;
		const newRow = '<div class="input-group mb-2 file-row" >' +
							'<input type="file" id="userfile'+ docFileRows +'" class="form-control userfile" id="userfile" name="userfile[]" onchange="validateImage(this,`userfile'+ docFileRows +'`);">'+
							'<button type="button" class="btn btn-danger remove-file-btn">Remove</button>'+
						'</div>';
		$('#doc-file-input-container').append(newRow);
	});

	$(document).on('click', '.remove-file-btn', function() {
		$(this).closest('.file-row').remove();
		//docFileRows--;
	});
	function validateImage(input,fileid) { 
		//alert(input);
		//var id= $(input).attr('id');
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			var filesize=input.files[0].size;
			var fileext = jQuery("#"+fileid).val().split('.').pop().toLowerCase();
			if(jQuery.inArray(fileext, ['doc','pdf','txt']) == -1) {
				alert('invalid extension!');
				jQuery("#"+fileid).val("");
			}else if(filesize>3195979){
				alert("File must be less than 3Mb");
				jQuery("#"+fileid).val("");
			}else{
					
			}            
		}
	}	
</script>
<script>
    $(document).ready(function () {
    	
    		$("div.dt-search").append('<button type="button" id="excelBtn" class="btn btn-success waves-effect waves-light"  style="margin-left:10px">Excel</button>');		
    			
    	});
</script>
@endsection