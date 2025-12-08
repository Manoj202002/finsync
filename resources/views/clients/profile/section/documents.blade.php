<div class="row mt-20 w-100 gap-5 flex-nowrap">
	<div class="col-md-4 card-border-box">
		<div class="card-header p-0 d-flex justify-content-between align-items-center">
			<h6 class="card-title w-100 mb-30 text-md-start text-center d-flex justify-content-between align-items-center">
				Add Documents
			</h6>
		</div>
		<div class="card-body pbst-25">
			<div class="p-3 border rounded">
				<form action="{{ route('client.attachments.do_upload') }}" enctype="multipart/form-data" method="post">
					@csrf
					<input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id"/>
					<!-- Attachment Type -->
					<div class="mb-3">
						<label class="fw-bold">Select Type</label>
						<select id="attachment_type" name="attachment_type" class="form-control" required>
							<option value="">Select Type</option>
							@if ($assessee_type_desc == "I - Individual" || $assessee_type_desc == "H - HUF")
								@foreach ($attach_ind_type_list as $attch_ind_row)
								<option value="{{ $attch_ind_row->indl_identity_desc }}">{{ $attch_ind_row->indl_identity_desc }}</option>
								@endforeach
							@elseif ($assessee_type_desc == "F - Firm")
								@foreach ($attach_firm_type_list as $attch_firm_row)
								<option value="{{ $attch_firm_row->firm_identity_desc }}">{{ $attch_firm_row->firm_identity_desc }}</option>
								@endforeach
							@elseif ($assessee_type_desc == "T - Trust")
								@foreach ($attach_trust_type_list as $attch_trust_row)
								<option value="{{ $attch_trust_row->trust_identity_desc }}">{{ $attch_trust_row->trust_identity_desc }}</option>
								@endforeach
							@elseif ($assessee_type_desc == "C - Company" || $assessee_type_desc == "L - LLP")
								@foreach ($attach_comp_type_list as $attch_comp_row)
								<option value="{{ $attch_comp_row->comp_identity_desc }}">{{ $attch_comp_row->comp_identity_desc }}</option>
								@endforeach
							@elseif ($assessee_type_desc == "A - AOP")
								@foreach ($attach_aop_type_list as $attch_aop_row)
								<option value="{{ $attch_aop_row->aop_identity_desc }}">{{ $attch_aop_row->aop_identity_desc }}</option>
								@endforeach
							@endif
						</select>
					</div>
					<!-- File Upload -->
					<div class="mb-3">
						<label class="fw-bold">Upload File</label>
						<input type="file" name="userfile" id="userfile" class="form-control" onchange="validateDocument(this,'userfile');" required>
						<small>jpg | png | xls | csv | pdf | txt</small>
					</div>
					<!-- Submit -->
					<?php if($is_act_r_nt == 1 ): ?>
					<button class="btn btn-primary w-100" type="submit">
						<i class="icon-base ti tabler-upload mr-10"></i> Upload
					</button>
					<?php endif ?>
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
				@if ($attachmentInfo->isNotEmpty())
				@foreach ($attachmentInfo as $attachrow)
				<div class="row mb-3 align-items-center">
					<div class="col-md-4"><?php echo $attachrow->attachment_type; ?></div>
					<div class="col-md-5"><?php echo $attachrow->attachment_link; ?></div>
					<div class="col-md-3 d-flex align-items-end justify-content-start gap-5">
						<a href="{{ Storage::url($attachrow->upload_path) }}" download >
							<span class="material-symbols--download-rounded"></span>
						</a>
						@if($is_act_r_nt == 1 && in_array($user_role, config('finsync.defined_roles')))
						<button type="button" class="btn px-0 waves-effect waves-light doc-delete-btn delete-btn"  data-bs-toggle="modal"
						data-bs-target="#deleteDocConfirmModal" data-url="{{ route('client.delete_attachment', $attachrow->attachment_id) }}">
						<i class="icon-base ti tabler-trash"></i>
						</button>
						@endif
					</div>
				</div>
				@endforeach
				@else
					<p>No Documents were added Yet</p>
				@endif
			</div>
		</div>
	</div>
	<div id="business_info_sec"></div>
</div>
<!-- Document Delete -->
<div class="modal fade" id="deleteDocConfirmModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog delete-modal modal-simple modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-body text-center">
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

				<div class="mb-4">
					<h5 class="mb-2 text-danger">Confirm Delete</h5>
					<p>Are you sure you want to delete this item? This action cannot be undone</p>
				</div>

				<div class="d-flex justify-content-center gap-3">
					<button type="button" class="btn btn-danger" id="confirmDocDeleteBtn">Confirm</button>
					<button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
				</div>
			</div>
		</div>
	</div>
</div>
<form id="deleteDocForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>