  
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

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- SELECT2 EXAMPLE -->
        <div class="card card-default">
          <div class="card-header" style="background-color: green;">
            <h3 class="card-title" style="color:white;text-align: center;"> Admit card Time tabel and subject assings  </h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
          <!-- /.card-header -->
        


<div class="card-body">
	
              <form action="{{route('admit.sub')}}" method="Post" enctype="multipart/form-data" id="myForm">
                @csrf

	<div class="add_item">
		<div class="form-row">

	
  




         <div class="col-md-3">



    <div class="form-group">
                            <label for="father_nid"> Exam Time-start and End Time
                             <span style="color:red;">*</span></label>
                             <input type="text" name="time" class="form-control" placeholder="please entry start time and end time" required>
   

           <font style="color:red;">{{($errors->has('time'))?($errors->first('time')):''}}</font>



                        </div>


















                        <div class="form-group">
                            <label for="father_nid"> year
                             <span style="color:red;">*</span></label>
                             <input type="text" name=""  value="{{$sidcard['0']['year']['session']}}"class="form-control" disabled="disabled">
                             <input type="hidden" name="year" value="{{$sidcard['0']->year_id}}"
                             class="form-control">
   





                        </div>


























                    </div>


























  



     <div class="form-group col-md-5">
                      <label for="exampleInputEmail1Fee"> Class</label>
                   


   <input type="text" name="" disabled="disabled" value="{{$sidcard['0']['class']['class_name']}}"class="form-control">


  <input type="hidden" name="class" value="{{$sidcard['0']->class_id}}"
                             class="form-control">








                
                  </div>




     <div class="form-group col-md-5">
                      <label for="exampleInputEmail1Fee"> Group</label>
                   


   <input type="text" name="" disabled="disabled" value="{{$sidcard['0']['gp']['group_id']}}"class="form-control">




  <input type="hidden" name="Group" value="{{$sidcard['0']->group_id}}"
                             class="form-control">







                
                  </div>












  <div class="form-group col-md-5">
                      <label for="exampleInputEmail1Fee"> Exam Type</label>
                   


   <input type="text" name="" disabled="disabled" value="{{$sidcard['0']['typ']['name']}}"class="form-control">



  <input type="hidden" name="Exam" value="{{$sidcard['0']->Exam_type}}"
                             class="form-control">









                
                  </div>












                 



		</div>




   <div class="form-row">

	    <div class="form-group col-md-5">
                    <label for="exampleInputEmail1Fee">	subjects</label>
                 <select class="form-control" name="subjects[]" id="subjects">
                   <option>
                     select
                   </option>
                   @foreach($sb as $key=>$row)
                   <option value="{{$row->id}}">{{$row->subject_name}}</option>


                   @endforeach

                 </select>


                
                  </div>











    















                















                  <div class="form-group col-md-1" style="padding-top: 30px;">
                    <span class="btn btn-success addeventmore">
                      <i class="fa fa-plus-circle"></i>
                      
                    </span>

                    

                  </div>











     </div>










    </div>









		


	   </div>

	      <div class="card-footer">
                  <button type="submit" class="btn btn-primary">









              Submit




                </button>

<button type="submit" class="btn btn-primary" >

<a href=" {{route('AssignsFeeController.index')}}" style="color:red;">






	close


              

</a>


                </button>


               
                </div>

    </form>
	

</div>







<!-------------dd--------------------->






         




            </div>
            <!-- /.card -->


<!-----------------------------AdmitCollection statusa---->






     <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card" style="color:darkgoldenrod;">

                         

             




              <div class="card-header" style="color: revert;">
                <h3 class="card-title">
                  
                 can you please Student Admit card status active of before Time table add subject
                </h3>
              </div>
              
                <div class="card-body">

<form method="post" action="{{route('admit.status')}}" id="quickForm" enctype="multipart/form-data">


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
url:"{{route('activeadmitcard')}}",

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



<!----------------------AdmitCollection statusa-------------->
















         
            <!-- /.card -->

         
            <!-- /.card -->

          </div>
          <!--/.col (left) -->
          <!-- right column -->
       
          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>












    <!-- /.content -->
  </div>


<!----------------------->

<div style="visibility: hidden;">
	<div class="whole_extra_item_add" id="whole_extra_item_add">
		<div class="delete_whole_extra_item_add" id="delete_whole_extra_item_add">
			<div class="form-row">


				 <div class="form-group col-md-5">
                    <label for="exampleInputEmail1Fee">	subjects </label>
                     <select class="form-control"  name="subjects[]" id="subjects" 
                    >
                      <option>select</option>

                      @foreach($sb as $key=>$row)
                   <option value="{{$row->id}}">{{$row->subject_name}}</option>


                   @endforeach
            

                    </select>

                
                  </div>





















<div class="form-group col-md-1" style="padding-top:30px;">
	<div class="form-row">
		<span class="btn btn-success addeventmore"><i class="fa fa-plus-circle"></i></span>
		<span class="btn btn-danger removeeventmore"><i class="fa fa-minus-circle"></i></span>
		

	</div>
	



</div>









				
			</div>
			
<!----->











<!------->




















		</div>
		


	</div>
	


</div>



<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>



<script>
	$(document).ready(function(){
		var counter= 0;
		$(document).on("click",".addeventmore",function(){
			var whole_extra_item_add = $("#whole_extra_item_add").html();
			$(this).closest(".add_item").append(whole_extra_item_add);
			counter++;



		});
$(document).on("click",".removeeventmore",function(event){
	$(this).closest(".delete_whole_extra_item_add").remove();

counter -=1
});




	});


</script>













<!------>




<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>
<script src="{{asset('public/hj')}}/handlebars.min.lk.js"></script>

<script src="https://cdn.jsdelivr.net/npm/handlebars@latest/dist/handlebars.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.min.js"></script>


 



<!------->



























  @endsection