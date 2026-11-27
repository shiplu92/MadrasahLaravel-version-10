

@extends('layouts.teacher')

@section('teacher_content')





  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"> Student Attandances</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">

       <button class="btn btn-primary" data-toggle="modal" data-target="#ADDModal" style="color:white;">
                <a href="" style="color:white;">

<i class="fa fa-list">


                 Attandences student
</i>
</a>

           </button>

            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->


<style type="text/css">
  

  .content{

    background-color: red;
  }
  .container-fluid{


    background-color: yellow;
  }
  .card{
    background-color: seagreen;
  }
  .card-header{
    background-color: orange;
  }
  .card-body{

    background-color:sandybrown;
  }
</style>

     <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">

                         

             




              <div class="card-header">
                <h3 class="card-title">Student Attandances</h3>
              </div>
              <form action="{{route('student.student_attandances_add')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                	<div class="row">

                         <div class="form-group col-md-4">
                          <label>Attendances Data</label>
                         
                            
                          
                          <a  name="dat" id="date" class="checkdate form-control form-control-sm singledatepicker" placeholder="Attendances-Date" autocomplete="off" >
                        
                          {{date('y-m-d')}}
                         

                        </a>





                          

                         </div> 
      <div class="form-group col-md-4">
                          <label>Subject</label>
                          <select class="form-control" name="subj">
                          	<option>অনুগ্রহ করে নিবার্চন করেন</option>
                          	@foreach($assin as $key=>$row)
                          	<option value="{{$row->id}}">{{$row['sub']['subject_name']}}</option>

 <font style="color:red;">{{($errors->has('subj'))?($errors->first('subj')):''}}</font>

                          	@endforeach



                          </select>
                         
                            
                          
                       





                          

                         </div> 






       <div class="form-group col-md-4">
                          <label>Group</label>
                         
                            
                          
                          <a  name="group" id="date" class="checkdate form-control form-control-sm singledatepicker" placeholder="Attendances-Date" autocomplete="off" >
                        
                          {{$data['0']['group']['group_id']}}
                         

                        </a>


<input type="hidden" name="group" value="{{$data['0']->group_id}}">


                          

                         </div> 



 <div class="form-group col-md-4">
                          <label>Year/Session</label>
                         
                            
                          
                          <a  name="year" id="date" class="checkdate form-control form-control-sm singledatepicker" placeholder="Attendances-Date" autocomplete="off" >
                        
                          {{$data['0']['yeare']['session']}}
                         

<input type="hidden" name="year" value="{{$data['0']->year}}">

                        </a>





                          

                         </div> 



 <div class="form-group col-md-4">
                          <label>Class/Semester</label>
                         
                            
                          
                          <a  name="class_id" id="date" class="checkdate form-control form-control-sm singledatepicker" placeholder="Attendances-Date" autocomplete="off" >
                        
                          {{$data['0']['class']['class_name']}}
                         
<input type="hidden" name="class_id" value="{{$data['0']->class_id}}">

                        </a>





                          

                         </div> 









</div>


                       


                         <table class="table-sm table-bordered table-striped dt-responsive" style="width: 100%;">
                          <thead>
                            <tr>
                              <th rowspan="2" class="text-center" style="vertical-align: middle;">SL.</th>


                              <th rowspan="2" class="text-center" style="vertical-align: middle;">Roll No.</th>
                               <th rowspan="2" class="text-center" style="vertical-align: middle;">student Name.</th>
                                <th colspan="3"  class="text-center" style="vertical-align: middle; width: 25%;">Attendance Status.</th>

                            </tr>
                            <tr>
                              <th class="text-center btn present_all" style="display:table-cell ;background-color:#114190 ;">
                             <p style="color: white;">Present</p></th>


                                 <th class="text-center btn leave_all" style="display:table-cell ;background-color:#114190 ;">
                                 <p style="color: white;">Leave</p></th>
                                    <th class="text-center btn Absent_all" style="display:table-cell ;background-color:#114190 ;"
                                    ><p style="color: white;">Absent</p></th>
                              

                            </tr>
                          </thead>
                          <tbody>
                            @foreach($data as $key=>$row)
                            <tr id="div{{$row->student_id}}" class="text-center">
                              <input type="hidden" name="teacher_id[]"  value="{{$row->student_id}}" class="teacher_id">
                              <td>{{$key+1}}</td>
                              <td>{{$row->Roll_no}}<input type="hidden" name="Roll_no[]"  value="{{$row->Roll_no}}"></td>
                              <td>{{$row->name_english}} <input type="hidden" name="FrName[]"  value="{{$row->name_english}}"></td>
                              <td colspan="21">
                                <div class="switch-toggle switch-3 switch-candy">
                           
                                  <input type="checkbox"  id="Present" name="Attendances_status[]" value="Present">
                                  <label for="Present">Present</label>
     

                                  <input type="checkbox"   name="Attendances_status[]" value="Leave" id="Leave">
                                  <label for="Leave">Leave</label>



                                  <input type="checkbox" name="Attendances_status[]" value="Absent" id="Absent">
                                  <label for="Absent">Absent</label>





                                  

                                </div>
                                <a></a>
                                



                              </td>

</tr>
                            

                           @endforeach
                          </tbody>

                           
                         </table></br>


<button type="submit" class="btn btn-success btn-sm">Save</button>











                 </div>





              </form>







              </div>
          </div>
      </div>
    </div>
</section>


</div>

</div>

<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>


<script>
  $(function shh() {

  var table=$('.ytable').DataTable({
   processing:true,
   serverSide:true,
    "searching":true,
"ajax":{

      "url":"",
      "data":function(e){
        e.ss=$("#ddd").val();

      }

    },
    columns:[
      {data:'DT_RowIndex',name:'DT_RowIndex'},
      {data:'name',name:'name'},
      {data:'action',name:'action',orderable:true,searchable:true},
    ]








  });


  });





$(document).on('change','.hhhh',function(){

$('.ytable').DataTable().ajax.reload();

});











</script>



















@endsection