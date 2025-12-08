<div class="row mt-20">
	<div class="col-12 card-border-box">
		<!-- Header -->
		<div class="card-header p-0 d-flex justify-content-between align-items-center">
			<h6 class="card-title w-100 mb-30 text-md-start text-center d-flex justify-content-between align-items-center">
				Communication Information
				<?php if ($whatsapp_num == ""): ?>
					<?php if( ($user_role == 'admin' || $user_role == 'second_reviewer') && $is_act_r_nt == 1): ?>
						<button class="btn waves-effect waves-light btn-success"  data-bs-toggle="modal" data-bs-target="#addSecCommInfo" >
							<i class="icon-base ti tabler-pencil"></i> Add
						</button>
					<?php endif; ?>
				<?php else: ?>
					<?php if( ($user_role == 'admin' || $user_role == 'second_reviewer') && $is_act_r_nt == 1): ?>
					<a class="btn waves-effect waves-light btn-success"  href="{{ route('client.edit_assessee_alt_communication',$info->assessee_id) }}" >
						<i class="icon-base ti tabler-pencil"></i> Edit
					</a>
					<?php endif; ?>
				<?php endif; ?>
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
							<table class="table  mb-0">
								<tbody>
									<tr>
										<th>Mobile No</th>
										<td><?php echo $info->mobile_no; ?></td>
									</tr>
									<tr>
										<th>Email ID</th>
										<td><?php echo $info->email_id; ?></td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
					<!-- Secondary Communication -->
					<div class="col-md-6">
						<h6 class="mb-3 sub-text">Secondary Communication Information</h6>
						<div class="p-3 border rounded">
							<table class="table  mb-0">
								<tbody>
									<tr>
										<th>Whatsapp No</th>
										<td><?php echo ($whatsapp_num != '') ? $commrow->whatsapp_num : 'No Data'; ?></td>
									</tr>
									<tr>
										<th>Landline No</th>
										<td><?php echo ($whatsapp_num != '') ? $commrow->landline_num : 'No Data'; ?></td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div id="address_info"></div>
</div>
<!-- Secondary Communication Info Add-->
<div class="modal fade" id="addSecCommInfo" tabindex="-1" aria-hidden="true">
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
				<form id="add_assessee_alt_communication" action="{{ route('client.add_assessee_alt_communication') }}" method="POST" class="row g-6">
					@csrf
					<input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id"/>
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