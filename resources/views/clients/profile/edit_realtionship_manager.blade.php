@extends('layouts.theme')

@section('styles')
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/select2/select2.css') }}" />
@endsection
@section('content')
	<?php
		$assessee_id = '';
		$assessee_name = '';
		$assessee_pan = '';
		$assessee_group_code = '';
		$assessee_type = '';
		$assessee_type_desc = '';


		if($assesseeInfo->isNotEmpty())	{
			foreach ($assesseeInfo as $info){
				$assessee_id = $info->assessee_id;
				$assessee_name = $info->assessee_name;
				$assessee_pan = $info->assessee_pan;
				$assessee_group_code = $info->assessee_group_code;
				$assessee_type = $info->assessee_type;
				$assessee_type_desc = $info->assessee_type_desc;
				$rel_ship_mngr = $info->rel_ship_mngr;
			}
		}
		$rel_mngr_nal = "";

		foreach ($get_rel_mngr_info as $row2) {
			//$rel_mngr_nal = $row2->uFullName;
			$rel_mngr_nal = $row2->name;
		}

		if($rel_mngr_nal == ""){
		  $rel_mngr_nal = "";
		}

		$admin_email = Auth::user()->email;
	?>
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Header -->
        <div class="d-flex justify-content-between align-item-center bd-container">
            <h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex">
                <span class="stash--wallet"></span>Edit Realtionship Manager
            </h5>
            <ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">Dashboard</a> 
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('assessees.index') }}">Assessees List</a> 
                </li>				
                <li class="breadcrumb-item active">Edit Realtionship Manager</li>
            </ul>
        </div>

        <!-- DataTable with Buttons -->
        <div class="card">
            <div class=" p-30">

                <div class=" row justify-content-center">
                    <div class=" col-8">
                        <form action="{{ route('client.update_realtionship_manager') }}" method="POST">
                            @csrf
							<input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id" />
							<input type="hidden" value="<?php echo $admin_email; ?>" name="admin_email" />

                            <!-- Wallet Name -->
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Relationship Manager's</label>
                                <div class="col-md-8">
									<select id="relationship_manag_id" class="select2 form-select" data-allow-clear="true" name="relationship_manag_id" required>
										<option value="">Select</option>
										<?php foreach($get_users as $user){ 
											$selected = "";
											if ($rel_ship_mngr == $user->email) {
												$selected = "selected";
											}
											echo '<option value="'.$user->email.'" '. $selected .'>'. $user->email .'</option>';
										} ?>
									</select>
                                </div>
                            </div>

							<!-- Buttons -->
                            <div class="mt-4 row">
                                <div class="offset-3 col-md-8 d-flex gap-4 justify-content-center"> 
									<button type="submit" class="btn btn-primary ">Submit</button>
                                    <a href="{{ route('client.view_assessee',$info->assessee_id) }}" class="btn btn-secondary">Cancel</a> 
                                </div>
                            </div>

                        </form>

                    </div>
                </div>

                <!-- HTML5 Inputs -->
            </div>
        </div>
    </div>

@endsection

@section('scripts')
	<script src="{{ asset('public/assets/vendor/libs/select2/select2.js')}}"></script>
	<script src="{{ asset('public/assets/js/forms-selects.js')}}"></script>
@endsection
