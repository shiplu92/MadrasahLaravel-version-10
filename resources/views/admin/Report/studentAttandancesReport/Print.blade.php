<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Report</title>



<link rel="stylesheet" href="{{asset('public/shiplu')}}/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
<style>
	table{
		border-collapse:collapse ;
	}

h2 h3{
	margin: 0;
	padding: 0;
}
.table{
	width: 100%;
	margin-bottom: 1rem;
	background-color: transparent;
}
.table th,
.table td{
	padding: 0.75rem;
	vertical-align: bottom;
	border-top: 1px solid #dee2e6;
}

.table thead th{
	vertical-align: bottom;
	border-bottom: 2px solid #dee2e6;
}
.table tbody + tbody{
	border-top: 2px solid #dee2e6;
}
.table .table{
	background: #fff;
}

.table-bordered{
	border: 1px solid #dee2e6;
}
.table-bordered th,
.table-bordered td{
	border: 1px solid #dee2e6;
}
.table-bordered thead th,
.table-bordered thead td{
	border-bottom-width: 2px;
}
.text-center{
	text-align: center;
}
.text-right{
	text-align: center;
}
table tr td{
	padding: 5px;
}
.table-bordered thead th,
.table-bordered td,.table-bordered th{
	border: 1px solid black !important;
}
.table-bordered thead th{
	background-color: #cacaca ;

}
</style>


</head>
<body>
	<div class="container">
		
<div class="row">
	
<div class="col-md-12">
	<table width="80%">
		<tr>
			<td width="33%" class="text-center"><img src="{{asset('public')}}/logo.png" style="width:63px;height: 73px;"></td>
			<td class="text-center" width="63%">
				<h4>Poraikhali madrasah School </h4>
				
				
			</td>

			<td class="text-center">

			<a>{{$allstudent['0']['sreport']['class']['class_name']}}</a>
			<strong><a>{{$allstudent['0']['sreport']['group']['group_id']}}</a></strong>

			
			<td>		<strong><a>{{$allstudent['0']['sreport']['yeare']['session']}}</a></strong></td>


		</td>
			


		</tr>
	
		


	</table>
	
</div>

<div class="col-md-12 text-center">
	<h5 style="font-weight: bold;padding-top: -25px;">Student Attandances Reports </h5>
	<hr>
</div>
<div class="col-md-12">
	<strong>Total-Abset:</strong>{{$abset}},<strong>Total-Leave:</strong>{{$Leave}},<strong>Total-Present:</strong>{{$Present}}
	<table border="1" width="100%">

		<thead>
			
			<tr>
				<th>Name</th>
				<th>Attendances_status</th>
			</tr>
			
		</thead>
		<tbody>
  @php
      
                                             
                                             
         @endphp


			@foreach($allstudent as $key=>$value)
			@php




				$sabset=App\Models\studentreport::with('sreport')


->where('student_id',$value->student_id)->where('student_Roll',$value->student_Roll)

->where('student_Name',$value->student_Name)

->where('Attendances_status','Absent')



->get()->count();



			$sLave=App\Models\studentreport::with('sreport')


->where('student_id',$value->student_id)->where('student_Roll',$value->student_Roll)

->where('student_Name',$value->student_Name)

->where('Attendances_status','Leave')



->get()->count();







		$sPresent=App\Models\studentreport::with('sreport')


->where('student_id',$value->student_id)->where('student_Roll',$value->student_Roll)

->where('student_Name',$value->student_Name)

->where('Attendances_status','Present')



->get()->count();















			@endphp		



			<tr>
				<td>{{$value->student_Name}}</td>

	
				<td><strong>Abset:</strong>{{$sabset}}
					<strong>
				<a>Leave:</strong></a>{{$sLave}}	<strong>
				<a><u>Present:</strong></u></a>{{$sPresent}}</td>
			
			</tr>

		     @endforeach
	



		
		</tbody>

	</table>
	<i style="font-size:10px;float: right;">Print Date:{{date('d-m-y')}}</i>

</div>















</div><br>
<div class="col-md-12">
	<table border="0" width="100%">
		<tr>
			<td style="width:30%"></td>
			<td style="width:30%"></td>
			<td style="width:40%; text-align: center;">
			<hr style="border:solid 1px;width: 60%; color: #000; margin-bottom: 0px;">
			<p style="text-align: center;">Principal/Headmaster</p>
			</td>
		</tr>
		

	</table>
	

</div>


	</div>



</body>
</html>