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
$assessee_name = '';
$assessee_pan = '';
$assessee_type_desc = '';

if (!empty($assesseeInfo)) {
    foreach ($assesseeInfo as $info) {
        $assessee_id = $info->assessee_id;
        $assessee_name = $info->assessee_name;
        $assessee_pan = $info->assessee_pan;
        $assessee_type_desc = $info->assessee_type_desc;
    }
}

$alias_insurer_name = '';
$date_inactive = '';

if (!empty($list_life_insurance)) {
    foreach ($list_life_insurance as $lif_acc){
        $alias_insurer_name = $lif_acc->alias_insurer_name;
        $date_inactive = $lif_acc->date_inactive;
        
    }
}

foreach ($active_inactive_status_block as $row_block) {
    $is_act_r_nt = $row_block->active_inact_status;
}
?>
<div class="container-xxl flex-grow-1 container-p-y">

    <div class="d-flex justify-content-between align-item-center bd-container">
        <h5 class="card-title mb-0 text-md-start  pb-md-0 pb-6 d-flex">
        <span class="fa-regular--handshake"></span> Life Insurance Information
      </h5>
        <ul class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">Dashboard</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('assessees.index') }}">Client List</a>
            </li>			
            <li class="breadcrumb-item active">Life Insurance</li>
        </ul>
    </div>

    <!-- DataTable with Buttons -->
    <div class="card">

        <!-- Header -->


        <!-- Table -->

        <div class="card-datatable table-responsive pt-0">
            <table class="datatables-basi table table-hover" id="simpleTable">
                <thead>
                    <tr>
                        <th>Policy Number</th>
                        <th>Name of Insurer</th>
                        <th>Name of policyholder</th>
                        <th>Sum Assured</th>
                        <th>Annual Premium</th>
                        <th>From</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
					@foreach ($list_life_insurance as $lif_acc)
                    <tr>
                        <td>{{ $lif_acc->policy_number }}</td>
                        <td>{{ $lif_acc->alias_insurer_name }}</td>
                        <td>{{ $lif_acc->policyholder_name }}</td>
                        <td>{{ $lif_acc->sum_assured }}</td>
                        <td>{{ $lif_acc->amount_of_premium }}</td>
                        <td>{{ $lif_acc->from }}</td>
                        <td>
                            <a href="{{ route('client.life_insurance_details',['assessee_id'=>$info->assessee_id,'policy_id'=>$lif_acc->life_insurance_sys_id])}}" class="view-btn ">View <span class="famicons--open-outline"></span></a>
                        </td>
                    </tr>
					@endforeach
                </tbody>
            </table>
        </div>


    </div>

    <hr class="my-12" />
</div>





<!-- Edit Assessee Modal -->
<div class="modal fade" id="addPolicy" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-simple modal-edit-user">
        <div class="modal-content">
            <div class=" ">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <h4>Add Policy</h4>

            </div>
            <div class="modal-body">
                <form action="{{ route('client.insurance.add_policy') }}" id="add_policy" method="post" accept-charset="utf-8" class="row g-6">
					@csrf
                    <input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id"/>

                    <!-- Policy Number -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Policy Number</label>
                        <input class="form-control" name="policy_number" placeholder="Policy Number" id="policy_number" type="text" required>
                    </div>

                    <!-- Insurer Name -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Name of Insurer</label>
                        <select id="insurer_name" name="insurer_name" class="select2 form-select" data-allow-clear="true" required>
                            <option value="">Select Insurer</option>
							<?php foreach($bankslist as $bankrow){ 
								echo '<option value="'.$bankrow->institution_name.'">'.$bankrow->institution_name.'</option>';
							}
							?>
                        </select>					
                    </div>

                    <!-- Custom insurer name -->
                    <div class="col-12 col-md-6" id="sub_name" style="display:none;">
                        <label class="form-label">Insurer Name</label>
                        <input class="form-control" name="alias_insurer_name" id="alias_insurer_name" type="text" placeholder="Insurer Name">
                    </div>

                    <!-- Policyholder Name -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Name of policyholder</label>
                        <input class="form-control" name="policyholder_name" id="policyholder_name" type="text" placeholder="Name of policyholder" required>
                    </div>

                    <!-- Policy Term - From -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Policy Term – From</label>
                        <input class="form-control" name="from" id="policy_from" type="text" placeholder="From">
                    </div>


                    <!-- Policy Term - To -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Policy Term – To</label>
                        <input class="form-control" name="to" id="policy_to" type="text" placeholder="To">
						<span class="error-text" id="err_policy_to"></span>
                    </div>

                    <!-- Sum Assured -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Sum Assured</label>
                        <input class="form-control" name="sum_assured" id="sum_assured" type="text" placeholder="Sum Assured">
                    </div>

                    <!-- Annual Premium -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Amount of Annual Premium</label>
                        <input class="form-control" name="amount_of_premium" id="amount_of_premium" type="text" placeholder="Amount of Annual Premium">
                    </div>

                    <!-- Premium Frequency -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Premium Frequency</label>
                        <select class="form-control" name="premium_frequency" id="premium_frequency" required>
                            <option value="" selected>Select Premium Type</option>
                            <option value="Yearly">Yearly</option>
                            <option value="Half-Yearly">Half-Yearly</option>
                            <option value="Quarterly">Quarterly</option>
                            <option value="Monthly">Monthly</option>
                            <option value="Single Premium">Single Premium</option>
                            <option value="Others">Others</option>
                        </select>
                    </div>

                    <!-- Is Inactive -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Is Inactive?</label>
                        <select class="form-control" name="is_inactive" id="is_inactive" required>
                            <option value="" selected>Select</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>

                    <!-- Inactive Fields -->
                    <div id="is_in_active" class="row mt-5 mb-5" style="display:none;">

                        <div class="col-12 col-md-6">
                            <label class="form-label">Date from which Inactive</label>
                            <input class="form-control " name="date_inactive" id="date_inactive" type="text" placeholder="Date of Inactive">
							<span class="error-text" id="err_date_inactive"></span>
						</div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Date from which Re-activated</label>
                            <input class="form-control " name="date_reactive" id="date_reactive" type="text" placeholder="Date of Re-active">
							<span class="error-text" id="err_date_reactive"></span>
						</div>

                    </div>

                    <!-- Submit Buttons -->
                    <div class="col-12 text-center mt-3">
                        <button type="submit" class="btn btn-primary btn-with-icon me-3">Add</button>
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
<!--/ Edit Assessee Modal -->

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
$(document).ready(function () {

    /* ----------------------------
     * DATATABLE
     * ---------------------------- */
    $('#simpleTable').DataTable({
        "order": [],
        "pageLength": 25
    });

    @if($is_act_r_nt == 1 )
    $("div.dt-search").append(
        '<button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#addPolicy" style="margin-left:10px">Add Policy</button>'
    );
    @endif

    // flatpickr instances (declare in outer scope so submit handler can use them)
    let fpFrom = null, fpTo = null, fpInactive = null, fpReactive = null;

    // initialize flatpickr instances
    fpFrom = flatpickr("#policy_from", {
        dateFormat: "d/m/Y",
        allowInput: false
    });
    fpTo = flatpickr("#policy_to", {
        dateFormat: "d/m/Y",
        allowInput: false
    });
    fpInactive = flatpickr("#date_inactive", {
        dateFormat: "d/m/Y",
        allowInput: false
    });
    fpReactive = flatpickr("#date_reactive", {
        dateFormat: "d/m/Y",
        allowInput: false
    });

    // insurer change: show custom input when 'Others' selected
    $("#insurer_name").on('change', function () { 
        if ($(this).val() === 'Others') {
            $('#sub_name').show();
        } else {
            $('#sub_name').hide();
            // clear the actual input inside the sub_name div
            $('#alias_insurer_name').val('');
        }
    });

    // show/hide inactive block
    $(document).on("change", "#is_inactive", function () {
        const status = document.getElementById("is_inactive").value;
        const box = document.getElementById("is_in_active");

        if (!box) return;

        if (status === "Yes") {
            box.style.display = "flex";
            box.style.flexWrap = "wrap";
        } else {
            box.style.display = "none";
            // clear values safely if flatpickr instances exist
            if (fpInactive) fpInactive.clear();
            if (fpReactive) fpReactive.clear();
			$("#err_date_inactive").text('');
			$("#err_date_reactive").text('');
        }
    });

    // form validation on submit
    $("#add_policy").on('submit', function(e){
        // clear previous error messages
        $("#err_date_inactive").text('');
        $("#err_date_reactive").text('');
        $("#err_policy_to").text('');

        // get Date objects from flatpickr (may be undefined/null)
        const from = fpFrom?.selectedDates[0] ?? null;
        const to   = fpTo?.selectedDates[0] ?? null;
        const pre  = fpInactive?.selectedDates[0] ?? null;
        const reactive = fpReactive?.selectedDates[0] ?? null;

        // 1) policy_to vs policy_from
        if (to !== null && from !== null && to < from) {
            $("#err_policy_to").text("Inactive date must be the same or after Policy From date");
            e.preventDefault();
            return false;
        }

        // 2) date_inactive vs policy_from
        if (pre !== null && from !== null && pre < from) {
            $("#err_date_inactive").text("Inactive date must be the same or after Policy From date");
            e.preventDefault();
            return false;
        }

        // 3) date_reactive vs date_inactive
        if (reactive !== null && pre !== null && reactive < pre) {
            $("#err_date_reactive").text("Re-active date must be the same or after Inactive date");
            e.preventDefault();
            return false;
        }

        // allow form submit if all validations pass
        return true;
    });
	// Reset form when modal closes
	$('#addPolicy').on('hidden.bs.modal', function () {

		// Reset full form
		$('#add_policy')[0].reset();

		// Hide inactive block
		$('#is_in_active').hide();

		// Hide custom insurer name
		$('#sub_name').hide();

		// Clear select2
		$('#insurer_name').val('').trigger('change');

		// Clear validation errors
		$("#err_date_inactive").text('');
		$("#err_date_reactive").text('');
		$("#err_policy_to").text('');

		// Clear flatpickr dates
		if (fpFrom) fpFrom.clear();
		if (fpTo) fpTo.clear();
		if (fpInactive) fpInactive.clear();
		if (fpReactive) fpReactive.clear();
	});
});

</script>

@endsection