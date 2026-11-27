

@extends('layouts.admin')

@section('admin_content')



<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Class Routing</h1>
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




					<h5><strong><u><i>Class Routing</i></u></strong></h5>

					<h6>
						<strong>
							{{$tpi['0']['gp']['group_id']}}
						</strong>
                        </h6>
         	

             </div>
                       

                      <div class="col-md-12">
                      	<hr style="border: solid 1px; width: 100%; color:#DDD; margin-bottom: 0px;">
                      	<p style="text-align: right;"><u><i>Print Date:</i>{{date('d-m-y')}}</u></p>
         	

                         </div>


                           <div class="row">
                           	<div class="col-md-6">
                           		
                           		


                           	 </div>
                           	             <div class="col-md-8" style="float: right;">
                           	             	<table width="100%" class="text-center" border="1" cellpadding="1" cellspacing="1">
                           	             		<thead>
                           	             			<tr>
                           	             			
                           	             				<th>Class/Semester</th>
                           	             				<th>Year/Session</th>
                           	             			</tr>
                           	             		</thead>
                           	             		<tbody>
                           	             			
                           	             			<tr>
                           	             				<td>{{$tpi['0']['cls']['class_name']}}</td>
                           	             				       <td>

                           	             					{{$tpi['0']['yea']['session']}}


                           	             				       </td>


                      	             			

                           	             			</tr>


                           	             		</tbody>
                           	             		



                           	             	</table>
                           	             </div>
                           	                       




                                                        <!--------------------------->


                           </div>



                           	          
                           <!--------------------------->




                













			
		</div>

		<br>
  
   <div class="row">
                           	             	<div class="col-md-11">
                           	             		<table width="100%" border="1" cellspacing="1" cellpadding="1">
                           	             			<thead>
                           	             				<tr>
                           	             					<th class="text-center">SL</th>

                                                  <th class="text-center">Day/Class Period</th>
                           	             					<th class="text-center">Subjects</th>
                           	             					<th class="text-center">Teacher Name</th>
                           	             					<th class="text-center">Start Time/End Time</th>
                                                  <th class="text-center">Rooms Number</th>
                                                   
                                                 
                           	             			
                           	             					
                           	             				</tr>
                           	             			</thead>
                           	             			<tbody>

                           	             			@foreach($tpi as $key=>$row)	
                                       
                                                <tr>
                                                  <td class="text-center">{{$key+1}}</td>


                                                      <td class="text-center">
                                                   {{$row->week}}
                                                   <br>

                                                   <strong> {{$row->period}}</strong>

                                                  </td>
                                                  <td class="text-center">
                                                {{$row['sub']['subject_name']}}





                                                  </td>
                                                  <td class="text-center">

                                                  	{{$row->teacher_name}}
                                               </td>
                                                   <td class="text-center">
                                                   {{$row->start_time}}-/-{{$row->end_time}}
                                                  </td>

                                                  


                                               
                                   <td class="text-center">
                                   	{{$row['rooms']['room_name']}}-	{{$row['rooms']['old_room']}}

                                   </td>


                                
                                  
                                   
                                                    
@endforeach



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
                                





                                          










                                                
                                             

                        























                                              </tbody>
                                              


                                            </table>

                                            
                                          </div>
                                          

                                          

                                         </div><br>








    <div class="row">
      <div class="col-md-12">
         <table width="100%" border="1" cellspacing="1" cellpadding="1">

          <tbody>
            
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