<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>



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
			@foreach($sidcard as $key=>$row)
<div class="row" style="margin-bottom: 20px;">

<div class="col-md-3" style="border:1px solid #000; margin: 0px 110px 0px 100px;" >
	<table border="0" width="100%">

			<tbody>
				<tr>
					<td width="30%" style="padding:10px;display: flex;justify-items: center;justify-content: center;text-align: center;"class="text-center">
						<img src="{{asset('public')}}/logo.png" style="height: 73px; width: 63px; border-radius:24px; display: flex; justify-content: center; justify-items: center; text-align: center;">

					</td>
					<td width="40%" class="text-center">






						<p style="color: red;font-size: 20px;margin-bottom: 5px ! important;"><strong>Poraikhali madrasah school</strong></p>
						<br>
						<p class="btn btn-primary" style="font-size: 20px;padding: 5px;"><strong><u><i>Student ID Card</i></u></strong></p>
					</td>
					<td width="30%" class="text-center"  style="padding:10px;">


						<img src="{{asset('public/studentphoto/'.$row->txtPhoto)}}" style="height: 73px; width: 63px;  border-radius: 15px;" class="profile-user-img img-fluid img-circle" alt="User profile picture">



					</td>

					


				</tr>
				<tr>
					<td width="45%" style="padding:10px 3px 10px 5px"><p style="font-size:16px;">
						<strong>Name:</strong>{{$row->name_english}}
						
					</p></td>
					
						<td width="10%" style="padding:10px 3px 10px 5px">
					    </td>
					    <td width="45%" style="padding:10px 3px 10px 5px"><p style="font-size:16px;">
						<strong>Student ID NO:</strong>{{$row->student_id}}
						
					</p></td>





				</tr>
				<tr>
					  <td width="40%" style="padding:10px 3px 10px 5px"><p style="font-size:16px;">
						<strong>Year/Seassion:</strong>{{$row['yeare']['session']}}<br>


						  <p width="40%" style="padding:10px 3px 10px 5px"><p style="font-size:16px;">
						<strong>Class:</strong>{{$row['class']['class_name']}}</p><br>


					</td>
					 <td width="20%" style="padding:10px 3px 10px 5px"><p style="font-size:16px;">
						<strong>Group:</strong>{{$row['group']['group_id']}}
					</td>
					 <td width="40%" style="padding:10px 3px 10px 5px"><p style="font-size:16px;">
						<strong>Student ROLL NO:</strong>{{$row->Roll_no}}
					</td>
				</tr>
			
				<tr>
					
					 <td width="45%" style="padding:10px 3px 10px 5px"><p style="font-size:16px;">
						<strong>Mobile NO:</strong>{{$row->guardian_mobile}}
					</td>
				</tr>









				<tr>
					<td></td>
						<td></td>
						<td class="text-center">
						
							<hr style="border:solid 1px;width: 60%; color: #000; margin-bottom: 0px;">

			<p style="text-align: center;">Principal/Headmaster</p>


						</td>



	

				</tr>
				


			</tbody>
	
		



	</table>
	



</div><br>

























	</div>

@endforeach
</div>



</body>
</html>