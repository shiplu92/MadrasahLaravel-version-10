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
  <div class="content-wrapper"style="background-color: darkblue;">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"style="color: white;">Student Marksheet</h1>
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
                  
                  Student Marksheet
                </h3>
              </div>
              
                <div class="card-body">

<form method="Get" action="{{route('marksheetCo.marksheet')}}" id="quickForm" enctype="multipart/form-data" target="_blank">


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
                  <label>ExamType</label>
                   <select class="form-control " name="ty" id="ty">
                       <option>select</option>
                         @foreach($ty as $row)
                   <option value="{{$row->id}}">{{$row->name}}</option>
                  @endforeach
            
         
                   </select>
                </div>












  <div class="form-group col-3">
                  <label>Student_id_NO</label>
                  <input type="text" name="student_id" class="form-control">
       
                </div>





















  <div class="form-group col-3" style="padding-top: 29px;">
               <button type="submit" class="btn btn-info">Search</button>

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



















@endsection