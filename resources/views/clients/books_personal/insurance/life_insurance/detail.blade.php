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

if ($assesseeInfo->isNotEmpty()) {
    foreach ($assesseeInfo as $info) {
        $assessee_id = $info->assessee_id;
    }
}
if ($life_insurance_Info->isNotEmpty()) {
    foreach ($life_insurance_Info as $row) {
        $life_insurance_sys_id = $row->life_insurance_sys_id;
        $policy_number = $row->policy_number;
        $insurer_name = $row->insurer_name;
        $alias_insurer_name = $row->alias_insurer_name;
    }
}
$user_role = Auth::user()->user_role;
foreach ($active_inactive_status_block as $row_block) {
    $is_act_r_nt = $row_block->active_inact_status;
};
?>
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="d-flex justify-content-between align-item-center bd-container">
        <h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex">
            <span class="fa-regular--handshake"></span>Life Insurance Information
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
				<a href="{{ route('client.insurance.life',$assessee_id) }}">Life Insurance List
				</a>
			</li>
            <li class="breadcrumb-item active">Life Insurance Information</li>
        </ul>
    </div>

    <!-- DataTable with Buttons -->
    <div class="card">
        

        <div class="p-30 pt-15">

            <div class="row justify-content-center gap-2 flex-nowrap">
                <div class="col-xl-5 col-12 card-border-box">

                    <h6 class="card-title text-md-start text-center align-items-center justify-content-between d-flex">
                        Life Insurance 
						<?php if($is_act_r_nt == 1 ): ?>
						<a href="javascript:;" class="btn btn-secondary waves-effect waves-light btn-success" 
						data-bs-toggle="modal" data-bs-target="#editPolicyModal">
							<i class="icon-base ti tabler-pencil"></i> Edit
						</a>						
						<?php endif ?>
                    </h6>

                    <div class="p-15">
                        <div class="card-body ewallet p-0">
                            <div class="thumbnail">
                                <div class="caption">

                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h4 class="mb-0 card-title-clamp"><?php echo $row->alias_insurer_name;?></h4>
                                    </div>

                                    <div class="mb-2 info">
                                        <p><span>Policy Number: </span><?php echo $row->policy_number;?></p>
                                        <p><span>Policy Holder Name: </span> <?php echo $row->policyholder_name;?></p>
                                        <p><span>Sum assured: </span> <?php echo $row->sum_assured;?> </p>
                                        <p><span>Premium Amount:</span> <?php echo $row->amount_of_premium;?></p>
                                        <p><span>Premium Frequency:</span>  <?php echo $row->premium_frequency;?></p>
                                        <p><span>From:</span> <?php echo $row->from;?></p>
										<p><span>To:</span> <?php echo $row->to;?></p>
										<?php if($row->date_inactive != ""): ?>
										<p><span>Date of Inactive:</span> <?php echo $row->date_inactive;?></p>
										<?php endif; ?>
                                    </div>
                                    
                                    
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <h6 class="card-title mb-30 text-md-start text-center align-items-center justify-content-between d-flex">
                        Premium Receipts / Statements 
                        
                    </h6>
                    
                    <a href="{{ route('client.life_insurance.transactions',[$info->assessee_id,$row->life_insurance_sys_id]) }}" class="btn btn-primary waves-effect waves-light m-20">
                             Attach / View
                        </a>

                </div>

                <!-- Statements -->
                <div class="col-xl-7 col-12 card-border-box">

                    <h6 class="card-title mb-30 text-md-start text-center w-100 justify-content-between align-items-center d-flex">
                     
                     
                     <div class="d-c-c ">
                          <span class="mi--list"></span> Master Documents
                     </div> 
                        <?php if($is_act_r_nt == 1 && ($user_role == 'admin' || $user_role == 'second_reviewer')): ?>
                        <a href="javascript:;" class="btn btn-primary waves-effect waves-light lh-1" data-bs-toggle="modal" data-bs-target="#addInDoc">
                            <span class="jam--plus"></span> Add
                        </a>
						<?php endif; ?>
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
									@if ($life_ins_doc_Info->isNotEmpty())
										@foreach ($life_ins_doc_Info as $loan_doc)
										<tr>
											<td><?php echo $loan_doc->life_ins_doc_type; ?></td>
											<td><?php echo $loan_doc->life_ins_doc_name; ?></td>
											<td class="actions">
												<a href="{{ Storage::url($loan_doc->upload_path) }}" download >
													<span class="material-symbols--download-rounded"></span>
												</a>											
												@if($is_act_r_nt == 1 && in_array($user_role, config('finsync.defined_roles')))
												<button type="button" class="btn px-0 waves-effect waves-light doc-delete-btn delete-btn"  data-bs-toggle="modal"
												data-bs-target="#deleteDocConfirmModal" data-url="{{ route('client.delete_life_doc', $loan_doc->life_ins_doc_id) }}">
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
                <h4>Add Life Insurance Documents</h4>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form id="add" action="{{ route('client.life_ins_doc_upload') }}" 
                      enctype="multipart/form-data" method="post" class="row g-6">
					@csrf
					<input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id"/>
					<input type="hidden" value="<?php echo $row->life_insurance_sys_id; ?>" name="life_insurance_sys_id"/>

                    <!-- Select Type -->
                    <div class="col-12">
                        <label class="form-label">Select Type</label>
                        <select id="life_ins_doc_type" name="life_ins_doc_type" class="form-control" required>
                            <option value="" selected>Select Type</option>
                            <option value="Policy Doc">Policy Doc</option>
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
                        <input type="file" class="form-control" id="userfile" name="userfile" size="20" onchange="validateDocument(this,'userfile');" required >
                    </div>

					<!-- Modal Footer -->
					<div class="modal-footer d-flex justify-content-center">
						<button type="submit" class="btn btn-primary">Submit</button>
						<button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
					</div>

                </form>
            </div>



        </div>
    </div>
</div>
<!-- Edit Policy Modal -->
<div class="modal fade" id="editPolicyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-simple modal-edit-user">
        <div class="modal-content">
            <div class="">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <h4>Edit Policy</h4>
            </div>
            <div class="modal-body">
                <form action="{{ route('client.insurance.update_policy', ['assessee_id' => $assessee_id, 'policy_id' => $row->life_insurance_sys_id]) }}" id="edit_policy_form" method="post" accept-charset="utf-8" class="row g-6">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="assessee_id" value="{{ $assessee_id }}" />
                    <!-- Policy Number -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Policy Number</label>
                        <input class="form-control" name="policy_number" placeholder="Policy Number" id="edit_policy_number" type="text" required value="{{ old('policy_number', $row->policy_number) }}">
                    </div>

                    <!-- Insurer Name -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Name of Insurer</label>
                        <select id="edit_insurer_name" name="insurer_name" class="select2 form-select" data-allow-clear="true" required>
                            <option value="">Select Insurer</option>
                            @foreach($bankslist as $bankrow)
                                <option value="{{ $bankrow->institution_name }}"
                                    {{ (old('insurer_name', $row->insurer_name) === $bankrow->institution_name) ? 'selected' : '' }}>
                                    {{ $bankrow->institution_name }}
                                </option>
                            @endforeach
                            <!--<option value="Others" {{ (old('insurer_name', $row->insurer_name) === 'Others' || (!in_array($row->insurer_name, $bankslist->pluck('institution_name')->toArray()))) ? 'selected' : '' }}>Others</option>-->
                        </select>
                    </div>

                    <!-- Custom insurer name -->
                    <div class="col-12 col-md-6" id="edit_sub_name" style="display: none;">
                        <label class="form-label">Insurer Name</label>
                        <input class="form-control" name="alias_insurer_name" id="edit_alias_insurer_name" type="text" placeholder="Insurer Name" value="{{ old('alias_insurer_name', $row->alias_insurer_name) }}">
                    </div>

                    <!-- Policyholder Name -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Name of policyholder</label>
                        <input class="form-control" name="policyholder_name" id="edit_policyholder_name" type="text" placeholder="Name of policyholder" required value="{{ old('policyholder_name', $row->policyholder_name) }}">
                    </div>

                    <!-- Policy Term - From -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Policy Term – From</label>
                        <input class="form-control" name="from" id="edit_policy_from" type="text" placeholder="From" value="{{ old('from', $row->from) }}">
                    </div>

                    <!-- Policy Term - To -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Policy Term – To</label>
                        <input class="form-control" name="to" id="edit_policy_to" type="text" placeholder="To" value="{{ old('to', $row->to) }}">
                        <span class="error-text" id="err_edit_policy_to"></span>
                    </div>

                    <!-- Sum Assured -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Sum Assured</label>
                        <input class="form-control" name="sum_assured" id="edit_sum_assured" type="text" placeholder="Sum Assured" value="{{ old('sum_assured', $row->sum_assured) }}">
                    </div>

                    <!-- Annual Premium -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Amount of Annual Premium</label>
                        <input class="form-control" name="amount_of_premium" id="edit_amount_of_premium" type="text" placeholder="Amount of Annual Premium" value="{{ old('amount_of_premium', $row->amount_of_premium) }}">
                    </div>

                    <!-- Premium Frequency -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Premium Frequency</label>
                        <select class="form-control" name="premium_frequency" id="edit_premium_frequency" required>
                            <option value="">Select Premium Type</option>
                            @foreach(['Yearly','Half-Yearly','Quarterly','Monthly','Single Premium','Others'] as $pf)
                                <option value="{{ $pf }}" {{ (old('premium_frequency', $row->premium_frequency) === $pf) ? 'selected' : '' }}>{{ $pf }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Is Inactive -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Is Inactive?</label>
                        <select class="form-control" name="is_inactive" id="edit_is_inactive" required>
                            <option value="">Select</option>
                            <option value="Yes" {{ (old('is_inactive', $row->is_inactive) === 'Yes') ? 'selected' : '' }}>Yes</option>
                            <option value="No" {{ (old('is_inactive', $row->is_inactive) === 'No') ? 'selected' : '' }}>No</option>
                        </select>
                    </div>

                    <!-- Inactive Fields -->
                    <div id="edit_is_in_active" class="row mt-5 mb-5" style="display:none;">

                        <div class="col-12 col-md-6">
                            <label class="form-label">Date from which Inactive</label>
                            <input class="form-control " name="date_inactive" id="edit_date_inactive" type="text" placeholder="Date of Inactive" value="{{ old('date_inactive', $row->date_inactive) }}">
                            <span class="error-text" id="err_edit_date_inactive"></span>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Date from which Re-activated</label>
                            <input class="form-control " name="date_reactive" id="edit_date_reactive" type="text" placeholder="Date of Re-active" value="{{ old('date_reactive', $row->date_reactive) }}">
                            <span class="error-text" id="err_edit_date_reactive"></span>
                        </div>

                    </div>

                    <!-- Submit Buttons -->
                    <div class="col-12 text-center mt-3">
                        <button type="submit" class="btn btn-primary btn-with-icon me-3">Update</button>
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
<!-- Document Delete -->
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
	$(document).ready(function () {
		$('#addInDoc').on('hidden.bs.modal', function () {
			$("#life_ins_doc_type, #userfile").val("");
		});
	});	
});	
</script>
<!-- Edit Policy -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    // flatpickr instances - separate from add modal
    let edFpFrom = null, edFpTo = null, edFpInactive = null, edFpReactive = null;

    edFpFrom = flatpickr("#edit_policy_from", {
        dateFormat: "d/m/Y",
        allowInput: false
    });
    edFpTo = flatpickr("#edit_policy_to", {
        dateFormat: "d/m/Y",
        allowInput: false
    });
    edFpInactive = flatpickr("#edit_date_inactive", {
        dateFormat: "d/m/Y",
        allowInput: false
    });
    edFpReactive = flatpickr("#edit_date_reactive", {
        dateFormat: "d/m/Y",
        allowInput: false
    });

    // Show alias field if insurer_name is Others or if alias differs
    function toggleEditAlias() { 
        const val = document.getElementById('edit_insurer_name').value;
        const sub = document.getElementById('edit_sub_name');
        if (!sub) return; 
        if (val === 'Others') {
            sub.style.display = 'block';
        } else {
            sub.style.display = 'none';
            document.getElementById('edit_alias_insurer_name').value = '';
        }
    }

    // Show/hide inactive block
    function toggleEditInactiveBlock() {
        const status = document.getElementById('edit_is_inactive').value;
        const box = document.getElementById('edit_is_in_active');
        if (!box) return;
        if (status === "Yes") {
            box.style.display = "flex";
            box.style.flexWrap = "wrap";
        } else {
            box.style.display = "none";
            if (edFpInactive) edFpInactive.clear();
            if (edFpReactive) edFpReactive.clear();
            document.getElementById("err_edit_date_inactive").innerText = '';
            document.getElementById("err_edit_date_reactive").innerText = '';
        }
    }

    // initial toggle on page load (if modal values exist)
    toggleEditAlias();
    toggleEditInactiveBlock();

    // events
    //document.getElementById('edit_insurer_name').addEventListener('change', toggleEditAlias);
	$('#edit_insurer_name').on('select2:select select2:unselect', toggleEditAlias);
    document.getElementById('edit_is_inactive').addEventListener('change', toggleEditInactiveBlock);

    // If existing data indicates 'Others', show alias input on modal show.
    // Determine whether to show the alias field using server-rendered values if needed.
    $('#editPolicyModal').on('shown.bs.modal', function () {
        toggleEditAlias();
        toggleEditInactiveBlock();
    });

    // client side form validation for date ordering
    document.getElementById('edit_policy_form').addEventListener('submit', function (e) {
        // clear previous
        document.getElementById("err_edit_date_inactive").innerText = '';
        document.getElementById("err_edit_date_reactive").innerText = '';
        document.getElementById("err_edit_policy_to").innerText = '';

        const from = edFpFrom?.selectedDates[0] ?? null;
        const to = edFpTo?.selectedDates[0] ?? null;
        const pre = edFpInactive?.selectedDates[0] ?? null;
        const reactive = edFpReactive?.selectedDates[0] ?? null;

        if (to !== null && from !== null && to < from) {
            document.getElementById("err_edit_policy_to").innerText = "Policy To date must be the same or after Policy From date";
            e.preventDefault();
            return false;
        }
        if (pre !== null && from !== null && pre < from) {
            document.getElementById("err_edit_date_inactive").innerText = "Inactive date must be the same or after Policy From date";
            e.preventDefault();
            return false;
        }
        if (reactive !== null && pre !== null && reactive < pre) {
            document.getElementById("err_edit_date_reactive").innerText = "Re-active date must be the same or after Inactive date";
            e.preventDefault();
            return false;
        }
        return true;
    });

    // Reset validation and UI when modal hidden
    $('#editPolicyModal').on('hidden.bs.modal', function () {
        // Clear errors
        document.getElementById("err_edit_date_inactive").innerText = '';
        document.getElementById("err_edit_date_reactive").innerText = '';
        document.getElementById("err_edit_policy_to").innerText = '';

        // clear flatpickr dates if you want (but keep form values intact only if reopening)
        // edFpFrom && edFpFrom.clear();
        // edFpTo && edFpTo.clear();
        // edFpInactive && edFpInactive.clear();
        // edFpReactive && edFpReactive.clear();
    });
	$('#editPolicyModal').on('hidden.bs.modal', function () {

		// Reset full form
		$('#edit_policy_form')[0].reset();

		// Clear validation messages
		$("#err_edit_date_inactive").text('');
		$("#err_edit_date_reactive").text('');
		$("#err_edit_policy_to").text('');

		// Hide inactive block and alias block
		$('#edit_is_in_active').hide();
		$('#edit_sub_name').hide();

		// Reset select2 dropdowns
		$('#edit_insurer_name').val('').trigger('change');
		$('#edit_premium_frequency').val('');
		$('#edit_is_inactive').val('').trigger('change');

		// Clear flatpickr date selections
		if (typeof edFpFrom !== 'undefined' && edFpFrom) edFpFrom.clear();
		if (typeof edFpTo !== 'undefined' && edFpTo) edFpTo.clear();
		if (typeof edFpInactive !== 'undefined' && edFpInactive) edFpInactive.clear();
		if (typeof edFpReactive !== 'undefined' && edFpReactive) edFpReactive.clear();
	});	
	$('#editPolicyModal').on('show.bs.modal', function () {
		// Refill using server-rendered values
		$('#edit_policy_number').val('{{ $row->policy_number }}');
		$('#edit_insurer_name').val('{{ $row->insurer_name }}').trigger('change');
		$('#edit_alias_insurer_name').val('{{ $row->alias_insurer_name }}');
		$('#edit_policyholder_name').val('{{ $row->policyholder_name }}');
		$('#edit_sum_assured').val('{{ $row->sum_assured }}');
		$('#edit_amount_of_premium').val('{{ $row->amount_of_premium }}');
		$('#edit_premium_frequency').val('{{ $row->premium_frequency }}');
		$('#edit_is_inactive').val('{{ $row->is_inactive }}').trigger('change');

		// Restore flatpickr dates
		if (edFpFrom) edFpFrom.setDate('{{ $row->from }}', false, 'd/m/Y');
		if (edFpTo) edFpTo.setDate('{{ $row->to }}', false, 'd/m/Y');
		if (edFpInactive) edFpInactive.setDate('{{ $row->date_inactive }}', false, 'd/m/Y');
		if (edFpReactive) edFpReactive.setDate('{{ $row->date_reactive }}', false, 'd/m/Y');
	});		
});
</script>
@endsection