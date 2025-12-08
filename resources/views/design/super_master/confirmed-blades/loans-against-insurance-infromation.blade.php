@extends('layouts.theme')

@section('styles')
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
	<!-- Row Group CSS -->
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css') }}" />
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/@form-validation/form-validation.css') }}" />
@endsection
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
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
        

        <div class="p-30 pt-15">

            <div class="row justify-content-center gap-2 flex-nowrap">
                <div class="col-xl-5 col-12 card-border-box">

                    <h6 class="card-title text-md-start text-center align-items-center justify-content-between d-flex">
                        Loans Against Insurance 
                        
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
                    
                    <h6 class="card-title mb-30 text-md-start text-center align-items-center justify-content-between d-flex">
                        Premium Receipts / Statements 
                        
                    </h6>
                    
                    <a href="#" class="btn btn-primary waves-effect waves-light m-20">
                             Attach / View
                        </a>

                </div>

                <!-- Statements -->
                <div class="col-xl-7 col-12 card-border-box">

                    <h6 class="card-title mb-30 text-md-start text-center w-100 justify-content-between align-items-center d-flex">
                     
                     
                     <div class="d-c-c ">
                          <span class="mi--list"></span> Master Documents
                     </div> 
                        
                        <a href="#" class="btn btn-primary waves-effect waves-light lh-1" data-bs-toggle="modal" data-bs-target="#addInDoc">
                            <span class="jam--plus"></span> Add
                        </a>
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
                            
                                    <tr>
                                        <td>Policy Doc</td>
                                        <td>photo.png</td>
                                        <td class="actions">
                                             <span class="material-symbols--download-rounded"></span>
                                           
                                               <button type="button" 
        class="btn px-0 waves-effect waves-light item-delete"

        data-bs-toggle="modal"
        data-bs-target="#deleteConfirmModal">
    <i class="icon-base ti tabler-trash"></i>
</button>
                                               
                                               
                            
                                               
                                               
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
                <form action="https://sigmadigitec.in/finsync/insurance/life_ins_doc_upload/" 
                      enctype="multipart/form-data" method="post" class="row g-6">

                    <input type="hidden" value="691" name="assessee_id">
                    <input type="hidden" value="1305" name="life_insurance_sys_id">

                    <!-- Select Type -->
                    <div class="col-12">
                        <label class="form-label">Select Type</label>
                        <select id="life_ins_doc_type" name="life_ins_doc_type" class="form-control" required>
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
                        <input type="file" class="form-control" id="userfile" name="userfile" size="20">
                    </div>

                    

                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer d-flex justify-content-center">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>

        </div>
    </div>
</div>

<!-- DELETE MODAL (STATIC) -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-simple modal-dialog-centered">
    <div class="modal-content">
      
      <div class="modal-body text-center">
        
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

        <div class="mb-4">
          <h5 class="mb-2 text-danger">Confirm Deletion</h5>
          <p>Are you sure you want to delete this item?</p>
        </div>

        <form id="deleteForm" action="delete-url-here" method="POST">
          
          <!-- REMOVE Laravel tokens -->
          <!-- Nothing dynamic here, pure static form -->
        <div class="d-flex align-items-center justify-content-center gap-4">
            <button type="submit" class="btn btn-danger">Delete</button>
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
            Cancel
          </button>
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


@endsection