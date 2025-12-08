@extends('layouts.theme')

@section('styles')
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
	<!-- Row Group CSS -->
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css') }}" />
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/@form-validation/form-validation.css') }}" />
@endsection
@section('content')

<div class="container-xxl flex-grow-1 container-p-y data-cus-table">

    <div class="top-bar-ab-table d-flex justify-content-between align-items-center">
        <div class="title-wi-br">
            <h5 class="card-header  text-md-start text-center">Client's List</h5>
            <ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="https://sigmadigitec.in/finsync/home/">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Client's</li>
            </ul>
        </div>
         <!-- Right: Add Client button -->
            <button type="button" class="btn btn-primary btn-with-icon" data-bs-toggle="modal" data-bs-target="#editUser">
                Add Client
            </button>

    </div>

    <div class="table-top d-flex justify-content-between align-items-center mb-3">

        <div class="top-bar-search d-flex justify-content-start align-items-center ">
           
           
        </div>

        

    </div>


    <div class="card">
  <div class="card-datatable table-responsive pt-0">
      
      <div class="filter-and-other">
            
            
            
            <div> <p class="mb-0"> <strong>Filter Search:</strong></p> </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="" id="defaultCheck1" />
              <label class="form-check-label" for="defaultCheck1"> Unchecked </label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="" id="defaultCheck2" checked />
              <label class="form-check-label" for="defaultCheck2"> Indeterminate </label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="" id="defaultCheck3" checked />
              <label class="form-check-label" for="defaultCheck3"> Checked </label>
            </div>
            
            
            
           
        </div>
      
     
    <table class="datatables-basi table table-hover" id="simpleTable">
      <thead>
        <tr>
          <th>Client Code</th>
          <th>Client Name</th>
          <th>Client Type</th>
          <th>Group Name</th>
          <th>Category</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>CL001</td>
          <td>Rajesh Kumar</td>
          <td>Individual</td>
          <td>Alpha Group</td>
          <td>Gold</td>
          <td><span class="badge bg-label-success">Active</span></td>
          <td>
                <button class="btn "> View <span class="ion--open-outline"></span></button>
          </td>
        </tr>

        
      </tbody>
    </table>
  </div>
</div>




   

</div>


<!-- Edit Assessee Modal -->
<div class="modal fade" id="editUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-simple modal-edit-user">
        <div class="modal-content">
            <div class="modal-body">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="mb-10">
                    <h4 class="mb-2">Edit Assessee Information</h4>
                    <p>Updating assessee details will reflect across all returns and records.</p>
                </div>

                <form id="editUserForm" class="row g-6"
                    action="https://sigmadigitec.in/finsync/assessees/update_assessee/" method="post"
                    accept-charset="utf-8" onsubmit="return true">

                    <!-- Name -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditAssesseeName">Name</label>
                        <input type="text" id="modalEditAssesseeName" name="assessee_name" class="form-control"
                            placeholder="Enter Name" required="">
                    </div>

                    <!-- Reference -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditReference">Reference</label>
                        <input type="text" id="modalEditReference" name="reference" class="form-control"
                            placeholder="Enter Reference Details">
                    </div>

                    <!-- PAN Card No -->
                    <div class="col-12 col-md-6 pan_validation">
                        <label class="form-label" for="modalEditPan">PAN Card No</label>
                        <input type="text" id="modalEditPan" name="assessee_pan" class="form-control"
                            placeholder="Enter PAN Card No" onkeypress="if(this.value.length===10) return false;"
                            minlength="10" maxlength="10" style="text-transform:uppercase;">
                        <p id="clientid"></p>
                    </div>

                    <!-- Group (with Datalist) -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditGroup">Group</label>
                        <span style="text-align: right; float: right; font-size: 12px;">
                            <strong>To create Group</strong> <a data-dismiss="modal" data-toggle="modal"
                                href="#add_group">Click here</a>
                        </span>
                        <input class="form-control" id="modalEditGroup" list="edit_assessee_group_code"
                            name="assessee_group_code" size="5" required="">
                        <datalist id="edit_assessee_group_code">
                            <!-- Same options as in your original form -->
                            <option data-value="S026">S026 - Selladurai.N Chennai</option>
                            <option data-value="S027">S027 - Sellamuthu And Thulasimani</option>
                            <option data-value="S029">S029 - Sellamuthu.P Rathinapuri</option>
                            <option data-value="S032">S032 - Selvaraj Gandhipuram</option>
                            <option data-value="S033">S033 - Selvaraj Pollachi</option>
                            <option data-value="S031">S031 - Selvaraj.A.P Peelamedu</option>
                            <option data-value="S034">S034 - Senapathy Mtp</option>
                            <option data-value="S082">S082 - Shamad</option>
                            <option data-value="S038">S038 - Shanmugasundaram And Geetha</option>
                            <option data-value="S039">S039 - Shree Garudaa Finance</option>
                            <option data-value="S041">S041 - Shrini Softex</option>
                            <option data-value="S015">S015 - Sivasamy.N Rathinapuri</option>
                            <option data-value="S001">S001 - Solo</option>
                            <option data-value="S009">S009 - Sri Akshaya Finance</option>
                            <option data-value="S049">S049 - Sri Annai Finance</option>
                            <option data-value="S051">S051 - Sri Devi Amman Finance</option>
                            <option data-value="S079">S079 - Sri Kannagi Amman Finance</option>
                            <option data-value="S052">S052 - Sri Krishna Catering</option>
                            <option data-value="S054">S054 - Sri Parvathiamman Finance</option>
                            <option data-value="S060">S060 - Star Auto Finance</option>
                            <option data-value="S061">S061 - Subamangala Finance</option>
                            <option data-value="S062">S062 - Subramani - Enterprises</option>
                            <option data-value="S063">S063 - Subramani And Valliathal</option>
                            <option data-value="S065">S065 - Subramani Odaipatti</option>
                            <option data-value="S066">S066 - Subramaniam E.P.</option>
                            <option data-value="S078">S078 - Subramaniam Mudaliyar</option>
                            <option data-value="S047">S047 - Subramanian.M Kk Pudur</option>
                            <option data-value="S070">S070 - Sukumar Reliance Garden</option>
                            <option data-value="S071">S071 - Sumathi Koundampalayam</option>
                            <option data-value="S072">S072 - Surabi Auto Finance</option>
                            <option data-value="S075">S075 - Synthesis</option>
                            <option data-value="T001">T001 - Temporary - Appeal</option>
                            <option data-value="T003">T003 - Temporary - Others</option>
                            <option data-value="T011">T011 - Thangamani Contractor</option>
                            <option data-value="T006">T006 - Thangaraj And Banumathi</option>
                            <option data-value="T014">T014 - The C.P.N Finance</option>
                            <option data-value="U002">U002 - Uvaraja Singanallur</option>
                            <option data-value="V002">V002 - V.S.N.Finance</option>
                            <option data-value="V003">V003 - Vadivel And Sindhuja</option>
                            <option data-value="V005">V005 - Vellaiyan</option>
                            <option data-value="V001">V001 - Velusamy Teacher Annur</option>
                            <option data-value="V010">V010 - Venkatachalam Milkman</option>
                            <option data-value="V011">V011 - Venkatachalam.S Rathinapuri</option>
                            <option data-value="V014">V014 - Viduthalai Virumbi</option>
                            <option data-value="A016">A016 - A.S.P.Finance</option>
                            <option data-value="A004">A004 - Aditya Thirumana Mandapam</option>
                            <!-- ... (Include ALL your <option> entries exactly as in original) ... -->
                            <option data-value="A025">A025 - Arun Test</option>
                        </datalist>
                    </div>

                    <!-- Type -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditType">Type</label>
                        <select id="modalEditType" name="assessee_type" class="form-select" required="">
                            <option value="" selected="">Select Type</option>
                            <option value="I">I - Individual</option>
                            <option value="H">H - HUF</option>
                            <option value="F">F - Firm</option>
                            <option value="C">C - Company</option>
                            <option value="T">T - Trust</option>
                            <option value="A">A - AOP</option>
                            <option value="O">O - Others</option>
                            <option value="L">L - LLP</option>
                        </select>
                    </div>

                    <!-- Date of Birth / Formation -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Date of Birth / Formation</label>
                        <input type="text" name="dob" id="modalEditDOB" class="form-control hasDatepicker"
                            placeholder="Choose">
                    </div>

                    <!-- Mobile No -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditMobile">Mobile No</label>
                        <input type="text" id="modalEditMobile" name="mobile_no" class="form-control"
                            placeholder="Enter Mobile No" required="">
                    </div>

                    <!-- Email ID -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditEmail">Email ID</label>
                        <input type="email" id="modalEditEmail" name="email_id" class="form-control"
                            placeholder="Enter Email ID" required="">
                    </div>

                    <!-- Relationship Manager (Readonly) -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditRM">Relationship Manager</label>
                        <input type="text" id="modalEditRM" name="rel_ship_mngr" class="form-control"
                            value="admin@gmail.com" readonly="">
                    </div>

                    <!-- Category -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditCategory">Category</label>
                        <select id="modalEditCategory" name="category" class="form-select" required="">
                            <option value="" selected="">Select Type</option>
                            <option value="Regular">Regular</option>
                            <option value="Consulting">Consulting</option>
                        </select>
                    </div>

                    <!-- Buttons -->
                    <div class="col-12 text-center mt-4">
                        <button type="submit" class="btn btn-primary me-3 btn-with-icon"> Add </button>
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>

                    <!-- Hidden field for assessee ID (to identify which record to update) -->
                    <input type="hidden" name="assessee_id" id="modalEditAssesseeId" value="">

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
    $('#simpleTable').DataTable({
			"order": [], // Order on init. # is the column, starting at 0
			"pageLength": 25
		});
		
		$("div.dt-search").append('<a href="javascript:void(0);" class="download-excel btn " style="margin-left:10px; display:inline-flex; align-items:center; gap:5px;"><span class="prime--file-export"></span> Excel</a>');

    

});
</script>
@endsection