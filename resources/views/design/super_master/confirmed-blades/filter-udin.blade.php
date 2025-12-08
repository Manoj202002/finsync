@extends('layouts.theme')
@section('styles')
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
	<!-- Row Group CSS -->
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css') }}" />
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/@form-validation/form-validation.css') }}" />
	
	

@endsection
@section('content')

        
<div class="container-xxl flex-grow-1 container-p-y">
    
    <div class="d-flex justify-content-between align-items-center bd-container">
        
        <div class="d-flex justify-content-between align-items-center flex-column">
            <h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex">
            <span class="proicons--bank icon"></span> UDIN Tracker Information
          </h5>
          <ul class="breadcrumb mt-1">
            <li class="breadcrumb-item">
              <a href="https://sigmadigitec.in/finsync/home/">Dashboard</a>
            </li>
            <li class="breadcrumb-item active">udin-tracker-information</li>
          </ul>
        </div>
        <button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#addUdin" style="margin-left:10px">Add</button>
      
    </div>


 <button class="btn btn-primary btn-ontop-filter" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasTop" aria-controls="offcanvasTop">Filter</button>
  <!-- DataTable with Buttons -->
  <div class="card">
      
      
     
    

    <!-- Table -->
    <div class="card-datatable table-responsive pt-0">
      <table class="datatables-basi table table-hover" id="simpleTable">
  <thead>
    <tr>
      <th>E-mail of user who created UDIN</th>
      <th>Name of Partner</th>
      <th>UDIN</th>
      <th>UDIN Generation Date</th>
      <th>Client Code</th>
      <th>Client Name</th>
      <th>Document Type</th>
      <th>Nature of report/certificate</th>
      <th>Date of report/certificate</th>
      <th>Date of revocation (if revoked)</th>
      <th>E-mail ID of person who revoked UDIN</th>
      <th>UDIN Creation - Updation Date</th>
      <th>UDIN Revocation - Updation Date</th>
      <th>Action</th>
    </tr>
  </thead>

  <tbody>
    

    <tr>
      <td>priya.s@xyz.com</td>
      <td>Priya S</td>
      <td>20023194CCCCCX6789</td>
      <td>12/07/2022</td>
      <td>S043-F-010</td>
      <td>Greenfields Agro</td>
      <td>Tax Audit</td>
      <td>Tax Audit Report for FY 2021-22 - Greenfields Agro</td>
      <td>01/07/2022</td>
      <td>15/08/2022</td>
      <td>revoker@xyz.com</td>
      <td>12/07/2022</td>
      <td>15/08/2022</td>
      <td class="actions">
        <ul class="list-unstyled mb-0">
   
          <li><button type="button" class="btn px-0 waves-effect waves-light item-edit" data-bs-toggle="modal" data-bs-target="#editUdin"><i class="icon-base ti tabler-pencil"></i> </button></li>
        </ul>
      </td>
    </tr>

   
  </tbody>
</table>

    </div>

  </div>

  <hr class="my-12" />
</div>

<!--filter - top-->

<div class="offcanvas offcanvas-top" tabindex="-1" id="offcanvasTop" aria-labelledby="offcanvasTopLabel">
  <div class="offcanvas-header p-0">
    
    
  </div>

  <div class="offcanvas-body ">
      <div class="container">
          
         
          
          <form class="row g-4">

      <!-- User who created -->
      <div class="col-md-3">
        <label class="form-label">User who created</label>
        <select class="form-control" id="who_create">
          <option value="">All</option>
        </select>
      </div>

      <!-- Partner -->
      <div class="col-md-3">
        <label class="form-label">Partner</label>
        <select class="form-control" id="partner">
          <option value="">All</option>
        </select>
      </div>

      <!-- Select Field -->
      <div class="col-md-3">
        <label class="form-label">Search Date Range In</label>
        <select class="form-control" id="select">
          <option>Select</option>
          <option value="3">UDIN Generation Date</option>
          <option value="8">Date of report/certificate</option>
          <option value="9">Date of revocation, if revoked</option>
          <option value="11">UDIN Creation - Updation Date</option>
          <option value="12">UDIN Revocation - Updation Date</option>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">User who revoked</label>
        <select class="form-control" id="who_revoked">
          <option value="">All</option>
        </select>
      </div>

      <!-- From Date -->
      <div class="col-md-3">
        <label class="form-label">From</label>
        <input type="text" class="form-control" id="datepicker_from" readonly>
      </div>

      <!-- To Date -->
      <div class="col-md-3">
        <label class="form-label">To</label>
        <input type="text" class="form-control" id="datepicker_to" readonly>
      </div>
      <div class="col-md-6 d-flex align-items-end justify-content-start gap-4">
       
          <button type="button" class="btn btn-success waves-effect waves-light">Search UDIN</button>
           <button type="button" class="btn btn-warning waves-effect waves-light "  >Reset Filter</button>
          <button  type="button" class="btn btn-danger waves-effect waves-light"   data-bs-dismiss="offcanvas">Hide Filter</button>
      </div>

      <!-- User who revoked -->
      

      
    </form>
      </div>

    

  </div>
</div>
	


<div class="modal fade" id="addUdin" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-simple modal-edit-user">
    <div class="modal-content">

      <div >
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <h4>Add UDIN</h4>
        
      </div>

      <div class="modal-body">

        <form action="https://sigmadigitec.in/finsync/udin_tracker/udin_trkr_add/"
              class="row g-6"
              enctype="multipart/form-data"
              method="post"
              accept-charset="utf-8">

          <!-- Email -->
          <div class="col-6">
            <label class="form-label">E-mail of User who created UDIN</label>
            <input class="form-control" name="email_udin_create" value="admin@gmail.com" readonly>
          </div>

          <!-- Partner Name -->
          <div class="col-6">
            <label class="form-label">Name of Partner</label>
            <select class="form-select" name="parner_name" required>
              <option value="">Select</option>
              <option value="K. S. Palanisamy">K. S. Palanisamy</option>
              <option value="V. Ramnath">V. Ramnath</option>
              <option value="P. Arvind Kumar">P. Arvind Kumar</option>
              <option value="R. Siva Pranesh">R. Siva Pranesh</option>
            </select>
          </div>

          <!-- UDIN -->
          <div class="col-12">
            <label class="form-label">UDIN</label>
            <input class="form-control" name="udin" type="text"
                   required minlength="18" maxlength="18" autocomplete="off">
          </div>

          <!-- UDIN Generation Date -->
          <div class="col-12">
            <label class="form-label">UDIN Generation Date</label>
            <input class="form-control req_readonly hasDatepicker"
                    
                   id="datepicker"
                   name="udin_gen_date"
                   type="text"
                   required autocomplete="off">
          </div>

          <!-- Client Name -->
          <div class="col-6">
            <label class="form-label">Client Name & ID</label>
            <input class="form-control" list="assessee"
                   id="myinput"
                   name="client_name"
                   oninput="onInput()"
                   required>

            <datalist id="assessee">
              <option value="Selladurai.N - C19030149">
              <option value="P. Mahendran - C19230444">
              <option value="Sri Balaji Solar Energy Pvt Ltd - C19230445">
              <option value="CPI40 POY S POY AND VALPARAI TK PUBLIC SERVANTS CO OPTHRIFTANDCREDIT SOCLTD - C19230446">
              <option value="V Sudhakar - C19230447">
              <option value="Nandhi Farms Land Owners Association - C19230448">
              <option value="P Subramani - C19230449">
              <option value="Flowtech Poly Products Private Limited - C19230450">
              <option value="Flow Tech Power - C19230451">
              <option value="V24 TECHNOLOGIES LLP - C19230452">
              <option value="Raja - C19230453">
            </datalist>
          </div>

          <!-- Document Type -->
          <div class="col-6">
            <label class="form-label">Document Type</label>
            <select class="form-select" name="doc_type" required>
              <option value="">Select</option>
              <option value="Certificates">Certificates</option>
              <option value="GST and Tax Audit">GST and Tax Audit</option>
              <option value="Audit and Assurance Functions">Audit and Assurance Functions</option>
            </select>
          </div>

          <!-- Nature of Report -->
          <div class="col-12">
            <label class="form-label">Nature of report/certificate</label>
            <input class="form-control" name="nature_of_report" type="text" required>
          </div>

          <!-- Date of Report -->
          <div class="col-12">
            <label class="form-label">Date of report/certificate</label>
            <input class="form-control req_readonly hasDatepicker"
                    
                   id="datepicker1"
                   name="date_of_report"
                   type="text"
                   required autocomplete="off">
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





<div class="modal fade" id="editUdin" tabindex="-1" aria-hidden="true" role="dialog">
  <div class="modal-dialog modal-lg modal-simple modal-edit-user">
    <div class="modal-content">

      <div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <h4>Edit UDIN</h4>
      </div>

      <div class="modal-body">

        <form action="https://sigmadigitec.in/finsync/udin_tracker/udin_trkr_edit/" 
              class="row g-6" enctype="multipart/form-data" method="post" accept-charset="utf-8">

          <!-- Hidden fields -->
          <input type="hidden" class="udin_id" name="id">
          <input type="hidden" class="revoke_date" name="pre_revoke_date">
          <input type="hidden" class="parner_name" name="pre_parner_name">
          <input type="hidden" class="udin" name="pre_udin">
          <input type="hidden" class="udin_gen_date" name="pre_udin_gen_date">
          <input type="hidden" class="client_name" name="pre_client_name">
          <input type="hidden" class="doc_type" name="pre_doc_type">
          <input type="hidden" class="nature_of_report" name="pre_nature_of_report">
          <input type="hidden" class="date_of_report" name="pre_date_of_report">
          <input type="hidden" class="pre_revoke_email" name="pre_revoke_email">

          <!-- Email -->
          <div class="col-6">
            <label class="form-label">E-mail of User who created UDIN</label>
            <input class="form-control email_udin_create" name="email_udin_create" readonly>
          </div>

          <!-- Partner Name -->
          <div class="col-6">
            <label class="form-label">Name of Partner</label>
            <select class="form-select parner_name" name="parner_name" required>
              <option value="">Select</option>
              <option value="K. S. Palanisamy">K. S. Palanisamy</option>
              <option value="V. Ramnath">V. Ramnath</option>
              <option value="P. Arvind Kumar">P. Arvind Kumar</option>
              <option value="R. Siva Pranesh">R. Siva Pranesh</option>
            </select>
          </div>

          <!-- UDIN -->
          <div class="col-12">
            <label class="form-label">UDIN</label>
            <input class="form-control udin" name="udin" type="text" required minlength="18" maxlength="18" autocomplete="off">
          </div>

          <!-- UDIN Generation Date -->
          <div class="col-12">
            <label class="form-label">UDIN Generation Date</label>
            <input class="form-control req_readonly hasDatepicker udin_gen_date"
                   id="edit_datepicker"
                    
                   name="udin_gen_date"
                   type="text" required autocomplete="off">
          </div>

          <!-- Client Name -->
          <div class="col-6">
            <label class="form-label">Client Name &amp; ID</label>
            <input class="form-control client_name"
                   list="assessee_edit"
                   id="myinput_edit"
                   name="client_name"
                   oninput="onInputEdit()"
                   required readonly>

            <datalist id="assessee_edit">
              <option value="Selladurai.N - C19030149"></option>
              <option value="Selvi.S - C19030150"></option>
            </datalist>
          </div>

          <!-- Document Type -->
          <div class="col-6">
            <label class="form-label">Document Type</label>
            <select class="form-select doc_type" name="doc_type" required>
              <option value="">Select</option>
              <option value="Certificates">Certificates</option>
              <option value="GST and Tax Audit">GST and Tax Audit</option>
              <option value="Audit and Assurance Functions">Audit and Assurance Functions</option>
            </select>
          </div>

          <!-- Nature of Report -->
          <div class="col-12">
            <label class="form-label">Nature of report/certificate</label>
            <input class="form-control nature_of_report" name="nature_of_report" type="text" required>
          </div>

          <!-- Date of Report -->
          <div class="col-6">
            <label class="form-label">Date of report/certificate</label>
            <input class="form-control req_readonly hasDatepicker date_of_report"
                   id="edit_datepicker1"
                    
                   name="date_of_report"
                   type="text" required autocomplete="off">
          </div>

          <!-- Date of Revocation -->
          <div class="col-6">
            <label class="form-label">Date of revocation (if revoked)</label>
            <input class="form-control req_readonly hasDatepicker revoke_date"
                   id="edit_datepicker2"
                    
                   name="revoke_date"
                   type="text" autocomplete="off">
          </div>

          <!-- Revoked By -->
          <div class="col-12">
            <label class="form-label">E-mail ID of person who revoked UDIN</label>
            <input class="form-control revoke_email_dis" name="revoke_email" readonly disabled>
          </div>

          <!-- Buttons -->
          <div class="col-12 text-center mt-4">
            <button type="submit" class="btn btn-primary me-3 waves-effect waves-light myvalidate">Submit</button>
            <button type="button" class="btn btn-label-secondary waves-effect" data-bs-dismiss="modal">Cancel</button>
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
document.addEventListener("DOMContentLoaded", function () {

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

  /** -------------------------
   * ADD UDIN Modal Datepickers
   * ------------------------- **/
  attachPicker("#datepicker");       // UDIN Generation Date (Add)
  attachPicker("#datepicker1");      // Date of Report (Add)

  /** -------------------------
   * EDIT UDIN Modal Datepickers
   * ------------------------- **/
  attachPicker("#edit_datepicker");   // UDIN Generation Date (Edit)
  attachPicker("#edit_datepicker1");  // Date of Report (Edit)
  attachPicker("#edit_datepicker2");  // Date of Revocation (Edit)

  /** -------------------------
   * OFFCANVAS FILTER Datepickers
   * ------------------------- **/
  attachPicker("#datepicker_from");
  attachPicker("#datepicker_to");

});
</script>


@endsection