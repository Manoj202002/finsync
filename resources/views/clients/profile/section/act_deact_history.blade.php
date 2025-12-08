<div class="row mt-20">
	<div class="col-12 card-border-box">
		<!-- Header -->
		<div class="card-header p-0 d-flex justify-content-between align-items-center">
			<h6
				class="card-title w-100 mb-30 text-md-start text-center d-flex justify-content-between align-items-center">
				Client Active / Inactive History
				@if($active_inact_status == "Inactive")
					<button class="btn btn-success waves-effect waves-light" type="button" 
						data-bs-toggle="modal" data-bs-target="#action_client_activate">
						Activate
					</button>
				@else
					<button class="btn btn-danger waves-effect waves-light" type="button" 
						data-bs-toggle="modal" data-bs-target="#action_client_deactivate">
						Deactivate
					</button>
				@endif
			</h6>
		</div>
		<!-- Body -->
		<div class="card-body ">
		   
			<div class="mb-3 p-3 pl-0">
				<h6 class="mb-0 sub-text">
					Client Current Status : <span><?php echo $active_inact_status ?></span>
				</h6>
			</div>
			<table class="table table-bordered" id="" width="100%" cellspacing="0">
				<?php foreach($get_client_active_inact_status as $row_act_deact_status) { ?>
					<tr>       
						<td>Status: <?php if($row_act_deact_status->status == 0){ echo "Inactive" ; } else{ echo "Active" ?><?php  } ?></td>
						<td>Updated by: <?php echo $row_act_deact_status->admin_email; ?></td>
						<td>Date: <?php echo $row_act_deact_status->date; ?></td>
					</tr>
				<?php  } ?>
			</table>
		</div>
	</div>
	<div id="comm_info"></div>
</div>

<!-- Activate Confirmation Modal -->
<div class="modal fade" id="action_client_deactivate" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog delete-modal modal-simple modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-body text-center">
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

				<div class="mb-4">
					<h5 class="mb-2 text-danger">Confirm Deactivate</h5>
					<p>Are you sure you want to deactivate this client? </p>
				</div>

				<div class="d-flex justify-content-center gap-3">
					<button type="button" class="btn btn-danger" id="confirmDeactivateBtn">Confirm</button>
					<button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- Activate Confirmation Modal -->
<div class="modal fade" id="action_client_activate" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog delete-modal modal-simple modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-body text-center">
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

				<div class="mb-4">
					<h5 class="mb-2 text-success">Confirm Activate</h5>
					<p>Are you sure you want to activate this client? </p>
				</div>

				<div class="d-flex justify-content-center gap-3">
					<button type="button" class="btn btn-success" id="confirmActivateBtn">Confirm</button>
					<button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
				</div>
			</div>
		</div>
	</div>
</div>
<form id="deactivateForm" method="POST" action="{{ route('client.update_client_status') }}" style="display: none;">
    @csrf
	<input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id" />
	<input type="hidden" value="<?php echo $admin_email; ?>" name="admin_email" />
	<input type="hidden" value="0" name="client_status_update" />
</form>
<form id="activateForm" method="POST" action="{{ route('client.update_client_status') }}" style="display: none;">
    @csrf
	<input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id" />
	<input type="hidden" value="<?php echo $admin_email; ?>" name="admin_email" />
	<input type="hidden" value="1" name="client_status_update" />
</form>