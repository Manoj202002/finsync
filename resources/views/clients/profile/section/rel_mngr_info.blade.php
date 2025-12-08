<div class="row mt-20">
	<div class="col-12 card-border-box">
		<!-- Header -->
		<div class="card-header p-0 d-flex justify-content-between align-items-center">
			<h6
				class="card-title w-100  text-md-start text-center d-flex justify-content-between align-items-center">
				Relationship Manager Information
				@if($is_act_r_nt == 1 && ($user_role == 'admin') )
				<a href="{{ route('client.edit_realtionship_manager', $info->assessee_id) }}" class="btn btn-secondary waves-effect waves-light btn-success">
					<i class="icon-base ti tabler-pencil"></i> Edit
				</a>
				@endif
			</h6>
		</div>
		<!-- Body -->
		<!--<div class="card-body pbst-25">-->
		<!--	<div class="boxes">-->
				<!-- Highlighted Current RM -->
		<!--		<div class=" mb-3  p-3 pl-0">-->
		<!--			<h6 class="mb-0 sub-text">Current Relationship Manager : -->
		<!--				<span><?php echo $curr_rel_ship_mngr ?></span></h6>-->
		<!--		</div>-->
		<!--		<div class="row  justify-content-start gap-5 w-100 g-x-0">-->
		<!--			@foreach($get_rel_mngr_hstry as $row_rl)-->
					<!-- Relationship Manager -->
		<!--			<div class="col-md-3 border">-->
		<!--				<div class="fw-bold">Relationship Manager</div>-->
		<!--				<div><?php echo $row_rl->relationship_manager; ?></div>-->
		<!--			</div>-->
					<!-- Assigned By -->
		<!--			<div class="col-md-3 border">-->
		<!--				<div class="fw-bold">Assigned By</div>-->
		<!--				<div><?php echo $row_rl->admin_email; ?></div>-->
		<!--			</div>-->
					<!-- Date -->
		<!--			<div class="col-md-3 border">-->
		<!--				<div class="fw-bold">Date</div>-->
		<!--				<div><?php echo $row_rl->date; ?></div>-->
		<!--			</div>-->
		<!--			@endforeach-->
		<!--		</div>-->
		<!--	</div>-->
		<!--</div>-->
		<div class="card-body pbst-25">
                <div class="boxes">
            
                    <!-- Highlighted Current RM -->
                    <div class="mb-3 p-3 pl-0">
                        <h6 class="mb-0 sub-text">
                            Current Relationship Manager :
                            <span>{{ $curr_rel_ship_mngr }}</span>
                        </h6>
                    </div>
            
                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Relationship Manager</th>
                                    <th>Assigned By</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($get_rel_mngr_hstry as $row_rl)
                                <tr>
                                    <td>{{ $row_rl->relationship_manager }}</td>
                                    <td>{{ $row_rl->admin_email }}</td>
                                    <td>{{ $row_rl->date }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
            
                </div>
            </div>

	</div>
	<div id="act_deact_history"></div>
</div>