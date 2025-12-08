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
            <span class="fa-regular--handshake"></span> Loans Against Insurance Information
        </h5>
        <ul class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="#">Dashboard</a>
            </li>
            <li class="breadcrumb-item active">loans-against-insurance-information</li>
        </ul>
        

        
       
    </div>

    <!-- DataTable with Buttons -->
    <div class="card">
        <h4 class="mt-3 mb-0 text-center"> Selected Financial year: 2025 - 2026 </h4>
        

        <div class="p-30 pt-15">

            <div class="row justify-content-center gap-2 flex-nowrap">
                <div class="col-xl-5 col-12 card-border-box">

                    <h6 class="card-title text-md-start text-center align-items-center justify-content-between d-flex">
                        Loans Against Insurance 
                        <a href="https://huddleblogger.com/financials/edit_ewallet/1/1" class="btn btn-secondary waves-effect waves-light btn-success">
                                <i class="icon-base ti tabler-pencil"></i> Edit
                            </a>
                    </h6>

                    <div class="p-15">
                        <div class="card-body ewallet p-0">
                            <div class="thumbnail">
                                <div class="caption">

                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h4 class="mb-0 card-title-clamp">Tata AIG General Insurance Co. Ltd.</h4>
                                    </div>

                                    <div class="mb-2 info">
                                        <p><span>Policy Number: </span>121212</p>
                                        <p><span>Policy Holder Name: </span> ererer</p>
                                        <p><span>Date of availing: </span> 12-12-2025 </p>
                                        <p><span>Date of settlement:</span> 12-12-2025 </p>
                                        
                                    </div>
                                    
                                    
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    
                   

                </div>

                <!-- Statements -->
                <div class="col-xl-7 col-12 card-border-box">

                    <h6 class="card-title mb-30 text-md-start text-center w-100 justify-content-between align-items-center d-flex">
                     
                     
                     <div class="d-c-c ">
                          <span class="mi--list"></span>  Payment Receipts / Statements
                     </div> 
                        
                        <a href="#" class="btn btn-primary waves-effect waves-light lh-1" data-bs-toggle="modal" data-bs-target="#addStatementModal">
                            <span class="jam--plus"></span> Add
                        </a>
                    </h6>

                    <div class="card">
                        <div class="card-datatable table-responsive pt-0">
                            <table class="table table-bordered table-hover" id="simpleTable" width="100%">
                                <thead>
                                    <tr>
                                      
                                        <th>Period</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                            
                                <tbody>
                            
                                    <tr>
                                        
                                        <td>photo.png</td>
                                        <td class="actions">
                                       
                                             
                                               
                                               
                            
                                               <ul class="list-inline m-0">

                                                        
                                                        <li class="list-inline-item">
                                                            <button type="button" class="btn px-0 waves-effect waves-light editStatementBtn"  data-finyear="2025 - 26" data-bs-toggle="modal" data-bs-target="#editStatementModal">
                                                                <i class="icon-base ti tabler-pencil"></i>
                                                            </button>
                                                        </li>

                                                        
                                                        <li class="list-inline-item">
                                                            <button type="button" class="btn px-0 waves-effect waves-light viewDocsBtn"  data-finyear="2025 - 26" data-bs-toggle="modal" data-bs-target="#transactionDoc">
                                                                <span class="streamline-plump--email-attachment-document"></span>
                                                            </button>
                                                        </li>
                                                    </ul>
                                               
                                        </td>
                                    </tr>
                            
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
<div class="modal fade" id="addStatementModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-simple modal-edit-user">
        <div class="modal-content">
            <h4 class="modal-title">Add Statement Details</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
           

            <!-- Body -->
            <div class="modal-body">

                <form action="https://sigmadigitec.in/finsync/Transactions/Loan_ins_statements/add_loan_ins_statement/"
                      method="post" enctype="multipart/form-data">

                    <input type="hidden" name="assessee_id" value="691">
                    <input type="hidden" name="loans_on_insurance_sys_id" value="157">

                    <!-- Financial Year -->
                    <div class="row align-items-center mb-3">
                        <label class="form-label">Financial Year</label>
                        <div class="col-md-6">
                            
                            
                            <input type="text" class="form-control" value="2025 - 26" readonly>
                        </div>

                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="chkPassport" name="is_prior" value="1">
                                <label class="form-check-label" for="chkPassport">For Previous Year</label>
                            </div>
                        </div>
                    </div>

                    <!-- Choose Period(s) -->
                    <div class="form-group d-flex w-100 justify-content-between align-items-center mt-4 mb-1">
                        <label class="form-label">Choose Period(s)</label>

                        <!-- Check All -->
                        <div class="form-check check-all">
                            <input type="checkbox" id="checkAll" class="form-check-input">
                            <label for="checkAll" class="form-check-label"><b>Check All</b></label>
                        </div>
                    </div>

                    <div class="row g-3 pl-5 mb-4  months-container">

                        <!-- Example month checkbox (add all your months here) -->
                        <div class="form-check col-4">
                            <input class="form-check-input period-check" id="nov" type="checkbox"
                                   name="period[][name]" value="November">
                            <label class="form-check-label" for="nov">November</label>
                        </div>
                        <div class="form-check col-4">
                            <input class="form-check-input period-check" id="nov" type="checkbox"
                                   name="period[][name]" value="November">
                            <label class="form-check-label" for="nov">December</label>
                        </div>
                        <div class="form-check col-4">
                            <input class="form-check-input period-check" id="nov" type="checkbox"
                                   name="period[][name]" value="November">
                            <label class="form-check-label" for="nov">January</label>
                        </div>
                        <div class="form-check col-4">
                            <input class="form-check-input period-check" id="nov" type="checkbox"
                                   name="period[][name]" value="November">
                            <label class="form-check-label" for="nov">February</label>
                        </div>
                        <div class="form-check col-4">
                            <input class="form-check-input period-check" id="nov" type="checkbox"
                                   name="period[][name]" value="November">
                            <label class="form-check-label" for="nov">March</label>
                        </div>
                    </div>

                    <!-- Previous Year Description -->
                    <div class="prior_yr_text mb-4" style="display:none;">
                        <label class="form-label">Description</label>
                        <input type="text" class="form-control prior_yr_text_val" name="desc">
                    </div>

                    <!-- Term Custom (From/To) -->
                    <div id="term_custom" style="display:none;">
                        <div class="form-group mb-3">
                            <label>From</label>
                            <input type="text" class="form-control transaction_date" id="datepicker1" name="start">
                        </div>
                        <div class="form-group mb-3">
                            <label>To</label>
                            <input type="text" class="form-control transaction_date" id="datepicker2" name="end">
                        </div>

                        <input type="hidden" id="datepicker5" value="12/11/2025">
                        <input type="hidden" id="datepicker6" value="30/11/2025">
                    </div>

                    <!-- File Upload With Add More -->
                    <div class="mb-3 mt-4">
                        <div class="d-flex justify-content-between mb-2">
                            <label class="form-label d-flex flex-column">
                                Add Documents
                                <small class="text-muted green">Allowed: jpg, png, xls, xlsx, csv, pdf, txt (max 5MB)</small>
                            </label>
                            <button type="button" class="btn btn-primary btn-sm mt-2 waves-effect waves-light" id="add-more-docs">
                            + Add More
                        </button>

                            
                        </div>

                        <div id="file-input-container">
                            <div class="input-group mb-2 file-row">
                                <input type="file" name="userfile[]" class="form-control">
                                <button type="button" class="btn btn-danger remove-file-btn waves-effect waves-light"
                                        style="display:none;">Remove</button>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="modal-footer d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
<div class="modal fade" id="editStatementModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-simple modal-edit-user">
        <div class="modal-content">

            <!-- Header -->
       
                <h4 class="modal-title">Edit Statement Details</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         

            <!-- Body -->
            <div class="modal-body">

                <form action="https://sigmadigitec.in/finsync/Transactions/Loan_ins_statements/edit_loan_ins_statement/" 
                      method="post" enctype="multipart/form-data">

                    <input type="hidden" name="assessee_id" class="assessee_id" value="691">
                    <input type="hidden" name="loans_on_insurance_sys_id" class="bank_acc_id" value="157">
                    <input type="hidden" name="loan_ins_statement_id" class="bank_acc_statement_id" value="177">
                    <input type="hidden" name="is_prior" class="is_prior" value="1">

                    <!-- Financial Year -->
                    <div class="mb-3">
                        <label class="form-label">Financial Year</label>
                        <input type="text" class="form-control" value="2025 - 26" name="fin_year" readonly>
                    </div>

                    <!-- Choose Period(s) -->
                    <div class="curr_yr_months_edit" style="display:none;">
                        <label class="form-label">Choose Period(s)</label>

                        <div class="row g-2">

                            <!-- April -->
                            <div class="col-4">
                                <input class="form-check-input cus_chkbox" id="edit_apr" type="checkbox" name="period[][name]" value="April" style="display:none;">
                                <label class="form-check-label" id="lab_edit_apr" for="edit_apr" style="display:none;">April</label>
                            </div>

                            <!-- May -->
                            <div class="col-4">
                                <input class="form-check-input cus_chkbox" id="edit_may" type="checkbox" name="period[][name]" value="May" style="display:none;">
                                <label class="form-check-label" id="lab_edit_may" for="edit_may" style="display:none;">May</label>
                            </div>

                            <!-- June -->
                            <div class="col-4">
                                <input class="form-check-input cus_chkbox" id="edit_jun" type="checkbox" name="period[][name]" value="June" style="display:none;">
                                <label class="form-check-label" id="lab_edit_jun" for="edit_jun" style="display:none;">June</label>
                            </div>

                            <!-- July -->
                            <div class="col-4">
                                <input class="form-check-input cus_chkbox" id="edit_jul" type="checkbox" name="period[][name]" value="July" style="display:none;">
                                <label class="form-check-label" id="lab_edit_jul" for="edit_jul" style="display:none;">July</label>
                            </div>

                            <!-- August -->
                            <div class="col-4">
                                <input class="form-check-input cus_chkbox" id="edit_aug" type="checkbox" name="period[][name]" value="August" style="display:none;">
                                <label class="form-check-label" id="lab_edit_aug" for="edit_aug" style="display:none;">August</label>
                            </div>

                            <!-- September -->
                            <div class="col-4">
                                <input class="form-check-input cus_chkbox" id="edit_sep" type="checkbox" name="period[][name]" value="September" style="display:none;">
                                <label class="form-check-label" id="lab_edit_sep" for="edit_sep" style="display:none;">September</label>
                            </div>

                            <!-- October -->
                            <div class="col-4">
                                <input class="form-check-input cus_chkbox" id="edit_oct" type="checkbox" name="period[][name]" value="October" style="display:none;">
                                <label class="form-check-label" id="lab_edit_oct" for="edit_oct" style="display:none;">October</label>
                            </div>

                            <!-- November -->
                            <div class="col-4">
                                <input class="form-check-input cus_chkbox" id="edit_nov" type="checkbox" name="period[][name]" value="November">
                                <label class="form-check-label" id="lab_edit_nov" for="edit_nov">November</label>
                            </div>

                            <!-- December -->
                            <div class="col-4">
                                <input class="form-check-input cus_chkbox" id="edit_dec" type="checkbox" name="period[][name]" value="December" style="display:none;">
                                <label class="form-check-label" id="lab_edit_dec" for="edit_dec" style="display:none;">December</label>
                            </div>

                            <!-- January -->
                            <div class="col-4">
                                <input class="form-check-input cus_chkbox" id="edit_jan" type="checkbox" name="period[][name]" value="January" style="display:none;">
                                <label class="form-check-label" id="lab_edit_jan" for="edit_jan" style="display:none;">January</label>
                            </div>

                            <!-- February -->
                            <div class="col-4">
                                <input class="form-check-input cus_chkbox" id="edit_feb" type="checkbox" name="period[][name]" value="February" style="display:none;">
                                <label class="form-check-label" id="lab_edit_feb" for="edit_feb" style="display:none;">February</label>
                            </div>

                            <!-- March -->
                            <div class="col-4">
                                <input class="form-check-input cus_chkbox" id="edit_mar" type="checkbox" name="period[][name]" value="March" style="display:none;">
                                <label class="form-check-label" id="lab_edit_mar" for="edit_mar" style="display:none;">March</label>
                            </div>

                        </div>
                    </div>

                    <!-- Description -->
                    <div class="prior_yr_text_edit mt-3">
                        <label class="form-label">Description</label>
                        <input type="text" class="form-control desc" name="desc" required>
                    </div>

                    <!-- Custom Term -->
                    <div id="term_custom2" style="display:none;" class="mt-3">

                        <label class="form-label">From</label>
                        <input type="text" class="form-control start_date" id="datepicker3" name="start">

                        <label class="form-label mt-2">To</label>
                        <input type="text" class="form-control end_date" id="datepicker4" name="end">

                        <input type="hidden" id="datepicker7" value="12/11/2025">
                        <input type="hidden" id="datepicker8" value="30/11/2025">

                    </div>

                </form>

            </div>

            <!-- Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                <button id="edit_valid_btn" type="submit" class="btn btn-primary">Submit</button>
            </div>

        </div>
    </div>
</div>
  <div class="modal fade" id="transactionDoc" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">

                <div class="modal-header" style="padding: 20px 25px;background: #7367f0">
                    <h5 class="modal-title text-white">Transaction Documents</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <!-- Financial Year Display -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Financial Year</label>
                        <div class="form-control bg-light" style="background-color: #f0f0f0 !important; cursor: default;">
                            2024- 2025
                        </div>
                    </div>
                    <form id="addDocForm" enctype="multipart/form-data" class="mt-2">
                     
                        <input type="hidden" id="statement_id_for_docs" name="ewallet_statement_id" value="">
                        <input type="hidden" id="statement_fin_year" name="financial_year" value="">
                        
                        
                        
                         <div class="mb-3 mt-5">
                                <div class="d-flex  justify-content-between mb-2">
                                    
                                 <label class="form-label d-flex flex-column ">Attachment <small class="text-muted green">Allowed: jpg, png, xls, xlsx, csv, pdf, txt (max 2MB each)</small></label>
                                 <button type="button" class="btn btn-primary btn-sm mt-2 waves-effect waves-light" id="add-more-docs">
                            + Add More
                        </button>
                                </div>
                              	
        						<div id="doc-file-input-container">
        							<div class="file-row">
        							    
        								
        								<input  type="file" name="userfile[]" class="form-control" id="userfile1" name="userfile[]" onchange="validateImage(this,'userfile1'); " accept="image/*,.xls,.xlsx,.csv,.pdf,.txt" multiple>
        								
        							</div>
        						</div>
						
                       					
                          </div>
                        
                        
                        
                        
                        
                        <!--<div id="doc-file-input-container">-->
                        <!--    <div class="input-group mb-2 file-row">-->
                        <!--        <input type="file" name="userfile[]" class="form-control"-->
                        <!--            accept="image/*,.xls,.xlsx,.csv,.pdf,.txt" multiple>-->
                        <!--        <button type="button" class="btn btn-danger remove-file-btn"-->
                        <!--            style="display:none;">Remove</button>-->
                        <!--    </div>-->
                        <!--</div>-->

                        <!--<button type="button" class="btn btn-primary btn-sm mt-2" id="add-more-docs">-->
                        <!--    + Add More-->
                        <!--</button>-->

                        <!--<small class="text-muted d-block mt-1">Allowed: jpg, png, xls, xlsx, csv, pdf, txt (max 2MB-->
                        <!--    each)</small>-->
                        <div id="addDocAck" class="mt-2"></div>
                        <button type="submit" class="btn btn-success  mt-1 mb-5">Upload Document(s)</button>
                    </form>
                    
                    


                    <div id="documentListArea" class="card-border-box mt-3">
                              <h6 class="card-title mb-30 text-md-start text-center  d-flex">
                                        <span class="d-flex align-items-center gap-1"><span class="mi--list"></span> Statements<span>
                                    </span></span></h6>
                                <table class="table noborder-table doc-table mb-0">
                                    
                                    <tbody>
                            
                                    <tr>
                                        <td>
                                            <a href="/storage/e_wallet_docs/1763966895_6923ffaf9e6c3_photo.png" target="_blank" class="text-decoration-none">
                                                <i class="fa fa-file-pdf me-1" style="color: red;"></i>
                                                1763966895_6923ffaf9e6c3_photo.png
                                            </a>
                                        </td>
                                        <td>
                                            <button class="btn btn-danger w-max-c deleteDocBtn" data-id="52" data-title="1763966895_6923ffaf9e6c3_photo.png">
                                                Remove
                                            </button>
                                        </td>
                                    </tr>
                            
                                    <tr>
                                        <td>
                                            <a href="/storage/e_wallet_docs/1763966895_6923ffaf9e6c3_photo.png" target="_blank" class="text-decoration-none">
                                                <i class="fa fa-file-pdf me-1" style="color: red;"></i>
                                                1763966895_6923ffaf9e6c3_photo.png
                                            </a>
                                        </td>
                                        <td>
                                            <button class="btn btn-danger w-max-c deleteDocBtn" data-id="52" data-title="1763966895_6923ffaf9e6c3_photo.png">
                                                Remove
                                            </button>
                                        </td>
                                    </tr>
                                    
                                    </tbody></table>
                                    
                        </div>

              
                    
                
                    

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
 
 <script>$(document).ready(function () {
    $('#simpleTable').DataTable({
			"order": [], 
			"pageLength": 25
		});
    
    
    		
   	

});</script>


@endsection