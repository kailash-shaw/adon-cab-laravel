@extends('emails.template')
@section('content')
<tr>
	<td align="center">
		<div style="background-color:#eceff1; padding:20px;">
			<div style="font-size: 14pt; font-weight: bold;font-family: arial, sans-serif; padding-bottom: 0; margin:0">Thank you for getting in touch!</div>
			<div>One of our colleagues will get back in touch with you soon! Have a great day!</div>
		</div>
	</td>
</tr>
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