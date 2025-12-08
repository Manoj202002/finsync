@extends('layouts.theme')

@section('styles')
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

	//assessee_other_details_variables
		/*Individual assessee variable start*/
		$aadhaar_num = '';
		$edu_qualification = '';
		$occupation = '';
		$father_name = '';
		$spouse_name = '';
		$dom = '';

		if($get_ind_assesseeInfo->isNotEmpty()){
			foreach ($get_ind_assesseeInfo as $ind_ass_row)   {
				 $aadhaar_num = $ind_ass_row->aadhaar_num;
				$edu_qualification = $ind_ass_row->edu_qualification;
				$occupation = $ind_ass_row->occupation;
				$father_name = $ind_ass_row->father_name;
				$spouse_name = $ind_ass_row->spouse_name;
				$dom = $ind_ass_row->dom;
			}
		}
		/*Individual assessee variable end*/	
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
                        <form action="{{ route('client.edit_indvidual_assessee_info') }}" method="POST">
                            @csrf
                            <input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id" />

                            <!-- Wallet Name -->
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Aadhaar No</label>
                                <div class="col-md-8">
                                    <input class="form-control" value="<?php echo $ind_ass_row->aadhaar_num; ?>" name="aadhaar_num" id="aadhaar_num" required>
                                </div>
                            </div>

                            <!-- Linked Mobile -->
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Educational Qualification</label>
                                <div class="col-md-8">
                                    <input class="form-control" value="<?php echo $ind_ass_row->edu_qualification; ?>" name="edu_qualification" id="edu_qualification">
                                </div>
                            </div>

                            <!-- From Date -->
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Occupation</label>
                                <div class="col-md-8">
                                    <input class="form-control" type="text" value="<?php echo $ind_ass_row->occupation; ?>" name="occupation" id="occupation">
                                </div>
                            </div>

                            <!-- To Date -->
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Father Name</label>
                                <div class="col-md-8">
                                    <input class="form-control" value="<?php echo $ind_ass_row->father_name; ?>" name="father_name" id="father_name" type="text" >
                                </div>
                            </div>
							
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Spouse Name</label>
                                <div class="col-md-8">
                                    <input class="form-control" value="<?php echo $ind_ass_row->spouse_name; ?>" name="spouse_name" id="spouse_name" type="text">
                                </div>
                            </div>

                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Date of Marriage</label>
                                <div class="col-md-8">
                                    <input class="form-control" value="<?php echo $ind_ass_row->dom; ?>" name="dom" id="dom" type="text" >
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
	<script src="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const dom = flatpickr("#dom", {
                dateFormat: "d/m/Y",
                allowInput: false,
				maxDate: "today"
            });
        });
    </script>
@endsection
