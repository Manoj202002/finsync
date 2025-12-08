<table class="datatables-basi table table-hover" id="simpleTable">
	<thead>
		<tr>
			<th>E-mail of user who created UDIN</th>
			<th>Name of Partner</th>
			<th>UDIN</th>
			<th>UDIN Generation Date</th>
			<th>Client Code</th>
			<th>Client Name</th>
			<th>Document Type</th>
			<th>Nature of report/certificate</th>
			<th>Date of report/certificate</th>
			<th>Date of revocation (if revoked)</th>
			<th>E-mail ID of person who revoked UDIN</th>
			<th>UDIN Creation - Updation Date</th>
			<th>UDIN Revocation - Updation Date</th>
			<th>Action</th>
		</tr>
	</thead>

	<tbody>
		<?php foreach ($udin_list as $list): ?>
		<tr>
			<td><?php echo $list->email_udin_create; ?></td>
			<td><?php echo $list->parner_name; ?></td>
			<td><?php echo $list->udin; ?></td>
			<td><?php echo $list->udin_gen_date; ?></td>
			
			<?php $result = explode(' - ', $list->client_name); ?>
			<?php if(count($result) == 2): ?>
				<td><?php echo $result[1]; ?></td>
				<td><?php echo $result[0]; ?></td>
			<?php elseif(count($result) == 3): ?>  
				<td><?php echo $result[2]; ?></td>
				<td><?php echo $result[0]; ?></td>   
			<?php endif; ?>

			<td><?php echo $list->doc_type; ?></td>
			<td><?php echo $list->nature_of_report; ?></td>
			<td><?php echo $list->date_of_report; ?></td>
			<td><?php echo $list->revoke_date; ?></td>
			<td><?php echo $list->revoke_email; ?></td>
			<td><?php echo date("d/m/Y", strtotime($list->created_on)); ?></td>
			
			<?php if($list->updated_on != ""): ?>
				<td><?php echo date("d/m/Y", strtotime($list->updated_on)); ?></td>
			<?php else: ?>
				<td></td>
			<?php endif; ?>	
			@if (Auth::user()->user_role == 'admin' || (Auth::user()->user_role != 'admin' && $list->revoke_date == '') )
				<td class="actions">
					<ul class="list-unstyled mb-0">
						<li>
							<button type="button" class="btn px-0 waves-effect waves-light item-edit" data-bs-toggle="modal" data-bs-target="#editUdin" data-id="{{ $list->id }}"><i class="icon-base ti tabler-pencil"></i> </button>
						</li>
					</ul>
				</td>
			@else
				<td></td>
			@endif
		</tr>
		<?php endforeach; ?> 
	</tbody>
</table>
<script>
	$(document).ready(function () {
		var table = $('#simpleTable').DataTable({
			"order": [], // Order on init. # is the column, starting at 0
			"pageLength": 25,
			scrollX: true,
			scrollCollapse: true,
			paging: true,
			fixedColumns: {
				leftColumns: 1,   // Fix first column
				rightColumns: 1   // Fix last column (Action buttons)
			}			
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

		$(document).on("click", "#excelBtn", function () {
			table.button('.buttons-excel').trigger();
		});		
	});
</script>