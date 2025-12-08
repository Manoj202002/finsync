<div class="col-4 card-border-box">
	<h6 class="card-title">Client Profile Picture</h6>
	<div class="row g-4 align-items-start m-0 p-15">
		<!-- Image Preview Section -->
		<div class="col-12 text-center mt-0">
			@if($orig_name != '' && Storage::disk('public')->exists($orig_name))
			<img src="{{ Storage::url($orig_name) }}" class="img-fluid rounded border" alt="Profile Photo" style="width:150px"> 
			@else
			<div class="border rounded p-3 bg-light">
				<p class="mb-0 text-muted">No Photo Available</p>
			</div>
			@endif
		</div>
		<!-- Upload Section -->
		<div class="col-12">
			<form action="{{ route('client.profile_pic') }}"
				enctype="multipart/form-data" method="post">
				{{ csrf_field() }}
				<input type="hidden" name="assessee_id" value="<?php echo $info->assessee_id ?>">
				<div class="mb-3">
					<label for="profile_image" class="form-label">Upload Image</label>
					<input type="file" id="profile_image" name="profile_image" class="form-control" required
						onchange="validateImage(this,'profile_image');">
				</div>
				@if($is_act_r_nt == 1 )
				<button type="submit" class="btn btn-primary">
					Upload Image
				</button>
				@endif
			</form>
		</div>
	</div>
</div>