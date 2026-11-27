<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>ALL student List</title>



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
				<h5><strong>Year:<a>{{$allstudentlist['0']['yeare']['session']}}</a></strong>
					</h5>

					<h5>
<strong>Class:<a>{{$allstudentlist['0']['class']['class_name']}}</a></strong>
					</h5>



					<h5>
<strong>Group:<a>{{$allstudentlist['0']['group']['group_id']}}</a></strong>
					</h5>
		<h6>
<strong>Shift:<a>{{$allstudentlist['0']['shift']['shift_name']}}</a></strong>
					</h6>



				
			</td>

			<td class="text-center">

	

			
			<td>		


		</td>
			


		</tr>
	
		


	</table>
	
</div>

<div class="col-md-12 text-center">
	<h5 style="font-weight: bold;padding-top: -25px;"> All Student List </h5>
	<hr>
</div>
<div class="col-md-12">
	<strong>Student-List</strong>
	<table border="1" width="100%">

		<thead>
			
			<tr>
				<th>Name</th>
				<th>student_id</th>
				<th>Father Name</th>
				<th>Mother Name</th>
				<th>Roll</th>
				<th>Images</th>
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


			@foreach($allstudentlist as $key=>$value)
		



			<tr>
				<td>{{$value->name_english}}</td>

	
				<td>{{$value->student_id}}</td>
				<td>{{$value->father_name}}</td>
				<td>{{$value->mother_name}}</td>
				<td>{{$value->Roll_no}}</td>
				<td><img src="{{asset('public/studentphoto/'.$value->txtPhoto)}}" style="width:23px;height: 23px;" ></td>
			
			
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