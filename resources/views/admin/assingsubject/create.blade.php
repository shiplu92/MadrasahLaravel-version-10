  
@extends('layouts.admin')
@section('admin_content')




 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item">

<button  style="background:gold;" class="btn btn-warring">
                <a href="{{route('AssingSubjectController.index')}}">
 
  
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
    <section class="content-lg col-md-13 width:80%" >
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-16">
            <!-- general form elements -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Assing Subject</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->


<div class="card-body">
	
              <form action="{{route('Ass.store')}}" method="Post" enctype="multipart/form-data" id="myForm">
                @csrf

	<div class="add_item">
		<div class="form-row">

			      <div class="form-group col-md-6">
                    <label for="exampleInputEmail1Fee">Class</label>
                   <select class="form-control" name="Class" 
                    id="Class">
                    	<option>select</option>
                    	
                      @foreach($tt as $key=>$row)
                      <option value="{{$row->id}}">{{$row->class_name}}</option>


                      @endforeach


                    </select>


                
                  </div>











			      <div class="form-group col-md-6">
                    <label for="exampleInputEmail1Fee">group</label>
                     <select class="form-control" name="group_id" 
                    id="group_id">
                      <option>select</option>
                           @foreach($gp as $key=>$ui)
                       <option value="{{$ui->id}}">{{$ui->group_id}}</option>

                      @endforeach
         

                    </select>


                
                  </div>






















                 



		</div>




   <div class="form-row">

	    <div class="form-group col-md-5">
                    <label for="exampleInputEmail1Fee">Subject</label>
                  
      <select class="form-control" name="Subject[]" 
                    id="Subject">
                      <option>select</option>
                        @foreach($io as $key=>$row)
                      <option value="{{$row->id}}">{{$row->subject_name}}</option>


                      @endforeach

                    </select>








                
                  </div>









         
















	    <div class="form-group col-md-3">
                    <label for="exampleInputEmail1Fee">Full Mark</label>
                  <input type="text" name="FullMark[]" class="form-control">


                
                  </div>
                


      <div class="form-group col-md-3">
                    <label for="exampleInputEmail1Fee">Pass Mark</label>
                  <input type="text" name="PassMark[]" class="form-control">


                
                  </div>




 <div class="form-group col-md-3">
                    <label for="exampleInputEmail1Fee">Get Subject Mark</label>
                  <input type="text" name="GetMark[]" class="form-control">


                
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



               
                </div>

    </form>
	

</div>







<!-------------dd--------------------->





         




            </div>
            <!-- /.card -->

         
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
                    <label for="exampleInputEmail1Fee">subject</label>
                        
      <select class="form-control" name="Subject[]" 
                    id="semester_id">
                      <option>select</option>
                        @foreach($io as $key=>$row)
                      <option value="{{$row->id}}">{{$row->subject_name}}</option>


                      @endforeach

                    </select>




                
                  </div>






       























	    <div class="form-group col-md-3">
                    <label for="exampleInputEmail1Fee">Full Mark</label>
                  <input type="text" name="FullMark[]" class="form-control">


                
                  </div>
                


      <div class="form-group col-md-3">
                    <label for="exampleInputEmail1Fee">Pass Mark</label>
                  <input type="text" name="PassMark[]" class="form-control">


                
                  </div>




 <div class="form-group col-md-3">
                    <label for="exampleInputEmail1Fee">Get Subject Mark</label>
                  <input type="text" name="GetMark[]" class="form-control">


                
                  </div>




<div class="form-group col-md-1" style="padding-top:30px;">
	<div class="form-row">
		<span class="btn btn-success addeventmore"><i class="fa fa-plus-circle"></i></span>
		<span class="btn btn-danger removeeventmore"><i class="fa fa-minus-circle"></i></span>
		

	</div>
	



</div>









				
			</div>
			
<!----->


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












  @endsection