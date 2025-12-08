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
      <h5 class="card-title mb-0 text-md-start  pb-md-0 pb-6 d-flex">
        <span class="fa-regular--handshake"></span> Life Insurance Information
      </h5>
      <ul class="breadcrumb">
        <li class="breadcrumb-item">
          <a href="https://sigmadigitec.in/finsync/home/">Dashboard</a>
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
      <tr>
        <td>121212</td>
        <td>Tata AIG General Insurance Co. Ltd.</td>
        <td>ererer</td>
        <td>121212</td>
        <td>12</td>
        <td>12/11/2025</td>
        <td>
          <a href="javascript:;" class="view-btn " >
                     View <span class="famicons--open-outline"></span>
              </a>
        </td>
      </tr>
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
                <h4 >Add Policy</h4>
                    
                </div>
           <div class="modal-body">
    <form action="https://sigmadigitec.in/finsync/insurance/add_policy/" method="post" accept-charset="utf-8" class="row g-6">

        <input type="hidden" value="2" name="assessee_id">

        <!-- Policy Number -->
        <div class="col-12 col-md-6">
            <label class="form-label">Policy Number</label>
            <input class="form-control" name="policy_number" id="policy_number" type="text" placeholder="Policy Number" required>
        </div>

        <!-- Insurer Name -->
        <div class="col-12 col-md-6">
            <label class="form-label">Name of Insurer</label>
            <input class="form-control" list="banks_list" id="insurer_name" name="insurer_name" onchange="ShowHideDiv()" required>

            <datalist id="banks_list">
                <!-- all your existing options remain unchanged -->
                <option value="Universal Sompo General Insurance Co. Ltd."></option>
                <option value="United India Insurance Co. Ltd."></option>
                <option value="The Oriental Insurance Co. Ltd."></option>
                <option value="The New India Assurance Co. Ltd"></option>
                <option value="Tata AIG General Insurance Co. Ltd."></option>
                <option value="Star Health & Allied Insurance Co.Ltd."></option>
                <option value="Life Insurance Corporation of India"></option>
            </datalist>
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
            <input class="form-control hasDatepicker" name="from" id="datepicker" type="text" placeholder="From">
        </div>
         

        <!-- Policy Term - To -->
        <div class="col-12 col-md-6">
            <label class="form-label">Policy Term – To</label>
            <input class="form-control hasDatepicker" name="to" id="datepicker2" type="text" placeholder="To">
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
            <select class="form-control" name="is_inactive" id="is_inactive" onchange="ShowHideDiv1()" required>
                <option value="" selected>Select</option>
                <option value="Yes">Yes</option>
                <option value="No">No</option>
            </select>
        </div>

        <!-- Inactive Fields -->
        <div id="is_in_active" class="row mt-5 mb-5" style="display:none;">
            
            <div class="col-12 col-md-6">
                <label class="form-label">Date from which Inactive</label>
                <input class="form-control hasDatepicker" name="date_inactive" id="datepicker3" type="text" placeholder="Date of Inactive">
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label">Date from which Re-activated</label>
                <input class="form-control hasDatepicker" name="date_reactive" id="datepicker4" type="text" placeholder="Date of Re-active">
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
<script>
$(document).ready(function () {

    /* ----------------------------
     * DATATABLE
     * ---------------------------- */
    $('#simpleTable').DataTable({
        "order": [],
        "pageLength": 25
    });

    $("div.dt-search").append(
        '<button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#addPolicy" style="margin-left:10px">Add Policy</button>'
    );


    /* ----------------------------
     * DATE PICKER HELPER
     * ---------------------------- */
    function attachPicker(selector) {
        if (document.querySelector(selector)) {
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
    }


    /* ----------------------------
     * SHOW-HIDE inactive fields
     * ---------------------------- */
    function ShowHideDiv1() {
        const status = document.getElementById("is_inactive").value;
        const box = document.getElementById("is_in_active");

        if (!box) return;

        if (status === "Yes") {
            box.style.display = "flex";
            
            box.style.flexWrap = "wrap";
        } else {
            box.style.display = "none";
            // optional: clear values
            $("#datepicker3").val("");
            $("#datepicker4").val("");
        }
    }

    // Trigger every time select changes
    $(document).on("change", "#is_inactive", function () {
        ShowHideDiv1();
    });


    /* ----------------------------------------------
     * WHEN MODAL OPENS → RECHECK THE FIELD VISIBILITY
     * ---------------------------------------------- */
    $("#addPolicy").on("shown.bs.modal", function () {
        setTimeout(ShowHideDiv1, 50);
    });


    /* ----------------------------
     * INITIAL STATE ON PAGE LOAD
     * ---------------------------- */
    ShowHideDiv1();



    /* ----------------------------
     * FLATPICKR DATEPICKERS
     * ---------------------------- */
    attachPicker("#datepicker");   
    attachPicker("#datepicker2"); 
    attachPicker("#datepicker3");  
    attachPicker("#datepicker4");  


});
</script>

@endsection