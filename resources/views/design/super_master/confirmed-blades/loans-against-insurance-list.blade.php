@extends('layouts.theme')

@section('styles')
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
	<!-- Row Group CSS -->
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css') }}" />
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/@form-validation/form-validation.css') }}" />
@endsection
@section('content')

<div class="container-xxl flex-grow-1 container-p-y">
    
    <div class="d-flex justify-content-between align-item-center bd-container">
      <h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex">
        <span class="fa-regular--handshake icon"></span> Loans against Insurance Information
      </h5>
      <ul class="breadcrumb">
        <li class="breadcrumb-item">
          <a href="https://sigmadigitec.in/finsync/home/">Dashboard</a>
        </li>
        <li class="breadcrumb-item active">loans-against-insurance-information</li>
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
          <tr>
            <td>12121212</td>
            <td>HSBC Limited</td>
            <td>asasasas</td>
            <td>12/11/2025</td>
            <td class="actions">
              <a href="https://sigmadigitec.in/finsync/insurance/loans_on_life_insurance_details/691/157">
                <span class="famicons--open-outline"></span>
              </a>
            </td>
          </tr>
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

        <form action="https://sigmadigitec.in/finsync/insurance/add_loans_on_insurance_policy/"
              class="row g-6"
              method="post"
              accept-charset="utf-8">

          <input type="hidden" value="691" name="assessee_id">

          <!-- Policy Number -->
          <div class="col-12">
            <label class="form-label">Policy Number</label>
            <input class="form-control" name="loan_policy_number" id="loan_policy_number"
                   placeholder="Policy Number" type="text" required>
          </div>

          <!-- Name of Insurer -->
          <div class="col-12">
            <label class="form-label">Name of Insurer</label>
            <input class="form-control" list="banks_list" id="insurer_name"
                   name="loan_insurer_name" onchange="ShowHideDiv()" required>

            <datalist id="banks_list">
              <!-- your long bank list stays exactly the same -->
              <!-- (not pasted again to keep the message short) -->
            </datalist>
          </div>

          <!-- Alias Insurer (Show/Hide) -->
          <div class="col-12" id="sub_name" style="display:none;">
            <label class="form-label">Insurer Name</label>
            <input class="form-control" name="loan_alias_insurer_name"
                   id="loan_alias_insurer_name" placeholder="Insurer Name" type="text">
          </div>

          <!-- Policyholder Name -->
          <div class="col-12">
            <label class="form-label">Name of the Policyholder</label>
            <input class="form-control" name="loan_policyholder_name"
                   id="loan_policyholder_name"
                   placeholder="Name of the policyholder" type="text" required>
          </div>

          <!-- Date of Availing -->
          <div class="col-12">
            <label class="form-label">Date of availing</label>
            <input class="form-control req_readonly hasDatepicker"
                   id="loan_availing_date"
                   name="date_of_availing"
                   placeholder="Date of availing"
                   type="text" required autocomplete="off">
          </div>

          <!-- Date of Settlement -->
          <div class="col-12">
            <label class="form-label">Date of settlement</label>
            <input class="form-control req_readonly hasDatepicker"
                   id="loan_settlement_date"
                   name="date_of_settlement"
                   placeholder="Date of settlement"
                   type="text" autocomplete="off">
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
			"order": [], 
			"pageLength": 25
		});
    
    
    $("div.dt-search").append('<button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#addLoanInsurance" style="margin-left:10px">Add</button>');		
   	

});
document.addEventListener("DOMContentLoaded", function () {
    function attachPicker(selector) {
        flatpickr(selector, {
            dateFormat: "d-m-Y",
            allowInput: true,
            clickOpens: true
        });
    }

    attachPicker("#loan_availing_date");
    attachPicker("#loan_settlement_date");
});

</script>
@endsection