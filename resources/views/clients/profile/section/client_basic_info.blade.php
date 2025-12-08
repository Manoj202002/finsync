<div class="col-6 card-border-box  ">
	<div class="card-header p-0 d-flex justify-content-between align-items-center">
		<h6
			class="card-title w-100 mb-30 text-md-start text-center align-items-center justify-content-between d-flex">
			Client Basic Information
			@if( $is_act_r_nt == 1 && ($user_role == "admin" || $user_role == "second_reviewer") )
			<a href="{{ route('client.edit_assessee',$info->assessee_id) }}" class="btn btn-secondary waves-effect waves-light btn-success">
				<i class="icon-base ti tabler-pencil"></i> Edit
			</a>
			@endif
		</h6>
	</div>
	<div class="card-body">
		<div class="table-responsive">
			<table class="table   mb-0">
				<tbody>
					<tr><th width="35%">Name</th><td><?php echo $info->assessee_name; ?></td></tr>
					<tr><th>Client ID</th><td><?php echo $info->client_id; ?></td></tr>
					<tr><th>Group Name</th><td><?php echo $info->gn; ?></td></tr>
					<tr><th>Category</th><td><?php echo $info->category; ?></td></tr>
					<tr><th>PAN No</th><td><?php echo $info->assessee_pan; ?></td></tr>
					<tr><th>Type</th><td><?php echo $info->assessee_type_desc; ?></td></tr>
					<tr><th>Date of Birth/Formation</th><td><?php echo date("d/m/Y", strtotime($info->dob)); ?></td></tr>
					<tr><th>Assessed Since (A.Y.)</th><td><?php echo $info->assessed_since; ?></td></tr>
					<tr><th>Reference</th><td><?php echo $info->reference; ?></td></tr>
				</tbody>
			</table>
		</div>
	</div>
</div>