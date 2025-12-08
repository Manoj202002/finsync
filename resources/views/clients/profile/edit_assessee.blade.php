@extends('layouts.theme')

@section('styles')
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/select2/select2.css') }}" />
	<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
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
				$group_code_and_name = $info->assessee_group_code." - ".$info->gn ;
			}
		}

		foreach ($assesseeInfo as $grouprowss) {
		  $category = $grouprowss->category;
		}	
	?>
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Header -->
        <div class="d-flex justify-content-between align-item-center bd-container">
            <h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex">
                <span class="stash--wallet"></span>Assessee Information
            </h5>
            <ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">Dashboard</a> 
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('assessees.index') }}">Assessees List</a> 
                </li>				
                <li class="breadcrumb-item active">Edit Assessee</li>
            </ul>
        </div>

        <!-- DataTable with Buttons -->
        <div class="card">
            <div class=" p-30">

                <div class=" row justify-content-center">
                    <div class=" col-8">
                        <form action="{{ route('client.edit_assessee_info') }}" method="POST">
                            @csrf
                            <input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id" />

                            <!-- Wallet Name -->
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Name</label>
                                <div class="col-md-8">
                                    <input class="form-control" id="assessee_name"
                                        name="assessee_name" value="{{ $info->assessee_name }}" required>
                                </div>
                            </div>

                            <!-- Linked Mobile -->
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">PAN No</label>
                                <div class="col-md-8">
                                    <input class="form-control" id="assessee_pan" name="assessee_pan" value="{{ $info->assessee_pan }}"
                                        required>
                                </div>
                            </div>

                            <!-- From Date -->
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Mobile No</label>
                                <div class="col-md-8">
                                    <input class="form-control" type="text" name="mobile_no" id="mobile_no"
                                        value="<?php echo $info->mobile_no; ?>">
                                </div>
                            </div>

                            <!-- To Date -->
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Email ID</label>
                                <div class="col-md-8">
                                    <input class="form-control" name="email_id" id="email_id" type="email" value="<?php echo $info->email_id; ?>">
                                </div>
                            </div>
							
							<?php if(Auth::user()->user_role == 'admin' || Auth::user()->user_role == 'second_reviewer'): ?>
                            <!-- Association Optional -->
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Group</label>
                                <div class="col-md-8">
									<select id="assessee_group_code" class="select2 form-select" data-allow-clear="true" name="assessee_group_code" required>
										<option value="">Select</option>
										<?php foreach($assesseegroupRecords as $grouprow){ 
											$selected = "";
											if ($assessee_group_code == $grouprow->group_code) {
												$selected = "selected";
											}
											echo '<option value="'.$grouprow->group_code.'" '. $selected .'>'.$grouprow->group_code.' - '.$grouprow->group_name.'</option>';
										} ?>
									</select>
                                </div>
                            </div>
							<?php endif; ?>
							
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Category</label>
                                <div class="col-md-8">
									<select id="category" name="category" class="form-select" required>
										<option value="">Select Category</option>
										<option value="Regular" <?php if($category == "Regular"){ echo "selected"; }else{} ?> >Regular</option>
										<option value="Consulting" <?php if($category == "Consulting"){ echo "selected"; }else{} ?>>Consulting</option>
									</select>
                                </div>
                            </div>

                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Type</label>
                                <div class="col-md-8">
									<select id="assessee_type" class="select2 form-select" data-allow-clear="true" name="assessee_type" required>
										<option value=""<?php if($assessee_type == '0'){ echo 'selected';} ?>>Select Type</option>
										<?php foreach($assesseetypeRecords as $typerow){ ?>
										<option value="<?=$typerow->assessee_type_code?>" <?php if($typerow->assessee_type_code == $assessee_type){ echo 'selected';} ?>><?=$typerow->assessee_type_desc?></option>
										 <?php } ?>
									</select>
                                </div>
                            </div>

                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Date of Birth / Formation</label>
                                <div class="col-md-8">
                                    <input class="form-control" name="dob" id="dob" type="text" value="<?php echo date("d/m/Y", strtotime($info->dob)); ?>">
                                </div>
                            </div>

                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Assessed Since (A.Y.)</label>
                                <div class="col-md-8">
                                    <input class="form-control" name="assessed_since" id="assessed_since" type="text" value="<?php echo $info->assessed_since; ?>">
                                </div>
                            </div>		


                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Reference</label>
                                <div class="col-md-8">
                                    <input class="form-control" name="reference" id="reference" type="text" value="<?php echo $info->reference; ?>">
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
	<script src="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const dob = flatpickr("#dob", {
                dateFormat: "d/m/Y",
                allowInput: false,
				maxDate: "today"
            });
        });
    </script>
@endsection
