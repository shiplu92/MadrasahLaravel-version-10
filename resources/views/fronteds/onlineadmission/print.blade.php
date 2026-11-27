





<<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admission Student information List</title>



  <link rel="stylesheet" href="{{asset('public/shiplu')}}/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
</head>
<body>



           
<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-1">
 <img src="{{asset('public')}}/logo.png" 



 class="small-center">

         
</div>
<style type="text/css">
  body{
  background-color:skyblue;
    display: block;
    height: 12px;
  }
  .small-center{
    display: flex;
    margin-left: auto;
    margin-right: auto;
    width: 100px;
    justify-content: center;
  }
</style>

           <div class="col-md-3" >
  

          </div>
          <div class="ti">
           <h1 style="text-align: center;">Poraikhali madrasah school</h1>
            <h2 style="text-align: center;">Student Admission</h2>
            <h3 style="text-align: center;">online admission memu</h3>

         </div>
         

          <h6>
            <strong style="float:left;">
       

                           
            </strong>
                        </h6>
          

             </div>


          </div><!-- /.col -->
        <!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
     <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">

          
              <div class="card-header danger" style="color:red;">
                <h3 class="card-title"></h3>
              </div>
              
          
<!--------------------card-body---->
<div class="card-body">
  <div style="border:1px solid ;   padding: 7px;">
    <div class="row">
      <div style="float:right; " class="col-md-2 text-center">
               <img  
                       src="{{asset('public/studentphoto/'.$data->txtPhoto)}}"  width='80'
                        style="float:right;border-radius:5px;border-redius: 4px;border: 1px solid red;">


            


      </div>
  


         <div class="col-sm-6 text-center">

                       

                      <div class="col-md-12">
                        <hr style="border: solid 1px; width: 100%; color: #DDD; margin-bottom: 0px;">
                        <p style="text-align: right;"><u><i>Print Date:</i>{{date('d-m-y')}}</u></p>
          

                         </div>


                           <div class="row">
                            <div class="col-md-6">
                              <table border="1" width="100%" cellpadding="9" cellspacing="2" width="100%">

                              
                                    <tr>
                                  <td width="50%">student_id</td>
                                  <td width="50%">{{$data->student_id}}</td>
                                </tr>
                                <tr>
                                  <td width="50%">Application NO:</td>
                                  <td width="50%">{{$data->rand_id}}</td>
                                </tr>
                                <tr>
                                  <td width="50%">Name</td>
                                  <td width="50%">{{$data->name_english}}</td>
                                </tr>
                                <tr>
                                  <td width="50%">Mobile Number</td>
                                  <td width="50%">{{$data->guardian_mobile}}</td>
                                </tr>
                                <tr>
                                  <td width="50%">Gender</td>
                                  <td width="50%">
                                    @if($data->gender=="Male")
                                    <p>Male</p>
                                    @else
                                    <p>Female</p>
                                   
                                    @endif
                                  
                     


                                  </td>
                                </tr>
                                <tr>
                                  <td width="50%">religions</td>
                                  <td width="50%">
                                    
    @if($data->religion_id==1)
                                    <p>Islam</p>
                                    @elseif($data->religion_id==2)
                                  <p>Hinduism</p>


     @elseif($data->religion_id==3)
                                  <p>Christianity</p>


     @elseif($data->religion_id==4)
                                  <p>Buddhism</p>

     @elseif($data->religion_id==5)
                                  <p>Others</p>







                                   
                                    @endif




                                  </td>


   <tr>
                                  <td width="50%">blood_group</td>
                                  <td width="50%">



                               


 @if($data->blood_group_id==1)
                                    <p>A+</p>
                                    @elseif($data->blood_group_id==2)
                                  <p>B+</p>


     @elseif($data->blood_group_id==3)
                                  <p>O+</p>


     @elseif($data->blood_group_id==4)
                                  <p>AB+</p>

     @elseif($data->blood_group_id==5)
                                  <p>A</p>
                                   @elseif($data->blood_group_id==6)
                                  <p>B-</p>

                                    @elseif($data->blood_group_id==7)
                                  <p>O-</p>
                                   @elseif($data->blood_group_id==8)
                                  <p>AB-</p>

  @elseif($data->blood_group_id==9)
                                  <p>N/A</p>





                                   
                                    @endif














                                  </td>


    <tr>
                                  <td width="50%">birth_certificate_no</td>
                                  <td width="50%">{{$data->birth_certificate_no}}</td>
                                </tr>





    <tr>
                                  <td width="50%">date_of_birth</td>
                                  <td width="50%">{{$data->date_of_birth}}</td>
                                </tr>





  <tr>
                                  <td width="50%">nationality</td>
                                  <td width="50%">{{$data->nationality}}</td>
                                </tr>



  <tr>
                                  <td width="50%">present_address</td>
                                  <td width="50%">{{$data->present_address}}</td>
                                </tr>










                                </tr>



                                </tr>



                                

                              </table>
                              


                             </div>
                             <br>
                                         <div class="col-md-6" style="float: right;">
                                          <table width="100%" class="text-center" border="1" cellpadding="1" cellspacing="1">
                                            <thead>
                                              <tr>
                                                <th>father_Name</th>
                                                <th>father_nid/Passport No.</th>
                                                <th>father_mobile</th>
                                              </tr>
                                            </thead>
                                            <tbody>
                                            
                                              <tr>
                                                <td>{{$data->father_name}}</td>
                                                       <td>{{$data->father_nid}}</td>
                                                   <td>
                                                    {{$data->father_mobile}}



                                                   </td>
                                              </tr>


                                 
                                            </tbody>
                                            



                                          </table>
                                         </div>
                                         <br>


                                             <div class="col-md-6" style="float: right;">
                                          <table width="100%" class="text-center" border="1" cellpadding="1" cellspacing="1">
                                            <thead>
                                              <tr>
                                                <th>Mother Name</th>
                                                <th>mother nid/Passport No.</th>
                                                <th>Mother mobile</th>
                                              </tr>
                                            </thead>
                                            <tbody>
                                            
                                              <tr>
                                                <td>{{$data->mother_name}}</td>
                                                       <td>{{$data->mother_nid}}</td>
                                                   <td>
                                                    {{$data->mother_mobile}}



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
                                          <div class="col-md-12">
                                            <table width="100%" border="1" cellspacing="1" cellpadding="1">
                                              <thead>
                                                <tr>
                                                  <th class="text-center">SL</th>
                                                  <th class="text-center">Year/Session</th>
                                                  <th class="text-center">Class</th>
                                                  <th class="text-center">Group</th>
                                                  <th class="text-center">shift</th>
                                                
                                              
                                                  
                                                </tr>
                                              </thead>
                                              <tbody>
                                             

                                                <tr>
                                                  <td class="text-center">1</td>
                                                  <td class="text-center">
                                                 {{$data['yeare']['session']}}
                                                  </td>
                                                  <td class="text-center">
                                                    {{$data['class']['class_name']}}
                                                 </td>
                                                   <td class="text-center">
                                                      {{$data['group']['group_id']}}
                                                 </td>

                                



                                              
                                               
                                   <td class="text-center">
                                     

                                      {{$data['shift']['shift_name']}}
                                   </td>
                                   <td class="text-center"></td>

                                   
                                                    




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
                                                  <td width="50%"><strong>Second Guardian_name</strong></td>
                                                  <td width="50%">
                                                    {{$data->second_guardian_name}}
                                         
                                                  </td>
                                                
                                             

                        





                                                </tr>






        <tr>
                                                  <td width="50%"><strong>Guardian_relationship </strong></td>
                                                  <td width="50%">
                                               {{$data->guardian_relationship}}
                                          
                                                  </td>

        <tr>
                                                  <td width="50%"><strong>second_guardian_mobile</strong></td>
                                                  <td width="50%">
                                               {{$data->second_guardian_mobile}}
                                              
                                    
                                                 
                                                  </td>
                                                
                                                
                                             

                        





                                                </tr>


















                                              </tbody>
                                              


                                            </table>

                                            
                                          </div>
                                          

                                          

                                         </div><br>








  <!--   <div class="row">
      <div class="col-md-12">
         <table width="100%" border="1" cellspacing="1" cellpadding="1">

          <tbody>
            <tr>
              <td style="text-align: left;"><strong>Remarks:</strong>
                
              
         
                      </td>
            </tr>
          </tbody>




         </table>

        

      </div> -->
      

    </div>




























































    
   </div>

   <br>
  

  


</div>
<br>
<br>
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











</body>
</html>



































































