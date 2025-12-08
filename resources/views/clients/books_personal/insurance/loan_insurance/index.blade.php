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
foreach ($active_inactive_status_block as $row_block) {
    $is_act_r_nt = $row_block->active_inact_status;
}
$role = Auth::user()->role_name;
$loan_alias_insurer_name = '';
$date_of_settlement = '';
if (!empty($list_loans_on_life_insurance)) {
    foreach ($list_loans_on_life_insurance as $loans_ins){
        $loan_alias_insurer_name = $loans_ins->loan_alias_insurer_name;
        $date_of_settlement = $loans_ins->date_of_settlement;
        
    }
}
?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-item-center bd-container">
        <h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex">
        <span class="fa-regular--handshake icon"></span> Loans against Insurance Information
      </h5>
        <ul class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">Dashboard</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('assessees.index') }}">Client List</a>
            </li>			
            <li class="breadcrumb-item active">Loans against Insurance</li>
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
                        <th>Name of Policyholder</th>
                        <th>Date of Availing</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
					<?php foreach ($list_loans_on_life_insurance as $loans_ins) { ?>
                    <tr>
                        <td><?php echo $loans_ins->loan_policy_number;?></td>
                        <td><?php echo $loans_ins->loan_alias_insurer_name;?></td>
                        <td><?php echo $loans_ins->loan_policyholder_name;?></td>
                        <td><?php echo $loans_ins->date_of_availing;?></td>
                        <td class="actions">
                            <a href="{{ route('client.loan_details',['assessee_id'=>$info->assessee_id,'loan_id'=>$loans_ins->loans_on_insurance_sys_id])}}" class="view-btn ">
                                View<span class="famicons--open-outline"></span>
                            </a>
                        </td>
                    </tr>
					<?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <hr class="my-12" />
</div>
<div class="modal fade" id="addLoanInsurance" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-simple modal-edit-user">
        <div class="modal-content">
            <div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <h4>Add Loan Insurance</h4>
            </div>
            <div class="modal-body">
                <form id="add_loan" action="{{ route('client.insurance.add_loan') }}" class="row g-6" method="post" accept-charset="utf-8">
                    @csrf
					<input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id"/>
                    <!-- Policy Number -->
                    <div class="col-12">
                        <label class="form-label">Policy Number</label>
                        <input class="form-control" name="loan_policy_number" id="loan_policy_number" placeholder="Policy Number" type="text" required>
                    </div>
                    <!-- Name of Insurer -->
                    <div class="col-12">
                        <label class="form-label">Name of Insurer</label>
                        <select id="insurer_name" name="loan_insurer_name" class="select2 form-select" data-allow-clear="true" required>
                            <option value="">Select Insurer</option>
							<?php foreach($bankslist as $bankrow){ 
								echo '<option value="'.$bankrow->institution_name.'">'.$bankrow->institution_name.'</option>';
							}
							?>
                        </select>
                    </div>
                    <!-- Alias Insurer (Show/Hide) -->
                    <div class="col-12" id="sub_name" style="display:none;">
                        <label class="form-label">Insurer Name</label>
                        <input class="form-control" name="loan_alias_insurer_name" id="loan_alias_insurer_name" placeholder="Insurer Name" type="text">
                    </div>
                    <!-- Policyholder Name -->
                    <div class="col-12">
                        <label class="form-label">Name of the Policyholder</label>
                        <input class="form-control" name="loan_policyholder_name" id="loan_policyholder_name" placeholder="Name of the policyholder" type="text" required>
                    </div>
                    <!-- Date of Availing -->
                    <div class="col-12">
                        <label class="form-label">Date of availing</label>
                        <input class="form-control" id="date_of_availing" name="date_of_availing" placeholder="Date of availing" type="text" required >
                    </div>
                    <!-- Date of Settlement -->
                    <div class="col-12">
						<div class="d-flex justify-content-between form-label-wrap">
							<label class="form-label">Date of settlement</label>
							<span class="error-text" id="err_settlement_date"></span>
                        </div>
						<input class="form-control" id="date_of_settlement" name="date_of_settlement" placeholder="Date of settlement" type="text" >
                    </div>
                    <!-- Buttons -->
                    <div class="col-12 text-center mt-4">
                        <button type="submit" class="btn btn-primary me-3">Submit</button>
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection @section('scripts')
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
        $('#simpleTable').DataTable({
    			"order": [], 
    			"pageLength": 25
    		});
        
        @if($is_act_r_nt == 1 )
        $("div.dt-search").append('<button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#addLoanInsurance" style="margin-left:10px">Add Loan</button>');		
       	@endif
		// flatpickr instances (declare in outer scope so submit handler can use them)
		let fpAvailing = null, fpSettlement = null;

		// initialize flatpickr instances
		fpAvailing = flatpickr("#date_of_availing", {
			dateFormat: "d/m/Y",
			allowInput: false
		});
		fpSettlement = flatpickr("#date_of_settlement", {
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
				$('#loan_alias_insurer_name').val('');
			}
		});		
		
		// form validation on submit
		$("#add_loan").on('submit', function(e){
			// clear previous error messages
			$("#err_date_inactive").text('');
			$("#err_date_reactive").text('');
			$("#err_policy_to").text('');

			// get Date objects from flatpickr (may be undefined/null)
			const availing = fpAvailing?.selectedDates[0] ?? null;
			const settlement   = fpSettlement?.selectedDates[0] ?? null;

			// 1) policy_to vs policy_from
			if (settlement !== null && availing !== null && settlement < availing) {
				$("#err_settlement_date").text("Settlement date must be the same or after availing date");
				e.preventDefault();
				return false;
			}

			// allow form submit if all validations pass
			return true;
		});	
		// Reset form when modal closes
		$('#addLoanInsurance').on('hidden.bs.modal', function () {

			// Reset full form
			$('#add_loan')[0].reset();


			// Hide custom insurer name
			$('#sub_name').hide();

			// Clear select2
			$('#insurer_name').val('').trigger('change');

			// Clear validation errors
			$("#err_settlement_date").text('');

			// Clear flatpickr dates
			if (fpAvailing) fpAvailing.clear();
			if (fpSettlement) fpSettlement.clear();
		});		
    });

</script>
@endsection