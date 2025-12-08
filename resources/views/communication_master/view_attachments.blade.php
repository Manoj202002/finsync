	<table class="table  noborder-table attachment-table">
		<tbody id="showdatas">
			<tr>
				<td>
					@if($docs->isNotEmpty())
						@foreach($docs as $doc)
						<a href="{{ Storage::url($doc->upload_path) }}" download class="text-decoration-none">
							<span class="streamline-plump--email-attachment-document"></span> {{ $doc->doc_name }}
						</a>
						@endforeach
					@else
					<p class="mt-4 text-center">No attachments are added</p>
					@endif
				</td>
			</tr>
		</tbody>
	</table>