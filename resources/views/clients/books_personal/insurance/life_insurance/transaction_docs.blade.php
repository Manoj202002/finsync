<tbody>
	@if($documents->isNotEmpty())
		@foreach($documents as $document)
		<tr>
			<td>
				<a href="{{ Storage::url($document->upload_path) }}" download class="text-decoration-none">
					<i class="fa fa-file-pdf me-1" style="color: red;"></i>
					{{$document->doc_name}}
				</a>
			</td>
			<td>
				@if($is_act_r_nt == 1 && in_array(Auth::user()->user_role, config('finsync.defined_roles')))
				<button type="button" class="btn px-0 waves-effect waves-light doc-delete-btn deleteDocBtn"  data-bs-toggle="modal"
				data-bs-target="#deleteDocConfirmModal" data-url="{{ route('client.life_ins_doc_delete', $document->life_ins_stmt_doc_id) }}">
				<i class="icon-base ti tabler-trash"></i>
				</button>				
				@endif
			</td>
		</tr>
		@endforeach
	@else
	<tr>Documents are not added Yet</tr>
	@endif
</tbody>

