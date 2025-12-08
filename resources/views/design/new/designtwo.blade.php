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
            <span class="fa-regular--handshake"></span>Life Insurance Details
        </h5>
        <ul class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="#">Dashboard</a>
            </li>
            <li class="breadcrumb-item active">life-insurance-details</li>
        </ul>
    </div>

    <!-- DataTable with Buttons -->
    <div class="card">
        

        <div class="p-30 pt-15">

            <div class="row justify-content-center gap-2 flex-nowrap">
                <div class="col-xl-5 col-12 card-border-box">

                    <h6 class="card-title text-md-start text-center align-items-center justify-content-between d-flex">
                        Life Insurance 
                        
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
                                        <p><span>Sum assured: </span> 121212 </p>
                                        <p><span>Premium Amount:</span> 12</p>
                                        <p><span>Premium Frequency:</span>  Quarterly</p>
                                        <p><span>To:</span> 31/03/2025</p>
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
                                           
                                                <i class="icon-base ti tabler-trash"></i>
                                               
                                               
                            
                                               
                                               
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
                <h4>Add Life Insurance Documents</h4>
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