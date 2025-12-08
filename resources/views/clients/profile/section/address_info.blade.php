<div class="row mt-20">
	<div class="col-12 card-border-box">
		<!-- Header -->
		<div class="card-header p-0 d-flex justify-content-between align-items-center">
			<h6 class="card-title w-100  text-md-start text-center d-flex justify-content-between align-items-center">
				Address Information
			</h6>
		</div>
		<!-- Body -->
		<div class="card-body pbst-25">
			<div class="boxes">
				<div class="row g-4">
					<!-- Personal Address -->
					<div class="col-md-6">
					    <div class=" d-flex justify-content-between align-items-center mb-3">
					        <h6 class=" sub-text">Personal Address</h6> 
							<?php if($is_act_r_nt == 1 ):
								if ($line_1 == ""): ?>
									<?php if( $user_role == 'admin' || $user_role == 'second_reviewer'): ?>
									<button class="btn waves-effect waves-light btn-primary"  data-bs-toggle="modal" data-bs-target="#addPrimaryAddress" >
										<i class="icon-base ti tabler-plus"></i> Add
									</button>
									<?php endif; ?>
								<?php else: ?>		
									<?php if( $user_role == 'admin' || $user_role == 'second_reviewer'): ?>
										<a href="{{ route('client.edit_assessee_per_address',$info->assessee_id) }}" class="btn btn-secondary waves-effect waves-light btn-success">
										<i class="icon-base ti tabler-pencil"></i> Edit
										</a>								
									<?php endif; ?>
								<?php endif; 
							endif; ?>
					    </div>
						<div class="p-3 border rounded">
							<?php if ($line_1 != ""): ?>
							<table class="table   mb-0">
								<tbody>
									<tr><th>Line 1</th><td><?php echo $adrsrow->line_1; ?></td></tr>
									<tr><th>Line 2</th><td><?php echo $adrsrow->line_2; ?></td></tr>
									<tr><th>Line 3</th><td><?php echo $adrsrow->line_3; ?></td></tr>
									<tr><th>City</th><td><?php echo $adrsrow->city; ?></td></tr>
									<tr><th>State</th><td><?php echo $adrsrow->state; ?></td></tr>
									<tr><th>Pincode</th><td><?php echo $adrsrow->pincode; ?></td></tr>
									<tr><th>Country</th><td><?php echo $adrsrow->country; ?></td></tr>
								</tbody>
							</table>
							<?php else: ?>
							<p>Address not added yet</p>
							<?php endif; ?>
						</div>
					</div>
					<!-- Correspondence Address -->
					<div class="col-md-6">
					    <div class=" d-flex justify-content-between align-items-center mb-3 ">
					        <h6 class=" sub-text">Correspondence Address</h6> 
							<?php if($is_act_r_nt == 1 ): ?>
								<?php if (($is_corr_addr_same == "0") && ($cor_line_1 == "")): ?>
									<?php if($user_role == 'admin' || $user_role == 'second_reviewer'): ?>
										<button class="btn waves-effect waves-light btn-primary"  data-bs-toggle="modal" data-bs-target="#addCorrAddress" >
											<i class="icon-base ti tabler-plus"></i> Add
										</button>
									<?php endif; ?>
								<?php elseif (($is_corr_addr_same == "0") && ($cor_line_1 != "")): ?>
									<?php if($user_role == 'admin' || $user_role == 'second_reviewer'): ?>
										<a href="{{ route('client.edit_assessee_cor_address',$info->assessee_id) }}" class="btn btn-secondary waves-effect waves-light btn-success">
											<i class="icon-base ti tabler-pencil"></i> Edit
										</a>
									<?php endif; ?>
								<?php else: ?>
								<?php endif; ?>	
							<?php endif; ?>
					    </div>
						<div class="p-3 border rounded">
							<?php if ($line_1 == ""): ?> 
							<p>Address not added yet</p>
							<?php elseif ($is_corr_addr_same == "1"): ?>
								<table class="table   mb-0">
									<tbody>
										<tr><th>Line 1</th><td><?php echo $adrsrow->line_1; ?></td></tr>
										<tr><th>Line 2</th><td><?php echo $adrsrow->line_2; ?></td></tr>
										<tr><th>Line 3</th><td><?php echo $adrsrow->line_3; ?></td></tr>
										<tr><th>City</th><td><?php echo $adrsrow->city; ?></td></tr>
										<tr><th>State</th><td><?php echo $adrsrow->state; ?></td></tr>
										<tr><th>Pincode</th><td><?php echo $adrsrow->pincode; ?></td></tr>
										<tr><th>Country</th><td><?php echo $adrsrow->country; ?></td></tr>
									</tbody>
								</table>
							<?php elseif (($is_corr_addr_same == "0") && ($cor_line_1 != "")): ?>
								<table class="table   mb-0">
									<tbody>
										<tr><th>Line 1</th><td><?php echo $cor_adrsrow->cor_line_1; ?></td></tr>
										<tr><th>Line 2</th><td><?php echo $cor_adrsrow->line_2; ?></td></tr>
										<tr><th>Line 3</th><td><?php echo $cor_adrsrow->line_3; ?></td></tr>
										<tr><th>City</th><td><?php echo $cor_adrsrow->city; ?></td></tr>
										<tr><th>State</th><td><?php echo $cor_adrsrow->state; ?></td></tr>
										<tr><th>Pincode</th><td><?php echo $cor_adrsrow->pincode; ?></td></tr>
										<tr><th>Country</th><td><?php echo $cor_adrsrow->country; ?></td></tr>
									</tbody>
								</table>
							<?php elseif (($is_corr_addr_same == "0") && ($cor_line_1 == "")): ?>
							<p>Address not added yet</p>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div id="comp_add_info"></div>
</div>
<!-- Primary Address-->
<div class="modal fade" id="addPrimaryAddress" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-xs modal-simple modal-edit-user">
		<div class="modal-content">
			<!-- CLOSE BUTTON -->
			<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			<!-- HEADER -->
			<div>
				<h4 class="modal-title">Add Personal Address</h4>
			</div>
			<!-- BODY -->
			<div class="modal-body">
				<form id="add_assessee_per_address" action="{{ route('client.add_assessee_per_address') }}" method="POST" class="row g-6">
					@csrf
					<input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id"/>
					<div class="col-12">
						<label class="form-label">Line 1</label>
						<input type="text" class="form-control" name="line_1" id="line_1" required>
					</div>
					<div class="col-12">
						<label class="form-label">Line 2</label>
						<input type="text" class="form-control" name="line_2" id="line_2">
					</div>
					<div class="col-12">
						<label class="form-label">Line 3</label>
						<input type="text" class="form-control" name="line_3" id="line_3">
					</div>
					<div class="col-12">
						<label class="form-label">City</label>
						<input type="text" class="form-control" name="city" id="city">
					</div>
					<div class="col-12">
						<label class="form-label">State</label>
						<input type="text" class="form-control" name="state" id="state">
					</div>
					<div class="col-12">
						<label class="form-label">Pincode</label>
						<input type="text" class="form-control" name="pincode" id="pincode">
					</div>
					<div class="col-12">
						<label class="form-label">Country</label>
						<input type="text" class="form-control" name="country" id="country">
					</div>
					<div class="col-12">
						<label class="form-label" for="modalEditTaxID">Is Correspondence Address same as Personal Address ?</label>
						<div class="form-check radios mt-1">
							<div><input name="is_corr_addr_same" class="form-check-input" type="radio" value="1" id="p_add_same">
								<label class="form-check-label" for="defaultRadio1"> Yes </label>
							</div>
							<div>
								<input name="is_corr_addr_same" class="form-check-input" type="radio" value="0" id="p_add_not_same" checked>
								<label class="form-check-label" for="defaultRadio1"> No </label>
							</div>
						</div>							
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
<!-- Corr Address-->
<div class="modal fade" id="addCorrAddress" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-xs modal-simple modal-edit-user">
		<div class="modal-content">
			<!-- CLOSE BUTTON -->
			<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			<!-- HEADER -->
			<div>
				<h4 class="modal-title">Add Correspondence Address</h4>
			</div>
			<!-- BODY -->
			<div class="modal-body">
				<form id="add_assessee_corres_address" action="{{ route('client.add_assessee_corres_address') }}" method="POST" class="row g-6">
					@csrf
					<input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id"/>
					<div class="col-12">
						<label class="form-label">Line 1</label>
						<input type="text" class="form-control" name="line_1" id="line_1" required>
					</div>
					<div class="col-12">
						<label class="form-label">Line 2</label>
						<input type="text" class="form-control" name="line_2" id="line_2">
					</div>
					<div class="col-12">
						<label class="form-label">Line 3</label>
						<input type="text" class="form-control" name="line_3" id="line_3">
					</div>
					<div class="col-12">
						<label class="form-label">City</label>
						<input type="text" class="form-control" name="city" id="city">
					</div>
					<div class="col-12">
						<label class="form-label">State</label>
						<input type="text" class="form-control" name="state" id="state">
					</div>
					<div class="col-12">
						<label class="form-label">Pincode</label>
						<input type="text" class="form-control" name="pincode" id="pincode">
					</div>
					<div class="col-12">
						<label class="form-label">Country</label>
						<input type="text" class="form-control" name="country" id="country">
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