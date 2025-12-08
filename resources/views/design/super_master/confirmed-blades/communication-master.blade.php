@extends('layouts.theme')
@section('styles')
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
	<!-- Row Group CSS -->
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css') }}" />
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/@form-validation/form-validation.css') }}" />
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/select2/select2.css') }}" />
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.css') }}" />
	

@endsection
@section('content')
	<div class="container-xxl flex-grow-1 container-p-y">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-item-center bd-container">
        
         <div class="d-flex justify-content-between align-item-center flex-column gap-1"> 
             <h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex">
                <span class="proicons--bank icon"></span>   Communication Master Information
            </h5>
    
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Super Master</a></li>
                <li class="breadcrumb-item active">communication-master-information</li>
            </ul>
         </div>
          <div class="d-flex justify-content-between gap-5 align-items-center"> 
          <button data-bs-toggle="modal" data-bs-target="#sendUpdates" type="button" class="btn btn-warning waves-effect waves-light"  >Send Updates</button>
          <button type="button" class="btn btn-primary waves-effect waves-light" >View Records</button>
          <button data-bs-toggle="modal" data-bs-target="#addMail" type="button" class="btn btn-primary waves-effect waves-light"  >Add Email</button>
          </div>
         
         
        
    </div>

    
    <div class="card">
    <div class="card-datatable table-responsive text-nowrap ">
        <table id="fixedColumnTable" class="table " >
            <thead>
                <tr>
                    <th>E-mail ID</th>
                    <th>Whatsapp Number</th>
                    <th>Subscriber Name</th>
                    <th>Entity Name</th>
                    <th>General Updates</th>
                    <th>Budget Updates</th>
                    <th>Corporate Law Updates</th>
                    <th>IT Updates</th>
                    <th>TDS Updates</th>
                    <th>GST Updates</th>
                    <th>Fin Sector Updates</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>karthik.firm@gmail.com</td>
                    <td>9812345678</td>
                    <td>Karthik S</td>
                    <td>KS Financials</td>
                    <td>Yes</td><td>No</td><td>No</td><td>Yes</td><td>Yes</td><td>No</td><td>No</td>
                    <td class="actions">
                        <a href="javascript:;" class="btn btn-icon item-edit"
                           data-id="1" data-bs-toggle="modal" data-bs-target="#editMail">
                            <i class="icon-base ti tabler-pencil"></i>
                        </a>
                        <a class="btn delete-btn btn-icon item-delete"
                           data-bs-toggle="modal" data-bs-target="#deleteConfirmModal">
                            <i class="icon-base ti tabler-trash"></i>
                        </a>
                    </td>
                </tr>
                <tr>
                    <td>karthik.firm@gmail.com</td>
                    <td>9812345678</td>
                    <td>Karthik S</td>
                    <td>KS Financials</td>
                    <td>Yes</td><td>No</td><td>No</td><td>Yes</td><td>Yes</td><td>No</td><td>No</td>
                    <td class="actions">
                        <a href="javascript:;" class="btn btn-icon item-edit"
                           data-id="1" data-bs-toggle="modal" data-bs-target="#editMail">
                            <i class="icon-base ti tabler-pencil"></i>
                        </a>
                        <a class="btn delete-btn btn-icon item-delete"
                           data-bs-toggle="modal" data-bs-target="#deleteConfirmModal">
                            <i class="icon-base ti tabler-trash"></i>
                        </a>
                    </td>
                </tr>
                <tr>
                    <td>karthik.firm@gmail.com</td>
                    <td>9812345678</td>
                    <td>Karthik S</td>
                    <td>KS Financials</td>
                    <td>Yes</td><td>No</td><td>No</td><td>Yes</td><td>Yes</td><td>No</td><td>No</td>
                    <td class="actions">
                        <a href="javascript:;" class="btn btn-icon item-edit"
                           data-id="1" data-bs-toggle="modal" data-bs-target="#editMail">
                            <i class="icon-base ti tabler-pencil"></i>
                        </a>
                        <a class="btn delete-btn btn-icon item-delete"
                           data-bs-toggle="modal" data-bs-target="#deleteConfirmModal">
                            <i class="icon-base ti tabler-trash"></i>
                        </a>
                    </td>
                </tr>
                <tr>
                    <td>karthik.firm@gmail.com</td>
                    <td>9812345678</td>
                    <td>Karthik S</td>
                    <td>KS Financials</td>
                    <td>Yes</td><td>No</td><td>No</td><td>Yes</td><td>Yes</td><td>No</td><td>No</td>
                    <td class="actions">
                        <a href="javascript:;" class="btn btn-icon item-edit"
                           data-id="1" data-bs-toggle="modal" data-bs-target="#editMail">
                            <i class="icon-base ti tabler-pencil"></i>
                        </a>
                        <a class="btn delete-btn btn-icon item-delete"
                           data-bs-toggle="modal" data-bs-target="#deleteConfirmModal">
                            <i class="icon-base ti tabler-trash"></i>
                        </a>
                    </td>
                </tr>

                <!-- repeat rows -->
            </tbody>
        </table>
    </div>
</div>
    
    
</div>




<div class="modal fade" id="addMail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xs modal-simple modal-edit-user">
        <div class="modal-content">

            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

            <div>
                <h4>Add Details</h4>
            </div>

            <div class="modal-body">
                <form class="row g-6">

                    <input type="hidden" name="institution_type" value="1">

                    <div class="col-12">
                        <label class="form-label">Subscriber Name</label>
                        <input type="text" class="form-control" id="sub_name" name="sub_name" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Entity Name (if any)</label>
                        <input type="text" class="form-control" id="ent_name" name="ent_name">
                    </div>

                    <div class="col-12">
                        <label class="form-label">E-mail ID</label>
                        <input type="email" class="form-control" id="email_id" name="email_id" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Whatsapp Number</label>
                        <input type="text" class="form-control" id="whatsapp_num" name="whatsapp_num">
                    </div>
                    <div class="check-boxes-d-r row mt-5">
                        
                         <div class="col-6">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="general_updts" name="general_updts">
                            <label class="form-check-label" for="general_updts">General Updates</label>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="budgt_updts" name="budgt_updts">
                            <label class="form-check-label" for="budgt_updts">Budget Updates</label>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="corpt_law_updts" name="corpt_law_updts">
                            <label class="form-check-label" for="corpt_law_updts">Corporate Law Updates</label>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="it_updts" name="it_updts">
                            <label class="form-check-label" for="it_updts">IT Updates</label>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="tds_updts" name="tds_updts">
                            <label class="form-check-label" for="tds_updts">TDS Updates</label>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="gst_updts" name="gst_updts">
                            <label class="form-check-label" for="gst_updts">GST Updates</label>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="fin_sctor_updts" name="fin_sctor_updts">
                            <label class="form-check-label" for="fin_sctor_updts">Fin Sector Updates</label>
                        </div>
                    </div>
                </div>
                    <!-- CHECKBOXES -->
                   

                </form>
            </div>

            <div class="modal-footer d-flex justify-content-center">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="editMail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xs modal-simple modal-edit-user">
        <div class="modal-content">

            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

            <div>
                <h4>Edit Details</h4>
            </div>

            <div class="modal-body">
                <form class="row g-6">

                    <input type="hidden" name="id" class="id">

                    <div class="col-12">
                        <label class="form-label">Subscriber Name</label>
                        <input type="text" class="form-control" id="edit_sub_name" name="sub_name" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Entity Name (if any)</label>
                        <input type="text" class="form-control" id="edit_ent_name" name="ent_name">
                    </div>

                    <div class="col-12">
                        <label class="form-label">E-mail ID</label>
                        <input type="email" class="form-control" id="edit_email_id" name="email_id" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Whatsapp Number</label>
                        <input type="text" class="form-control" id="edit_whatsapp_num" name="whatsapp_num">
                    </div>

                    <!-- CHECKBOX GRID -->
                    <div class="check-boxes-d-r row mt-5">

                        <div class="col-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="edit_general_updts" name="general_updts">
                                <label class="form-check-label" for="edit_general_updts">General Updates</label>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="edit_budgt_updts" name="budgt_updts">
                                <label class="form-check-label" for="edit_budgt_updts">Budget Updates</label>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="edit_corpt_law_updts" name="corpt_law_updts">
                                <label class="form-check-label" for="edit_corpt_law_updts">Corporate Law Updates</label>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="edit_it_updts" name="it_updts">
                                <label class="form-check-label" for="edit_it_updts">IT Updates</label>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="edit_tds_updts" name="tds_updts">
                                <label class="form-check-label" for="edit_tds_updts">TDS Updates</label>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="edit_gst_updts" name="gst_updts">
                                <label class="form-check-label" for="edit_gst_updts">GST Updates</label>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="edit_fin_sctor_updts" name="fin_sctor_updts">
                                <label class="form-check-label" for="edit_fin_sctor_updts">Fin Sector Updates</label>
                            </div>
                        </div>
                    </div>

                </form>
            </div>

            <div class="modal-footer d-flex justify-content-center">
                <button type="submit" class="btn btn-primary myvalidate">Update</button>
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>

        </div>
    </div>
</div>







<div class="modal fade" id="sendUpdates" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-simple modal-edit-user">
        <div class="modal-content">

            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

            <div>
                <h4>Send Updates</h4>
            </div>

            <div class="modal-body">
                <form enctype="multipart/form-data" method="post">
                    <input type="hidden" value="1" name="institution_type">

                    <div class="mb-3">
                        <label class="form-label">Update Type</label>
                        <select class="form-select" name="type_updts">
                            <option selected>Select</option>
                            <option value="general_updts">General Updates</option>
                            <option value="budgt_updts">Budget Updates</option>
                            <option value="corpt_law_updts">Corporate Law Updates</option>
                            <option value="it_updts">IT Updates</option>
                            <option value="tds_updts">TDS Updates</option>
                            <option value="gst_updts">GST Updates</option>
                            <option value="fin_sctor_updts">Fin Sector Updates</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" class="form-control" name="subj" placeholder="" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" name="msg" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Attachment</label>
                        <input type="file" class="form-control" id="userfile" name="userfile[]" multiple>
                        <small class="text-muted">Allowed: doc | pdf | txt</small>
                    </div>

                    <div class="text-center  mt-4">
                                <button type="submit" class="btn btn-primary myvalidate2 mr-20" >Submit</button>
                        <button type="button" class="btn btn-label-secondary me-3" data-bs-dismiss="modal">Cancel</button>
                
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

<!-- ----------------------------------------------------------- -->
<!-- DELETE CONFIRM MODAL -->
<!-- ----------------------------------------------------------- -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog delete-modal modal-simple modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center">
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                <div class="mb-4">
                    <h5 class="mb-2 text-danger">Confirm Deletion</h5>
                    <p>Are you sure you want to delete this item? This action cannot be undone.</p>
                </div>

                <div class="d-flex justify-content-center gap-3">
                    <button type="button" class="btn btn-danger">Delete</button>
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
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
 <script src="{{ asset('public/assets/js/tables-datatables-extensions.js')}}"></script>
 <script src="{{ asset('public/assets/vendor/libs/select2/select2.js')}}"></script>
 <script src="{{ asset('public/assets/js/forms-selects.js')}}"></script>
 
 <script>
$(document).ready(function () {
    $('#fixedColumnTable').DataTable({
        scrollX: true,
        scrollCollapse: true,
        paging: true,
        fixedColumns: {
            leftColumns: 1,   // Fix first column
            rightColumns: 1   // Fix last column (Action buttons)
        }
    });
});
</script>
 <script>
 
	$(document).ready(function () {
	
		$("div.dt-search").append('<button type="button" class="btn btn-success waves-effect waves-light"  style="margin-left:10px">Excel</button>');		
			
	});
</script>
@endsection