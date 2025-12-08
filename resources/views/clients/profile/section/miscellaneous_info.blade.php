<div class="row mt-20">
	<div class="col-12 card-border-box">
		<!-- Header -->
		<div class="card-header p-0 d-flex justify-content-between align-items-center">
			<h6 class="card-title w-100 mb-0 text-md-start text-center d-flex justify-content-between align-items-center">
				<span class="d-flex align-items-center">
					<i class="fa fa-user me-2"></i> Miscellaneous Information
				</span>
				@if($is_act_r_nt == 1 && ($user_role == 'admin' || $user_role == 'second_reviewer'))
					@if ($misc_text == "")
						<button class="btn waves-effect waves-light btn-primary"  data-bs-toggle="modal" data-bs-target="#addMiscInfo" >
							<i class="icon-base ti tabler-plus"></i> Add Details
						</button>
					@else
						<a href="{{ route('client.edit_misc_details',$info->assessee_id) }}"
						   class="btn btn-secondary waves-effect waves-light btn-success">
							<i class="icon-base ti tabler-pencil"></i> Edit
						</a>
					@endif
				@endif
			</h6>
		</div>
		<!-- Body -->
		<div class="card-body pbst-25">
			<div class="p-3 border rounded">
				<div class="table-responsive">
					<table class="table noborder-table  mb-0">
						<tbody>
							@if ($misc_text != "")
							<tr>
								<th width="30%">Text</th>
								<td><?php echo $misc_row->misc_text; ?></td>
							</tr>
							@else
							<tr>
								<th width="30%">Text</th>
								<td>No Data</td>
							</tr>
							@endif
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" id="addMiscInfo" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-xs modal-simple modal-edit-user">
		<div class="modal-content">
			<!-- CLOSE BUTTON -->
			<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			<!-- HEADER -->
			<div>
				<h4 class="modal-title">Client Miscellaneous Data</h4>
			</div>
			<!-- BODY -->
			<div class="modal-body">
				<form id="add_misc_info" action="{{ route('client.add_misc_details') }}" method="POST" class="row g-6">
					@csrf
					<input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id"/>
					<div class="col-12">
						<label class="form-label">Miscellaneous Text</label>
						<input type="text" class="form-control" name="misc_text" id="misc_text" required>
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