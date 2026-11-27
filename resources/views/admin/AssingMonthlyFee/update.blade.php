  
@extends('layouts.admin')
@section('admin_content')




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
                <a href="{{route('AssignsFeeController.index')}}">
 
  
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
            <h3 class="card-title" style="color:white;text-align: center;">Monthly Free Assings Student Amount Update</h3>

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
	
              <form action="{{route('Ass.update',$data->id)}}" method="Post" enctype="multipart/form-data" id="myForm">
                @csrf

	<div class="add_item">
		<div class="form-row">





         <div class="col-md-3">
                        <div class="form-group">
                            <label for="father_nid"> please you select Month.
                             <span style="color:red;">*</span></label>
         <select class="form-control select2" name="Month" id="Month" required style="color:green;">
  <option>-- অনুগ্রহ করে নির্বাচন করুন --</option>
  <option value="1"@if($data->free_catagores_name==1) selected @endif>January</option>
  <option value="2"@if($data->free_catagores_name==2) selected @endif>February</option>
  <option value="3"@if($data->free_catagores_name==3) selected @endif>March</option>
  <option value="4"@if($data->free_catagores_name==4) selected @endif>April</option>
  <option value="5"@if($data->free_catagores_name==5) selected @endif>May</option>
  <option value="6"@if($data->free_catagores_name==6) selected @endif>June</option>
  <option value="7"@if($data->free_catagores_name==7) selected @endif>July</option>
  <option value="8"@if($data->free_catagores_name==8) selected @endif>August</option>
  <option value="9"@if($data->free_catagores_name==9) selected @endif>September</option>
  <option value="10"@if($data->free_catagores_name==10) selected @endif>October</option>
  <option value="11"@if($data->free_catagores_name==11) selected @endif>November</option>
  <option value="12"@if($data->free_catagores_name==12) selected @endif>December</option>
             

                    </select>





                        </div>
                    </div>






















     <div class="form-group col-md-5">
                      <label for="exampleInputEmail1Fee"> Group</label>
                    <select class="form-control select2" name="Group" 
                    id="Group">
                      <option>select</option>
                      @foreach($gp as $key=>$ui)
                       <option value="{{$ui->id}}"
                       	@if($ui->id==$data->group_name) selected @endif 
                       	
                      >{{$ui->group_id}}</option>

                      @endforeach
         

                    </select>

                
                  </div>




                 



		</div>




   <div class="form-row">

	    <div class="form-group col-md-5">
                    <label for="exampleInputEmail1Fee">	Class</label>
                    <select class="form-control select2" name="Class" 
                    id="Class">
                    	<option>select</option>

                      @foreach($class as $key=>$row)
                      <option value="{{$row->id}}"@if($row->id==$data->class_id) selected @endif>{{$row->class_name}}</option>


                      @endforeach
            

                    </select>


                
                  </div>









    















	    <div class="form-group col-md-3">
                    <label for="exampleInputEmail1Fee">Monthly FREE Amount</label>
                  <input type="text" name="Amount" class="form-control" value="{{$data->Amount}}">


                
                  </div>
                















                 <!--  <div class="form-group col-md-1" style="padding-top: 30px;">
                    <span class="btn btn-success addeventmore">
                      <i class="fa fa-plus-circle"></i>
                      
                    </span>

                    

                  </div> -->











     </div>










    </div>









		


	   </div>

	      <div class="card-footer">
                  <button type="Update" class="btn btn-primary">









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
<!-- 
<div style="visibility: hidden;">
	<div class="whole_extra_item_add" id="whole_extra_item_add">
		<div class="delete_whole_extra_item_add" id="delete_whole_extra_item_add">
			<div class="form-row">


				 <div class="form-group col-md-5">
                    <label for="exampleInputEmail1Fee">	Class </label>
                     <select class="form-control" name="Class[]" 
                    id="Class">
                      <option>select</option>

                      @foreach($class as $key=>$row)
                      <option value="{{$row->id}}">{{$row->class_name}}</option>


                      @endforeach
            

                    </select>

                
                  </div>





     























	    <div class="form-group col-md-3">
                    <label for="exampleInputEmail1Fee">Monthly FREE Amount</label>
                  <input type="text" name="Amount[]" class="form-control">

                
                  </div>









      <div class="form-group col-md-1" style="padding-top:30px;">
	<div class="form-row">
		<span class="btn btn-success addeventmore"><i class="fa fa-plus-circle"></i></span>
		<span class="btn btn-danger removeeventmore"><i class="fa fa-minus-circle"></i></span>
		

	    </div>
	



      </div>
 -->








				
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