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
    <div class="d-flex justify-content-between align-item-center bd-container">
        <h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex"><span
                class="proicons--bank icon"></span> Communication Master Records</h5>
        <ul class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">Dashboard</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('communication.index') }}">Communication Master</a>
            </li>
            <li class="breadcrumb-item active">Communication Master Records</li>
        </ul>
    </div>
    <div class="d-flex justify-content-between align-item-center">
    </div>
    <!-- DataTable with Buttons -->
    <div class="card">
        <div class="card-datatable table-responsive pt-0">
            <table class="datatables-basi table table-hover" id="simpleTable">
                <thead>
                    <tr>
                        <th>Update Type</th>
                        <th>Sent Date</th>
                        <th>Sent Time</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Email id's</th>
                        <th class="text-center">Attachment's</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($commun_mastr_recrds_list as $row)
                    <tr>
                        <td><?php echo $row->update_type; ?></td>
                        <td><?php echo $row->tdy_dat; ?></td>
                        <td><?php echo $row->tme_nw; ?></td>
                        <td><?php echo $row->subj; ?></td>
                        <td><?php echo $row->msg; ?></td>
                        <td><?php echo $row->emails_to; ?></td>
                        <td class="text-center">
                            <!--<a href="javascript:;" class="btn btn-icon item-edit" style="color: #7367f0;"  data-id="{{ $row->id }}"-->
                            <!--data-bs-toggle="modal" data-bs-target="#editClientCode"><i class="icon-base ti tabler-pencil"></i></a>-->
                            <button type="button" class="btn px-0 waves-effect waves-light show-attachements" data-id="{{ $row->cr_id }}"
                                data-bs-toggle="modal" data-bs-target="#showAttachments"><span class="streamline-plump--email-attachment-document"></span> </button>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <hr class="my-12" />
</div>
<div class="modal fade" id="showAttachments" tabindex="-1" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-md modal-simple modal-edit-user">
        <div class="modal-content">
            <div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <h4>Attachments</h4>
            </div>
            <div class="modal-body">
                <div class=" card-border-box">
                    <h6 class="card-title mb-30 text-md-start "> Attachments List </h6>
                    <div class="table-responsive" id="rec_attachments">
						
                    </div>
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
<script>
var csrf_token = '{{ csrf_token() }}';
var mainurl = "{{url('/')}}";
$(document).ready(function() {
    var table = $('#simpleTable').DataTable({
        order: [],
        pageLength: 25
    });
	$(document).on("click", ".show-attachements", function () {
		let record_id = $(this).data("id");
		//jQuery(".card-datatable").html('<div class="alert alert-center " role="alert">Please wait. Processing...</div>');
		jQuery.post(
				mainurl +'/communication_master/get_attach_fr_rcrds',
				{
					_token: csrf_token,
					record_id: record_id
				}, function (data) {
				jQuery("#rec_attachments").html(data);
		}, "html"
				);
	});
});
</script>
@endsection