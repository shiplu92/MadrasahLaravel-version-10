@extends('layouts.admin')

@section('admin_content')






  




  





  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Grade point</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <button class="btn btn-primary" data-toggle="modal" data-target="#ADDModal" style="color:white;">
              	<a href="{{route('getpointController.create')}}" style="color:white;">
               + create new Grade Point

</a>

           </button>
            </ol>
          </div><!-- /.col -->





</div>
</div>













     <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">

                         

             




              <div class="card-header">
                <h3 class="card-title"></h3>
              </div>
              
                <div class="card-body">








                  <table id="" class="table table-bordered table-striped table-sm ytable" >
                    <thead>
                    <tr>
                      <th>SL NO</th>
                       <th>Grade Name</th>
                       <th>Grade Point</th>
                      <th>Start Mark</th>
                      
                      <th>End Mark</th>
                        <th>Point Range</th>
                      <th>Remarks</th>





                      
                     <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>

               
               
                    </tbody>
                  </table>
                </div>
              </div>
          </div>
      </div>
    </div>
</section>


</div>

</div>

<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>



<script>
  
$(function shiplu() {

var table=$('.ytable').DataTable({
processing:true,
serverSide:true,
"searching":true,
"ajax":{
"url":"{{route('getpointConer.index')}}",
"data":function(e){
  e.First_Name=$("#First_Name").val();
e.date=$("#date").val();
e.Department_id=$("#Department_id").val();
e.semester_id=$("#semester_id").val();
e.Batch_id=$("#Batch_id").val();



}
},
columns:[
{data:'DT_RowIndex',name:'DT_RowIndex'},











{data:'Grade_name',name:'Grade_name'},
{data:'Grade_point',name:'Grade_point'},



{data:'start_mark',name:'start_mark'},
{data:'end_mark',name:'end_mark'},
{data:'point_range',name:'point_range'},



{data:'Remark',name:'Remark'},



{data:'action',name:'action',orderable:true,searchingable:true},
]

});


});
$(document).on('change','.submitable',function(){
$('.ytable').DataTable().ajax.reload();

});


  $(document).on('blur','.submitable_input', function(){
      $('.ytable').DataTable().ajax.reload();
  });












</script>





























@endsection