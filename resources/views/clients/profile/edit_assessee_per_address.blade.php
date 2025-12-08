@extends('layouts.theme')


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
		}
	}

	//address_variables
	$line_1 = '';
	$line_2 = '';
	$line_3 = '';
	$city = '';
	$state = '';
	$pincode = '';
	$country = '';
	$is_corr_addr_same = '';


	if($addressInfo->isNotEmpty()){
		foreach ($addressInfo as $adrsrow)    {
			$line_1 = $adrsrow->line_1;
			$line_2 = $adrsrow->line_2;
			$line_3 = $adrsrow->line_3;
			$city = $adrsrow->city;
			$state = $adrsrow->state;
			$pincode = $adrsrow->pincode;
			$country = $adrsrow->country;
			$is_corr_addr_same = $adrsrow->is_corr_addr_same;
			
		}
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
                        <form action="{{ route('client.edit_assessee_per_address_info') }}" method="POST">
                            @csrf
                            <input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id" />

                            <!-- Wallet Name -->
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Line 1</label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" id="line_1"
                                        name="line_1" value="{{ $adrsrow->line_1 }}" required>
                                </div>
                            </div>

                            <!-- Linked Mobile -->
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Line 2</label>
                                <div class="col-md-8">
                                    <input class="form-control" id="line_2" name="line_2" value="{{ $adrsrow->line_2 }}"
                                        required>
                                </div>
                            </div>
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Line 3</label>
                                <div class="col-md-8">
                                    <input class="form-control" id="line_3" name="line_3" value="{{ $adrsrow->line_3 }}"
                                        required>
                                </div>
                            </div>
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">City</label>
                                <div class="col-md-8">
                                    <input class="form-control" id="city" name="city" value="{{ $adrsrow->city }}"
                                        required>
                                </div>
                            </div>
							                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">State</label>
                                <div class="col-md-8">
                                    <input class="form-control" id="state" name="state" value="{{ $adrsrow->state }}"
                                        required>
                                </div>
                            </div>
							                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Pincode</label>
                                <div class="col-md-8">
                                    <input class="form-control" id="pincode" name="pincode" value="{{ $adrsrow->pincode }}"
                                        required>
                                </div>
                            </div>
							                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Country</label>
                                <div class="col-md-8">
                                    <input class="form-control" id="country" name="country" value="{{ $adrsrow->country }}"
                                        required>
                                </div>
                            </div>
							<div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Is Correspondence Address<br/>same as Personal Address ?</label>
                                <div class="col-md-8">
									<div class="form-check radios mt-1">
										<div><input name="is_corr_addr_same" class="form-check-input" type="radio" value="1" id="p_add_same" <?php echo ($is_corr_addr_same== "1")?'checked':'' ?>>
											<label class="form-check-label" for="defaultRadio1"> Yes </label>
										</div>
										<div>
											<input name="is_corr_addr_same" class="form-check-input" type="radio" value="0" id="p_add_not_same" <?php echo ($is_corr_addr_same== "0")?'checked':'' ?>>
											<label class="form-check-label" for="defaultRadio1"> No </label>
										</div>
									</div>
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


