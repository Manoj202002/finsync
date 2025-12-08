<?php if ($assessee_type_desc == "I - Individual" || $assessee_type_desc == "H - HUF"): ?>
<div class="row mt-20 ">
	<div class="col-12 card-border-box  ">
		<div class="card-header p-0 d-flex justify-content-between align-items-center">
			<h6
				class="card-title w-100 mb-30 text-md-start text-center align-items-center justify-content-between d-flex">
				Individual Client Additional Information
				@if($user_role == 'admin' || $user_role == 'second_reviewer')
					@if ($aadhaar_num == "")
						<button class="btn waves-effect waves-light btn-success"  data-bs-toggle="modal" data-bs-target="#addIndClientAddInfo" >
							<i class="icon-base ti tabler-pencil"></i> Add Details
						</button>
					@else
					<a href="{{ route('client.edit_indvidual_assessee',$info->assessee_id) }}" class="btn btn-secondary waves-effect waves-light btn-success">
						<i class="icon-base ti tabler-pencil"></i> Edit
					</a>
					@endif
				@endif
			</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<?php if ($aadhaar_num != ""): ?>
				<table class="table   mb-0">
					<tbody>
						<tr><th>Aadhaar No</th><td><?php echo $ind_ass_row->aadhaar_num; ?></td></tr>
						<tr><th>Educational Qualification</th><td><?php echo $ind_ass_row->edu_qualification; ?></td></tr>
						<tr><th>Occupation</th><td><?php echo $ind_ass_row->occupation; ?> </td></tr>
						<tr><th>Father Name</th><td> <?php echo $ind_ass_row->father_name; ?> </td></tr>
						<tr><th>Spouse Name</th><td> <?php echo $ind_ass_row->spouse_name; ?> </td></tr>
						<tr><th>Date of Marriage</th><td> <?php echo $ind_ass_row->dom; ?> </td></tr>
					</tbody>
				</table>
				<?php else: ?>
				<p style="text-align: center;">No data available in table</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<div id="documents"></div>
</div>	
<?php elseif ($assessee_type_desc == "F - Firm"): ?>   
<div class="row mt-20 ">
	<div class="col-12 card-border-box  ">
		<div class="card-header p-0 d-flex justify-content-between align-items-center">
			<h6
				class="card-title w-100 mb-30 text-md-start text-center align-items-center justify-content-between d-flex">
				Firms Additional Information								
				@if ($firm_regn_no == "")
					<button class="btn waves-effect waves-light btn-success"  data-bs-toggle="modal" data-bs-target="#addFirmAddInfo" >
						<i class="icon-base ti tabler-pencil"></i> Add Details
					</button>
				@else
				<a href="{{ route('client.edit_firm_assessee',$info->assessee_id) }}" class="btn btn-secondary waves-effect waves-light btn-success">
					<i class="icon-base ti tabler-pencil"></i> Edit
				</a>
				@endif
			</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<?php if ($firm_regn_no != ""): ?>
				<table class="table   mb-0">
					<tbody>
						<tr><th>Firm Registration No</th><td><?php echo $firm_ass_row->firm_regn_no; ?></td></tr>
						<tr><th>Firm Registration Date</th><td><?php echo $firm_ass_row->firm_regn_date; ?></td></tr>
					</tbody>
				</table>
				<?php else: ?>
				<p style="text-align: center;">No data available in table</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<div id="documents"></div>
</div>	
<?php elseif ($assessee_type_desc == "C - Company" || $assessee_type_desc == "L - LLP"): ?>   
<div class="row mt-20 ">
	<div class="col-12 card-border-box  ">
		<div class="card-header p-0 d-flex justify-content-between align-items-center">
			<h6
				class="card-title w-100 mb-30 text-md-start text-center align-items-center justify-content-between d-flex">
				Company Additional Information								
				@if ($cin == "")
					<button class="btn waves-effect waves-light btn-success"  data-bs-toggle="modal" data-bs-target="#addCompAddInfo" >
						<i class="icon-base ti tabler-pencil"></i> Add Details
					</button>
				@else
				<a href="{{ route('client.edit_company_assessee',$info->assessee_id) }}" class="btn btn-secondary waves-effect waves-light btn-success">
					<i class="icon-base ti tabler-pencil"></i> Edit
				</a>
				@endif
			</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<?php if ($cin != ""): ?>
				<table class="table   mb-0">
					<tbody>
						<tr><th>CIN / LLPIN</th><td><?php echo $comp_ass_row->cin; ?></td></tr>
					</tbody>
				</table>
				<?php else: ?>
				<p style="text-align: center;">No data available in table</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<div id="documents"></div>
</div> 
<?php elseif ($assessee_type_desc == "T - Trust"): ?>  	
<div class="row mt-20 ">
	<div class="col-12 card-border-box  ">
		<div class="card-header p-0 d-flex justify-content-between align-items-center">
			<h6
				class="card-title w-100 mb-30 text-md-start text-center align-items-center justify-content-between d-flex">
				Trust Additional Information							
				@if ($reg_num_12a == "")
					<button class="btn waves-effect waves-light btn-success"  data-bs-toggle="modal" data-bs-target="#addTrustAddInfo" >
						<i class="icon-base ti tabler-pencil"></i> Add Details
					</button>
				@else
				<a href="{{ route('client.edit_trust_assessee',$info->assessee_id) }}" class="btn btn-secondary waves-effect waves-light btn-success">
					<i class="icon-base ti tabler-pencil"></i> Edit
				</a>
				@endif
			</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<?php if ($reg_num_12a != ""): ?>
				<table class="table   mb-0">
					<tbody>
						<tr><th>12A Registration Number</th><td><?php echo $trust_ass_row->reg_num_12a; ?></td></tr>
						<tr><th>80G Registration Number</th><td><?php echo $trust_ass_row->reg_num_80g; ?></td></tr>
					</tbody>
				</table>
				<?php else: ?>
				<p style="text-align: center;">No data available in table</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<div id="documents"></div>
</div>			
<?php elseif ($assessee_type_desc == "A - AOP"): ?>    
<div class="row mt-20 ">
	<div class="col-12 card-border-box  ">
		<div class="card-header p-0 d-flex justify-content-between align-items-center">
			<h6
				class="card-title w-100 mb-30 text-md-start text-center align-items-center justify-content-between d-flex">
				AOP Additional Information							
				@if ($reg_num_12a == "")
					<button class="btn waves-effect waves-light btn-success"  data-bs-toggle="modal" data-bs-target="#addAopAddInfo" >
						<i class="icon-base ti tabler-pencil"></i> Add Details
					</button>
				@else
				<a href="{{ route('client.edit_trust_assessee',$info->assessee_id) }}" class="btn btn-secondary waves-effect waves-light btn-success">
					<i class="icon-base ti tabler-pencil"></i> Edit
				</a>
				@endif
			</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<?php if ($reg_num_12a != ""): ?>
				<table class="table   mb-0">
					<tbody>
						<tr><th>Section for AOP</th><td><?php echo $trust_ass_row->reg_num_12a; ?></td></tr>
						<tr><th>Section for AOP</th><td><?php echo $trust_ass_row->reg_num_80g; ?></td></tr>
					</tbody>
				</table>
				<?php else: ?>
				<p style="text-align: center;">No data available in table</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<div id="documents"></div>
</div>	
<?php endif; ?>

<!-- Individual Client Information -->
<div class="modal fade" id="addIndClientAddInfo" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-xs modal-simple modal-edit-user">
		<div class="modal-content">
			<!-- CLOSE BUTTON -->
			<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			<!-- HEADER -->
			<div>
				<h4 class="modal-title">Client Individual Details</h4>
			</div>
			<!-- BODY -->
			<div class="modal-body">
				<form id="add_client_add_info" action="{{ route('client.individual_assessees.add') }}" method="POST" class="row g-6">
					@csrf
					<input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id"/>
					<div class="col-12">
						<label class="form-label">Aadhaar No</label>
						<input type="text" class="form-control" name="aadhaar_num" id="aadhaar_num" required>
					</div>
					<div class="col-12">
						<label class="form-label">Educational Qualification</label>
						<input type="text" class="form-control" name="edu_qualification" id="edu_qualification">
					</div>					
					<div class="col-12">
						<label class="form-label">Occupation</label>
						<input type="text" class="form-control" name="occupation" id="occupation">
					</div>
					<div class="col-12">
						<label class="form-label">Father Name</label>
						<input type="text" class="form-control" name="father_name" id="father_name">
					</div>
					<div class="col-12">
						<label class="form-label">Spouse Name</label>
						<input type="text" class="form-control" name="spouse_name" id="spouse_name">
					</div>
					<div class="col-12">
						<label class="form-label">Date of Marriage</label>
						<input type="text" class="form-control" name="dom" id="dom">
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
<div class="modal fade" id="addFirmAddInfo" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-xs modal-simple modal-edit-user">
		<div class="modal-content">
			<!-- CLOSE BUTTON -->
			<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			<!-- HEADER -->
			<div>
				<h4 class="modal-title">Firm Additional Details</h4>
			</div>
			<!-- BODY -->
			<div class="modal-body">
				<form id="add_firm_add_info" action="{{ route('client.firm.add') }}" method="POST" class="row g-6">
					@csrf
					<input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id"/>
					<div class="col-12">
						<label class="form-label">Firm Registration Number</label>
						<input type="text" class="form-control" name="firm_regn_no" id="firm_regn_no" required>
					</div>
					<div class="col-12">
						<label class="form-label">Date of Registration</label>
						<input type="text" class="form-control" name="firm_regn_date" id="firm_regn_date">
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
<div class="modal fade" id="addCompAddInfo" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-xs modal-simple modal-edit-user">
		<div class="modal-content">
			<!-- CLOSE BUTTON -->
			<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			<!-- HEADER -->
			<div>
				<h4 class="modal-title">Firm Additional Details</h4>
			</div>
			<!-- BODY -->
			<div class="modal-body">
				<form id="add_com_add_info" action="{{ route('client.company.add') }}" method="POST" class="row g-6">
					@csrf
					<input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id"/>
					<div class="col-12">
						<label class="form-label">CIN / LLPIN</label>
						<input type="text" class="form-control" name="cin" id="cin" required>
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
<div class="modal fade" id="addTrustAddInfo" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-xs modal-simple modal-edit-user">
		<div class="modal-content">
			<!-- CLOSE BUTTON -->
			<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			<!-- HEADER -->
			<div>
				<h4 class="modal-title">Firm Additional Details</h4>
			</div>
			<!-- BODY -->
			<div class="modal-body">
				<form id="add_trust_add_info" action="{{ route('client.trust.add') }}" method="POST" class="row g-6">
					@csrf
					<input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id"/>
					<div class="col-12">
						<label class="form-label">12A Registration Number</label>
						<input type="text" class="form-control" name="reg_num_12a" id="reg_num_12a" required>
					</div>
					<div class="col-12">
						<label class="form-label">80G Registration Number</label>
						<input type="text" class="form-control" name="reg_num_80g" id="reg_num_80g" >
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