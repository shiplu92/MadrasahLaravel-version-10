

  
@extends('layouts.admin')
@section('admin_content')




<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>
<script src="{{asset('public/hj')}}/handlebars.min.lk.js"></script>
<script src="{{asset('public/hj')}}/notify.js"></script>

<script src="https://cdn.jsdelivr.net/npm/handlebars@latest/dist/handlebars.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.min.js"></script>

 <script src="{{asset('public')}}/notify.js"></script>

 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper ">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row md-12">
          <div class="col-sm-6">
            <h1></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item">

<button  style="background:gold;" class="btn btn-warring">
                <a href="{{route('admitcard')}}">
 
  
<i class="fas fa-list ">
Black
</i>
  </a>

        </button> 



             
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>







<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>
<script src="{{asset('public/hj')}}/handlebars.min.lk.js"></script>















     <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card" style="color:darkgoldenrod;">

                         

             




              <div class="card-header" style="color: revert;">
                <h3 class="card-title">
                  
                Student Admit card DeActive
                </h3>
                <br>
                <p>Please select and Delete button click</p>
              </div>
              
                <div class="card-body">

<form method="get" action="{{route('add.deleted')}}" id="quickForm" enctype="multipart/form-data">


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
url:"{{route('destroyadmin')}}",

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

@endsection