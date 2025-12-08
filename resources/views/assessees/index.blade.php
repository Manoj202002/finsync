@extends('layouts.theme')

@section('styles')
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/@form-validation/form-validation.css') }}" />
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/select2/select2.css') }}" />
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/bootstrap-select/bootstrap-select.css') }}" />
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
<link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}" />

<style>
.pan_val {
    color: red;
    font-size: 14px;
    font-weight: 500;
}
</style>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-item-center bd-container">
        <h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex">
            <span class="proicons--bank icon"></span> Client's Information
        </h5>
        
       
		
		<ul class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="https://sigmadigitec.in/finsync/home/">Dashboard</a>
            </li>
            <li class="breadcrumb-item active">Client's</li>
        </ul>
    </div>
    
     <div class="d-flex align-items-center justify-content-start gap-3">
            
            <!--@if (session('SUCC'))
			<div class="alert alert-success"  >
				{{ session('SUCC') }}
			</div>
		@endif
		@if (session('ERROR'))
			<div class="alert alert-danger"  >
				{{ session('ERROR') }}
			</div>
		@endif-->
            
        </div>

		
    <!-- DataTable -->
	<div class="card">
	   <div class="filter-list filter-div">
            <span>Filter search:</span>
        
            <label>
                <input name="radio" type="radio" class="column_filter" id="active" value="Active" >
                Active
            </label>
        
            <label>
                <input name="radio" type="radio" class="column_filter" id="inactive" value="Inactive">
                Inactive
            </label>
        
            <label>
                <input name="radio" type="radio" class="column_filter" id="all" value="All" checked>
                All
            </label>
        </div>


        <div class="card-datatable table-responsive pt-0">
            <table class="datatables-basi table table-hover" id="simpleTable">
                <thead>
                    <tr>
                        <th>Client Code</th>
                        <th>Client Name</th>
                        <th>Client Type</th>
                        <th>Group Name</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
					@foreach($assesseesRecords as $assessees)
                    <tr>
                        <td>{{ $assessees->client_id }}</td>
                        <td>{{ $assessees->assessee_name }}</td>
                        <td>{{ $assessees->assessee_type_desc }}</td>
                        <td>{{ $assessees->gn }}</td>
						<td>{{ $assessees->category }}</td>
                        <td>
							<?php
							if($assessees->active_inact_status == "0"){
								echo '<span class="badge bg-label-danger">Inactive</span>';
							} else {
								echo '<span class="badge bg-label-success">Active</span>';
							}
							?>
						</td>
                        <td>
                            <a href="{{ route('client.view_assessee',$assessees->assessee_id) }}" class="view-btn">View <span class="famicons--open-outline"></span></a>
                        </td>
                    </tr>
					@endforeach
                </tbody>

            </table>
        </div>
    </div>

    <hr class="my-12" />
</div>

<!-- Edit Assessee Modal -->
<div class="modal fade" id="addclient" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-simple modal-edit-user">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                <div >
                    <h4 class="mb-2">Add Client</h4>
                </div>

            <div class="modal-body">
                

                <form id="addClientForm" class="row g-6"
                      action="{{route('assessees.add_assessee')}}"
                      method="post" accept-charset="utf-8">
					{{ csrf_field() }}
                    <!-- Name -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditAssesseeName">Name</label>
                        <input type="text" id="assessee_name" name="assessee_name"
                               class="form-control" placeholder="Enter Name" required>
                    </div>

                    <!-- Reference -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditReference">Reference</label>
                        <input type="text" id="reference" name="reference" id="reference"
							class="form-control" placeholder="Enter Reference Details">
					</div>

                    <!-- PAN Number -->
                    <div class="col-12 col-md-6 pan_validation">
                        <label class="form-label" for="modalEditPan">PAN Card No</label>
                        <input type="text" name="assessee_pan" id="assessee_pan"
                               class="form-control" placeholder="Enter PAN Card No"
							   onKeyPress="if(this.value.length===10) return false;" minlength="10"
                               style="text-transform:uppercase;">
                        <p id="clientid"></p>
                    </div>

                    <!-- Group 
                    <div class="col-12 col-md-6" style="display:none;">
                        <label class="form-label" for="modalEditGroup">Group</label>
                        <span class="float-end text-muted" style="font-size:12px;">
                            <strong>To create Group</strong>
                            <a data-dismiss="modal" data-toggle="modal" href="#add_group">Click here</a>
                        </span>

                        <input class="form-control" id="modalEditGroup"
                               list="edit_assessee_group_code" name="assessee_group_code" required>

                        <datalist id="edit_assessee_group_code">
                            <option data-value="S026">S026 - Selladurai.N Chennai</option>
                            <option data-value="S027">S027 - Sellamuthu And Thulasimani</option>
                            <option data-value="S029">S029 - Sellamuthu.P Rathinapuri</option>
                            <option data-value="A025">A025 - Arun Test</option>
                        </datalist>
                    </div>-->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditGroup">Group</label>
                        <span class="float-end text-muted" style="font-size:12px;">
                            <strong>To create Group</strong>
                            <a href="javascript:;" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#add_group">Click here</a>
						</span>
						<select id="assessee_group_code" class="select2 form-select" data-allow-clear="true" name="assessee_group_code" required>
							<option value="">Select</option>
							<?php foreach($assesseegroupRecords as $grouprow){ 
								echo '<option value="'.$grouprow->group_code.'">'.$grouprow->group_code.' - '.$grouprow->group_name.'</option>';
							} ?>
						</select>
                    </div>
                    <!-- Type -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditType">Type</label>
                        <select id="assessee_type" name="assessee_type" class="select2 form-select" data-allow-clear="true" required>
                            <option value="">Select Type</option>
							<?php foreach($assesseetypeRecords as $typerow){ 
								echo '<option value="'.$typerow->assessee_type_code.'">'.$typerow->assessee_type_desc.'</option>';
							}
							?>
                        </select>
                    </div>

                    <!-- DOB -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">Date of Birth / Formation</label>
                        <input type="text" name="dob" id="dob" class="form-control" placeholder="Choose">
                    </div>

                    <!-- Mobile -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditMobile">Mobile No</label>
                        <input type="text" name="mobile_no" id="mobile_no"
                               class="form-control" placeholder="Enter Mobile No" required>
                    </div>

                    <!-- Email -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditEmail">Email ID</label>
                        <input type="email" name="email_id" id="email_id"
                               class="form-control" placeholder="Enter Email ID" required>
                    </div>

                    <!-- RM -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditRM">Relationship Manager</label>
                        <input type="text" name="rel_ship_mngr" id=""
                               class="form-control" value="<?php echo Auth::user()->email; ?>" readonly>
                    </div>

                    <!-- Category -->
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="modalEditCategory">Category</label>
                        <select id="modalEditCategory" name="category" class="form-select" required>
                            <option value="">Select Type</option>
                            <option value="Regular">Regular</option>
                            <option value="Consulting">Consulting</option>
                        </select>
                    </div>

                    <!-- Buttons -->
                    <div class="col-12 text-center mt-4">
                        <button type="submit" class="btn btn-primary me-3 btn-with-icon subt_cli">Submit</button>
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>

                    <!-- Hidden ID -->
                    <input type="hidden" name="assessee_id" id="modalEditAssesseeId">

                </form>
            </div>

        </div>
    </div>
</div>
<div class="modal fade" id="add_group" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-simple modal-edit-user">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                <div >
                    <h4 class="mb-2">Add Group</h4>
                </div>
			<div class="modal-body">
                
				<form id="addGroupForm" class="row g-6" action="{{route('group.add_group')}}" method="post" accept-charset="utf-8">
					{{ csrf_field() }}
					<!-- Name -->
					<input type="hidden" id="created_by" name="created_by" value="1">
					<input type="hidden" id="group_desc" name="group_desc" value="">					
					<div class="col-12 ">
						<label class="form-label" for="modalEditAssesseeName">Name</label>
						<input type="text" id="group_name" name="group_name"
							   class="form-control" placeholder="Enter Group Name" required>
					</div>
                    <!-- Buttons -->
                    <div class="col-12 text-center mt-4">
                        <button type="submit" class="btn btn-primary me-3 btn-with-icon ">Submit</button>
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
				</form>
			</div>
			</div>
		</div>
	</div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('public/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{ asset('public/assets/vendor/libs/moment/moment.js')}}"></script>
<script src="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
<script src="{{ asset('public/assets/vendor/libs/@form-validation/popular.js')}}"></script>
<script src="{{ asset('public/assets/vendor/libs/@form-validation/bootstrap5.js')}}"></script>
<script src="{{ asset('public/assets/vendor/libs/@form-validation/auto-focus.js')}}"></script>
<script src="{{ asset('public/assets/js/tables-datatables-basic.js')}}"></script>
<script src="{{ asset('public/assets/vendor/libs/select2/select2.js')}}"></script>
  <script src="{{ asset('public/assets/vendor/libs/bootstrap-select/bootstrap-select.js')}}"></script>
  <script src="{{ asset('public/assets/js/forms-selects.js')}}"></script>
  <script src="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
 
<script>
var csrf_token = '{{ csrf_token() }}';
var mainurl = "{{url('/')}}";
$(document).ready(function () {

		var table = $('#simpleTable').DataTable( {
			order: [], // Order on init. # is the column, starting at 0
			pageLength: 25
		});
		// 2. Create hidden excel button using the Buttons API manually
		new $.fn.dataTable.Buttons(table, {
			buttons: [
				{
					extend: 'excelHtml5',
					title: "client-code-master",
					className: 'd-none',  // stay hidden
					exportOptions: {
						// Exclude Action column (assuming last column)
						columns: ':not(:last-child)'
					}
				}
			]
		});
	
		// Attach hidden buttons to table (still invisible)
		table.buttons(0, null).container().appendTo('#hiddenExcelContainer');
	
		// 3. Add visible Excel button in your usual place (UI unchanged)
		/*$("div.dt-search").append(
			'<button type="button" id="excelBtn" class="btn btn-success waves-effect waves-light" style="margin-left:10px">Excel</button>'
		);*/
	
		// 4. Trigger Excel export
		$(document).on("click", "#excelBtn", function () {
			table.button('.buttons-excel').trigger();
		});
		// End of Excel button script

	@if(Auth::user()->user_role == 'admin')
    $("div.dt-search").append(
        '<button type="button" class="btn btn-success waves-effect waves-light" id="excelBtn" style="margin-left:10px">Excel</button>'
    );
	@endif
	@if(Auth::user()->user_role == 'admin' || Auth::user()->user_role == 'second_reviewer')
		$("div.dt-search").append(
			'<button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#addclient" style="margin-left:10px">Add Client</button>'
		);
	@endif
	//Validation from Old
    $('#assessee_pan').on('input', function () {
		var d = "";
        var v = "";
        // clear selected value
        $('#assessee_type').val("").change();

        // check that input length is at least 2 symbols
     
        // select first two symbols from input
        var v = $(this).val()
        var d = v.substr(3, 1);

        // console.log("changing values on pan"+$('#assessee_pan').val());

        // $("#dob").prop('required',true);

        // check that option with given code exists
		
          if(d == "P" || d == "C" || d == "H" || d == "A" || d == "B" || d == "F" || d == "T") {
            var opt = $("#assessee_type option[value =" + d + "]");
          }else{
            if(d != ""){
               d = "O";
               var opt = $("#assessee_type option[value =" + d + "]");
            }
          }

          

        if (opt.length == 0) {
            // there is no option for given input
            // do whatever is ne
            // or anything other...
        }
        else {
            // select State by inpu
            $('#assessee_type').val(d).change();
        }
    });	
	$('#assessee_pan').change(function(){ 
		console.log("changes assessee_pan");
		if($('#assessee_pan').val() != ""){ 
			$("#dob").prop('required',true);  
		}else {
			$("#dob").removeAttr('required',true);
		}
	});	
	$('#assessee_pan').keyup(function(){
		var pan_no = $(this).val();
		if(pan_no != ""){
			if(pan_no.length < 10){
				//$("#pan_val").show();
				$(".pan_val").hide();
				$(".pan_validation").append('<p class="pan_val">PAN Card No should be 10 characters</p>');
			}else{
				$(".pan_val").hide();
			}

			$("#clientid").show();
			
			$.ajax({  
				url:mainurl +'/assessees/get_pan_check',
				method:"POST",  
				data:{_token: csrf_token,pan_no:pan_no},  
				dataType:"json",  
				success:function(data) {  
					if(!data.success) {
						$("#clientid").html('PAN already exists for '+data.client_id+ " - "+ data.assessee_name );
						$(".subt_cli").attr('disabled',true);
					} else {
						$("#clientid").html("");
						$(".subt_cli").removeAttr('disabled',true);
					}
				}  
			});
        } else {
			$("#clientid").hide(); $(".pan_val").hide();
		}		
	});
	$('#addclient').on('hidden.bs.modal', function () {
		$('#addClientForm').trigger("reset");
		$('#assessee_type').val('').change();
		$('#assessee_group_code').val('').change();
	});	
	$('#add_group').on('show.bs.modal', function () {
		$('#addClientForm').trigger("reset");
		$('#assessee_type').val('').change();
		$('#assessee_group_code').val('').change();
	});	
	$('#add_group').on('hidden.bs.modal', function () {
		$('#addGroupForm').trigger("reset");
	});
  $('input.column_filter').on( 'keyup click', function () {

    // var radio_value = $("input:radio[name=radio]:checked").val();

       // $('#DataTable').DataTable().column( 5 ).search(
    // $('#DataTable').DataTable().column( 5 ).search(radio_value).draw();
    var table = $('#simpleTable').DataTable();

    // alert(radio_value);

    // table.column( 5 ).search(radio_value).draw();

    if($(this).val() == "All"){
       table
        .columns( 5 )
        .search("Active")
        .draw();
        console.log(table);
        console.log(this.value);

    }else{

       table
        .columns( 5 )
        .search("^" + $(this).val() + "$", true, false, true)
        .draw();
        console.log(table);
        console.log(this.value);

    }

   
  });	
});
	document.addEventListener("DOMContentLoaded", function() {
		const openPicker = flatpickr("#dob", {
		  dateFormat: "d/m/Y",
		  allowInput: false,
		  maxDate: "today"
		});
	});
</script>
@endsection
