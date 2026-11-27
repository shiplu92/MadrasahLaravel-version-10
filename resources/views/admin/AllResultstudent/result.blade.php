


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Student Result</title>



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
<body >
	<div class="container" >
		
<div class="row">
	
<div class="col-md-12">
	<table width="80%">
		<tr>
			
			<td class="text-center" width="63%">
					<img src="{{asset('public/logo.png')}}"

			 style="width:100px;height: 100px;
			">
				<h3>Poraikhali Madrasah School</h3>
				<h5><strong><u><i>Student Result</i></u></strong></h5>
				<h6></h6>
			</td>

		</tr>
		


	</table>
	
</div>

<div class="col-md-12 text-center">
	<h5 style="font-weight: bold;padding-top: -25px;"></h5>
</div>
<p><strong><u>	{{$allstudent['0']['examty']['name']}}</u></strong></p>
<div class="col-md-12">


























	<table border="1" width="100%">
		<thead>
			<tr>
				<th>SL NO</th>
				<th >student_Name</th>
				<th>ID_NO</th>
				<th width="10%">Grade_Letter</th>
				<th width="10%">Grade_point</th>
				<th width="15%">Remarks</th>
			</tr>
		</thead>
		<tbody>
                                                
		      @php
      
                                             
                                             
         @endphp
		

			@foreach($allstudent as $key=>$data)

                 @php


  












                $allmarks=App\Models\marked::where('year_id',$data->year_id)
                ->where('class_id',$data->class_id)

                                                     
                                                          
                                                           ->where('group_id',$data->group_id)
                                                        ->where('examtype_id',$data->examtype_id)
                                                          ->where('student_id',$data->student_id)


                                                          ->get();
  $total_marks=0;
        $total_point=0;


                        foreach($allmarks as $value){




$count_fail =DB::table('marks')->where('year_id',$value->year_id)
->where('class_id',$value->class_id)
->where('group_id',$value->group_id)
->where('examtype_id',$value->examtype_id)
->where('student_id',$value->student_id)->where('marks','<','33')->get()->count();


	 $get_mark=$value->marks;




                                                $total_marks=(float)$total_marks+(float)$get_mark;


                 
      $grade_marks=App\Models\getpoint::where([['start_mark','<=',(int)$get_mark],['end_mark','>=',(int)$get_mark]])->first();

      
      


$grade_name= $grade_marks->Grade_name;

$grade_point= number_format((float)$grade_marks->Grade_point,2);
$total_point=(float)$total_point+(float)$grade_point;










                        }                                  


                 @endphp






             




				<tr>
				<td>{{$key+1}}</td>
				<td>{{$data['marty']['name_english']}}</td>
				<td>{{$data['marty']['student_id']}}</td>

				@php

 $total_subject=  App\Models\marked::where('year_id',$data->year_id)
                ->where('class_id',$data->class_id)

                                                     
                                                          
                                                           ->where('group_id',$data->group_id)
                                                        ->where('examtype_id',$data->examtype_id)
                                                          ->where('student_id',$data->student_id)


                                                          ->get()->count();




                                             $total_grade=0;




                           $point_grade=(float)$total_point/(float)$total_subject;


      $total_grade=App\Models\getpoint::where([['start_point','<=',$point_grade],['end_point','>=',$point_grade]])->first();

     



                



                                                
$grade_avg=(float)$total_point/(float)$total_subject;




				@endphp

	
					


			
								<td>
									      @if($count_fail > 0)
                                                    F
                                                    @else
                                                    {{$total_grade->Grade_name}}
                                                 

                                                  
                                                

                                                    @endif 
			
					

				</td>
				<td>
				 @if($count_fail > 0)
                                               0.00

                                                   
                                                    @else
                                                     {{number_format((float)$grade_avg,2)}}
                                                 
                                                    @endif   




				</td>
                                                    <td>


       @if($count_fail > 0)
                  Fail
                    @else
                 
   {{$total_grade->Remark}}
   @endif
                                                    	    
         
                                                    </td>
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