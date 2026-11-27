@extends('layouts.admin')

@section('admin_content')




<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>
<script src="{{asset('public/hj')}}/handlebars.min.lk.js"></script>

<script src="https://cdn.jsdelivr.net/npm/handlebars@latest/dist/handlebars.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.min.js"></script>

  <!-- run code -->
  <script class="demo">

    $.notify.defaults({
      autoHide: false
    });

    var classes = ["error", "success", "warn", "info"];
    var boxes = $(".boxes");

    $.each(classes, function(i, c) {
      var box = $("<div class=\"box\">"+c+"</div>");
      boxes.append($("<div class=\"wrapper\"/>").append(box));

      setTimeout(function() {
        box.notify(c, {className: c});
      }, 500)
    });
  </script>



  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Employee Salary</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <button class="btn btn-primary" data-toggle="modal" data-target="#ADDModal" style="color:white;">
                   <a href="{{route('EmployeeSalaryController.index')}}" style="color:white;">
                  <i class="fa fa-list">
                    Employee Salary Back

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
              
                <div class="card-body">

<form method="post" action="{{route('EmployeeSalr.store')}}" id="quickForm" enctype="multipart/form-data">


@csrf




              <div class="row p-2">
                <div class="form-group col-3">
                  <label>Search</label>
                 <input type="date" name="date" id="date" class="form-control form-control-sm singledatepicker" autocomplete="off"  placeholder="date">

                     



                </div>
         
     





























  <div class="form-group col-3" style="padding-top: 29px;">
                <a id="search" class="btn btn-primary btn-sm search" name="search" data-toggle="tooltip">Search</a>

                </div>

</div>

<br>



<div class="card-body">
  
<div id="DocumentResults"></div>
<script id="document-template" type="text/x-handlebars-template">
      <table  class="table table-bordered table-striped table-sm " style="width:100%; 
     ">
        <thead style=" background-color:green;">
          <tr>
            @{{{thsource}}}

          </tr>

        </thead>
        <tbody>
          @{{#each this}}
          <tr>
          @{{{tdsource}}}
        

          </tr>

           @{{/each}}
        </tbody>




  </table>
  <button type="submit" class="btn btn-primary" >Submit</button>



</script>


</div>














 </div>








 </form>




















              </div>
          </div>
      </div>
    </div>
</section>


</div>

</div>
















 
<script>
  
$(document).on('click','#search',function(){


var date=$('#date').val();









$.ajax({
url:"{{route('EmployeeSalaryController.salary')}}",

 type:"get",
 data:{'date':date},
beforeSend:function(){

},
success:function(data){
   var source = $("#document-template").html();
 var template = Handlebars.compile(source);
 var html=template(data);
 $('#DocumentResults').html(html);
 $('[data-toggle="tooltip"]').tooltip();

}

});





});


</script>














<script>
  
$(function shiplu() {

var table=$('.ytable').DataTable({
processing:true,
serverSide:true,
"searching":true,
"ajax":{
"url":"",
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
   {data:'image',name:'image', render: function(data, type ,full,meta){
                    return "<img src={{URL::to('/public')}}/images/" +data+" width='100' class='img-thumbnail'/>";
                }},










{data:'roll_no',name:'roll_no'},
{data:'First_Name',name:'First_Name'},



{data:'phoneNU',name:'phoneNU'},
{data:'FatherName',name:'FatherName'},
{data:'gender',name:'gender'},



{data:'semester_name',name:'semester_name'},
{data:'batch_name',name:'batch_name'},
{data:'department_name',name:'department_name'},


{data:'date',name:'date'},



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