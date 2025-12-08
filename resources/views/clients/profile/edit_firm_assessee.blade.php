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
		/*Firm assessee variable start*/
		$firm_regn_no = '';
		$firm_regn_date = '';

		if($get_firm_assesseeInfo->isNotEmpty()){
			foreach ($get_firm_assesseeInfo as $firm_ass_row)    {
				$firm_regn_no = $firm_ass_row->firm_regn_no;
				$firm_regn_date = $firm_ass_row->firm_regn_date;
			}
		}
		/*Firm assessee variable end*/	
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
                        <form action="{{ route('client.edit_firm_assessee_info') }}" method="POST">
                            @csrf
                            <input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id" />

                            <!-- Wallet Name -->
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Firm Registration No</label>
                                <div class="col-md-8">
                                    <input class="form-control" value="<?php echo $firm_ass_row->firm_regn_no; ?>" name="firm_regn_no" id="firm_regn_no" required>
                                </div>
                            </div>

                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Firm Registration Date</label>
                                <div class="col-md-8">
                                    <input class="form-control" value="<?php echo $firm_ass_row->firm_regn_date; ?>" name="firm_regn_date" id="firm_regn_date" type="text" >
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
            const firm_regn_date = flatpickr("#firm_regn_date", {
                dateFormat: "d/m/Y",
                allowInput: false,
				maxDate: "today"
            });
        });
    </script>
@endsection
