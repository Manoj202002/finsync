@extends('layouts.theme')
@section('styles')
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
<!-- Row Group CSS -->
<link rel="stylesheet"
    href="{{ asset('public/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/@form-validation/form-validation.css') }}" />
@endsection
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center bd-container">
        <div class="d-flex justify-content-between  flex-column">
            <h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex">
                <span class="proicons--bank icon"></span> Client Details
            </h5>
            <ul class="breadcrumb mt-1">
                <li class="breadcrumb-item">
                    <a href="https://sigmadigitec.in/finsync/home/">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="https://sigmadigitec.in/finsync/home/">Clients List
                    </a>
                </li>
                <li class="breadcrumb-item active">Client View</li>
            </ul>
        </div>
    </div>
    <!-- DataTable with Buttons -->
    <div class="card">
        <div class=" p-30">
            <div class="row gap-10 ">
                <div class="col-6 card-border-box  ">
                    <div class="card-header p-0 d-flex justify-content-between align-items-center">
                        <h6
                            class="card-title w-100 mb-30 text-md-start text-center align-items-center justify-content-between d-flex">
                            Client Basic Information
                            <a href="#" class="btn btn-secondary waves-effect waves-light btn-success">
                                <i class="icon-base ti tabler-pencil"></i> Edit
                            </a>
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table noborder-table  mb-0">
                                <tbody>
                                    <tr>
                                        <th width="35%">Name</th>
                                        <td>A.P.A Textiles India (P) Ltd</td>
                                    </tr>
                                    <tr>
                                        <th>Client ID</th>
                                        <td>C19010001</td>
                                    </tr>
                                    <tr>
                                        <th>Group Name</th>
                                        <td>A.P.A TEXTILES</td>
                                    </tr>
                                    <tr>
                                        <th>Category</th>
                                        <td>—</td>
                                    </tr>
                                    <tr>
                                        <th>PAN No</th>
                                        <td>AAFCA0174P</td>
                                    </tr>
                                    <tr>
                                        <th>Type</th>
                                        <td>C - Company</td>
                                    </tr>
                                    <tr>
                                        <th>Date of Formation</th>
                                        <td>1/11/2004</td>
                                    </tr>
                                    <tr>
                                        <th>Assessed Since (A.Y.)</th>
                                        <td>—</td>
                                    </tr>
                                    <tr>
                                        <th>Reference</th>
                                        <td>N/A</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-4 card-border-box">
                    <h6 class="card-title mb-3">Client Profile Picture</h6>
                    <div class="row g-4 align-items-start p-30">
                        <!-- Image Preview Section -->
                        <div class="col-12 text-center">
                            <!-- If no image -->
                            <div class="border rounded p-3 bg-light">
                                <p class="mb-0 text-muted">No Photo Available</p>
                            </div>
                            <!-- If image exists (just example) 
                      <img src="YOUR_IMAGE_URL" class="img-fluid rounded border" alt="Profile Photo"> 
                      -->
                        </div>
                        <!-- Upload Section -->
                        <div class="col-12">
                            <form action="https://sigmadigitec.in/finsync/assessees/Assessee_profie_pic"
                                enctype="multipart/form-data" method="post">
                                <div class="mb-3">
                                    <label for="profile_image" class="form-label">Upload Image</label>
                                    <input type="file" id="profile_image" name="profile_image" class="form-control">
                                </div>
                                <input type="hidden" name="assessee_id" value="691">
                                <button type="submit" class="btn btn-primary">
                                    Upload Image
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-20">
                <div class="col-12 card-border-box">
                    <!-- Header -->
                    <div class="card-header p-0 d-flex justify-content-between align-items-center">
                        <h6
                            class="card-title w-100 mb-30 text-md-start text-center d-flex justify-content-between align-items-center">
                            Relationship Manager Information
                            <a href="#" class="btn btn-secondary waves-effect waves-light btn-success">
                                <i class="icon-base ti tabler-pencil"></i> Edit
                            </a>
                        </h6>
                    </div>
                    <!-- Body -->
                    <div class="card-body pbst-25">
                        <div class="boxes">
                            <!-- Highlighted Current RM -->
                            <div class=" mb-3  p-3 pl-0">
                                <h6 class="mb-0 sub-text">Current Relationship Manager : <span>sathiyan.g@ksp.co.in
                                    </span></h6>
                            </div>
                            <div class="row  justify-content-start gap-5 w-100 g-x-0">
                                <!-- Relationship Manager -->
                                <div class="col-md-3 border">
                                    <div class="fw-bold">Relationship Manager</div>
                                    <div>sathiyan.g@ksp.co.in</div>
                                </div>
                                <!-- Assigned By -->
                                <div class="col-md-3 border">
                                    <div class="fw-bold">Assigned By</div>
                                    <div>arvindkumar.p@ksp.co.in</div>
                                </div>
                                <!-- Date -->
                                <div class="col-md-3 border">
                                    <div class="fw-bold">Date</div>
                                    <div>31/07/2020</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-20">
                <div class="col-12 card-border-box">
                    <!-- Header -->
                    <div class="card-header p-0 d-flex justify-content-between align-items-center">
                        <h6
                            class="card-title w-100 mb-30 text-md-start text-center d-flex justify-content-between align-items-center">
                            Client Active / Inactive History
                            <button class="btn btn-danger waves-effect waves-light" type="button" 


        data-bs-toggle="modal"
        data-bs-target="#deactivateConfirmModal">
                                Deactivate
                            </button>
                        </h6>
                    </div>
                    <!-- Body -->
                    <div class="card-body ml-20 p-0">
                       
                        <div class="mb-3 p-3 pl-0">
                            <h6 class="mb-0 sub-text">
                                Client Current Status : <span>Active</span>
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-20">

    <div class="col-12 card-border-box">

        <!-- Header -->
        <div class="card-header p-0 d-flex justify-content-between align-items-center">
            <h6 class="card-title w-100 mb-30 text-md-start text-center d-flex justify-content-between align-items-center">
                Communication Information

                <button class="btn waves-effect waves-light btn-success"  data-bs-toggle="modal" data-bs-target="#addNumbers" >
                    <i class="icon-base ti tabler-pencil"></i> Edit
                </button>
            </h6>
        </div>

        <!-- Body -->
        <div class="card-body pbst-25">

            <div class="boxes">

                <div class="row g-4">

                    <!-- Primary Communication -->
                    <div class="col-md-6">

                        <h6 class="mb-3 sub-text">Primary Communication Information</h6>

                        <div class="p-3 border rounded">

                            <table class="table noborder-table mb-0">
                                <tbody>
                                    <tr>
                                        <th>Mobile No</th>
                                        <td>9842222900</td>
                                    </tr>
                                    <tr>
                                        <th>Email ID</th>
                                        <td>apatexindia@yahoo.co.in</td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>

                    </div>

                    <!-- Secondary Communication -->
                    <div class="col-md-6">

                        <h6 class="mb-3 sub-text">Secondary Communication Information</h6>

                        <div class="p-3 border rounded">

                            <table class="table noborder-table mb-0">
                                <tbody>
                                    <tr>
                                        <th>Whatsapp No</th>
                                        <td>No Data</td>
                                    </tr>
                                    <tr>
                                        <th>Landline No</th>
                                        <td>No Data</td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
           <div class="row mt-20">

    <div class="col-12 card-border-box">

        <!-- Header -->
        <div class="card-header p-0 d-flex justify-content-between align-items-center">
            <h6 class="card-title w-100 mb-30 text-md-start text-center d-flex justify-content-between align-items-center">
                Address Information
                <a href="#" class="btn btn-secondary waves-effect waves-light btn-success">
                    <i class="icon-base ti tabler-pencil"></i> Edit
                </a>
            </h6>
        </div>

        <!-- Body -->
        <div class="card-body pbst-25">

            <div class="boxes">

                <div class="row g-4">

                    <!-- Personal Address -->
                    <div class="col-md-6">

                        <h6 class="mb-3 sub-text">Personal Address</h6>

                        <div class="p-3 border rounded">

                            <table class="table noborder-table  mb-0">
                                <tbody>
                                    <tr>
                                        <th>Line 1</th>
                                        <td>10/11C,</td>
                                    </tr>
                                    <tr>
                                        <th>Line 2</th>
                                        <td>Mill Road,</td>
                                    </tr>
                                    <tr>
                                        <th>Line 3</th>
                                        <td>Somanur,</td>
                                    </tr>
                                    <tr>
                                        <th>City</th>
                                        <td>Coimbatore</td>
                                    </tr>
                                    <tr>
                                        <th>State</th>
                                        <td>Tamilnadu</td>
                                    </tr>
                                    <tr>
                                        <th>Pincode</th>
                                        <td>641668</td>
                                    </tr>
                                    <tr>
                                        <th>Country</th>
                                        <td>India</td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>

                    </div>

                    <!-- Correspondence Address -->
                    <div class="col-md-6">

                        <h6 class="mb-3 sub-text">Correspondence Address</h6>

                        <div class="p-3 border rounded">

                            <table class="table noborder-table  mb-0">
                                <tbody>
                                    <tr>
                                        <th>Line 1</th>
                                        <td>10/11C,</td>
                                    </tr>
                                    <tr>
                                        <th>Line 2</th>
                                        <td>Mill Road,</td>
                                    </tr>
                                    <tr>
                                        <th>Line 3</th>
                                        <td>Somanur,</td>
                                    </tr>
                                    <tr>
                                        <th>City</th>
                                        <td>Coimbatore</td>
                                    </tr>
                                    <tr>
                                        <th>State</th>
                                        <td>Tamilnadu</td>
                                    </tr>
                                    <tr>
                                        <th>Pincode</th>
                                        <td>641668</td>
                                    </tr>
                                    <tr>
                                        <th>Country</th>
                                        <td>India</td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
            <div class="row mt-20">
            
                <div class="col-12 card-border-box">
            
                    <!-- Header -->
                    <div class="card-header p-0 d-flex justify-content-between align-items-center">
                        <h6 class="card-title w-100 mb-0 text-md-start text-center d-flex justify-content-between align-items-center">
                            Company Additional Information
            
                            <a href="https://sigmadigitec.in/finsync/company_assessees/edit_company_assessee/691"
                               class="btn btn-secondary waves-effect waves-light btn-success">
                                <i class="icon-base ti tabler-pencil"></i> Edit
                            </a>
                        </h6>
                    </div>
            
                    <!-- Body -->
                    <div class="card-body pbst-25">
            
                        <div class="boxes">
            
                            <div class="p-3 border rounded">
            
                                <div >
                                    <div class="fw-bold">CIN / LLPIN</div>
                                    <div>U17111TZ2004PTC011413</div>
                                </div>
            
                            </div>
            
                        </div>
            
                    </div>
            
                </div>
            
            </div>
           <div class="row mt-20 w-100 gap-5 flex-nowrap">

    <!-- Add Documents -->
    <div class="col-md-4 card-border-box">

        <div class="card-header p-0 d-flex justify-content-between align-items-center">
            <h6 class="card-title w-100 mb-30 text-md-start text-center d-flex justify-content-between align-items-center">
                Add Documents
            </h6>
        </div>

        <div class="card-body pbst-25">

            <div class="p-3 border rounded">

                <form action="https://sigmadigitec.in/finsync/attachments/do_upload"
                      enctype="multipart/form-data" method="post">

                    <input type="hidden" value="691" name="assessee_id">

                    <!-- Attachment Type -->
                    <div class="mb-3">
                        <label class="fw-bold">Select Type</label>
                        <select id="attachment_type" name="attachment_type" class="form-control" required>
                            <option value="">Select Type</option>
                            <option value="PAN - Card">PAN - Card</option>
                            <option value="PAN - Letter">PAN - Letter</option>
                            <option value="Certificate of Incorporation">Certificate of Incorporation</option>
                            <option value="Others">Others</option>
                        </select>
                    </div>

                    <!-- File Upload -->
                    <div class="mb-3">
                        <label class="fw-bold">Upload File</label>
                        <input type="file" name="userfile" class="form-control">
                        <small>jpg | png | xls | csv | pdf | txt</small>
                    </div>

                    <!-- Submit -->
                    <button class="btn btn-primary w-100" type="submit">
                        <i class="icon-base ti tabler-upload mr-10"></i> Upload
                    </button>

                </form>

            </div>

        </div>

    </div>


    <!-- Documents List -->
    <div class="col-md-8 card-border-box">

        <div class="card-header p-0 d-flex justify-content-between align-items-center">
            <h6 class="card-title w-100 mb-30 text-md-start text-center d-flex justify-content-between align-items-center">
                Documents List
            </h6>
        </div>

        <div class="card-body pbst-25">

            <div class="p-3 border rounded">

                <!-- Row Header -->
                <div class="row fw-bold mb-2 pb-2 border-bottom">
                    <div class="col-md-4">Type</div>
                    <div class="col-md-5">Document Name</div>
                    <div class="col-md-3 ">Action</div>
                </div>

                <!-- Single Document Entry -->
                <div class="row mb-3 align-items-center">
                    <div class="col-md-4">PAN - Card</div>
                    <div class="col-md-5">photo.png</div>
                    <div class="col-md-3 d-flex align-items-end justify-content-start gap-5">
                        <a href="#"
                           target="_blank" >
                            <span class="material-symbols--download-rounded"></span>
                        </a>
                       <button type="button" 
        class="btn px-0 waves-effect waves-light item-delete"

        data-bs-toggle="modal"
        data-bs-target="#deleteConfirmModal">
    <i class="icon-base ti tabler-trash"></i>
</button>

                    </div>
                </div>

            </div>

        </div>

    </div>

</div>
            <div class="row mt-20">

    <div class="col-12 card-border-box">

        <!-- Header -->
        <div class="card-header p-0 d-flex justify-content-between align-items-center">
            <h6 class="card-title w-100 mb-30 text-md-start text-center d-flex justify-content-between align-items-center">
                Business Related Information

                <button class="btn waves-effect waves-light btn-primary"  data-bs-toggle="modal" data-bs-target="#businessDetails" >
                    <i class="icon-base ti tabler-plus"></i> Add Details
                </button>
            </h6>
        </div>

        <!-- Body -->
        <div class="card-body pbst-25">

            <div class="boxes">

                <div class="row g-4">

                    <!-- =================== TAN Table =================== -->
                    <div class="col-md-4">
                        <h6 class="mb-3 sub-text">TAN Information</h6>

                        <div class="p-3 border rounded">
                            <table class="table noborder-table  mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 60%">TAN No</th>
                                        <th style="width: 40%">Edit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>CMBA04848E</td>
                                        <td >
                                            <a href="https://sigmadigitec.in/finsync/assessees/edit_tan/691/13">
                                                <i class="icon-base ti tabler-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- =================== GST Table =================== -->
                    <div class="col-md-4">
                        <h6 class="mb-3 sub-text">GST Information</h6>

                        <div class="p-3 border rounded">
                            <table class="table noborder-table mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 60%">GST No</th>
                                        <th style="width: 40%">Edit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>33AAFCA0174P1ZM</td>
                                        <td >
                                            <a href="https://sigmadigitec.in/finsync/assessees/edit_gst/691/11">
                                                <i class="icon-base ti tabler-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- =================== IEC Table =================== -->
                    <div class="col-md-4">
                        <h6 class="mb-3 sub-text">IEC Information</h6>

                        <div class="p-3 border rounded">
                            <table class="table noborder-table mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 60%">IEC No</th>
                                        <th style="width: 40%">Edit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>No Data</td>
                                        <td >
                                            <a href="https://sigmadigitec.in/finsync/assessees/edit_iec/691">
                                                <i class="icon-base ti tabler-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
            <div class="row mt-20 w-100 gap-5 flex-nowrap">
            
                <!-- Add Documents -->
                <div class="col-md-4 card-border-box">
            
                    <div class="card-header p-0 d-flex justify-content-between align-items-center">
                        <h6 class="card-title w-100 mb-30 text-md-start text-center d-flex justify-content-between align-items-center">
                            Add Business Documents
                        </h6>
                    </div>
            
                    <div class="card-body pbst-25">
            
                        <div class="p-3 border rounded">
            
                            <form action="https://sigmadigitec.in/finsync/attachments/business_doc_upload"
                                enctype="multipart/form-data" method="post">
            
                                <input type="hidden" value="691" name="assessee_id">
            
                                <!-- Attachment Type -->
                                <div class="mb-3">
                                    <label class="fw-bold">Select Type</label>
                                    <select id="attachment_type" name="attachment_type" class="form-control" required>
                                        <option value="">Select Type</option>
                                        <option value="TAN Letter">TAN Letter(s)</option>
                                        <option value="GST Registration Certificate">GST Registration Certificate(s)</option>
                                        <option value="IE Code Letter / Certificate">IE Code Letter / Certificate</option>
                                    </select>
                                </div>
            
                                <!-- File Upload -->
                                <div class="mb-3">
                                    <label class="fw-bold">Upload File</label>
                                    <input type="file" name="userfile" class="form-control">
                                    <small>jpg | png | xls | csv | pdf | txt</small>
                                </div>
            
                                <!-- Submit -->
                                <button class="btn btn-primary w-100" type="submit">
                                    <i class="icon-base ti tabler-upload mr-10"></i> Upload
                                </button>
            
                            </form>
            
                        </div>
            
                    </div>
            
                </div>
            
            
            
                <!-- Documents List -->
                <div class="col-md-8 card-border-box">
            
                    <div class="card-header p-0 d-flex justify-content-between align-items-center">
                        <h6 class="card-title w-100 mb-30 text-md-start text-center d-flex justify-content-between align-items-center">
                            Business Related Documents List
                        </h6>
                    </div>
            
                    <div class="card-body pbst-25">
            
                        <div class="p-3 border rounded">
            
                            <!-- Row Header -->
                            <div class="row fw-bold mb-2 pb-2 border-bottom">
                                <div class="col-md-4">Type</div>
                                <div class="col-md-5">Document Name</div>
                                <div class="col-md-3 text-start">Action</div>
                            </div>
            
            
                            <!-- Example Row -->
                            <div class="row mb-3 align-items-center">
                                <div class="col-md-4">GST Registration Certificate</div>
                                <div class="col-md-5">GSTRC_-_APA_Textiles.pdf</div>
            
                                <div class="col-md-3 d-flex align-items-end justify-content-start gap-4">
            
                                     <a href="#"
                                       target="_blank" >
                                        <span class="material-symbols--download-rounded"></span>
                                    </a>
                                   <button type="button" 
        class="btn px-0 waves-effect waves-light item-delete"

        data-bs-toggle="modal"
        data-bs-target="#deleteConfirmModal">
    <i class="icon-base ti tabler-trash"></i>
</button>

            
                                </div>
                            </div>
            
                            <!-- More rows dynamically here -->
            
                        </div>
            
                    </div>
            
                </div>
            
            </div>
            <div class="row mt-20">

    <div class="col-12 card-border-box">

        <!-- Header -->
        <div class="card-header p-0 d-flex justify-content-between align-items-center">
            <h6 class="card-title w-100 mb-0 text-md-start text-center d-flex justify-content-between align-items-center">

                <span class="d-flex align-items-center">
                    <i class="fa fa-user me-2"></i> Miscellaneous Information
                </span>

                <a href="https://sigmadigitec.in/finsync/assessees/edit_misc_details/691"
                   class="btn btn-secondary waves-effect waves-light btn-success">
                    <i class="icon-base ti tabler-pencil"></i> Edit
                </a>

            </h6>
        </div>

        <!-- Body -->
        <div class="card-body pbst-25">

            <div class="p-3 border rounded">

                <div class="table-responsive">
                    <table class="table noborder-table  mb-0">
                        <tbody>

                            <tr>
                                <th width="30%">Text</th>
                                <td>asas</td>
                            </tr>

                        </tbody>
                    </table>
                </div>

            </div>

        </div>

    </div>

</div>












        </div>
    </div>
    <hr class="my-12" />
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

<!-- DELETE MODAL (STATIC) -->
<div class="modal fade" id="deactivateConfirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-simple modal-dialog-centered">
    <div class="modal-content">
      
      <div class="modal-body text-center">
        
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

        <div class="mb-4">
          <h5 class="mb-2 text-danger">Confirm Deactivate</h5>
          <p>Are you sure you want to delete this item?</p>
        </div>

        <form id="deleteForm" action="delete-url-here" method="POST">
          
          <!-- REMOVE Laravel tokens -->
          <!-- Nothing dynamic here, pure static form -->
        <div class="d-flex align-items-center justify-content-center gap-4">
            <button type="submit" class="btn btn-danger">Deactivate</button>
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
            Cancel
          </button>
        </div>
          

        </form>

      </div>

    </div>
  </div>
</div>




<div class="modal fade" id="addNumbers" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xs modal-simple modal-edit-user">
    <div class="modal-content">

      <!-- CLOSE BUTTON -->
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

      <!-- HEADER -->
      <div>
        <h4 class="modal-title">Add Numbers</h4>
      </div>

      <!-- BODY -->
      <div class="modal-body">

        <form action="https://sigmadigitec.in/finsync/assessees/add_assessee_alt_communication/" 
              method="POST" 
              class="row g-6">

          <input type="hidden" value="691" name="assessee_id">

          <div class="col-12">
            <label class="form-label">Whatsapp Number</label>
            <input type="text" class="form-control" name="whatsapp_num" id="whatsapp_num" required>
          </div>

          <div class="col-12">
            <label class="form-label">Landline Number</label>
            <input type="text" class="form-control" name="landline_num" id="landline_num">
          </div>

          <!-- FOOTER -->
          <div class="col-12 text-center mt-4">
            <button type="submit" class="btn btn-primary me-3 waves-effect waves-light">Submit</button>
            <button type="button" class="btn btn-label-secondary waves-effect" data-bs-dismiss="modal">Cancel</button>
          </div>

        </form>

      </div>

    </div>
  </div>
</div>
<div class="modal fade" id="businessDetails" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xs modal-simple modal-edit-user">
    <div class="modal-content">

      <!-- Close Button -->
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

      <!-- Header -->
      <div>
        <h4 class="modal-title">Business Additional Details</h4>
      </div>

      <!-- Body -->
      <div class="modal-body">

        <!-- Type Select -->
        <div class="col-12 mb-4">
          <select id="entity_type" class="form-control" onchange="ShowHideDiv()" required>
            <option selected>Select Type</option>
            <option value="TAN">TAN</option>
            <option value="GST">GST</option>
            <option value="IEC">IEC</option>
          </select>
        </div>

        <!-- TAN Info -->
        <div id="TAN_Info" style="display:none;">
          <form action="https://sigmadigitec.in/finsync/assessees/add_tan_info/" method="POST" class="row g-6">
            <input type="hidden" value="691" name="assessee_id">

            <div class="col-12">
              <input type="text" class="form-control" name="tan" id="tan" placeholder="Enter TAN No" required>
            </div>

            <div class="col-12 text-center mt-4">
              <button type="submit" class="btn btn-primary me-3 waves-effect waves-light">Submit</button>
              <button type="button" class="btn btn-label-secondary waves-effect" data-bs-dismiss="modal">Cancel</button>
            </div>
          </form>
        </div>

        <!-- GST Info -->
        <div id="GST_Info" style="display:none;">
          <form action="https://sigmadigitec.in/finsync/assessees/add_gst_info/" method="POST" class="row g-6">
            <input type="hidden" value="691" name="assessee_id">

            <div class="col-12">
              <input type="text" class="form-control" name="gst" id="gst" placeholder="Enter GST No" required>
            </div>

            <div class="col-12 text-center mt-4">
              <button type="submit" class="btn btn-primary me-3 waves-effect waves-light">Submit</button>
              <button type="button" class="btn btn-label-secondary waves-effect" data-bs-dismiss="modal">Cancel</button>
            </div>
          </form>
        </div>

        <!-- IEC Info -->
        <div id="IEC_Info" style="display:none;">
          <form action="https://sigmadigitec.in/finsync/assessees/add_iec_info/" method="POST" class="row g-6">
            <input type="hidden" value="691" name="assessee_id">

            <div class="col-12">
              <input type="text" class="form-control" name="iec" id="iec" placeholder="Enter IEC No" required>
            </div>

            <div class="col-12 text-center mt-4">
              <button type="submit" class="btn btn-primary me-3 waves-effect waves-light">Submit</button>
              <button type="button" class="btn btn-label-secondary waves-effect" data-bs-dismiss="modal">Cancel</button>
            </div>
          </form>
        </div>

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
function ShowHideDiv() {
    var type = document.getElementById("entity_type").value;

    // Hide all sections first
    document.getElementById("TAN_Info").style.display = "none";
    document.getElementById("GST_Info").style.display = "none";
    document.getElementById("IEC_Info").style.display = "none";

    // Show the selected section
    if (type === "TAN") {
        document.getElementById("TAN_Info").style.display = "block";
    } 
    else if (type === "GST") {
        document.getElementById("GST_Info").style.display = "block";
    } 
    else if (type === "IEC") {
        document.getElementById("IEC_Info").style.display = "block";
    }
}
</script>

@endsection