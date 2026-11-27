

@extends('layouts.admin')

@section('admin_content')



<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Student Mark Sheet</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
       
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
     <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">

          
              <div class="card-header">
                <h3 class="card-title"></h3>
              </div>


            
          
<!--------------------card-body---->
<div class="card-body" style="background-image: url(public/logo.png);">




	<div style="border: solid 2px;padding: 7px;">
		<div class="row">
			<div style="float:right; " class="col-md-2 text-center">
				<img src="{{asset('public/logo.png')}}" style="width: 120px;height: 120px; float: right;">


						


			</div>


			
	


         <div class="col-sm-6 text-center" >


         		<h4><strong><i style="color:green;">Poraikhali madrasah school</i></strong></h4>




					<h5><strong><u><i>Academic Transcript</i></u></strong></h5>

					<h6>
						<strong>
							{{$allstudent['0']['examty']['name']}}
						</strong>
                        </h6>
         	

             </div>
                       

                      <div class="col-md-12">
                      	<hr style="border: solid 1px; width: 100%; color:#DDD; margin-bottom: 0px;">
                      	<p style="text-align: right;"><u><i>Print Date:</i>{{date('d-m-y')}}</u></p>
         	

                         </div>


                           <div class="row">
                           	<div class="col-md-6">
                           		<table border="1" width="100%" cellpadding="9" cellspacing="2" width="100%">
                           		
                           			<tr>
                           				<td width="50%">student_id</td>
                           				<td width="50%">{{$allstudent['0']->student_id}}</td>
                           			</tr>
                           			<tr>
                           				<td width="50%">ROLL NO</td>
                           				<td width="50%">{{$allstudent['0']['marty']['Roll_no']}}</td>
                           			</tr>
                           			<tr>
                           				<td width="50%">Name</td>
                           				<td width="50%">{{$allstudent['0']['marty']['name_english']}}</td>
                           			</tr>
                           			<tr>
                           				<td width="50%">Class</td>
                           				<td width="50%">{{$allstudent['0']['spi']['class_name']}}</td>
                           			</tr>
                           			<tr>
                           				<td width="50%">Group</td>
                           				<td width="50%">{{$allstudent['0']['dpi']['group_id']}}</td>
                           			</tr>
                           			<tr>
                           				<td width="50%">Year/Session</td>
                           				<td width="50%">{{$allstudent['0']['bpi']['session']}}</td>
                           			</tr>



                           			

                           		</table>
                           		


                           	 </div>
                           	             <div class="col-md-6" style="float: right;">
                           	             	<table width="100%" class="text-center" border="1" cellpadding="1" cellspacing="1">
                           	             		<thead>
                           	             			<tr>
                           	             				<th>Letter Grade</th>
                           	             				<th>Marks Interval</th>
                           	             				<th>Grade Point</th>
                           	             			</tr>
                           	             		</thead>
                           	             		<tbody>
                           	             			@foreach($getpoin as $key=>$mark)
                           	             			<tr>
                           	             				<td>{{$mark->Grade_name}}</td>
                           	             				       <td>{{$mark->start_mark}}-{{$mark->end_mark}}</td>
                      	             				       <td>{{number_format((float)$mark->Grade_point,2)}}
                                                    -{{($mark->Grade_point ==5)? (number_format((float)$mark->Grade_point,2)):(number_format((float)$mark->Grade_point+1,2)-(float)0.01)}}

   

                                                   </td>
                           	             			</tr>


                           	             			@endforeach
                           	             		</tbody>
                           	             		



                           	             	</table>
                           	             </div>
                           	                       




                                                        <!--------------------------->


                           </div>



                           	          
                           <!--------------------------->




                













			
		</div>

		<br>
  
   <div class="row">
                           	             	<div class="col-md-12">
                           	             		<table width="100%" border="1" cellspacing="1" cellpadding="1">
                           	             			<thead>
                           	             				<tr>
                           	             					<th class="text-center">SL</th>
                           	             					<th class="text-center">Subjects</th>
                           	             					<th class="text-center">Full Marks</th>
                           	             					<th class="text-center">Get Marks</th>
                                                  <th class="text-center">Letter Marks</th>
                                                  <th class="text-center">Grade_Point</th>
                           	             			
                           	             					
                           	             				</tr>
                           	             			</thead>
                           	             			<tbody>
                                                @php
                                                $total_marks=0;
                                                $total_point=0;
                                             
                                             
                                                @endphp

                                                @foreach($allstudent as $key=>$mark)

                                                @php
                                                $get_mark=$mark->marks;




                                                $total_marks=(float)$total_marks+(float)$get_mark;

                $total_subject=  App\Models\marked:: where('year_id',$mark->year_id)
                ->where('class_id',$mark->class_id)

                                                     
                                                          
                                                           ->where('group_id',$mark->group_id)
                                                        ->where('examtype_id',$mark->examtype_id)
                                                          ->where('student_id',$mark->student_id)


                                                          ->get()->count();

                                                @endphp
                                                <tr>
                                                  <td class="text-center">{{$key+1}}</td>
                                                  <td class="text-center">
                                                  {{$mark['assinsub']['sub']['subject_name']}}
                                                  </td>
                                                  <td class="text-center">

                                                  	{{$mark['assinsub']['subject_mark']}}
                                               </td>
                                                   <td class="text-center">
                                                  {{$get_mark}}</td>

                                                  @php




      $grade_marks=App\Models\getpoint::where([['start_mark','<=',(int)$get_mark],['end_mark','>=',(int)$get_mark]])->first();

      
      


$grade_name= $grade_marks->Grade_name;

$grade_point= number_format((float)$grade_marks->Grade_point,2);
$total_point=(float)$total_point+(float)$grade_point;





                                                  @endphp
                                               
                                   <td class="text-center">{{$grade_name}}</td>
                                   <td class="text-center">{{$grade_point}}</td>

                                   
                                                    




                                                </tr>




                                                @endforeach
                                                   <tr>
                                                  <td colspan="3">Total</td>
                                                   <td colspan="3">{{$total_marks}}</td>

                                                </tr>
                           	             				

                           	             			</tbody>
                           	             			


                           	             		</table>

                           	             		
                           	             	</div>


                           	             	

                           	             </div>



                                         <br>



   <div class="row">
                                          <div class="col-md-12">
                                            <table width="100%" border="1" cellspacing="1" cellpadding="1">
                                         
                                              <tbody>
                                             @php
                                             
                                             $total_grade=0;




                           $point_grade=(float)$total_point/(float)$total_subject;


      $total_grade=App\Models\getpoint::where([['start_point','<=',$point_grade],['end_point','>=',$point_grade]])->first();

     



                



                                                
$grade_avg=(float)$total_point/(float)$total_subject;
                                    
                                                 





                                          

                                                @endphp 










                                                <tr>
                                                  <td width="50%"><strong>Grade Point Avarages</strong></td>
                                                  <td width="50%">
                                               
                                               @if($count_fail > 0)
                                               0.00

                                                   
                                                    @else
                                                     {{number_format((float)$grade_avg,2)}}
                                                 
                                                    @endif 
                                                  </td>
                                                
                                             

                        





                                                </tr>






        <tr>
                                                  <td width="50%"><strong>Letter Grade </strong></td>
                                                  <td width="50%">
                                               
                                               @if($count_fail > 0)
                                                    F
                                                    @else
                                                    {{$total_grade->Grade_name}}
                                                 

                                                  
                                                

                                                    @endif 
                                                  </td>

        <tr>
                                                  <td width="50%"><strong>ToTal Marks with Fraction</strong></td>
                                                  <td width="50%">
                                               
                                              
                                                   {{$total_marks}}
                                                 
                                                  </td>
                                                
                                                
                                             

                        





                                                </tr>


















                                              </tbody>
                                              


                                            </table>

                                            
                                          </div>
                                          

                                          

                                         </div><br>








    <div class="row">
      <div class="col-md-12">
         <table width="100%" border="1" cellspacing="1" cellpadding="1">

          <tbody>
            <tr>
              <td style="text-align: left;"><strong>Remarks:</strong>
                
              
                  @if($count_fail > 0)
                  Fail
                    @else
                 
   {{$total_grade->Remark}}
                                                  
                                                

                      @endif 
                      </td>
            </tr>
          </tbody>




         </table>

        

      </div>
      

    </div>




























































		
	 </div>

   <br>
  
<div class="row">
  <div class="col-md-4">
     <hr style="border:solid 1px;width: 60%; color: #000; margin-bottom: 0px;">
    <div class="text-center">Teacher</div>
    
  </div>
  


</div>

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

<br><br>














 </div>

























</div>


  </div>















 </div>





          </div>
      </div>
    </div>
</section>


</div>

</div>





<script>
  window.addEventListener("load", window.print());
</script>
































@endsection