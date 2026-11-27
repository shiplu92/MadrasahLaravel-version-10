@extends('layouts.teacher')

@section('teacher_content')







<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>
<script src="{{asset('public/hj')}}/handlebars.min.lk.js"></script>
<script src="{{asset('public/hj')}}/notify.js"></script>

<script src="https://cdn.jsdelivr.net/npm/handlebars@latest/dist/handlebars.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.min.js"></script>

 <script src="{{asset('public')}}/notify.js"></script>





   <style type="text/css">
    html {
      font-family: Helvetica;
    }

    .boxes {
      margin: 150px;
    }
    .box {
      border: thin solid blue;
      padding: 10px;
      margin: 20px;
      width: 100px;
    }
    .wrapper {
      margin-top: 50px
    }
  </style>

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
  <div class="content-wrapper"style="background-color: ;">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"style="color: darkred;">  Student Mark Granarate</h1>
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
            <div class="card" style="color:darkgoldenrod;">

                         

             




              <div class="card-header" style="color: revert;">
                <h3 class="card-title">
                  
                  Student Mark
                </h3>
              </div>

              <style type="text/css">
              	
              	.card-body{

              		
              	}
              </style>
              
                <div class="card-body">

<form method="post" action="{{route('markadd.sroty')}}" id="quickForm" enctype="multipart/form-data">


@csrf




              <div class="row p-2">
                <div class="form-group col-3">
                  <label>Year/Session</label>
                   <select class="form-control"
                    name="year_id" id="year_id"  >
                  <option  >Select</option>
                  @foreach($rt as $row)
                   <option value="{{$row->id}}">{{$row->session}}</option>
                  @endforeach



                
                   </select>

                     



                </div>
         
                <div class="form-group col-3">
                  <label>Group</label>
                   <select class="form-control " name="group" id="group" required>
                       <option>select</option>

                         @foreach($et as $row)
                   <option value="{{$row->id}}">{{$row->group_id}}</option>
                  @endforeach
            
                   </select>
  

                </div>





  <div class="form-group col-3">
                  <label>Class</label>
                   <select class="form-control " name="Class_id" id="Class_id">
                       <option>select</option>
                         @foreach($tt as $row)
                   <option value="{{$row->id}}">{{$row->class_name}}</option>
                  @endforeach
            
         
                   </select>
                </div>












  <div class="form-group col-3">
                  <label>Exam type</label>
           <select class="form-control select2" name="type" id="type" required style="color:green;">
  <option>-- অনুগ্রহ করে নির্বাচন করুন --</option>


  @foreach($ty as $key=>$row)
  <option value="{{$row->id}}">{{$row->name}}</option>

  @endforeach
 
             

                    </select>
                </div>



  <div class="form-group col-3">
                  <label>Assings_subject</label>
           <select class="form-control select2" name="asubject" id="asubject" required style="color:green;">
 
       
             

                    </select>
                </div>




<script type="text/javascript">

     //ajax request send for collect childcategory
     $("#Class_id").change(function(){
      var id = $(this).val();
      $.ajax({
           url: "{{ url("/get-teachert/") }}/"+id,
           type: 'get',
           success: function(data) {
                $('select[name="asubject"]').empty();
                   $.each(data, function(key,data){
                      $('select[name="asubject"]').append('<option value="'+ data.id +'">'+ data.subject_name +'</option>');
                });
           }
        });
     });





 



</script>














  <div class="form-group col-3" style="padding-top: 29px;">
                <a id="search" class="btn btn-primary btn-sm search" name="search" data-toggle="tooltip"><i class="fas fa-search"></i></a>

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


<!---------table show---

 
<div class="row d-none" id="roll-generate">
  <div class="col-md-12">

    

                  <table id="" class="table table-bordered table-striped table-sm " style="width:100%" >
                    <thead>
                    <tr>
                      <th>Student_id</th>
                       <th>Roll</th>
                       <th>Name</th>
                       
                      
                      
                      <th>Phone number</th>
                        <th>Father Name</th>
                      <th>E-mail</th>
  <th>Nid</th>












                      <th>Marks</th>

                    
                      




                    </tr>
                    </thead>
                    <tbody id="roll-generate-tr">
                 
               
               
                    </tbody>
                  </table>

  </div>




<div class="form-group">
  <button type="submit" class="btn btn-primary">Student Mark</button>
</div>



  


</div>




 search--->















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
  var year_id =$('#year_id').val();
var group =$('#group').val();
var Class_id =$('#Class_id').val();
var type =$('#type').val();




$('.notifyjs-corner').html('');
if(year_id==''){
  $.notify("year_id required",{globalPosition:'top right',className:'error'});
  return false;
}


$('.notifyjs-corner').html('');
if(group==''){
  $.notify("group required",{globalPosition:'top right',className:'error'});
  return false;
}







$.ajax({
url:"{{route('markContr.search')}}",

 type:"get",
data:{'year_id':year_id,'group':group,'Class_id':Class_id,'type':type},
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






<!-- jquery-validation -->
<script src="{{asset('public/shiplu')}}/plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="{{asset('public/shiplu')}}/plugins/jquery-validation/additional-methods.min.js"></script>





<script>
$(function () {

 
  $('#quickForm').validate({
    rules: {
      group: {
        required: true,
        group: true,
      },
     
      terms: {
        required: true
      },
    },
    messages: {
      group: {
        required: "Please enter a email address",
        group: "Please enter a valid email address"
      },
    
      terms: "Please accept our terms"
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });
});
</script>



































@endsection