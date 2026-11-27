<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>student Admission Details</title>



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

			<a><img src="{{asset('public/studentphoto/'.$data->txtPhoto)}}" style="width:63px;height: 73px;float:left; left: 620px;" class="float-left"></a>
	

			
			<td>		


		</td>
			


		</tr>
	
		


	</table>
	
</div>

<div class="col-md-12 text-center">
	<h5 style="font-weight: bold;padding-top: -25px;">Student admission  Details </h5>
	<hr>
</div>
 <div class="top-tables-wrapper">
 	<strong><--**|**-></strong>
        <table class="left-info-table" border="1">


		<thead>
			
			<tr>
				<th>Name</th>
				<th>student_id</th>
				<th>Mobile number</th>
				<th>Applications_id</th>
				
			</tr>
			
		</thead>
		<tbody>
<style type="text/css">
	.text-o{
		color: blue;
	}
	.text-i{
		color: red;
	}
</style>


		



			<tr>
				<td>{{$data->name_english}}</td>
				<td>{{$data->student_id}}</td>
				<td>{{$data->guardian_mobile}}</td>
					<td>{{$data->rand_id}}</td>
				
				

	
			
			
			</tr>

		 
	



		
		</tbody>

	</table>
<br>

	<table class="right-info-table" border="1">
		<thead>
			<tr>
				<th>Father Name</th>
				<th>Father Mobile</th>
				<th>Mother Name</th>
				<th>Mother Mobile</th>
			</tr>
		</thead>
<tbody>
	<tr>
		<td>{{$data->father_name}}</td>
		<td>{{$data->father_mobile}}</td>

		<td>{{$data->mother_name}}</td>
		<td>{{$data->mother_mobile}}</td>
	</tr>
</tbody>



	</table>

<br>

	<table class="right-info-table" border="1">
		<thead>
			<tr>
				<th>Gender</th>
				<th>Date_of_birth</th>
				<th>NID/Birth NO:</th>
				<th>Nationality</th>
				<th>Address</th>
			</tr>
		</thead>
<tbody>
	<tr>
		<td>{{$data->gender}}</td>
		<td>{{$data->date_of_birth}}</td>

		<td>{{$data->birth_certificate_no}}</td>
		<td>{{$data->nationality}}</td>
		<td>{{$data->present_address}}</td>
	</tr>
</tbody>



	</table>




<br>
<table class="right-info-table" border="1">
		<thead>
			<tr>
				<th>Year</th>
				<th>Class</th>
				<th>Group</th>
				<th>shift</th>
				<th>guardian_mobile number</th>
			</tr>
		</thead>
<tbody>
	<tr>
		<td>{{$data['yeare']['session']}}</td>
		<td>{{$data['class']['class_name']}}</td>

		<td>{{$data['group']['group_id']}}</td>
		<td>{{$data['shift']['shift_name']}}</td>
		<td>{{$data->second_guardian_mobile}}</td>
	</tr>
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