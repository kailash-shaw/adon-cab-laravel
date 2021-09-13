@extends('emails.template')
@section('content')

{{-- {{ dd($data['template_data']) }} --}}
<tr>
	<td colspan="3" style=" vertical-align: top; padding: 20px; ">
		<table align="center" style="width: 90%; background-color: #FFF; ">
			<tr>
				<td style="padding:10px;">
					{!! $data['template_data'] !!}
				</td>
			</tr>
		</table>
	</td>
</tr>
@endsection