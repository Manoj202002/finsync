@extends('layouts.theme') 
@section('styles')
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
<!-- Row Group CSS -->
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/@form-validation/form-validation.css') }}" /> 
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/select2/select2.css') }}" />
@endsection 
@section('content')
<?php
$assessee_id = '';
if ($assesseeInfo->isNotEmpty()) {
    foreach ($assesseeInfo as $info) {
        $assessee_id = $info->assessee_id;
    }
}
if ($life_insurance_Info->isNotEmpty()) {
    foreach ($life_insurance_Info as $row) {
        $life_insurance_sys_id = $row->life_insurance_sys_id;
        $policy_number = $row->policy_number;
        $insurer_name = $row->insurer_name;
        $alias_insurer_name = $row->alias_insurer_name;
        $from = $row->from;
        $to = $row->to;
        $date_of_opening = $row->from;
        $date_of_closure = $row->to;		
    }
}
if (date('m') > 3) {
	$last_year = date('Y')-1;
	$curr_year = date('Y');
	$next_year = date('Y') +1;
	$next_year_sub = substr($next_year,2);
	$curr_year_sub = substr($curr_year,2);
	
	$year_1 = $last_year." - ".$curr_year_sub;
    $year_2 = $curr_year." - ".$next_year_sub;
} else {
	$last_year_1 = date('Y')-1;
    $last_year_2 = date('Y')-2;
	$curr_year = date('Y');
	$last_year_1_sub = substr($last_year_1,2);
	$curr_year_sub = substr($curr_year,2);
	
	$year_1 = $last_year_2." - ".$last_year_1_sub;
    $year_2 = $last_year_1." - ".$curr_year_sub;
}
$doo = substr($from,3,2);
$doc = substr($to,3,2);
$dooy = substr($from,6);
$docy = substr($to,6);

$fin_year = Session::get('fin_year');
$user_role = Auth::user()->user_role;

$bank_st_periods_array = [];
foreach ($list_bank_statements as $row2) {
	$bank_st_periods = $row2->period;
	$bank_st_periods_array[] = explode (", ", $bank_st_periods);
} 
$tot_period_val_array = [];
foreach ($bank_st_periods_array as $period_array) {
	foreach ($period_array as $period_value) {
		$tot_period_val_array[] = $period_value;
	} 
} 
$doom = substr($date_of_opening,3,2);
$docm = substr($date_of_closure,3,2);
$dooy = substr($date_of_opening,6);
$docy = substr($date_of_closure,6);
$fin_year_1 = substr($fin_year,0,4);
$fin_year_2 = substr(date('Y-m-d'),0,2).substr($fin_year,7,2);
foreach ($active_inactive_status_block as $row_block) {
    $is_act_r_nt = $row_block->active_inact_status;
}
?>
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="d-flex justify-content-between align-item-center bd-container">
        <h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex">
            <span class="stash--wallet"></span>Selected Financial year: {{ $fin_year }}
        </h5>
        <ul class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">Dashboard</a>
            </li>
			<li class="breadcrumb-item">
				<a href="{{ route('assessees.index') }}">Clients List
				</a>
			</li>
			<li class="breadcrumb-item">
				<a href="{{ route('client.insurance.life',$assessee_id) }}">Life Insurance List
				</a>
			</li>
            <li class="breadcrumb-item active">Life Insurance Statement Information</li>
        </ul>
    </div>
    <!-- DataTable with Buttons -->
    <div class="card">
        <div class=" p-30 pt-15">
            <div class="row justify-content-center gap-2 flex-nowrap">
                <div class="col-xl-4 col-12 card-border-box">
                    <h6 class="card-title mb-30 text-md-start text-center align-items-center justify-content-between d-flex">
						Life Insurance Information 
						<?php if($is_act_r_nt == 1 ): ?>
						<a href="javascript:;" class="btn btn-secondary waves-effect waves-light btn-success" 
						data-bs-toggle="modal" data-bs-target="#editPolicyModal">
							<i class="icon-base ti tabler-pencil"></i> Edit
						</a>						
						<?php endif ?>
					</h6>
                    <div class=" p-15">
                        <div class="card-body ewallet p-0">
                            <div class="thumbnail">
                                <div class="caption">
                                    <div class="d-flex justify-content-between align-items-center mb-5">
                                        <h4 class="mb-0 card-title-clamp">{{ $row->alias_insurer_name }}</h4>
                                    </div>
                                    <div class="mb-2 info">
                                        <p><span>Policy Number: </span><?php echo $row->policy_number;?></p>
                                        <p><span>Policy Holder Name: </span> <?php echo $row->policyholder_name;?></p>
                                        <p><span>Sum assured: </span> <?php echo $row->sum_assured;?> </p>
                                        <p><span>Premium Amount:</span> <?php echo $row->amount_of_premium;?></p>
                                        <p><span>Premium Frequency:</span>  <?php echo $row->premium_frequency;?></p>
                                        <p><span>From:</span> <?php echo $row->from;?></p>
										<p><span>To:</span> <?php echo $row->to;?></p>
										<?php if($row->date_inactive != ""): ?>
										<p><span>Date of Inactive:</span> <?php echo $row->date_inactive;?></p>
										<?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8 col-12 card-border-box">
                    <h6 class="card-title mb-30 text-md-start text-center w-100 justify-content-between align-items-center d-flex">
						<div class="d-c-c ">
                          <span class="mi--list"></span> Premium Receipts / Statements
						</div> 
                        <?php if($is_act_r_nt == 1): ?>
                        <a href="javascript" class="btn btn-primary waves-effect waves-light lh-1 stmnt_add_btn" data-bs-toggle="modal" data-bs-target="#addStatement">
                            <span class="jam--plus"></span> Add
                        </a>
						<?php endif; ?>
                    </h6>
                    <div class="card ">
                        <div class="card-datatable table-responsive pt-0" style="">
                            <table class="table table-bordered table-hover" id="simpleTable" width="100%">
                                <thead>
                                    <tr>
                                        <th>Period</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
									@foreach ($list_bank_statements as $row2)
									<tr>
										<?php if($row2->is_prior == "1"): ?>
										<td><?php echo $row2->prior_desc; ?></td>
										<?php else: ?>
										<td><?php echo $row2->period; ?></td>
										<?php endif; ?>
										
										<td class="actions">
											<ul class="list-inline m-0">
												<?php if($is_act_r_nt == 1 ): ?>
												<li class="list-inline-item">
													<button type="button" class="btn px-0 waves-effect waves-light editStatementBtn" data-id="<?php echo $row2->life_ins_statement_id; ?>" data-assesseeid="<?php echo $row2->assessee_id; ?>" data-finyear="" data-bs-toggle="modal" data-bs-target="#editStatement">
														<i class="icon-base ti tabler-pencil"></i>
													</button>
												</li>
												<?php endif ?>
												<li class="list-inline-item">
													<button type="button" class="btn px-0 waves-effect waves-light transactionDoc" 
														data-id="<?php echo $row2->life_ins_statement_id; ?>" 
														data-assesseeid="<?php echo $row2->assessee_id; ?>" 
														data-bankaccid="<?php echo $row2->life_insurance_sys_id; ?>"
														data-bs-toggle="modal" data-bs-target="#transactionDoc">
														<span class="streamline-plump--email-attachment-document"></span>
													</button>
												</li>
											</ul>
										</td>
									</tr>
									@endforeach									
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<!-- Add Statement Modal -->
<div class="modal fade modal-theme" id="addStatement" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-simple modal-edit-user">
        <div class="modal-content">
            <div class="modal-header ">
                <h4 class="modal-title ">Add Statement Details</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
			<div class="modal-body">
                <form id="addStatementForm" action="{{ route('client.add_life_ins_statement') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" value="<?php echo $info->assessee_id; ?>" name="assessee_id"/>
                    <input type="hidden" value="<?php echo $row->life_insurance_sys_id; ?>" name="life_insurance_sys_id"/>
					
					<div class="row mb-3">
						<div class="col-md-6">
							<div class="form-group">
								<label>Financial Year</label>
								<input type="text" name="fin_year" class="form-control" value="{{ $fin_year }}" readonly style="background-color: #e9ecef;">
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-check">
                                <input type="checkbox" class="form-check-input period-check" id="chkPassport" name="is_prior" value="1">
                                <label class="form-check-label" for="general_updts">For Previous Year</label>
                            </div>
						</div>						
					</div>
					<div class="curr_yr_months">
						<div class="form-group d-flex w-100 justify-content-between align-items-center mt-4 mb-0">
							<label>Choose Period(s)</label>
							<div class="form-check check-all">
								<input type="checkbox" id="checkAll" class="form-check-input">
								<label for="checkAll" class="form-check-label"><b>Check All</b></label>
							</div>
						</div>
						<div class="row mt-0 mb-5 g-3 column-gap-3 row-gap-1 pl-5 mb-20 d-flex flex-wrap">
							<div class="form-check">
								<input class="form-check-input period-check" id="add_apr" type="checkbox" name="period[][name]" 
									value="April" <?php if(in_array('April', $tot_period_val_array)){ echo 'disabled'; }?> >
								<label class="form-check-label" for="add_apr" id="lab_add_apr"
								<?php if(in_array('April', $tot_period_val_array)){ echo 'style=color:red;'; }?> >April</label>
							</div>
							<div class="form-check">
								<input class="form-check-input period-check" id="add_may" type="checkbox" name="period[][name]" 
									value="May" <?php if(in_array('May', $tot_period_val_array)){ echo 'disabled'; }?> >
								<label class="form-check-label" for="add_may" id="lab_add_may"
								<?php if(in_array('May', $tot_period_val_array)){ echo 'style=color:red;'; }?> >May</label>
							</div>
							<div class="form-check">
								<input class="form-check-input period-check" id="add_jun" type="checkbox" name="period[][name]" 
									value="June" <?php if(in_array('June', $tot_period_val_array)){ echo 'disabled'; }?> >
								<label class="form-check-label" for="add_jun" id="lab_add_jun"
								<?php if(in_array('June', $tot_period_val_array)){ echo 'style=color:red;'; }?> >June</label>
							</div>
							<div class="form-check">
								<input class="form-check-input period-check" id="add_jul" type="checkbox" name="period[][name]" 
									value="July" <?php if(in_array('July', $tot_period_val_array)){ echo 'disabled'; }?> >
								<label class="form-check-label" for="add_jul" id="lab_add_jul"
								<?php if(in_array('July', $tot_period_val_array)){ echo 'style=color:red;'; }?> >July</label>
							</div>
							<div class="form-check">
								<input class="form-check-input period-check" id="add_aug" type="checkbox" name="period[][name]" 
									value="August" <?php if(in_array('August', $tot_period_val_array)){ echo 'disabled'; }?> >
								<label class="form-check-label" for="add_aug" id="lab_add_aug"
								<?php if(in_array('August', $tot_period_val_array)){ echo 'style=color:red;'; }?> >August</label>
							</div>
							<div class="form-check">
								<input class="form-check-input period-check" id="add_sep" type="checkbox" name="period[][name]" 
									value="September" <?php if(in_array('September', $tot_period_val_array)){ echo 'disabled'; }?> >
								<label class="form-check-label" for="add_sep" id="lab_add_sep"
								<?php if(in_array('September', $tot_period_val_array)){ echo 'style=color:red;'; }?> >September</label>
							</div>
							<div class="form-check">
								<input class="form-check-input period-check" id="add_oct" type="checkbox" name="period[][name]" 
									value="October" <?php if(in_array('October', $tot_period_val_array)){ echo 'disabled'; }?> >
								<label class="form-check-label" for="add_oct" id="lab_add_oct"
								<?php if(in_array('October', $tot_period_val_array)){ echo 'style=color:red;'; }?> >October</label>
							</div>
							<div class="form-check">
								<input class="form-check-input period-check" id="add_nov" type="checkbox" name="period[][name]" 
									value="November" <?php if(in_array('November', $tot_period_val_array)){ echo 'disabled'; }?> >
								<label class="form-check-label" for="add_nov" id="lab_add_nov"
								<?php if(in_array('November', $tot_period_val_array)){ echo 'style=color:red;'; }?> >November</label>
							</div>
							<div class="form-check">
								<input class="form-check-input period-check" id="add_dec" type="checkbox" name="period[][name]" 
									value="December" <?php if(in_array('December', $tot_period_val_array)){ echo 'disabled'; }?> >
								<label class="form-check-label" for="add_dec" id="lab_add_dec"
								<?php if(in_array('December', $tot_period_val_array)){ echo 'style=color:red;'; }?> >December</label>
							</div>
							<div class="form-check">
								<input class="form-check-input period-check" id="add_jan" type="checkbox" name="period[][name]" 
									value="January" <?php if(in_array('January', $tot_period_val_array)){ echo 'disabled'; }?> >
								<label class="form-check-label" for="add_jan" id="lab_add_jan"
								<?php if(in_array('January', $tot_period_val_array)){ echo 'style=color:red;'; }?> >January</label>
							</div>
							<div class="form-check">
								<input class="form-check-input period-check" id="add_feb" type="checkbox" name="period[][name]" 
									value="February" <?php if(in_array('February', $tot_period_val_array)){ echo 'disabled'; }?> >
								<label class="form-check-label" for="add_feb" id="lab_add_feb"
								<?php if(in_array('February', $tot_period_val_array)){ echo 'style=color:red;'; }?> >February</label>
							</div>
							<div class="form-check">
								<input class="form-check-input period-check" id="add_mar" type="checkbox" name="period[][name]" 
									value="March" <?php if(in_array('March', $tot_period_val_array)){ echo 'disabled'; }?> >
								<label class="form-check-label" for="add_mar" id="lab_add_mar"
								<?php if(in_array('March', $tot_period_val_array)){ echo 'style=color:red;'; }?> >March</label>
							</div>						
						</div>
						<span class="error-text" id="err_add_period"></span>
					</div>
					<div class="row mb-3 prior_yr_text" style="display: none;">
						<div>
							<div class="form-group">
								<label>Description</label>
								<input type="text" class="form-control prior_yr_text_val" name="desc">
							</div>
						</div>
					</div>
					<div class="row mb-3 term_custom" style="display: none;">
						<div class="col-md-6">
							<div class="form-group">
								<label>Description</label>
								<input type="text" class="form-control transaction_date" id="datepicker1"  name="start">
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label>Description</label>
								<input type="text" class="form-control transaction_date" id="datepicker2" name="end">
							</div>
						</div>	
						<input type="hidden" class="form-control" value="<?php echo $row->from; ?>" id="datepicker5"/>
						<input type="hidden" class="form-control" value="<?php echo $row->to; ?>" id="datepicker6"/>						
					</div>	
					<div class="mb-3 mt-5">
						<div class="d-flex justify-content-between mb-2">
							<label class="form-label d-flex flex-column">
								Add Documents
								<small class="text-muted green">Allowed: jpg, png, xls, xlsx, csv, pdf, txt (max 5MB)</small>
							</label>
					
							<button type="button" class="btn btn-primary btn-sm" id="add-more-files">
								<span class="jam--plus"></span> Add More
							</button>
						</div>
					
                        <div id="doc-file-input-container">
                            <div class="input-group mb-2 file-row">
                                <input type="file" name="userfile[]" class="form-control" id="userfile1" name="userfile[]" onchange="validateDocument(this,'userfile1');" >
                            </div>
                        </div>
					</div>					
					<div class="modal-footer mt-4 d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary" >Submit</button>
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Edit Statement Modal -->
<div class="modal fade modal-theme" id="editStatement" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-simple">
        <div class="modal-content">
            <div class="modal-header pt-0">
                <h4 class="modal-title">Edit Statement Details</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editStatementForm" action="{{ route('client.edit_life_ins_statement') }}" method="POST">
				@csrf
				<input type="hidden" name="assessee_id" class="assessee_id"/>
				<input type="hidden" name="life_insurance_sys_id" class="bank_acc_id"/>
				<input type="hidden" name="life_ins_statement_id" class="bank_acc_statement_id"/>
				<input type="hidden" name="is_prior" class="is_prior"/>
                <div class="modal-body">
                    <!-- Financial Year -->
                    <div class="mb-3">
                        <label class="form-label">Financial Year</label>
                        <input type="text" id="edit_fin_year" name="fin_year" value="<?php echo $fin_year; ?>" class="form-control" readonly style="background-color: #e9ecef;">
                    </div>
                    <!-- Period Checkboxes -->
					<div class="curr_yr_months_edit">
						<label class="form-label mt-3">Choose Period(s)</label>
						<div class="row g-0 flex-wrap row-gap-1 column-gap-3">
							<div class="form-check">
								<input class="form-check-input" id="edit_apr" type="checkbox" name="period[][name]" value="April" >
								<label class="form-check-label" id="lab_edit_apr" for="edit_apr">April</label>
							</div>
							<div class="form-check">
								<input class="form-check-input" id="edit_may" type="checkbox" name="period[][name]" value="May" >
								<label class="form-check-label" id="lab_edit_may" for="edit_may">May</label>
							</div>
							<div class="form-check">
								<input class="form-check-input" id="edit_jun" type="checkbox" name="period[][name]" value="June" >
								<label class="form-check-label" id="lab_edit_jun" for="edit_jun">June</label>
							</div>
							<div class="form-check">
								<input class="form-check-input" id="edit_jul" type="checkbox" name="period[][name]" value="July" >
								<label class="form-check-label" id="lab_edit_jul" for="edit_jul">July</label>
							</div>
							<div class="form-check">
								<input class="form-check-input" id="edit_aug" type="checkbox" name="period[][name]" value="August" >
								<label class="form-check-label" id="lab_edit_aug" for="edit_aug">August</label>
							</div>
							<div class="form-check">
								<input class="form-check-input" id="edit_sep" type="checkbox" name="period[][name]" value="September" >
								<label class="form-check-label" id="lab_edit_sep" for="edit_sep">September</label>
							</div>
							<div class="form-check">
								<input class="form-check-input" id="edit_oct" type="checkbox" name="period[][name]" value="October" >
								<label class="form-check-label" id="lab_edit_oct" for="edit_oct">October</label>
							</div>
							<div class="form-check">
								<input class="form-check-input" id="edit_nov" type="checkbox" name="period[][name]" value="November" >
								<label class="form-check-label" id="lab_edit_nov" for="edit_nov">November</label>
							</div>
							<div class="form-check">
								<input class="form-check-input" id="edit_dec" type="checkbox" name="period[][name]" value="December" >
								<label class="form-check-label" id="lab_edit_dec" for="edit_dec">December</label>
							</div>
							<div class="form-check">
								<input class="form-check-input" id="edit_jan" type="checkbox" name="period[][name]" value="January" >
								<label class="form-check-label" id="lab_edit_jan" for="edit_jan">January</label>
							</div>
							<div class="form-check">
								<input class="form-check-input" id="edit_feb" type="checkbox" name="period[][name]" value="February" >
								<label class="form-check-label" id="lab_edit_feb" for="edit_feb">February</label>
							</div>
							<div class="form-check">
								<input class="form-check-input" id="edit_mar" type="checkbox" name="period[][name]" value="March" >
								<label class="form-check-label" id="lab_edit_mar" for="edit_mar">March</label>
							</div>							
						</div>
						<span class="error-text" id="err_edit_period"></span>
					</div>
                    <div class="mb-3 prior_yr_text_edit" style="display: none;">
                        <label class="form-label">Description</label>
                        <input type="text" name="desc"  class="form-control desc"  >
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-center">
                    <button id="edit_valid_btn" type="submit" class="btn btn-primary">Update</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog delete-modal modal-simple modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="mb-4">
                    <h5 class="mb-2 text-danger">Confirm Deletion</h5>
                    <p>Are you sure you want to delete this item? This action cannot be undone.</p>
                </div>
                <div class="d-flex justify-content-center gap-3">
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Make sure you have CSRF meta tag in head -->
<meta name="csrf-token" content="{{ csrf_token() }}">
<!--View statement document-->
<div class="modal fade" id="transactionDoc" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header" style="padding: 20px 25px;background: #7367f0">
                <h5 class="modal-title text-white">Transaction Documents</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('client.life_ins_add_stmnt_doc') }}" method="POST" id="addDocForm" enctype="multipart/form-data" class="mt-2">
                    @csrf
                    <input type="hidden" name="assessee_id" class="assessee_id"/>
                    <input type="hidden" name="life_insurance_sys_id" class="bank_acc_id"/>
                    <input type="hidden" name="life_ins_statement_id" class="bank_acc_statement_id"/>
                    <div class="mb-3">
                        <label class="form-label">Financial Year</label>
                        <input type="text" id="doc_fin_year" name="fin_year" value="<?php echo $fin_year; ?>" class="form-control" readonly style="background-color: #e9ecef;">
                    </div>
					<div class="mb-3 mt-5">
                        <div class="d-flex  justify-content-between mb-2">
                            <label class="form-label d-flex flex-column ">Attachment <small class="text-muted green">Allowed: jpg, png, xls, csv, pdf, txt (max 5MB each)</small></label>
                            <button type="button" class="btn btn-primary btn-sm " id="add-more-edit-files">
                                <span class="jam--plus"></span> Add More
                            </button>
                        </div>
                        <div id="edit-doc-file-input-container">
                            <div class="file-row">
                                <input type="file" name="userfile[]" class="form-control" id="edit_userfile1" name="userfile[]" onchange="validateDocument(this,'edit_userfile1');" accept="image/*,.xls,.xlsx,.csv,.pdf,.txt" >
                            </div>
                        </div>
                    </div>
                    <div id="addDocAck" class="mt-2"></div>
                    <button type="submit" class="btn btn-success  mt-1 mb-5">Upload Document(s)</button>
                </form>
				<div id="documentListArea" class="card-border-box mt-3">
					<h6 class="card-title mb-30 text-md-start text-center  d-flex">
						<span class="d-flex align-items-center gap-1"><span class="mi--list">
						</span> Statements<span>
						</span></span>
					</h6>
					<table class="table noborder-table doc-table mb-0" id="statment_docs">

					</table>
				</div>
            </div>
        </div>
    </div>
</div>
<!-- Document Delete -->
<div class="modal fade" id="deleteDocConfirmModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog delete-modal modal-simple modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-body text-center">
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

				<div class="mb-4">
					<h5 class="mb-2 text-danger">Confirm Delete</h5>
					<p>Are you sure you want to delete this item? This action cannot be undone</p>
				</div>

				<div class="d-flex justify-content-center gap-3">
					<button type="button" class="btn btn-danger" id="confirmDocDeleteBtn">Confirm</button>
					<button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
				</div>
			</div>
		</div>
	</div>
</div>
<form id="deleteDocForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
<!-- Edit Policy Modal -->
<div class="modal fade" id="editPolicyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-simple modal-edit-user">
        <div class="modal-content">
            <div class="">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <h4>Edit Policy</h4>
            </div>
            <div class="modal-body">
                <form action="{{ route('client.insurance.update_policy', ['assessee_id' => $assessee_id, 'policy_id' => $row->life_insurance_sys_id]) }}" id="edit_policy_form" method="post" accept-charset="utf-8" class="row g-6">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="assessee_id" value="{{ $assessee_id }}" />
                    <!-- Policy Number -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Policy Number</label>
                        <input class="form-control" name="policy_number" placeholder="Policy Number" id="edit_policy_number" type="text" required value="{{ old('policy_number', $row->policy_number) }}">
                    </div>

                    <!-- Insurer Name -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Name of Insurer</label>
                        <select id="edit_insurer_name" name="insurer_name" class="select2 form-select" data-allow-clear="true" required>
                            <option value="">Select Insurer</option>
                            @foreach($bankslist as $bankrow)
                                <option value="{{ $bankrow->institution_name }}"
                                    {{ (old('insurer_name', $row->insurer_name) === $bankrow->institution_name) ? 'selected' : '' }}>
                                    {{ $bankrow->institution_name }}
                                </option>
                            @endforeach
                            <!--<option value="Others" {{ (old('insurer_name', $row->insurer_name) === 'Others' || (!in_array($row->insurer_name, $bankslist->pluck('institution_name')->toArray()))) ? 'selected' : '' }}>Others</option>-->
                        </select>
                    </div>

                    <!-- Custom insurer name -->
                    <div class="col-12 col-md-6" id="edit_sub_name" style="display: none;">
                        <label class="form-label">Insurer Name</label>
                        <input class="form-control" name="alias_insurer_name" id="edit_alias_insurer_name" type="text" placeholder="Insurer Name" value="{{ old('alias_insurer_name', $row->alias_insurer_name) }}">
                    </div>

                    <!-- Policyholder Name -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Name of policyholder</label>
                        <input class="form-control" name="policyholder_name" id="edit_policyholder_name" type="text" placeholder="Name of policyholder" required value="{{ old('policyholder_name', $row->policyholder_name) }}">
                    </div>

                    <!-- Policy Term - From -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Policy Term – From</label>
                        <input class="form-control" name="from" id="edit_policy_from" type="text" placeholder="From" value="{{ old('from', $row->from) }}">
                    </div>

                    <!-- Policy Term - To -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Policy Term – To</label>
                        <input class="form-control" name="to" id="edit_policy_to" type="text" placeholder="To" value="{{ old('to', $row->to) }}">
                        <span class="error-text" id="err_edit_policy_to"></span>
                    </div>

                    <!-- Sum Assured -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Sum Assured</label>
                        <input class="form-control" name="sum_assured" id="edit_sum_assured" type="text" placeholder="Sum Assured" value="{{ old('sum_assured', $row->sum_assured) }}">
                    </div>

                    <!-- Annual Premium -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Amount of Annual Premium</label>
                        <input class="form-control" name="amount_of_premium" id="edit_amount_of_premium" type="text" placeholder="Amount of Annual Premium" value="{{ old('amount_of_premium', $row->amount_of_premium) }}">
                    </div>

                    <!-- Premium Frequency -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Premium Frequency</label>
                        <select class="form-control" name="premium_frequency" id="edit_premium_frequency" required>
                            <option value="">Select Premium Type</option>
                            @foreach(['Yearly','Half-Yearly','Quarterly','Monthly','Single Premium','Others'] as $pf)
                                <option value="{{ $pf }}" {{ (old('premium_frequency', $row->premium_frequency) === $pf) ? 'selected' : '' }}>{{ $pf }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Is Inactive -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Is Inactive?</label>
                        <select class="form-control" name="is_inactive" id="edit_is_inactive" required>
                            <option value="">Select</option>
                            <option value="Yes" {{ (old('is_inactive', $row->is_inactive) === 'Yes') ? 'selected' : '' }}>Yes</option>
                            <option value="No" {{ (old('is_inactive', $row->is_inactive) === 'No') ? 'selected' : '' }}>No</option>
                        </select>
                    </div>

                    <!-- Inactive Fields -->
                    <div id="edit_is_in_active" class="row mt-5 mb-5" style="display:none;">

                        <div class="col-12 col-md-6">
                            <label class="form-label">Date from which Inactive</label>
                            <input class="form-control " name="date_inactive" id="edit_date_inactive" type="text" placeholder="Date of Inactive" value="{{ old('date_inactive', $row->date_inactive) }}">
                            <span class="error-text" id="err_edit_date_inactive"></span>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Date from which Re-activated</label>
                            <input class="form-control " name="date_reactive" id="edit_date_reactive" type="text" placeholder="Date of Re-active" value="{{ old('date_reactive', $row->date_reactive) }}">
                            <span class="error-text" id="err_edit_date_reactive"></span>
                        </div>

                    </div>

                    <!-- Submit Buttons -->
                    <div class="col-12 text-center mt-3">
                        <button type="submit" class="btn btn-primary btn-with-icon me-3">Update</button>
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
@endsection 
@section('scripts')
<script src="{{ asset('public/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
<script src="{{ asset('public/assets/vendor/libs/moment/moment.js') }}"></script>
<script src="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
<script src="{{ asset('public/assets/vendor/libs/@form-validation/popular.js') }}"></script>
<script src="{{ asset('public/assets/vendor/libs/@form-validation/bootstrap5.js') }}"></script>
<script src="{{ asset('public/assets/vendor/libs/@form-validation/auto-focus.js') }}"></script>
<script src="{{ asset('public/assets/js/tables-datatables-basic.js') }}"></script>
<script src="{{ asset('public/assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{ asset('public/assets/js/forms-selects.js')}}"></script>
<script>
 	var csrf_token = '{{ csrf_token() }}';
	var mainurl = "{{url('/')}}";
	let docFileRows = 1;
	let editdocFileRows = 1;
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
    $(document).ready(function() {
		$('#simpleTable').DataTable({
			"order": [],
			"pageLength": 10
		});

		// Add More Docs in Documents Modal
		$(document).on('click', '#add-more-files', function() { 
			docFileRows++;
			const newRow = '<div class="input-group mb-2 file-row" >' +
								'<input type="file" id="userfile'+ docFileRows +'" class="form-control userfile" id="userfile" name="userfile[]" onchange="validateDocument(this,`userfile'+ docFileRows +'`);">'+
								'<button type="button" class="btn btn-danger remove-file-btn">Remove</button>'+
							'</div>';
			$('#doc-file-input-container').append(newRow);
		});
		
		// Add More Docs in Edit Documents Modal
		$(document).on('click', '#add-more-edit-files', function() { 
			editdocFileRows++;
			const newRow = '<div class="input-group mb-2 file-row" >' +
								'<input type="file" id="edit_userfile'+ editdocFileRows +'" class="form-control userfile" id="userfile" name="userfile[]" onchange="validateDocument(this,`edit_userfile'+ editdocFileRows +'`);">'+
								'<button type="button" class="btn btn-danger remove-edit-file-btn">Remove</button>'+
							'</div>';
			$('#edit-doc-file-input-container').append(newRow);
		});		
		$(document).on('click', '.remove-file-btn', function() {
			$(this).closest('.file-row').remove();
			//docFileRows--;
		});
		$(document).on('click', '.remove-edit-file-btn', function() {
			$(this).closest('.file-row').remove();
			//docFileRows--;
		});		
		$("#checkAll").click(function () {
			$('input:checkbox').not(":disabled").not("#chkPassport").prop('checked', this.checked);
		});		
        $("#chkPassport").click(function () {
            if ($(this).is(":checked")) {
                $(".curr_yr_months").hide();
                $(".prior_yr_text").show();
                $(".prior_yr_text_val").prop("required", true);
            } else {
                $(".curr_yr_months").show();
                $(".prior_yr_text").hide();
                $(".prior_yr_text_val").prop("required", false);
            }
        });		
		$('#addStatement').on('hidden.bs.modal', function () {
			var $modal = $(this);
			var $form = $modal.find('form');

			// 1) Native form reset (resets text inputs, selects, checkboxes, radios)
			$form[0].reset();

			// 2) Remove dynamically added file rows, keep a single initial file input
			var $container = $('#doc-file-input-container');
			// Keep first .file-row; remove the rest
			$container.find('.file-row').not(':first').remove();

			// Clear the first file input value (some browsers require replacing input to clear)
			var $firstFile = $container.find('.file-row:first input[type="file"]');
			$firstFile.val('');
			// If you want to be extra safe, replace the input element to fully clear file list:
			// $firstFile.replaceWith($firstFile.clone(true).val(''));

			// 3) Hide conditional sections that may have been shown
			$modal.find('.prior_yr_text').hide();
			$modal.find('.term_custom').hide();

			// 4) Uncheck "Check All" and individual period checks (but don't re-enable PHP-disabled ones)
			$('#checkAll').prop('checked', false);
			$modal.find('.period-check').not(':disabled').prop('checked', false);
			$('#chkPassport').prop('checked', false);
			docFileRows = 1;
			$("#err_add_period").text('');
		});
        $(document).on('click', '.editStatementBtn', function(){  
           var acc_id = $(this).data("id");  
           $.ajax({  
				url: mainurl +'/insurance/get_life_ins_statement_by_id/'+ acc_id,
				method: "GET", 
                success:function(response)  {  
					if (response.success) {
						let s = response.data;
						$('.bank_acc_statement_id').val(s.life_ins_statement_id);
						$('.assessee_id').val(s.assessee_id);
						$('.bank_acc_id').val(s.life_insurance_sys_id);
						
						$('.desc').val(s.prior_desc);
						$('.is_prior').val(s.is_prior);

						if(s.is_prior == 1){
							$(".curr_yr_months_edit").hide();
							$(".prior_yr_text_edit").show();
							$("#edit_valid_btn").removeClass('myvalidate');
							$(".desc").prop('required', true);
						}else{
							$(".curr_yr_months_edit").show();
							$(".prior_yr_text_edit").hide();
							$("#edit_valid_btn").addClass('myvalidate');
							$(".desc").prop('required', false);
						}	
						var assessee_id = s.assessee_id;
                        var bank_acc_id = s.life_insurance_sys_id; 	
						$.ajax({  
							url:mainurl +'/insurance/get_life_ins_all_stmnt',
							method:"POST",  
							data:{_token: csrf_token,assessee_id:assessee_id,bank_acc_id:bank_acc_id},  
							dataType:"json",  
							success:function(data1) {  
                                var stmnt_periodArr = s.period.split(',');
                                console.log(stmnt_periodArr);
                                var finl_stmnt_periodArr = $.map(stmnt_periodArr, function(value){
                                  return value.replace(/ /g, '');
                                });
                                var diff = $(data1).not(finl_stmnt_periodArr).get();
                                console.log(diff);

                                if(jQuery.inArray("April", diff) != -1 || jQuery.inArray(" April", data1) != -1) {
                                    $('#edit_apr').prop("disabled", true);
                                    $('#lab_edit_apr').css("color", 'red');
                                }
								if(jQuery.inArray("May", diff) != -1 || jQuery.inArray(" May", diff) != -1) {
                                    $('#edit_may').prop("disabled", true);
                                    $('#lab_edit_may').css("color", 'red');
                                }     
                                if(jQuery.inArray("June", diff) != -1 || jQuery.inArray(" June", diff) != -1) {
									$('#edit_jun').prop("disabled", true);
									$('#lab_edit_jun').css("color", 'red');
								}
								if(jQuery.inArray("July", diff) != -1 || jQuery.inArray(" July", diff) != -1) {
									$('#edit_jul').prop("disabled", true);
									$('#lab_edit_jul').css("color", 'red');
								}
								if(jQuery.inArray("August", diff) != -1 || jQuery.inArray(" August", diff) != -1) {
									$('#lab_edit_aug').css("color", 'red');
									$('#edit_aug').prop("disabled", true);
								}
								if(jQuery.inArray("September", diff) != -1 || jQuery.inArray(" September", diff) != -1) {
									$('#lab_edit_sep').css("color", 'red');
									$('#edit_sep').prop("disabled", true);
								}
								if(jQuery.inArray("October", diff) != -1 || jQuery.inArray(" October", diff) != -1) {
									$('#lab_edit_oct').css("color", 'red');
									$('#edit_oct').prop("disabled", true);
								}
								if(jQuery.inArray("November", diff) != -1 || jQuery.inArray(" November", diff) != -1) {
									$('#lab_edit_nov').css("color", 'red');
									$('#edit_nov').prop("disabled", true);
								}
								if(jQuery.inArray("December", diff) != -1 || jQuery.inArray(" December", diff) != -1) {
									$('#lab_edit_dec').css("color", 'red');
									$('#edit_dec').prop("disabled", true);
								}
								if(jQuery.inArray("January", diff) != -1 || jQuery.inArray(" January", diff) != -1) {
									$('#lab_edit_jan').css("color", 'red');
									$('#edit_jan').prop("disabled", true);
								}
								if(jQuery.inArray("February", diff) != -1 || jQuery.inArray(" February", diff) != -1) {
									$('#lab_edit_feb').css("color", 'red');
									$('#edit_feb').prop("disabled", true);
								}
								if(jQuery.inArray("March", diff) != -1 || jQuery.inArray(" March", diff) != -1) {
									$('#lab_edit_mar').css("color", 'red');
									$('#edit_mar').prop("disabled", true);
								} 
							}  
						});
						
                        var periodArr = s.period.split(',');
                        console.log(periodArr);
                        if(jQuery.inArray("April", periodArr) != -1 || jQuery.inArray(" April", periodArr) != -1) {
                            console.log("is in array");
                            $('#edit_apr').prop("checked", true);
                        }
                        if(jQuery.inArray("May", periodArr) != -1 || jQuery.inArray(" May", periodArr) != -1) {
                            console.log("is in array");
                            $('#edit_may').prop("checked", true);
                        }
                        if(jQuery.inArray("June", periodArr) != -1 || jQuery.inArray(" June", periodArr) != -1) {
                            console.log("is in array");
                            $('#edit_jun').prop("checked", true);
                        }
                        if(jQuery.inArray("July", periodArr) != -1 || jQuery.inArray(" July", periodArr) != -1) {
                            console.log("is in array");
                            $('#edit_jul').prop("checked", true);
                        }
                        if(jQuery.inArray("August", periodArr) != -1 || jQuery.inArray(" August", periodArr) != -1) {
                            console.log("is in array");
                            $('#edit_aug').prop("checked", true);
                        }
                        if(jQuery.inArray("September", periodArr) != -1 || jQuery.inArray(" September", periodArr) != -1) {
                            console.log("is in array");
                            $('#edit_sep').prop("checked", true);
                        }
                        if(jQuery.inArray("October", periodArr) != -1 || jQuery.inArray(" October", periodArr) != -1) {
                            console.log("is in array");
                            $('#edit_oct').prop("checked", true);
                        }
                        if(jQuery.inArray("November", periodArr) != -1 || jQuery.inArray(" November", periodArr) != -1) {
                            console.log("is in array");
                            $('#edit_nov').prop("checked", true);
                        }
                        if(jQuery.inArray("December", periodArr) != -1 || jQuery.inArray(" December", periodArr) != -1) {
                            console.log("is in array");
                            $('#edit_dec').prop("checked", true);
                        }
                        if(jQuery.inArray("January", periodArr) != -1 || jQuery.inArray(" January", periodArr) != -1) {
                            console.log("is in array");
                            $('#edit_jan').prop("checked", true);
                        }
                        if(jQuery.inArray("February", periodArr) != -1 || jQuery.inArray(" February", periodArr) != -1) {
                            console.log("is in array");
                            $('#edit_feb').prop("checked", true);
                        }
                        if(jQuery.inArray("March", periodArr) != -1 || jQuery.inArray(" March", periodArr) != -1) {
                            console.log("is in array");
                            $('#edit_mar').prop("checked", true);
                        }						
					}
				}  
			});  
		});		
		$('#editStatement').on('hidden.bs.modal', function () {
			$('#edit_apr, #edit_may, #edit_jun, #edit_jul, #edit_aug, #edit_sep, #edit_oct, #edit_nov, #edit_dec, #edit_jan, #edit_feb, #edit_mar').prop("checked", false).prop("disabled", false);
			$('#lab_edit_apr, #lab_edit_may, #lab_edit_jun, #lab_edit_jul, #lab_edit_aug, #lab_edit_sep, #lab_edit_oct, #lab_edit_nov, #lab_edit_dec, #lab_edit_jan, #lab_edit_feb, #lab_edit_mar').css("color", 'unset');
			$("#err_edit_period").text('');
		});
		$(document).on('click', '.transactionDoc', function(){  
			$('.bank_acc_statement_id').val($(this).data("id"));
			$('.assessee_id').val($(this).data("assesseeid"));
			$('.bank_acc_id').val($(this).data("bankaccid"));
			jQuery.post(
				mainurl +'/insurance/get_life_ins_stmnt_doc',
				{
					_token: csrf_token,
					stmnt_id: $(this).data("id"),
					is_act_r_nt: {{ $is_act_r_nt }}
				}, function (data) {
					jQuery("#statment_docs").html(data);
				}, "html"
			);			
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
		$('#transactionDoc').on('hidden.bs.modal', function () {
			//Remove dynamically added file rows, keep a single initial file input
			var $container = $('#edit-doc-file-input-container');
			// Keep first .file-row; remove the rest
			$container.find('.file-row').not(':first').remove();

			// Clear the first file input value (some browsers require replacing input to clear)
			var $firstFile = $container.find('.file-row:first input[type="file"]');
			$firstFile.val('');
		});
	});
</script>
<!-- Edit Policy -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    // flatpickr instances - separate from add modal
    let edFpFrom = null, edFpTo = null, edFpInactive = null, edFpReactive = null;

    edFpFrom = flatpickr("#edit_policy_from", {
        dateFormat: "d/m/Y",
        allowInput: false
    });
    edFpTo = flatpickr("#edit_policy_to", {
        dateFormat: "d/m/Y",
        allowInput: false
    });
    edFpInactive = flatpickr("#edit_date_inactive", {
        dateFormat: "d/m/Y",
        allowInput: false
    });
    edFpReactive = flatpickr("#edit_date_reactive", {
        dateFormat: "d/m/Y",
        allowInput: false
    });

    // Show alias field if insurer_name is Others or if alias differs
    function toggleEditAlias() {
        const val = document.getElementById('edit_insurer_name').value;
        const sub = document.getElementById('edit_sub_name');
        if (!sub) return;
        if (val === 'Others') {
            sub.style.display = 'block';
        } else {
            sub.style.display = 'none';
            document.getElementById('edit_alias_insurer_name').value = '';
        }
    }

    // Show/hide inactive block
    function toggleEditInactiveBlock() {
        const status = document.getElementById('edit_is_inactive').value;
        const box = document.getElementById('edit_is_in_active');
        if (!box) return;
        if (status === "Yes") {
            box.style.display = "flex";
            box.style.flexWrap = "wrap";
        } else {
            box.style.display = "none";
            if (edFpInactive) edFpInactive.clear();
            if (edFpReactive) edFpReactive.clear();
            document.getElementById("err_edit_date_inactive").innerText = '';
            document.getElementById("err_edit_date_reactive").innerText = '';
        }
    }

    // initial toggle on page load (if modal values exist)
    toggleEditAlias();
    toggleEditInactiveBlock();

    // events
    //document.getElementById('edit_insurer_name').addEventListener('change', toggleEditAlias);
	$('#edit_insurer_name').on('select2:select select2:unselect', toggleEditAlias);
    document.getElementById('edit_is_inactive').addEventListener('change', toggleEditInactiveBlock);

    // If existing data indicates 'Others', show alias input on modal show.
    // Determine whether to show the alias field using server-rendered values if needed.
    $('#editPolicyModal').on('shown.bs.modal', function () {
        toggleEditAlias();
        toggleEditInactiveBlock();
    });

    // client side form validation for date ordering
    document.getElementById('edit_policy_form').addEventListener('submit', function (e) {
        // clear previous
        document.getElementById("err_edit_date_inactive").innerText = '';
        document.getElementById("err_edit_date_reactive").innerText = '';
        document.getElementById("err_edit_policy_to").innerText = '';

        const from = edFpFrom?.selectedDates[0] ?? null;
        const to = edFpTo?.selectedDates[0] ?? null;
        const pre = edFpInactive?.selectedDates[0] ?? null;
        const reactive = edFpReactive?.selectedDates[0] ?? null;

        if (to !== null && from !== null && to < from) {
            document.getElementById("err_edit_policy_to").innerText = "Policy To date must be the same or after Policy From date";
            e.preventDefault();
            return false;
        }
        if (pre !== null && from !== null && pre < from) {
            document.getElementById("err_edit_date_inactive").innerText = "Inactive date must be the same or after Policy From date";
            e.preventDefault();
            return false;
        }
        if (reactive !== null && pre !== null && reactive < pre) {
            document.getElementById("err_edit_date_reactive").innerText = "Re-active date must be the same or after Inactive date";
            e.preventDefault();
            return false;
        }
        return true;
    });

    // Reset validation and UI when modal hidden
    $('#editPolicyModal').on('hidden.bs.modal', function () {
        // Clear errors
        document.getElementById("err_edit_date_inactive").innerText = '';
        document.getElementById("err_edit_date_reactive").innerText = '';
        document.getElementById("err_edit_policy_to").innerText = '';

        // clear flatpickr dates if you want (but keep form values intact only if reopening)
        // edFpFrom && edFpFrom.clear();
        // edFpTo && edFpTo.clear();
        // edFpInactive && edFpInactive.clear();
        // edFpReactive && edFpReactive.clear();
    });
	$('#editPolicyModal').on('hidden.bs.modal', function () {

		// Reset full form
		$('#edit_policy_form')[0].reset();

		// Clear validation messages
		$("#err_edit_date_inactive").text('');
		$("#err_edit_date_reactive").text('');
		$("#err_edit_policy_to").text('');

		// Hide inactive block and alias block
		$('#edit_is_in_active').hide();
		$('#edit_sub_name').hide();

		// Reset select2 dropdowns
		$('#edit_insurer_name').val('').trigger('change');
		$('#edit_premium_frequency').val('');
		$('#edit_is_inactive').val('').trigger('change');

		// Clear flatpickr date selections
		if (typeof edFpFrom !== 'undefined' && edFpFrom) edFpFrom.clear();
		if (typeof edFpTo !== 'undefined' && edFpTo) edFpTo.clear();
		if (typeof edFpInactive !== 'undefined' && edFpInactive) edFpInactive.clear();
		if (typeof edFpReactive !== 'undefined' && edFpReactive) edFpReactive.clear();
	});	
	$('#editPolicyModal').on('show.bs.modal', function () {
		// Refill using server-rendered values
		$('#edit_policy_number').val('{{ $row->policy_number }}');
		$('#edit_insurer_name').val('{{ $row->insurer_name }}').trigger('change');
		$('#edit_alias_insurer_name').val('{{ $row->alias_insurer_name }}');
		$('#edit_policyholder_name').val('{{ $row->policyholder_name }}');
		$('#edit_sum_assured').val('{{ $row->sum_assured }}');
		$('#edit_amount_of_premium').val('{{ $row->amount_of_premium }}');
		$('#edit_premium_frequency').val('{{ $row->premium_frequency }}');
		$('#edit_is_inactive').val('{{ $row->is_inactive }}').trigger('change');

		// Restore flatpickr dates
		if (edFpFrom) edFpFrom.setDate('{{ $row->from }}', false, 'd/m/Y');
		if (edFpTo) edFpTo.setDate('{{ $row->to }}', false, 'd/m/Y');
		if (edFpInactive) edFpInactive.setDate('{{ $row->date_inactive }}', false, 'd/m/Y');
		if (edFpReactive) edFpReactive.setDate('{{ $row->date_reactive }}', false, 'd/m/Y');
	});		
});
</script>
<!-- CI Scripts-->
<script>
	$(document).ready(function() {
		$("#addStatementForm").on('submit', function(e){
			if ($('.curr_yr_months').is(':visible')) {
				checked = $("#addStatementForm").find('input[name="period[][name]"]').not(':disabled').filter(':checked').length;

				if(!checked) {
					$("#err_add_period").text('You must Choose at least one Period');
					e.preventDefault();
					return false;
				}
			}
			
			 return true;
		});
		$("#editStatementForm").on('submit', function(e){
			
			if ($('.curr_yr_months_edit').is(':visible')) {
				checked = $("#editStatementForm").find('input[name="period[][name]"]').not(':disabled').filter(':checked').length;

				if(!checked) {
					$("#err_edit_period").text('You must Choose at least one Period');
					e.preventDefault();
					return false;
				}
			}
			 return true;
		});	

		var doc = '<?php echo $docy; ?>';
		
		var dooy = '<?php echo $dooy; ?>';
		var docy = '<?php echo $docy; ?>';
		var fin_year_1 = '<?php echo $fin_year_1; ?>';
		var fin_year_2 = '<?php echo $fin_year_2; ?>';
		if(dooy > fin_year_1 && dooy > fin_year_2){ 
			$(".stmnt_add_btn").css("display", 'none');
		}
		if(docy < fin_year_1 && docy < fin_year_2){
			$(".stmnt_add_btn").css("display", 'none');
		}	

		var doc = '<?php echo $date_of_closure; ?>';	
		if(doc != ''){
			var doc = '<?php echo $date_of_closure; ?>';
			var from = doc.split("/");
			var docd = new Date(from[2], from[1] - 1, from[0]);
			var fin_year_1 = '01/04/<?php echo $fin_year_1; ?>';
			var to = fin_year_1.split("/");
			var fin_year_1_d = new Date(to[2], to[1] - 1, to[0]);
			if(new Date(docd) < new Date(fin_year_1_d)){
				$(".stmnt_add_btn").css("display", 'none');
			}	
		}
		
		var doo = '<?php echo $date_of_opening; ?>';
		var from = doo.split("/");
		var dood = new Date(from[2], from[1] - 1, from[0]);
		var fin_year_2 = '31/03/<?php echo $fin_year_2; ?>';
		var to = fin_year_2.split("/");
		var fin_year_2_d = new Date(to[2], to[1] - 1, to[0]);
		if(new Date(dood) > new Date(fin_year_2_d)){
			$(".stmnt_add_btn").css("display", 'none');
		}		
		
		if(<?php echo $dooy; ?> == <?php echo $fin_year_1; ?>){
			if(<?php echo $doom; ?> == '5'){
				$('#add_apr').css("display", 'none');
				$('#lab_add_apr').css("display", 'none');
				$('#edit_apr').css("display", 'none');
				$('#lab_edit_apr').css("display", 'none');			  
			}if(<?php echo $doom; ?> == '6'){
				$('#add_apr, #add_may').css("display", 'none');
				$('#lab_add_apr, #lab_add_may').css("display", 'none');
				$('#edit_apr, #edit_may').css("display", 'none');
				$('#lab_edit_apr, #lab_edit_may').css("display", 'none'); 
			}if(<?php echo $doom; ?> == '7'){
				$('#add_apr, #add_may, #add_jun').css("display", 'none');
				$('#lab_add_apr, #lab_add_may, #lab_add_jun').css("display", 'none');
				$('#edit_apr, #edit_may, #edit_jun').css("display", 'none');
				$('#lab_edit_apr, #lab_edit_may, #lab_edit_jun').css("display", 'none');
			}if(<?php echo $doom; ?> == '8'){
				$('#add_apr, #add_may, #add_jun, #add_jul').css("display", 'none');
				$('#lab_add_apr, #lab_add_may, #lab_add_jun, #lab_add_jul').css("display", 'none');
				$('#edit_apr, #edit_may, #edit_jun, #edit_jul').css("display", 'none');
				$('#lab_edit_apr, #lab_edit_may, #lab_edit_jun, #lab_edit_jul').css("display", 'none');
			}if(<?php echo $doom; ?> == '9'){
				$('#add_apr, #add_may, #add_jun, #add_jul, #add_aug').css("display", 'none');
				$('#lab_add_apr, #lab_add_may, #lab_add_jun, #lab_add_jul, #lab_add_aug').css("display", 'none');
				$('#edit_apr, #edit_may, #edit_jun, #edit_jul, #edit_aug').css("display", 'none');
				$('#lab_edit_apr, #lab_edit_may, #lab_edit_jun, #lab_edit_jul, #lab_edit_aug').css("display", 'none');
			}if(<?php echo $doom; ?> == '10'){
				$('#add_apr, #add_may, #add_jun, #add_jul, #add_aug, #add_sep').css("display", 'none');
				$('#lab_add_apr, #lab_add_may, #lab_add_jun, #lab_add_jul, #lab_add_aug, #lab_add_sep').css("display", 'none');
				$('#edit_apr, #edit_may, #edit_jun, #edit_jul, #edit_aug, #edit_sep').css("display", 'none');
				$('#lab_edit_apr, #lab_edit_may, #lab_edit_jun, #lab_edit_jul, #lab_edit_aug, #lab_edit_sep').css("display", 'none'); 
			}if(<?php echo $doom; ?> == '11'){
				$('#add_apr, #add_may, #add_jun, #add_jul, #add_aug, #add_sep, #add_oct').css("display", 'none');
				$('#lab_add_apr, #lab_add_may, #lab_add_jun, #lab_add_jul, #lab_add_aug, #lab_add_sep, #lab_add_oct').css("display", 'none');
				$('#edit_apr, #edit_may, #edit_jun, #edit_jul, #edit_aug, #edit_sep, #edit_oct').css("display", 'none');
				$('#lab_edit_apr, #lab_edit_may, #lab_edit_jun, #lab_edit_jul, #lab_edit_aug, #lab_edit_sep, #lab_edit_oct').css("display", 'none'); 
			}if(<?php echo $doom; ?> == '12'){
				$('#add_apr, #add_may, #add_jun, #add_jul, #add_aug, #add_sep, #add_oct, #add_nov').css("display", 'none');
				$('#lab_add_apr, #lab_add_may, #lab_add_jun, #lab_add_jul, #lab_add_aug, #lab_add_sep, #lab_add_oct, #lab_add_nov').css("display", 'none');
				$('#edit_apr, #edit_may, #edit_jun, #edit_jul, #edit_aug, #edit_sep, #edit_oct, #edit_nov').css("display", 'none');
				$('#lab_edit_apr, #lab_edit_may, #lab_edit_jun, #lab_edit_jul, #lab_edit_aug, #lab_edit_sep, #lab_edit_oct, #lab_edit_nov').css("display", 'none'); 
			}
		}else if(<?php echo $dooy; ?> == <?php echo $fin_year_2; ?>){
			if(<?php echo $doom; ?> == '1'){
				$('#add_apr, #add_may, #add_jun, #add_jul, #add_aug, #add_sep, #add_oct, #add_nov, #add_dec').css("display", 'none');
				$('#lab_add_apr, #lab_add_may, #lab_add_jun, #lab_add_jul, #lab_add_aug, #lab_add_sep, #lab_add_oct, #lab_add_nov, #lab_add_dec').css("display", 'none');
				$('#edit_apr, #edit_may, #edit_jun, #edit_jul, #edit_aug, #edit_sep, #edit_oct, #edit_nov, #edit_dec').css("display", 'none');
				$('#lab_edit_apr, #lab_edit_may, #lab_edit_jun, #lab_edit_jul, #lab_edit_aug, #lab_edit_sep, #lab_edit_oct, #lab_edit_nov, #lab_edit_dec').css("display", 'none'); 
			}if(<?php echo $doom; ?> == '2'){
				$('#add_apr, #add_may, #add_jun, #add_jul, #add_aug, #add_sep, #add_oct, #add_nov, #add_dec, #add_jan').css("display", 'none');
				$('#lab_add_apr, #lab_add_may, #lab_add_jun, #lab_add_jul, #lab_add_aug, #lab_add_sep, #lab_add_oct, #lab_add_nov, #lab_add_dec, #lab_add_jan').css("display", 'none');
				$('#edit_apr, #edit_may, #edit_jun, #edit_jul, #edit_aug, #edit_sep, #edit_oct, #edit_nov, #edit_dec, #edit_jan').css("display", 'none');
				$('#lab_edit_apr, #lab_edit_may, #lab_edit_jun, #lab_edit_jul, #lab_edit_aug, #lab_edit_sep, #lab_edit_oct, #lab_edit_nov, #lab_edit_dec, #lab_edit_jan').css("display", 'none');
			}if(<?php echo $doom; ?> == '3'){
				$('#add_apr, #add_may, #add_jun, #add_jul, #add_aug, #add_sep, #add_oct, #add_nov, #add_dec, #add_jan, #add_feb').css("display", 'none');
				$('#lab_add_apr, #lab_add_may, #lab_add_jun, #lab_add_jul, #lab_add_aug, #lab_add_sep, #lab_add_oct, #lab_add_nov, #lab_add_dec, #lab_add_jan, #lab_add_feb').css("display", 'none');
				$('#edit_apr, #edit_may, #edit_jun, #edit_jul, #edit_aug, #edit_sep, #edit_oct, #edit_nov, #edit_dec, #edit_jan, #edit_feb').css("display", 'none');
				$('#lab_edit_apr, #lab_edit_may, #lab_edit_jun, #lab_edit_jul, #lab_edit_aug, #lab_edit_sep, #lab_edit_oct, #lab_edit_nov, #lab_edit_dec, #lab_edit_jan, #lab_edit_feb').css("display", 'none');
			}
		}else if(<?php echo $dooy; ?> > <?php echo $fin_year_1; ?>){
			$(".stmnt_add_btn").css("display", 'none');
		}		
		
		
		if(<?php echo $docy; ?> == <?php echo $fin_year_1; ?>){
			if(<?php echo $docm; ?> == '4'){
				$('#add_may, #add_jun, #add_jul, #add_aug, #add_sep, #add_oct, #add_nov, #add_dec, #add_jan, #add_feb, #add_mar').css("display", 'none');
				$('#lab_add_may, #lab_add_jun, #lab_add_jul, #lab_add_aug, #lab_add_sep, #lab_add_oct, #lab_add_nov, #lab_add_dec, #lab_add_jan, #lab_add_feb, #lab_add_mar').css("display", 'none');
				$('#edit_may, #edit_jun, #edit_jul, #edit_aug, #edit_sep, #edit_oct, #edit_nov, #edit_dec, #edit_jan, #edit_feb, #edit_mar').css("display", 'none');
				$('#lab_edit_may, #lab_edit_jun, #lab_edit_jul, #lab_edit_aug, #lab_edit_sep, #lab_edit_oct, #lab_edit_nov, #lab_edit_dec, #lab_edit_jan, #lab_edit_feb, #lab_edit_mar').css("display", 'none');

			}if(<?php echo $docm; ?> == '5'){
				$('#add_jun, #add_jul, #add_aug, #add_sep, #add_oct, #add_nov, #add_dec, #add_jan, #add_feb, #add_mar').css("display", 'none');
				$('#lab_add_jun, #lab_add_jul, #lab_add_aug, #lab_add_sep, #lab_add_oct, #lab_add_nov, #lab_add_dec, #lab_add_jan, #lab_add_feb, #lab_add_mar').css("display", 'none');
				$('#edit_jun, #edit_jul, #edit_aug, #edit_sep, #edit_oct, #edit_nov, #edit_dec, #edit_jan, #edit_feb, #edit_mar').css("display", 'none');
				$('#lab_edit_jun, #lab_edit_jul, #lab_edit_aug, #lab_edit_sep, #lab_edit_oct, #lab_edit_nov, #lab_edit_dec, #lab_edit_jan, #lab_edit_feb, #lab_edit_mar').css("display", 'none');
			}if(<?php echo $docm; ?> == '6'){
				$('#add_jul, #add_aug, #add_sep, #add_oct, #add_nov, #add_dec, #add_jan, #add_feb, #add_mar').css("display", 'none');
				$('#lab_add_jul, #lab_add_aug, #lab_add_sep, #lab_add_oct, #lab_add_nov, #lab_add_dec, #lab_add_jan, #lab_add_feb, #lab_add_mar').css("display", 'none');
				$('#edit_jul, #edit_aug, #edit_sep, #edit_oct, #edit_nov, #edit_dec, #edit_jan, #edit_feb, #edit_mar').css("display", 'none');
				$('#lab_edit_jul, #lab_edit_aug, #lab_edit_sep, #lab_edit_oct, #lab_edit_nov, #lab_edit_dec, #lab_edit_jan, #lab_edit_feb, #lab_edit_mar').css("display", 'none');

			}if(<?php echo $docm; ?> == '7'){
				$('#add_aug, #add_sep, #add_oct, #add_nov, #add_dec, #add_jan, #add_feb, #add_mar').css("display", 'none');
				$('#lab_add_aug, #lab_add_sep, #lab_add_oct, #lab_add_nov, #lab_add_dec, #lab_add_jan, #lab_add_feb, #lab_add_mar').css("display", 'none');
				$('#edit_aug, #edit_sep, #edit_oct, #edit_nov, #edit_dec, #edit_jan, #edit_feb, #edit_mar').css("display", 'none');
				$('#lab_edit_aug, #lab_edit_sep, #lab_edit_oct, #lab_edit_nov, #lab_edit_dec, #lab_edit_jan, #lab_edit_feb, #lab_edit_mar').css("display", 'none');

			}if(<?php echo $docm; ?> == '8'){
				$('#add_sep, #add_oct, #add_nov, #add_dec, #add_jan, #add_feb, #add_mar').css("display", 'none');
				$('#lab_add_sep, #lab_add_oct, #lab_add_nov, #lab_add_dec, #lab_add_jan, #lab_add_feb, #lab_add_mar').css("display", 'none');
				$('#edit_sep, #edit_oct, #edit_nov, #edit_dec, #edit_jan, #edit_feb, #edit_mar').css("display", 'none');
				$('#lab_edit_sep, #lab_edit_oct, #lab_edit_nov, #lab_edit_dec, #lab_edit_jan, #lab_edit_feb, #lab_edit_mar').css("display", 'none');

			}if(<?php echo $docm; ?> == '9'){
				$('#add_oct, #add_nov, #add_dec, #add_jan, #add_feb, #add_mar').css("display", 'none');
				$('#lab_add_oct, #lab_add_nov, #lab_add_dec, #lab_add_jan, #lab_add_feb, #lab_add_mar').css("display", 'none');
				$('#edit_oct, #edit_nov, #edit_dec, #edit_jan, #edit_feb, #edit_mar').css("display", 'none');
				$('#lab_edit_oct, #lab_edit_nov, #lab_edit_dec, #lab_edit_jan, #lab_edit_feb, #lab_edit_mar').css("display", 'none');
			}if(<?php echo $docm; ?> == '10'){
				$('#add_nov, #add_dec, #add_jan, #add_feb, #add_mar').css("display", 'none');
				$('#lab_add_nov, #lab_add_dec, #lab_add_jan, #lab_add_feb, #lab_add_mar').css("display", 'none');
				$('#edit_nov, #edit_dec, #edit_jan, #edit_feb, #edit_mar').css("display", 'none');
				$('#lab_edit_nov, #lab_edit_dec, #lab_edit_jan, #lab_edit_feb, #lab_edit_mar').css("display", 'none');
			}if(<?php echo $docm; ?> == '11'){
				$('#add_dec, #add_jan, #add_feb, #add_mar').css("display", 'none');
				$('#lab_add_dec, #lab_add_jan, #lab_add_feb, #lab_add_mar').css("display", 'none');
				$('#edit_dec, #edit_jan, #edit_feb, #edit_mar').css("display", 'none');
				$('#lab_edit_dec, #lab_edit_jan, #lab_edit_feb, #lab_edit_mar').css("display", 'none');
			}if(<?php echo $docm; ?> == '12'){
				$('#add_jan, #add_feb, #add_mar').css("display", 'none');
				$('#lab_add_jan, #lab_add_feb, #lab_add_mar').css("display", 'none');
				$('#edit_jan, #edit_feb, #edit_mar').css("display", 'none');
				$('#lab_edit_jan, #lab_edit_feb, #lab_edit_mar').css("display", 'none');

			}
		}else if(<?php echo $docy; ?> == <?php echo $fin_year_2; ?>){
			if(<?php echo $docm; ?> == '1'){
				$('#add_feb, #add_mar').css("display", 'none');
				$('#lab_add_feb, #lab_add_mar').css("display", 'none');
				$('#edit_feb, #edit_mar').css("display", 'none');
				$('#lab_edit_feb, #lab_edit_mar').css("display", 'none');
 
			}if(<?php echo $docm; ?> == '2'){
				$('#add_mar').css("display", 'none');
				$('#lab_add_mar').css("display", 'none');
				$('#edit_mar').css("display", 'none');
				$('#lab_edit_mar').css("display", 'none');
 
			}
		}else if(<?php echo $dooy; ?> > <?php echo $fin_year_1; ?>){
			$(".stmnt_add_btn").css("display", 'none');
		}else if(<?php echo $docy; ?> < <?php echo $fin_year_1; ?>){
			$(".stmnt_add_btn").css("display", 'none');
		}		
	});
</script>
@endsection