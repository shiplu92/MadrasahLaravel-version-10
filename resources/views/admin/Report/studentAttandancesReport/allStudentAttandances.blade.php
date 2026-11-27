@extends('layouts.admin')

@section('admin_content')




<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>
<script src="{{asset('public/hj')}}/handlebars.min.lk.js"></script>
<script src="{{asset('public/hj')}}/notify.js"></script>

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
  <div class="content-wrapper"style="background-color: darkred;">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"style="color: white;"> ALL Student Attandances List</h1>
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
                  
                 Student Attandances <i class="fas fa-search"></i>
                </h3>
              </div>
              
                <div class="card-body">

<form method="Get" action="{{route('Li.roller')}}" id="quickForm" enctype="multipart/form-data" >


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


































<div class="form-group col-3" style="padding-top: 29px;">
               <button type="submit" class="btn btn-primary">search</button>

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











$.ajax({
url:"",

 type:"get",
data:{'year_id':year_id,'group':group,'Class_id':Class_id},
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












@endsection