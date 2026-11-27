  
@extends('layouts.admin')
@section('admin_content')




 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Update Grade Point</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item">

<button  style="background:gold;" class="btn btn-warring">
                <a href="{{route('getpointConer.index')}}">
 
  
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
                <h3 class="card-title">Grade point</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->


<div class="card-body">
  
              <form action="{{route('getpointController.update',$data->id)}}" method="Post" enctype="multipart/form-data" 
              id="quickForm">
                @csrf

  <div class="add_item">





   <div class="form-row">

     <div class="form-group col-md-3">
                    <label for="exampleInputEmail1Fee">Grade Name</label>
                    <input type="text" name="gname" value="{{$data->Grade_name}}" class="form-control">
 

                
                  </div>

      <div class="form-group col-md-3">
                    <label for="exampleInputEmail1Fee"> Grade_point</label>
                    <input type="text" name="Grade_point" value="{{$data->Grade_point}}"  class="form-control">
                  
    

                
                  </div>









         <div class="form-group col-md-3">
                    <label for="exampleInputEmail1Fee"> start_mark</label>
                    <input type="text" name="start_mark"value="{{$data->start_mark}}"  class="form-control">
                               
@error('start_mark')
<p class="text-danger">{{$message}}</p>

@enderror


                
                  </div>
















      <div class="form-group col-md-3">
                    <label for="exampleInputEmail1Fee">End_mark</label>
                  <input type="text" name="end_mark"value="{{$data->end_mark}}"  class="form-control">
                               



                
                  </div>




    <div class="form-group col-md-3">
                    <label for="exampleInputEmail1Fee">Start_point</label>
                  <input type="text" name="start_point" value="{{$data->start_point}}" class="form-control">
                               



                
                  </div>





      <div class="form-group col-md-3">
                    <label for="exampleInputEmail1Fee">end_point</label>
                  <input type="text" name="end_point" value="{{$data->end_point}}" class="form-control">
                               



                
                  </div>















                


      <div class="form-group col-md-3">
                    <label for="exampleInputEmail1Fee">point_range</label>
                  <input type="text" name="point_range"value="{{$data->point_range}}"  class="form-control">


                
                  </div>




 <div class="form-group col-md-3">
                    <label for="exampleInputEmail1Fee">Remark</label>
                  <input type="text" name="Remark"value="{{$data->Remark}}"  class="form-control">

@error('Remark')
<p class="text-danger">{{$message}}</p>

@enderror

                
                  </div>











                  <div class="form-group col-md-1" style="padding-top: 30px;">
                  <div class="card-footer">
                  <button type="submit" class="btn btn-primary">









              Submit




                </button>



                    

                  </div>











     </div>










    </div>









    


     </div>

       


               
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

      
<!----->


    </div>
    


  </div>
  


</div>



<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>
<script>
$(document).ready(function () {

  $('#quickForm').validate({
    rules: {
      "gname": {
        required: true,
     
      },


      

  "Grade_point": {
        required: true,
     
      },




  "start_mark": {
        required: true,
     
      },



  "end_mark": {
        required: true,
     
      },

 "point_range": {
        required: true,
     
      },


 "Remark": {
        required: true,
     
      },



   
   

    },
    messages: {
      gname: {
        required: "Please enter a Grade Name",
        gname: "Please enter a valid email address"
      },
   
   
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