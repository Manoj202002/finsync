@extends('layouts.theme')
@section('styles')
    <link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
    <!-- Row Group CSS -->
    <link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/@form-validation/form-validation.css') }}" />
@endsection

@section('content')

    {{-- toaster  --}}
    @if (session('success'))
        <script>
            toast.success("{{ session('success') }}");
        </script>
    @endif
    @if (session('ERROR'))
        <script>
            toast.error("{{ session('ERROR') }}");
        </script>
    @endif
    {{-- toaster  --}}

    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Header -->
        <div class="d-flex justify-content-between align-item-center bd-container">
            <h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex">
                <span class="stash--wallet"></span>E-wallet Statements
            </h5>
            <ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">e-wallet--statements</li>
            </ul>
        </div>

    <!-- DataTable with Buttons -->
        <div class="card">
            <h4 class="mt-3 mb-0 text-center"> Selected Financial year: {{ $fin_year }} </h4>

            <div class=" p-30 pt-15">

                <div class="row justify-content-center gap-2 flex-nowrap">
                    <div class="col-xl-4 col-12 card-border-box">

                        <h6
                            class="card-title mb-30 text-md-start text-center align-items-center justify-content-between d-flex">
                            E-Wallet <a
                                href="{{ route('financials.ewallet.edit', ['ewallet_sys_id' => $wallet->ewallet_sys_id, 'assessee_id' => $wallet->assessee_id]) }}"
                                class="btn btn-secondary waves-effect waves-light btn-success">
                                <i class="icon-base ti tabler-pencil"></i> Edit
                            </a></h6>

                        <div class=" p-15">
                            <div class="card-body ewallet p-0">
                                <div class="thumbnail">
                                    <div class="caption">

                                        <div class="d-flex justify-content-between align-items-center mb-5">
                                            <h4 class="mb-0 card-title-clamp">{{ $wallet->wallet_name ?? 'E-Wallet' }}</h4>


                                        </div>

                                        <div class="mb-2 info">
                                            <p><span>Linked-Mobile:</span> {{ $wallet->linked_mobile ?? 'NA' }}</p>
                                            <p><span>Association:</span> {{ $wallet->association_optional ?? 'NA' }}</p>
                                            <p><span>From:</span> {{ $wallet->from_date ?? 'NA' }}</p>
                                            <p><span>To:</span> {{ $wallet->to_date ?? 'NA' }}</p>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-xl-8 col-12 card-border-box">

                        <h6 class="card-title mb-30 text-md-start text-center  d-flex">
                            Statements
                        </h6>

                        <div class="card ">
                            <div class="card-datatable table-responsive pt-0" style="">
                                <table class="table table-bordered table-hover" id="simpleTable" width="100%"
                                  >
                                    <thead>
                                        <tr>
                                            <th>Period</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($wallet->statements as $statement)
                                            <tr>
                                                <td>{{ $statement->period }}</td>

                                                <td class="actions">
                                                    <ul class="list-inline m-0">

                                                        {{-- EDIT STATEMENT --}}
                                                        <li class="list-inline-item">
                                                            <button type="button"
                                                                class="btn px-0 waves-effect waves-light editStatementBtn"
                                                                data-id="{{ $statement->statement_id }}"
                                                                data-period="{{ $statement->period }}"
                                                                data-finyear="{{ $statement->financial_year }}"
                                                                data-bs-toggle="modal" data-bs-target="#editStatement">
                                                                <i class="icon-base ti tabler-pencil"></i>
                                                            </button>
                                                        </li>

                                                        {{-- VIEW DOCUMENTS --}}
                                                        <li class="list-inline-item">
                                                            <button type="button"
                                                                class="btn px-0 waves-effect waves-light viewDocsBtn"
                                                                data-id="{{ $statement->statement_id }}"
                                                                data-finyear="{{ $statement->financial_year }}"
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#transactionDoc">
                                                                <span class="streamline-plump--email-attachment-document"></span>
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>

                                </table>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>

    </div>

    <!-- Add Statement Modal -->
    <div class="modal fade modal-theme" id="addstatement" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md modal-simple modal-edit-user">
            <div class="modal-content">
                <div class="modal-header ">
                    <h4 class="modal-title ">Add Statement Details</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <form action="{{ route('financials.ewallet.statement_store') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="ewallet_sys_id" value="{{ $ewallet_sys_id }}">
                        <input type="hidden" name="fin_year" value="{{ $fin_year }}">

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Financial Year</label>
                                    <input type="text" class="form-control" value="{{ $fin_year }}" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="form-group d-flex w-100 justify-content-between align-items-center mt-4 mb-0">
                            <label>Choose Period(s)</label>
                            
                             {{-- CHECK ALL --}}
                            <div class="form-check check-all">
                                <input type="checkbox" id="checkAll" class="form-check-input"
                                    {{ empty($available_months) ? 'disabled' : '' }}>
                                <label for="checkAll" class="form-check-label"><b>Check All</b></label>
                            </div>
                        </div>

                        <div class="row mt-0 mb-5 g-3 column-gap-3 row-gap-1 pl-5 mb-20 d-flex flex-wrap">
                            
                            
                                
                            
                            @foreach ($available_months as $month)
                               
                                    <div class="form-check">
                                        <input class="form-check-input period-check"
                                            id="{{ strtolower(substr($month, 0, 3)) }}" type="checkbox"
                                            name="period[][name]" value="{{ $month }}">
                                        <label class="form-check-label"
                                            for="{{ strtolower(substr($month, 0, 3)) }}">{{ $month }}</label>
                                    </div>
                                
                            @endforeach
                         
                            
                        </div>

                        @if (empty($available_months))
                            <div class="alert alert-info mt-3">
                                All months for this financial year have already been covered by existing statements.
                            </div>
                        @endif

                       

                        {{-- DOCUMENT UPLOAD --}}
                        <!-- praveen code -->
              <!--           <div class="mb-3 mt-5">-->
              <!--                  <div class="d-flex  justify-content-between mb-2">-->
                                    
              <!--                   <label class="form-label d-flex flex-column ">Add Documents<small class="text-muted green">Allowed: jpg, png, xls, xlsx, csv, pdf, txt (max 5MB)</small></label>-->
              <!--                   <button type="button" class="btn btn-primary btn-sm "  id="add-more-files">-->
              <!--                      <span class="jam--plus"></span> Add More-->
              <!--                  </button>-->
              <!--                  </div>-->
                              	
        						<!--<div id="doc-file-input-container">-->
        						<!--	<div class="file-row">-->
        							    
        								
        						<!--		<input  type="file" name="userfile[]" class="form-control">-->
        								
        						<!--	</div>-->
        						<!--</div>-->
						
                       					
              <!--            </div>-->
                          
                          
                          <!--manoj code working-->
                          
                          <div class="mb-3 mt-5">
                                <div class="d-flex justify-content-between mb-2">
                                    <label class="form-label d-flex flex-column">
                                        Add Documents
                                        <small class="text-muted green">Allowed: jpg, png, xls, xlsx, csv, pdf, txt (max 5MB)</small>
                                    </label>
                            
                                    <button type="button" class="btn btn-primary btn-sm" id="add-more-files">
                                        <span class="jam--plus"></span> Add More
                                    </button>
                                </div>
                            
                                <div id="file-input-container">
                                    <div class="input-group mb-2 file-row">
                                        <input type="file" name="userfile[]" class="form-control">
                                        <button type="button" class="btn btn-danger remove-file-btn" style="display:none;">Remove</button>
                                    </div>
                                </div>
                            </div>

                          
                        <!--<div class="mt-3">-->
                        <!--    <label class="form-label fw-bold">Add Documents</label>-->

                        <!--    <div id="file-input-container">-->
                        <!--        <div class="input-group mb-2 file-row">-->
                        <!--            <input type="file" name="userfile[]" class="form-control">-->
                        <!--            <button type="button" class="btn btn-danger remove-file-btn"-->
                        <!--                style="display:none;">Remove</button>-->
                        <!--        </div>-->
                        <!--    </div>-->

                        <!--    <button type="button" class="btn btn-primary btn-sm mt-2" id="add-more-files">-->
                        <!--        + Add More-->
                        <!--    </button>-->

                        <!--    <small class="text-muted d-block mt-1">-->
                        <!--        Allowed: jpg, png, xls, xlsx, csv, pdf, txt (max 5MB)-->
                        <!--    </small>-->
                        <!--</div>-->

                        <div class="modal-footer mt-4 d-flex justify-content-center">
                            <button type="submit" class="btn btn-primary"
                                {{ empty($available_months) ? 'disabled' : '' }}>Submit</button>
                            <button type="button" class="btn btn-label-secondary"
                                data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Statement Modal -->
    <div class="modal fade modal-theme" id="editStatement" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md modal-simple">
            <div class="modal-content">
                <div class="modal-header pt-0">
                    <h4 class="modal-title">Edit Statement Periods</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form id="updateStatementForm">
                    <div class="modal-body">

                        <!-- Financial Year -->
                        <div class="mb-3">
                            <label class="form-label">Financial Year</label>
                            <input type="text" id="edit_fin_year" class="form-control" readonly>
                        </div>

                        <!-- Period Checkboxes -->
                        <label class="form-label mt-3">Select Period(s)</label>
                        <div id="edit_period_container" class="row g-0 flex-wrap row-gap-1 column-gap-3">
                            <!-- checkboxes populated by JS -->
                        </div>

                        <input type="hidden" id="edit_statement_id">
                    </div>

                    <div class="modal-footer d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog delete-modal modal-simple modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                    <div class="mb-4">
                        <h5 class="mb-2 text-danger">Confirm Deletion</h5>
                        <p>Are you sure you want to delete this item? This action cannot be undone.</p>
                    </div>

                    <div class="d-flex justify-content-center gap-3">
                        <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Make sure you have CSRF meta tag in head -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!--View statement document-->
    <div class="modal fade" id="transactionDoc" tabindex="-1">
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
                        <div class="form-control bg-light" id="modal_financial_year" style="background-color: #f0f0f0 !important; cursor: default;">
                            <!-- Financial year will be inserted here -->
                        </div>
                    </div>
                    <form id="addDocForm" enctype="multipart/form-data" class="mt-2">
                        @csrf
                        <input type="hidden" id="statement_id_for_docs" name="ewallet_statement_id" value="">
                        <input type="hidden" id="statement_fin_year" name="financial_year" value="">
                        
                        
                        
                         <div class="mb-3 mt-5">
                                <div class="d-flex  justify-content-between mb-2">
                                    
                                 <label class="form-label d-flex flex-column ">Attachment <small class="text-muted green">Allowed: jpg, png, xls, xlsx, csv, pdf, txt (max 2MB each)</small></label>
                                 <button type="button" class="btn btn-primary btn-sm " id="add-more-docs">
                                    <span class="jam--plus"></span> Add More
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
                      
                                    
                                    
                        <p class="text-muted">Loading documents...</p>
                    </div>

              
                    
                
                    

                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('public/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script src="{{ asset('public/assets/vendor/libs/moment/moment.js') }}"></script>
    <script src="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('public/assets/vendor/libs/@form-validation/popular.js') }}"></script>
    <script src="{{ asset('public/assets/vendor/libs/@form-validation/bootstrap5.js') }}"></script>
    <script src="{{ asset('public/assets/vendor/libs/@form-validation/auto-focus.js') }}"></script>
    <script src="{{ asset('public/assets/js/tables-datatables-basic.js') }}"></script>

    // Financial Month
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            // All months list
            const months = [
                "April", "May", "June", "July", "August", "September",
                "October", "November", "December", "January", "February", "March"
            ];

            // OPEN MODAL WITH ONLY SELECTED MONTHS
            $(document).on("click", ".editStatementBtn", function() {

                let id = $(this).data("id");
                let periodString = $(this).data("period");
                let finyear = $(this).data("finyear");

                $("#edit_fin_year").val(finyear);
                $("#edit_statement_id").val(id);

                let selectedMonths = periodString ? periodString.split(",").map(m => m.trim()) : [];

                let html = "";
                selectedMonths.forEach((month, index) => {

                    let checkboxId = "sel_month_" + index;

                    html += `
                
                    <div class="form-check mb-2">
                        <input class="form-check-input period-checkbox"
                               type="checkbox"
                               id="${checkboxId}"
                               value="${month}"
                               checked>
                        <label class="form-check-label" for="${checkboxId}">
                            ${month}
                        </label>
                    </div>
                
            `;
                });

                $("#edit_period_container").html(html);
            });


            // UPDATE SUBMIT
            $("#updateStatementForm").on("submit", function(e) {
                e.preventDefault();

                const id = $("#edit_statement_id").val();
                const token = $('meta[name="csrf-token"]').attr("content");

                let selectedMonths = [];
                $(".period-checkbox:checked").each(function() {
                    selectedMonths.push($(this).val());
                });

                if (selectedMonths.length === 0) {
                    alert("Please select at least one period.");
                    return;
                }

                let formData = {
                    _token: token,
                    _method: "PUT"
                };

                selectedMonths.forEach((month, index) => {
                    formData[`period[${index}][name]`] = month;
                });

                $.ajax({
                    url: "/financials/ewallet_statements/update/" + id,
                    type: "POST",
                    data: formData,
                    success: function(res) {
                        if (res.success) {
                            alert("Statement updated successfully!");
                            $("#editStatement").modal("hide");
                            location.reload();
                        } else {
                            alert(res.error || "Update failed.");
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                        alert("Error occurred.");
                    }
                });

            });

        });
    </script>

    <script>

        $(document).ready(function() {
            $('#simpleTable').DataTable({
                "order": [],
                "pageLength": 10
            });                                                                                   

            $("div.dt-search").append(
                '<button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#addstatement" style="margin-left:10px">Add Statement</button>'
            );
            jQuery('#add_internal_user').submit(function(e) {
                e.preventDefault();
                var fd = new FormData(this);
                jQuery.ajax({
                    url: jQuery(this).prop('action'),
                    method: "POST",
                    contentType: false,
                    cache: false,
                    processData: false,
                    data: fd,
                    beforeSend: function() {
                        jQuery("#add_internal_user_ackw").html(
                            '<div class="alert alert-info" role="alert">Please wait. Processing!...</div>'
                        );
                    },
                    success: function(data) {
                        if (data.success) {
                            jQuery("#add_internal_user_ackw").html(
                                '<div class="alert alert-success" role="alert">Register Success! Login and continue</div>'
                            );
                            $('#add_internal_user').trigger("reset");

                            setTimeout(function() {
                                $('#addUser').modal('hide');
                                location.reload();
                            }, 2000);
                        } else {
                            jQuery("#add_internal_user_ackw").html(
                                '<div class="alert alert-danger" role="alert">' + data
                                .error + '</div>');

                        }
                    }
                });
            });

            //   add-more-files  
            document.getElementById('add-more-files').addEventListener('click', function() {
                let container = document.getElementById('file-input-container');

                // Create new row
                let row = document.createElement('div');
                row.classList.add('input-group', 'mb-2', 'file-row');

                row.innerHTML = `
                <input type="file" name="userfile[]" class="form-control">
                <button type="button" class="btn btn-danger remove-file-btn">Remove</button>
            `;

                container.appendChild(row);
            });

        
            // Remove file row
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-file-btn')) {
                    e.target.closest('.file-row').remove();
                }
            });



            // Edit Statement Modal:
            $(document).on("click", ".editStatementBtn", function() {
                let id = $(this).data("id");
                let periodString = $(this).data("period");
                let finyear = $(this).data("finyear");

                $("#edit_fin_year").val(finyear);

                let selectedMonths = periodString ? periodString.split(",").map(m => m.trim()) : [];

                let displayHtml = selectedMonths.length > 0 ?
                    selectedMonths.join(", ") :
                    '<span class="text-muted">No periods selected</span>';

                $("#selected_periods_display").html(displayHtml);
            });



            // View Documents Modal - FIXED: Use route() for dynamic parameter

            $(document).on('click', '.viewDocsBtn', function() {
                let statementID = $(this).data('id');
                let finYear = $(this).data('finyear') || '{{ $fin_year }}'; // Get from data attribute or fallback to page variable
                
                $('#statement_id_for_docs').val(statementID);
                $('#statement_fin_year').val(finYear);
                
                // Display financial year in modal header
                $('#modal_financial_year').text( finYear);
                
                $("#documentListArea").html(`<p class="text-muted">Loading documents...</p>`);

                $.ajax({
                    url: "{{ route('financials.ewallet.documents_view', ':statement_id') }}"
                        .replace(':statement_id', statementID),
                    type: "GET",
                    success: function(res) {
                        console.log('Documents response:', res);
                        if (res.status === true || res.success) {
                            let docs = res.documents || res.data || [];

                            if (docs.length === 0) {
                                $("#documentListArea").html(
                                    `<p class="text-muted">No documents found.</p>`);
                                return;
                            }

                            let html = `
                              <h6 class="card-title mb-30 text-md-start text-center  d-flex">
                                        <span class="d-flex align-items-center gap-1"><span class="mi--list"></span> Statements<span>
                                    </h6>
                                <table class="table noborder-table doc-table mb-0">
                                    
                                    <tbody>
                            `;

                            docs.forEach(doc => {
                                let docId = doc.document_id || doc.id;
                                let docName = doc.document_name || doc.name || doc.document_path.split('/').pop();
                                let docPath = doc.document_path || doc.path;
                                html += `
                                    <tr>
                                        <td>
                                            <a href="{{ Storage::url('') }}${docPath}" target="_blank" class="text-decoration-none">
                                                <i class="fa fa-file-pdf me-1" style="color: red;"></i>
                                                ${docName}
                                            </a>
                                        </td>
                                        <td>
                                            <button class="btn btn-danger w-max-c deleteDocBtn"
                                                data-id="${docId}"
                                                data-title="${docName}">
                                                Remove
                                            </button>
                                        </td>
                                    </tr>`;
                            });

                            html += `</tbody></table>`;

                            $("#documentListArea").html(html);
                        } else {
                            $("#documentListArea").html(
                                `<p class="text-danger">Error loading documents: ${res.message || res.error || 'Unknown error'}</p>`
                            );
                        }
                    },
                    error: function(xhr) {
                        console.error('AJAX error:', xhr);
                        let errMsg = 'Error loading documents.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errMsg += ' ' + xhr.responseJSON.message;
                        }
                        $("#documentListArea").html(`<p class="text-danger">${errMsg}</p>`);
                    }
                });
            });



            let currentDocId = null;
            let currentDocTitle = null;

            // Delete Document - Show Confirmation Modal
            $(document).on("click", ".deleteDocBtn", function() {
                currentDocId = $(this).data('id');
                currentDocTitle = $(this).data('title') || 'this document'; // Assume data-title attribute on the button for the document name
                
                // Update the modal content to include the title
                const confirmText = `Are you sure you want to delete <strong>&quot;${currentDocTitle}&quot;</strong>? This action cannot be undone.`;
                $('#deleteConfirmModal .modal-body p').html(confirmText);
                
                $('#deleteConfirmModal').modal('show');
            });

            // Confirm Delete from Modal
            $(document).on("click", "#confirmDeleteBtn", function() {
                if (!currentDocId) return;

                $.ajax({
                    url: "{{ route('financials.ewallet.documents_delete', ':id') }}".replace(':id', currentDocId),
                    type: "DELETE",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(res) {
                        if (res.status === true || res.success) {
                            // Hide any open popovers to ensure UI cleanup (e.g., title delete button disappears)
                            $('[data-toggle="popover"]').popover('hide');
                            
                            // No alert - just reload documents list
                            let currentStatementID = $('#statement_id_for_docs').val();
                            if (currentStatementID) {
                                $('.viewDocsBtn[data-id="' + currentStatementID + '"]').trigger('click');
                            }
                            $('#deleteConfirmModal').modal('hide');
                            currentDocId = null;
                            currentDocTitle = null;
                            
                            // Reset modal text to default for next use
                            $('#deleteConfirmModal .modal-body p').html('Are you sure you want to delete this item? This action cannot be undone.');
                        } else {
                            // Hide any open popovers on error as well
                            $('[data-toggle="popover"]').popover('hide');
                            
                            // No alert - handle error silently or log
                            console.error('Delete failed:', res.message || "Error deleting document.");
                            $('#deleteConfirmModal').modal('hide');
                            currentDocId = null;
                            currentDocTitle = null;
                            
                            // Reset modal text
                            $('#deleteConfirmModal .modal-body p').html('Are you sure you want to delete this item? This action cannot be undone.');
                        }
                    },
                    error: function(xhr) {
                        // Hide any open popovers on error
                        $('[data-toggle="popover"]').popover('hide');
                        
                        console.error('Delete error:', xhr); // Debug
                        // No alert - handle error silently or log
                        $('#deleteConfirmModal').modal('hide');
                        currentDocId = null;
                        currentDocTitle = null;
                        
                        // Reset modal text
                        $('#deleteConfirmModal .modal-body p').html('Are you sure you want to delete this item? This action cannot be undone.');
                    }
                });
            });

                        // Add More Docs in Documents Modal
                        let docFileRows = 1;
                        $(document).on('click', '#add-more-docs', function() {
                            docFileRows++;
                            const newRow = `
                        <div class="input-group  file-row">
                            <input type="file" name="userfile[]" class="form-control" accept="image/*,.xls,.xlsx,.csv,.pdf,.txt" multiple>
                            <button type="button" class="btn btn-danger remove-file-btn">Remove</button>
                        </div>
                    `;
                            $('#doc-file-input-container').append(newRow);
                        });

                        $(document).on('click', '#transactionDoc .remove-file-btn', function() {
                            $(this).closest('.file-row').remove();
                            docFileRows--;
                        });


            // AJAX for Adding Documents to Existing Statement - FIXED: Use route()
            $('#addDocForm').on('submit', function(e) {
                e.preventDefault();
                const form = $(this)[0];
                const fd = new FormData(form);
                const ack = $('#addDocAck');

                const statementId = $('#statement_id_for_docs').val();
                if (!statementId) {
                    ack.html('<div class="alert alert-danger">Statement ID not set.</div>');
                    return;
                }

                // Check if any files selected
                let hasFiles = false;
                for (let pair of fd.entries()) {
                    if (pair[0].startsWith('userfile[') && pair[1].size > 0) {
                        hasFiles = true;
                        break;
                    }
                }
                if (!hasFiles) {
                    ack.html(
                        '<div class="alert alert-danger">Please select at least one document to upload.</div>'
                    );
                    return;
                }

                ack.html('<div class="alert alert-info">Uploading...</div>');

                $.ajax({
                    url: "{{ route('financials.ewallet.document_store') }}",
                    method: "POST",
                    contentType: false,
                    processData: false,
                    data: fd,
                    success: function(data) {
                        if (data.success) {
                            ack.html('<div class="alert alert-success">' + (data.message ||
                                'Documents uploaded successfully!') + '</div>');
                            setTimeout(() => {
                                // Re-load documents
                                $('.viewDocsBtn[data-id="' + statementId + '"]')
                                    .trigger('click');
                                // Reset form
                                $('#addDocForm')[0].reset();
                                $('#doc-file-input-container').html(`
                            <div class="input-group mb-2 file-row">
                                <input type="file" name="userfile[]" class="form-control" accept="image/*,.xls,.xlsx,.csv,.pdf,.txt" multiple>
                                <button type="button" class="btn btn-danger remove-file-btn" style="display:none;">Remove</button>
                            </div>
                        `);
                                docFileRows = 1;
                                ack.html('');
                            }, 2000);
                        } else {
                            ack.html('<div class="alert alert-danger">' + (data.error ||
                                'Upload failed.') + '</div>');
                        }
                    },
                    error: function(xhr) {
                        let err = 'Upload failed. Please try again.';
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            err = Object.values(xhr.responseJSON.errors).flat().join(', ');
                        } else if (xhr.responseJSON && xhr.responseJSON.error) {
                            err = xhr.responseJSON.error;
                        }
                        ack.html('<div class="alert alert-danger">' + err + '</div>');
                    }
                });
            });

        });


// Delete Document - Show Confirmation Modal
$(document).on("click", ".deleteDocBtn", function() {
    currentDocId = $(this).data('id');
    currentDocTitle = $(this).data('title') || 'this document';
    
    // Update the modal content to include the title
    const confirmText = `Are you sure you want to delete <strong>&quot;${currentDocTitle}&quot;</strong>? This action cannot be undone.`;
    $('#deleteConfirmModal .modal-body p').html(confirmText);
    
    // CRITICAL FIX: Hide the transaction modal first, then show delete modal
    $('#transactionDoc').modal('hide');
    
    // Wait for the transaction modal to fully hide before showing delete modal
    setTimeout(() => {
        $('#deleteConfirmModal').modal('show');
    }, 300); // 300ms delay ensures smooth transition
});

// Confirm Delete from Modal
$(document).on("click", "#confirmDeleteBtn", function() {
    if (!currentDocId) return;

    $.ajax({
        url: "{{ route('financials.ewallet.documents_delete', ':id') }}".replace(':id', currentDocId),
        type: "DELETE",
        data: {
            _token: "{{ csrf_token() }}"
        },
        success: function(res) {
            if (res.status === true || res.success) {
                $('[data-toggle="popover"]').popover('hide');
                
                // Hide delete modal
                $('#deleteConfirmModal').modal('hide');
                
                // Wait and then show transaction modal again with updated list
                setTimeout(() => {
                    let currentStatementID = $('#statement_id_for_docs').val();
                    if (currentStatementID) {
                        $('#transactionDoc').modal('show');
                        $('.viewDocsBtn[data-id="' + currentStatementID + '"]').trigger('click');
                    }
                }, 300);
                
                currentDocId = null;
                currentDocTitle = null;
                
                // Reset modal text
                $('#deleteConfirmModal .modal-body p').html('Are you sure you want to delete this item? This action cannot be undone.');
            } else {
                $('[data-toggle="popover"]').popover('hide');
                console.error('Delete failed:', res.message || "Error deleting document.");
                $('#deleteConfirmModal').modal('hide');
                
                // Show transaction modal again
                setTimeout(() => {
                    $('#transactionDoc').modal('show');
                }, 300);
                
                currentDocId = null;
                currentDocTitle = null;
                $('#deleteConfirmModal .modal-body p').html('Are you sure you want to delete this item? This action cannot be undone.');
            }
        },
        error: function(xhr) {
            $('[data-toggle="popover"]').popover('hide');
            console.error('Delete error:', xhr);
            $('#deleteConfirmModal').modal('hide');
            
            // Show transaction modal again
            setTimeout(() => {
                $('#transactionDoc').modal('show');
            }, 300);
            
            currentDocId = null;
            currentDocTitle = null;
            $('#deleteConfirmModal .modal-body p').html('Are you sure you want to delete this item? This action cannot be undone.');
        }
    });
});

// Optional: Handle cancel button to return to transaction modal
$(document).on('hidden.bs.modal', '#deleteConfirmModal', function() {
    // If user clicked cancel or closed the modal, show transaction modal again
    if (currentDocId !== null) {
        setTimeout(() => {
            $('#transactionDoc').modal('show');
        }, 100);
        currentDocId = null;
        currentDocTitle = null;
    }
});


        // Modle content Reset
        $('#addstatement').on('hidden.bs.modal', function () {
                $(this).find('form').trigger('reset');
        });

    </script>

    {{-- toaster script --}}
    <script>

        document.addEventListener("DOMContentLoaded", function() {

            if (typeof p === 'undefined') return;

            @if (session('success'))

                p.success("{{ session('success') }}");
            @endif

            @if (session('ERROR'))

                p.error("{{ session('ERROR') }}");
            @endif

            @if ($errors->any())

                p.error("{{ $errors->first() }}");
            @endif

        });
    </script>
    {{-- toaster script end--}}
@endsection
