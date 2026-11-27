@extends('layouts.admin')

@section('admin_content')




  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Attandances</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">

       <button class="btn btn-primary" data-toggle="modal" data-target="#ADDModal" style="color:white;">
                <a href="{{route('AttandancesControployee.index')}}" style="color:white;">

<i class="fa fa-list">


                 Attandences Employee
</i>
</a>

           </button>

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
              <form action="{{route('Attandences.store')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="card-body">

                         <div class="form-group col-md-4">
                          <label>Attendances Data</label>
                         
                            
                          
                          <a  name="dat" id="date" class="checkdate form-control form-control-sm singledatepicker" placeholder="Attendances-Date" autocomplete="off" >
                        
                          {{date('y-m-d')}}
                         

                        </a>
                          

                         </div>  


                         <table class="table-sm table-bordered table-striped dt-responsive" style="width: 100%;">
                          <thead>
                            <tr>
                              <th rowspan="2" class="text-center" style="vertical-align: middle;">SL.</th>
                               <th rowspan="2" class="text-center" style="vertical-align: middle;">Employee Name.</th>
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
                            <tr id="div{{$row->Employee_id}}" class="text-center">
                              <input type="hidden" name="teacher_id[]"  value="{{$row->Employee_id}}" class="teacher_id">
                              <td>{{$key+1}}</td>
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