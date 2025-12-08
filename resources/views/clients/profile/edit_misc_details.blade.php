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
				$group_code_and_name = $info->assessee_group_code." - ".$info->gn ;
			}
		}

	//assessee_other_details_variables
		/*MISC variable start*/
		$misc_text = '';
		if($get_misc_Info->isNotEmpty()){
			foreach ($get_misc_Info as $misc_row)    {
				$misc_text = $misc_row->misc_text;
			}
		}
		/*MISC variable end*/	
	?>
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Header -->
        <div class="d-flex justify-content-between align-item-center bd-container">
            <h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex">
                <span class="stash--wallet"></span>Miscellaneous Information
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
                        <form action="{{ route('client.edit_misc_details_info') }}" method="POST">
                            @csrf
                            <input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id" />
                            <!-- Wallet Name -->
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Text</label>
                                <div class="col-md-8">
                                    <input class="form-control" name="misc_text" value="<?php echo $misc_row->misc_text; ?>" id="misc_text" type="text" required>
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


