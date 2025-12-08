@extends('layouts.theme')
@section('styles')
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
	<!-- Row Group CSS -->
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css') }}" />
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/@form-validation/form-validation.css') }}" />
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/select2/select2.css') }}" />
@endsection
@section('content')
<?php
$assessee_id = '';
if (!empty($assesseeInfo)) {
    foreach ($assesseeInfo as $info) {
        $assessee_id = $info->assessee_id;
    }
}
if ($loans_on_insurance_Info->isNotEmpty()) {
    foreach ($loans_on_insurance_Info as $row) {
        $loans_on_insurance_sys_id = $row->loans_on_insurance_sys_id;
        $loan_policy_number = $row->loan_policy_number;
        $loan_insurer_name = $row->loan_insurer_name;
        $loan_alias_insurer_name = $row->loan_alias_insurer_name;
    }
}
$user_role = Auth::user()->user_role;
foreach ($active_inactive_status_block as $row_block) {
    $is_act_r_nt = $row_block->active_inact_status;
}
?>
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="d-flex justify-content-between align-item-center bd-container">
        <h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex">
            <span class="fa-regular--handshake"></span> Loans Against Insurance Information
        </h5>
        <ul class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">Dashboard</a>
            </li>
			<li class="breadcrumb-item">
				<a href="{{ route('assessees.index') }}">Clients List
				</a>
			</li>
			<li class="breadcrumb-item">
				<a href="{{ route('client.insurance.loan',$assessee_id) }}">Loans against Insurance List
				</a>
			</li>
            <li class="breadcrumb-item active">Loans against Insurance Information</li>
        </ul>
    </div>
    <!-- DataTable with Buttons -->
    <div class="card">
        
        <div class="p-30 pt-15">
            <div class="row justify-content-center gap-2 flex-nowrap">
                <div class="col-xl-5 col-12 card-border-box">
                    <h6 class="card-title text-md-start text-center align-items-center justify-content-between d-flex">
                        Loans Against Insurance 
						<?php if($is_act_r_nt == 1 ): ?>
						<a href="javascript:;" class="btn btn-secondary waves-effect waves-light btn-success" 
						data-bs-toggle="modal" data-bs-target="#editLoanModal">
							<i class="icon-base ti tabler-pencil"></i> Edit
						</a>						
						<?php endif ?>
                    </h6>
                    <div class="p-15">
                        <div class="card-body ewallet p-0">
                            <div class="thumbnail">
                                <div class="caption">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h4 class="mb-0 card-title-clamp"><?php echo $row->loan_alias_insurer_name;?></h4>
                                    </div>
                                    <div class="mb-2 info">
                                        <p><span>Policy Number: </span><?php echo $row->loan_policy_number;?></p>
                                        <p><span>Policy Holder Name: </span> <?php echo $row->loan_policyholder_name;?></p>
                                        <p><span>Date of availing: </span> <?php echo $row->date_of_availing;?> </p>
										<?php if($row->date_of_settlement != ""): ?>
                                        <p><span>Date of settlement:</span> <?php echo $row->date_of_settlement;?> </p>
                                        <?php endif; ?>
                                    </div>
                                    
                                    
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <h6 class="card-title mb-30 text-md-start text-center align-items-center justify-content-between d-flex">
                        Premium Receipts / Statements 
                        
                    </h6>
                    
                    <a href="{{ route('client.loan_insurance.transactions',[$info->assessee_id,$row->loans_on_insurance_sys_id]) }}" class="btn btn-primary waves-effect waves-light m-20">
                             Attach / View
                        </a>
                </div>
                <!-- Statements -->
                <div class="col-xl-7 col-12 card-border-box">
                    <h6 class="card-title mb-30 text-md-start text-center w-100 justify-content-between align-items-center d-flex">
                     
                     
                     <div class="d-c-c ">
                          <span class="mi--list"></span> Master Documents
                     </div> 
                        <?php if($is_act_r_nt == 1 ): ?>
                        <a href="javascript:;" class="btn btn-primary waves-effect waves-light lh-1" data-bs-toggle="modal" data-bs-target="#addInDoc">
                            <span class="jam--plus"></span> Add
                        </a>
						<?php endif ?>
                    </h6>
                    <div class="card">
                        <div class="card-datatable table-responsive pt-0">
                            <table class="table table-bordered table-hover" id="simpleTable" width="100%">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Document Name</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                            
                                <tbody>
									@if ($loan_ins_doc_Info->isNotEmpty())
										@foreach ($loan_ins_doc_Info as $loan_doc)
										<tr>
											<td><?php echo $loan_doc->loans_ins_doc_type; ?></td>
											<td><?php echo $loan_doc->loans_ins_doc_name; ?></td>
											<td class="actions">
												<a href="{{ Storage::url($loan_doc->upload_path) }}" download >
													<span class="material-symbols--download-rounded"></span>
												</a>
												@if($is_act_r_nt == 1 && in_array($user_role, config('finsync.defined_roles')))
													<button type="button" class="btn px-0 waves-effect waves-light doc-delete-btn"
													data-bs-toggle="modal" data-bs-target="#deleteDocConfirmModal"
													data-url="{{ route('client.delete_loan_doc', $loan_doc->loans_ins_doc_id) }}">
													<i class="icon-base ti tabler-trash"></i>
													</button>
												@endif
											 </td>
										</tr>
										@endforeach
									@else
										<tr><td colspan="3" style="text-align: center;padding: 10px;">No Documents were added Yet</td></tr>
									@endif										
								</tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- End Statements -->
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="addInDoc" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xs modal-simple modal-edit-user">
        <div class="modal-content">
            <!-- Close Button -->
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            <!-- Modal Title -->
            <div>
                <h4>Add Loans against Insurance Documents</h4>
            </div>
            <!-- Modal Body -->
            <div class="modal-body">
                <form action="{{ route('client.loan_doc_upload') }}" 
                      enctype="multipart/form-data" method="post" class="row g-6">
					@csrf
					<input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id"/>
                    <input type="hidden" value="<?php echo $row->loans_on_insurance_sys_id; ?>" name="loans_on_insurance_sys_id"/>
                    <!-- Select Type -->
                    <div class="col-12">
                        <label class="form-label">Select Type</label>
                        <select id="loans_ins_doc_type" name="loans_ins_doc_type" class="form-control" required>
                            <option value="" selected>Select Type</option>
                            <option value="Loan San">Loan Sanctions Documents</option>
                            <option value="Loan History"> Loan History Others</option>
                            <option value="Others">Others</option>
                        </select>
                    </div>
                    <!-- File Upload -->
                    <div class="col-12">
                        <div class="d-flex justify-content-between mb-2">
							<label class="form-label d-flex flex-column">
								Add Document
								<small class="text-muted green">Allowed: jpg, png, xls, xlsx, csv, pdf, txt</small>
							</label>
					
							
						</div>
                        <input type="file" class="form-control" id="userfile" name="userfile"  onchange="validateDocument(this,'userfile');" required>
                    </div>
					<div class="modal-footer d-flex justify-content-center">
						<button type="submit" class="btn btn-primary">Submit</button>
						<button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
					</div>
                </form>
            </div>
            <!-- Modal Footer -->

        </div>
    </div>
</div>
<!-- EDIT LOAN MODAL -->
<div class="modal fade" id="editLoanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-simple modal-edit-user">
        <div class="modal-content">
            <div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <h4>Edit Loan Information</h4>
            </div>

            <div class="modal-body">
				<input type="hidden" id="orig_loan_policy_number" value="{{ $row->loan_policy_number }}">
				<input type="hidden" id="orig_insurer_name" value="{{ $row->loan_insurer_name }}">
				<input type="hidden" id="orig_alias_insurer_name" value="{{ $row->loan_alias_insurer_name }}">
				<input type="hidden" id="orig_policyholder_name" value="{{ $row->loan_policyholder_name }}">
				<input type="hidden" id="orig_date_avail" value="{{ $row->date_of_availing }}">
				<input type="hidden" id="orig_date_settle" value="{{ $row->date_of_settlement }}">
                <form id="edit_loan" action="{{ route('client.insurance.update_loan', ['assessee_id' => $info->assessee_id, 'loan_id' => $row->loans_on_insurance_sys_id]) }}" class="row g-6" method="post" accept-charset="utf-8">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="assessee_id" value="{{ $info->assessee_id }}"/>
                    <input type="hidden" name="loans_on_insurance_sys_id" value="{{ $row->loans_on_insurance_sys_id }}"/>

                    <!-- Policy Number -->
                    <div class="col-12">
                        <label class="form-label">Policy Number</label>
                        <input class="form-control" name="loan_policy_number" id="edit_loan_policy_number"
                               placeholder="Policy Number" type="text" required
                               value="{{ old('loan_policy_number', $row->loan_policy_number) }}">
                    </div>

                    <!-- Name of Insurer -->
                    <div class="col-12">
                        <label class="form-label">Name of Insurer</label>
                        <select id="edit_insurer_name" name="loan_insurer_name" class="select2 form-select" data-allow-clear="true" required>
                            <option value="">Select Insurer</option>
                            @foreach($bankslist as $bankrow)
                                <option value="{{ $bankrow->institution_name }}"
                                    {{ (old('loan_insurer_name', $row->loan_insurer_name) === $bankrow->institution_name) ? 'selected' : '' }}>
                                    {{ $bankrow->institution_name }}
                                </option>
                            @endforeach
                            <!--<option value="Others" {{ (old('loan_insurer_name', $row->loan_insurer_name) === 'Others' || $row->loan_insurer_name === 'Others') ? 'selected' : '' }}>Others</option>-->
                        </select>
                    </div>

                    <!-- Alias Insurer (Show/Hide) -->
                    <div class="col-12" id="edit_sub_name" style="{{ (old('loan_alias_insurer_name', $row->loan_alias_insurer_name) && (old('loan_insurer_name', $row->loan_insurer_name) === 'Others' || $row->loan_insurer_name === 'Others')) ? '' : 'display:none;' }}">
                        <label class="form-label">Insurer Name</label>
                        <input class="form-control" name="loan_alias_insurer_name" id="edit_loan_alias_insurer_name" placeholder="Insurer Name" type="text"
                               value="{{ old('loan_alias_insurer_name', $row->loan_alias_insurer_name) }}">
                    </div>

                    <!-- Policyholder Name -->
                    <div class="col-12">
                        <label class="form-label">Name of the Policyholder</label>
                        <input class="form-control" name="loan_policyholder_name" id="edit_loan_policyholder_name" placeholder="Name of the policyholder" type="text" required
                               value="{{ old('loan_policyholder_name', $row->loan_policyholder_name) }}">
                    </div>

                    <!-- Date of Availing -->
                    <div class="col-12">
                        <label class="form-label">Date of availing</label>
                        <input class="form-control" id="edit_date_of_availing" name="date_of_availing" placeholder="Date of availing" type="text" required
                               value="{{ old('date_of_availing', $row->date_of_availing) }}">
                    </div>

                    <!-- Date of Settlement -->
                    <div class="col-12">
                        <div class="d-flex justify-content-between form-label-wrap">
                            <label class="form-label">Date of settlement</label>
                            <span class="error-text" id="edit_err_settlement_date"></span>
                        </div>
                        <input class="form-control" id="edit_date_of_settlement" name="date_of_settlement" placeholder="Date of settlement" type="text"
                               value="{{ old('date_of_settlement', $row->date_of_settlement) }}">
                    </div>

                    <!-- Buttons -->
                    <div class="col-12 text-center mt-4">
                        <button type="submit" class="btn btn-primary me-3">Update</button>
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
<!-- DELETE MODAL (STATIC) -->
<div class="modal fade" id="deleteDocConfirmModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog delete-modal modal-simple modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-body text-center">
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

				<div class="mb-4">
					<h5 class="mb-2 text-danger">Confirm Delete</h5>
					<p>Are you sure you want to delete this item? This action cannot be undone</p>
				</div>

				<div class="d-flex justify-content-center gap-3">
					<button type="button" class="btn btn-danger" id="confirmDocDeleteBtn">Confirm</button>
					<button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
				</div>
			</div>
		</div>
	</div>
</div>
<form id="deleteDocForm" method="POST" style="display: none;">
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
 	function validateDocument(input,fileid) { 
		//alert(input);
		//var id= $(input).attr('id');
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			var filesize=input.files[0].size;
			var fileext = jQuery("#"+fileid).val().split('.').pop().toLowerCase();
			if(jQuery.inArray(fileext, ['jpg','jpeg','png','xls','pdf','csv','txt']) == -1) {
				alert('invalid extension!');
				jQuery("#"+fileid).val("");
			}else if(filesize>3195979){
				alert("Image must be less than 3Mb");
				jQuery("#"+fileid).val("");
			}else{
					
			}            
		}
	}
	$(document).ready(function () {
		/*Document Delete*/
		let deleteDocumentUrl = "";
		$(document).on("click", ".doc-delete-btn", function () {
			deleteDocumentUrl = $(this).data("url");
		});

		$("#confirmDocDeleteBtn").click(function () {
			if (deleteDocumentUrl) {
				let form = document.getElementById('deleteDocForm');
				form.action = deleteDocumentUrl;
				form.submit();
			}
		});		
		$('#addInDoc').on('hidden.bs.modal', function () {
			$("#loans_ins_doc_type, #userfile").val("");
		});
		//Edit Loan
		let fpEditAvailing = null, fpEditSettlement = null;
		$('#editLoanModal').on('shown.bs.modal', function () {

			// Reset normal inputs
			$("#edit_loan_policy_number").val($("#orig_loan_policy_number").val());
			$("#edit_loan_policyholder_name").val($("#orig_policyholder_name").val());

			// INSURER
			let insurer = $("#orig_insurer_name").val();
			$("#edit_insurer_name").val(insurer).trigger("change");

			// ALIAS (show only if needed)
			if (insurer === "Others") {
				$("#edit_sub_name").show();
				$("#edit_loan_alias_insurer_name").val($("#orig_alias_insurer_name").val());
			} else {
				$("#edit_sub_name").hide();
				$("#edit_loan_alias_insurer_name").val("");
			}

			// Destroy old flatpickr instances
			if (fpEditAvailing) fpEditAvailing.destroy();
			if (fpEditSettlement) fpEditSettlement.destroy();

			// Restore dates
			let origAvail = $("#orig_date_avail").val();
			let origSettle = $("#orig_date_settle").val();

			fpEditAvailing = flatpickr("#edit_date_of_availing", {
				dateFormat: "d/m/Y",
				defaultDate: origAvail ? origAvail : null
			});

			fpEditSettlement = flatpickr("#edit_date_of_settlement", {
				dateFormat: "d/m/Y",
				defaultDate: origSettle ? origSettle : null
			});

			// Clear old errors
			$("#edit_err_settlement_date").text("");
		});		
		// handle insurer select change for edit modal
		$("#edit_insurer_name").on('change', function () {
			if ($(this).val() === 'Others') {
				$('#edit_sub_name').show();
			} else {
				$('#edit_sub_name').hide();
				$('#edit_loan_alias_insurer_name').val('');
			}
		});		
		// edit form submit validation
		$("#edit_loan").on('submit', function(e){
			$("#edit_err_settlement_date").text('');

			const availing = fpEditAvailing?.selectedDates[0] ?? null;
			const settlement = fpEditSettlement?.selectedDates[0] ?? null;

			if (settlement !== null && availing !== null && settlement < availing) {
				$("#edit_err_settlement_date").text("Settlement date must be the same or after availing date");
				e.preventDefault();
				return false;
			}
			return true;
		});		
	});
</script>
@endsection