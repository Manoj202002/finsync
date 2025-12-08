<div class="row mt-20">
	<div class="col-12 card-border-box">
		<!-- Header -->
		<div class="card-header p-0 d-flex justify-content-between align-items-center">
			<h6 class="card-title w-100 mb-30 text-md-start text-center d-flex justify-content-between align-items-center">
				Business Related Information
				@if($is_act_r_nt == 1 && ($user_role == 'admin' || $user_role == 'second_reviewer'))
				<button class="btn waves-effect waves-light btn-primary"  data-bs-toggle="modal" data-bs-target="#businessDetails" >
					<i class="icon-base ti tabler-plus"></i> Add Details
				</button>
				@endif
			</h6>
		</div>
		<!-- Body -->
		<div class="card-body pbst-25">
			<div class="boxes">
				<div class="row g-4">
					<!-- =================== TAN Table =================== -->
					<div class="col-md-4">
						<div class="p-3 border rounded">
							<table class="table   mb-0">
								<thead>
									<tr>
										<th style="width: 60%">TAN No</th>
										<th style="width: 40%">Edit</th>
									</tr>
								</thead>
								<tbody>
									@if($get_tan_entityInfo->isNotEmpty())
										@foreach ($get_tan_entityInfo as $tan_enty_row)
										<tr>
											<td><?php echo $tan_enty_row->tan; ?></td>
											<td >
												@if($is_act_r_nt == 1 && ($user_role == 'admin' || $user_role == 'second_reviewer'))
												<a href="{{ route('client.edit_tan',['assessee_id'=>$info->assessee_id, 'tan_id'=>$tan_enty_row->tsys_id]) }}">
													<i class="icon-base ti tabler-pencil"></i>
												</a>
												@endif
											</td>
										</tr>
										@endforeach
									@else
										<tr><td colspan="2">No data available in table</td></tr>
									@endif
								</tbody>
							</table>
						</div>
					</div>
					<!-- =================== GST Table =================== -->
					<div class="col-md-4">
						<div class="p-3 border rounded">
							<table class="table  mb-0">
								<thead>
									<tr>
										<th style="width: 60%">GST No</th>
										<th style="width: 40%">Edit</th>
									</tr>
								</thead>
								<tbody>
									@if($get_gst_entityInfo->isNotEmpty())
										@foreach ($get_gst_entityInfo as $gst_enty_row)
										<tr>
											<td><?php echo $gst_enty_row->gst; ?></td>
											<td >
												@if($is_act_r_nt == 1 && ($user_role == 'admin' || $user_role == 'second_reviewer'))
												<a href="{{ route('client.edit_gst',['assessee_id'=>$info->assessee_id, 'gst_id'=>$gst_enty_row->gsys_id]) }}">
													<i class="icon-base ti tabler-pencil"></i>
												</a>
												@endif
											</td>
										</tr>
										@endforeach
									@else
										<tr><td colspan="2">No data available in table</td></tr>
									@endif												
								</tbody>
							</table>
						</div>
					</div>
					<!-- =================== IEC Table =================== -->
					<div class="col-md-4">
						<div class="p-3 border rounded">
							<table class="table  mb-0">
								<thead>
									<tr>
										<th style="width: 60%">IEC No</th>
										<th style="width: 40%">Edit</th>
									</tr>
								</thead>
								<tbody>
									@if($get_iec_entityInfo->isNotEmpty())
										@foreach ($get_iec_entityInfo as $iec_enty_row)
										<tr>
											<td><?php echo $iec_enty_row->iec; ?></td>
											<td >
												@if($is_act_r_nt == 1 && ($user_role == 'admin' || $user_role == 'second_reviewer'))
												<a href="{{ route('client.edit_iec',['assessee_id'=>$info->assessee_id, 'iec_id'=>$iec_enty_row->isys_id]) }}">
													<i class="icon-base ti tabler-pencil"></i>
												</a>
												@endif
											</td>
										</tr>
										@endforeach
									@else
										<tr><td colspan="2">No data available in table</td></tr>
									@endif												
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div id="bus_doc"></div>
</div>

<!-- Business Additional Details --> 
<div class="modal fade" id="businessDetails" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-xs modal-simple modal-edit-user">
		<div class="modal-content">
			<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			<div>
				<h4 class="modal-title">Business Additional Details</h4>
			</div>
			<div class="modal-body">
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
				<form action="{{ route('client.add_tan_info') }}" method="POST" class="row g-6">
					@csrf
					<input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id"/>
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
				<form action="{{ route('client.add_gst_info') }}" method="POST" class="row g-6">
					@csrf
					<input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id"/>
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
				<form action="{{ route('client.add_iec_info') }}" method="POST" class="row g-6">
					@csrf
					<input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id"/>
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