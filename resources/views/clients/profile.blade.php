@extends('layouts.theme')
@section('styles')
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
<!-- Row Group CSS -->
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/@form-validation/form-validation.css') }}" />
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
@endsection
@section('content')
<?php
$user_role = Auth::user()->user_role;
$admin_email = Auth::user()->email;

$assessee_id = '';
$assessee_name = '';
$assessee_pan = '';
$assessee_type_desc = '';
$curr_rel_ship_mngr = '';

if ($assesseeInfo->isNotEmpty()) {
    foreach ($assesseeInfo as $info) {
        $assessee_id = $info->assessee_id;
        $assessee_name = $info->assessee_name;
        $assessee_pan = $info->assessee_pan;
        $assessee_type_desc = $info->assessee_type_desc;
        $curr_rel_ship_mngr = $info->rel_ship_mngr;
    }
}


	foreach ($active_inactive_status_block as $row_block) {
		$is_act_r_nt = $row_block->active_inact_status;
	}


    $active_inact_status = "";

    foreach($current_status_rel_nd_client as $row_cli_status) { 
        $active_inact_status = $row_cli_status->active_inact_status;
    }

    if($active_inact_status != ""){
        if($active_inact_status == "0"){
            $active_inact_status = "Inactive";
        }else{
            $active_inact_status = "Active";
        }
    }
	
    $orig_name = "";

	if (!empty($get_assess_profile)) {
		$orig_name = $get_assess_profile->file_path;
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

$cor_line_1 = '';
$line_2 = '';
$line_3 = '';
$city = '';
$state = '';
$pincode = '';
$country = '';



if($corraddressInfo->isNotEmpty()){
    foreach ($corraddressInfo as $cor_adrsrow)    {
        $cor_line_1 = $cor_adrsrow->cor_line_1;
		$line_2 = $cor_adrsrow->line_2;
		$line_3 = $cor_adrsrow->line_3;
		$city = $cor_adrsrow->city;
		$state = $cor_adrsrow->state;
		$pincode = $cor_adrsrow->pincode;
		$country = $cor_adrsrow->country;
		
        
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
	
	$firm_regn_no = '';
	$firm_regn_date = '';

	if($get_firm_assesseeInfo->isNotEmpty()){
		foreach ($get_firm_assesseeInfo as $firm_ass_row)    {
			$firm_regn_no = $firm_ass_row->firm_regn_no;
			$firm_regn_date = $firm_ass_row->firm_regn_date;
		}
	}	
	
	
	$gst = '';
	$tan = '';
	$iec = '';

	/*if($get_firm_entityInfo->isNotEmpty()){
		foreach ($get_firm_entityInfo as $firm_enty_row)    {
			$gst = $firm_enty_row->gst;
			$tan = $firm_enty_row->tan;
			$iec = $firm_enty_row->iec;
		}
	}*/

	$cin = '';
	if($get_comp_assesseeInfo->isNotEmpty()){
		foreach ($get_comp_assesseeInfo as $comp_ass_row)    {
			$cin = $comp_ass_row->cin;
		}
	}

	$c_gst = '';
	$tan = '';
	$iec = '';
	/*if($get_comp_entityInfo->isNotEmpty()){
		foreach ($get_comp_entityInfo as $comp_enty_row)    {
			$c_gst = $comp_enty_row->gst;
			$tan = $comp_enty_row->tan;
			$iec = $comp_enty_row->iec;
		}
	}*/

	$reg_num_12a = '';
	$reg_num_80g = '';
	if($get_trust_assesseeInfo->isNotEmpty()){
		foreach ($get_trust_assesseeInfo as $trust_ass_row)  {
			$reg_num_12a = $trust_ass_row->reg_num_12a;
			$reg_num_80g = $trust_ass_row->reg_num_80g;
		}
	}

	$misc_text = '';
	if($get_misc_Info->isNotEmpty()){
		foreach ($get_misc_Info as $misc_row)    {
			$misc_text = $misc_row->misc_text;
		}
	}

//communication_variables
	$mobile_num = '';
	$email_id = '';
	$whatsapp_num = '';
	$landline_num = '';


	if($communicationInfo->isNotEmpty())
	{
		foreach ($communicationInfo as $commrow)
		{
			$mobile_num = $commrow->mobile_num;
			$email_id = $commrow->email_id;
			$whatsapp_num = $commrow->whatsapp_num;
			$landline_num = $commrow->landline_num;
		}
	}
	//Logic for Finaancial Year Selection
	if (date('m') > 10) {
    
        $last_year1 = date('Y')-5;
        $last_year2 = date('Y')-4;
        $last_year3 = date('Y')-3;
        $last_year4 = date('Y')-2;
        $last_year5 = date('Y')-1;
        $curr_year = date('Y');
        $next_year = date('Y') +1;
        $next_year1 = date('Y') +2;
        
        $last_year2_sub = substr($last_year2,2);
        $last_year3_sub = substr($last_year3,2);
        $last_year4_sub = substr($last_year4,2);
        $last_year5_sub = substr($last_year5,2);
        
        $next_year_sub = substr($next_year,2);
        $next_year1_sub = substr($next_year1,2);
        $curr_year_sub = substr($curr_year,2);
        
        $year_1 = $last_year1." - ".$last_year2_sub;
        $year_2 = $last_year2." - ".$last_year3_sub;
        $year_3 = $last_year3." - ".$last_year4_sub;
        $year_4 = $last_year4." - ".$last_year5_sub;
        $year_5 = $last_year5." - ".$curr_year_sub;
        $year_6 = $curr_year." - ".$next_year_sub;
        $year_7 = $next_year." - ".$next_year1_sub;
	} else {
        $last_year1 = date('Y')-6;
        $last_year2 = date('Y')-5;
        $last_year3 = date('Y')-4;
        $last_year4 = date('Y')-3;
        $last_year5 = date('Y')-2;
        $last_year6 = date('Y')-1;
        $curr_year = date('Y');
        $next_year = date('Y') +1;
  
        
        $last_year2_sub = substr($last_year2,2);
        $last_year3_sub = substr($last_year3,2);
        $last_year4_sub = substr($last_year4,2);
        $last_year5_sub = substr($last_year5,2);
        $last_year6_sub = substr($last_year6,2);
        
        $curr_year_sub = substr($curr_year,2);
        $next_year_sub = substr($next_year,2);
  
        $year_1 = $last_year1." - ".$last_year2_sub;
        $year_2 = $last_year2." - ".$last_year3_sub;
        $year_3 = $last_year3." - ".$last_year4_sub;
        $year_4 = $last_year4." - ".$last_year5_sub;
        $year_5 = $last_year5." - ".$last_year6_sub;
        $year_6 = $last_year6." - ".$curr_year_sub;
        $year_7 = $curr_year." - ".$next_year_sub;
	}	
	$fin_year = Session::get('fin_year');
	//$fin_year = '2025 - 26';
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center bd-container pr-0">
            <div class="d-flex justify-content-between   flex-column ">
            <h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex">
    			<span class="proicons--bank icon"></span> Client Details
    		</h5>
    		<ul class="breadcrumb mt-1">
    			<li class="breadcrumb-item">
    				<a href="{{ route('dashboard') }}">Dashboard</a>
    			</li>
    			<li class="breadcrumb-item">
    				<a href="{{ route('assessees.index') }}">Clients List
    				</a>
    			</li>
    			<li class="breadcrumb-item active">Client View</li>
    		</ul>
        </div>
        
        <div class="finYearSelect">
            <form id="finyearForm" action="{{ route('client.update_finyear') }}" method="post">
                @csrf
				<input type="hidden" name="assessee_id" value="<?php echo $info->assessee_id ?>">
				<div class="drop-down">
                    <label for="fin_yearInput" class="form-label">Financial Year</label>
                    <select id="fin_year" class="form-select" name="fin_year" required>
						<option value="<?php echo $year_7; ?>" <?php if($fin_year == $year_7){echo 'selected';} ?>><?php echo $year_7; ?></option>
						<option value="<?php echo $year_6; ?>" <?php if($fin_year == $year_6){echo 'selected';} ?>><?php echo $year_6; ?></option>
						<option value="<?php echo $year_5; ?>" <?php if($fin_year == $year_5){echo 'selected';} ?>><?php echo $year_5; ?></option>
						<option value="<?php echo $year_4; ?>" <?php if($fin_year == $year_4){echo 'selected';} ?>><?php echo $year_4; ?></option>
						<?php if (date('m') > 10): ?><option value="<?php echo $year_3; ?>" <?php if($fin_year == $year_3){echo 'selected';} ?>><?php echo $year_3; ?></option><?php endif; ?>
					</select>
                </div>
				<button type="submit" name="submit" id="finyearForm_submit" style="display:none;">Submit</button>
            </form>
        </div>
    </div>
    
    
    <!-- DataTable with Buttons -->
    <div class="card">
        <div class=" p-30">
            <div class="row gap-10 ">
				@include('clients.profile.section.client_basic_info')
				@include('clients.profile.section.profile_picture')
				@if(session('scrollTo') && session('scrollTo') == 'rel_mngr_info')
				<div id="rel_mngr_info"></div>
				@endif
            </div>
			
			<!--Relationship manager START-->
            @include('clients.profile.section.rel_mngr_info')
			<!--Relationship manager END-->
			
			<!-- Client Active / Inactive History  START-->
			@if($user_role == 'admin')
				@include('clients.profile.section.act_deact_history')
			@endif
			<!-- Client Active / Inactive History  END-->
			
			<!-- Communication Information  START-->
			@include('clients.profile.section.comm_info')
			<!-- Communication Information  END-->
			
			<!-- Personal Address / Correspondence Address START-->
			@include('clients.profile.section.address_info')
			<!-- Personal Address / Correspondence Address END-->
			
			<!-- Company Additional Information START -->
			@include('clients.profile.section.comp_add_info')
			<!-- Company Additional Information END -->
			
			<!-- Documents section START-->
			@include('clients.profile.section.documents')
			<!-- Documents section END-->
			
			<!-- Business Related Information START -->
			@include('clients.profile.section.business_info')
			<!-- Business Related Information END -->
			
			<!-- Business Documents START -->
			@include('clients.profile.section.bus_doc')
			<!-- Business Documents END -->
			
			<!-- Miscellaneous details Start -->
			@include('clients.profile.section.miscellaneous_info')
			<!-- Miscellaneous details END -->












        </div>
    </div>
    <hr class="my-12" />
</div>



<!-- Modal Starts-->










<!-- Modal End-->
@endsection
@section('scripts')
<script src="{{ asset('public/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{ asset('public/assets/vendor/libs/moment/moment.js')}}"></script>
<script src="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
<script src="{{ asset('public/assets/vendor/libs/@form-validation/popular.js')}}"></script>
<script src="{{ asset('public/assets/vendor/libs/@form-validation/bootstrap5.js')}}"></script>
<script src="{{ asset('public/assets/vendor/libs/@form-validation/auto-focus.js')}}"></script>
<script src="{{ asset('public/assets/js/tables-datatables-basic.js')}}"></script>
<script>
	function ShowHideDiv() {
		var type = document.getElementById("entity_type").value;

		// Hide all sections first
		document.getElementById("TAN_Info").style.display = "none";
		document.getElementById("GST_Info").style.display = "none";
		document.getElementById("IEC_Info").style.display = "none";

		// Show the selected section
		if (type === "TAN") {
			document.getElementById("TAN_Info").style.display = "block";
		} 
		else if (type === "GST") {
			document.getElementById("GST_Info").style.display = "block";
		} 
		else if (type === "IEC") {
			document.getElementById("IEC_Info").style.display = "block";
		}
	}
	function validateImage(input,fileid) { 
		//alert(input);
		//var id= $(input).attr('id');
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			var filesize=input.files[0].size;
			var fileext = jQuery("#"+fileid).val().split('.').pop().toLowerCase();
			if(jQuery.inArray(fileext, ['jpg','jpeg','png','gif']) == -1) {
				alert('invalid extension!');
				jQuery("#"+fileid).val("");
			}else if(filesize>3195979){
				alert("Image must be less than 3Mb");
				jQuery("#"+fileid).val("");
			}else{
					
			}            
		}
	}
	function validateDocument(input,fileid) { 
		//alert(input);
		//var id= $(input).attr('id');
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			var filesize=input.files[0].size;
			var fileext = jQuery("#"+fileid).val().split('.').pop().toLowerCase();
			if(jQuery.inArray(fileext, ['jpg','jpeg','png','xls','pdf','csv','txt']) == -1) {
				alert('invalid extension!');
				jQuery("#"+fileid).val("");
			}else if(filesize>3195979){
				alert("Image must be less than 3Mb");
				jQuery("#"+fileid).val("");
			}else{
					
			}            
		}
	}	
$(document).ready(function () {
	$("#confirmDeactivateBtn").click(function () {
		let form = document.getElementById('deactivateForm');
		form.submit();
	});	
	$("#confirmActivateBtn").click(function () {
		let form = document.getElementById('activateForm');
		form.submit();
	});
	$('#addSecCommInfo').on('hidden.bs.modal', function () {
		$('#add_assessee_alt_communication').trigger("reset");
	});	
	$('#addPrimaryAddress').on('hidden.bs.modal', function () {
		$('#add_assessee_per_address').trigger("reset");
	});	
	$('#addCorrAddress').on('hidden.bs.modal', function () {
		$('#add_assessee_corres_address').trigger("reset");
	});	
	$('#addIndClientAddInfo').on('hidden.bs.modal', function () {
		$('#add_client_add_info').trigger("reset");
	});
	$('#addFirmAddInfo').on('hidden.bs.modal', function () {
		$('#add_firm_add_info').trigger("reset");
	});	
	/*Document Delete*/
	let deleteDocumentUrl = "";

	$(document).on("click", ".doc-delete-btn", function () {
		deleteDocumentUrl = $(this).data("url");
	});

	$("#confirmDocDeleteBtn").click(function () {
		if (deleteDocumentUrl) {
			let form = document.getElementById('deleteDocForm');
			form.action = deleteDocumentUrl;
			form.submit();
		}
	});
	/*Business Document Delete*/
	let deleteBdocumentUrl = "";

	$(document).on("click", ".bdoc-delete-btn", function () {
		deleteBdocumentUrl = $(this).data("url");
	});

	$("#confirmBdocDeleteBtn").click(function () {
		if (deleteBdocumentUrl) {
			let form = document.getElementById('deleteBdocForm');
			form.action = deleteBdocumentUrl;
			form.submit();
		}
	});	
	$("#fin_year").change(function () {
		$('#finyearForm_submit').trigger('click');
	});
});		
</script>
	<script src="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
    <script>
		let firm_regn_date, dom;
        document.addEventListener("DOMContentLoaded", function() {
            const firm_regn_date = flatpickr("#firm_regn_date", {
                dateFormat: "d/m/Y",
                allowInput: false,
				maxDate: "today"
            });
            const dom = flatpickr("#dom", { /*Newly Added*/
                dateFormat: "d/m/Y",
                allowInput: false,
				maxDate: "today"
            });				
        });
		@if(session('scrollTo'))
			document.addEventListener('DOMContentLoaded', function () {
				const id = @json(session('scrollTo'));
				const el = document.getElementById(id);
				if (el) {
					const headerOffset = document.querySelector('.navbar')?.offsetHeight || 0;
					const elementPosition = el.getBoundingClientRect().top + window.pageYOffset;
					const offsetPosition = elementPosition - headerOffset - 10;
					window.scrollTo({ top: offsetPosition, behavior: 'smooth' });
				}
			});
		@endif	
	</script>
@endsection