  
@extends('layouts.admin')
@section('admin_content')
<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>
<script src="{{asset('public/hj')}}/handlebars.min.lk.js"></script>
<script src="{{asset('public/hj')}}/notify.js"></script>

<script src="https://cdn.jsdelivr.net/npm/handlebars@latest/dist/handlebars.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.min.js"></script>

 <script src="{{asset('public')}}/notify.js"></script>

<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>
<script src="{{asset('public/hj')}}/handlebars.min.lk.js"></script>
<script src="{{asset('public/hj')}}/notify.js"></script>

<script src="https://cdn.jsdelivr.net/npm/handlebars@latest/dist/handlebars.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.min.js"></script>

 <script src="{{asset('public')}}/notify.js"></script>



 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Active Head-Teacher</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item">

<button style="color:gold;" class="btn btn-warring">
                <a href="{{route('head.index')}}">
<span style="font-size: 23px; margin: 12px;border-color: green; background-position: round(1, 4, 9);" >
  
<i class="fas fa-Close">Black</i>


</span>


        </button>      </a></li>
             
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    
      <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-6">
            <!-- general form elements -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Head-Teacher</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="{{route('headiu.store')}}" method="POST" 
                enctype="multipart/form-data">
                @csrf

                <div class="card-body">
                	<div class="row col-md-20">

                		  <div class="form-group col-md-16">
                    <label for="exampleInputEmail1"> Name</label>
                    <select class="form-control" name="tname" id="tname">
                    	  	<option>Select</option>
                            	@foreach($data as $key=>$row)

                            	<option >{{$row->name_english}}</option>


                            	@endforeach
                    	



                    </select>




                   
                  </div>

<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>

                  	  <div class="form-group col-md-6">
                    <label for="exampleInputEmail1">positon </label>
           <select class="form-control" name="positon_id" id="positon_id">
                            	<option>Select</option>
                            	


                            </select>

        
                  </div>






<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>
<script src="{{asset('public/hj')}}/handlebars.min.lk.js"></script>
<script src="{{asset('public/hj')}}/notify.js"></script>

<script src="https://cdn.jsdelivr.net/npm/handlebars@latest/dist/handlebars.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.min.js"></script>

 <script src="{{asset('public')}}/notify.js"></script>


<script type="text/javascript">

     //ajax request send for collect childcategory
     $("#tname").change(function(){
      var id = $(this).val();
      $.ajax({
           url: "{{ url("/get-head/") }}/"+id,
           type: 'get',
           success: function(data) {
                $('select[name="positon_id"]').empty();
                   $.each(data, function(key,data){
                      $('select[name="positon_id"]').append('<option value="'+ data.id +'">'+ data.postion +'</option>');
                });
           }
        });
     });





 



</script>















                		</div>
                		<div class="row">
                			
                		
      
               



<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>


                   	  <div class="form-group col-md-6">
                    <label for="exampleInputEmail1">Teacher-ID-NO:</label>
                    <select class="form-control" name="ty" id="ty">
                    	

                    </select>
                   
    
  
                  </div>



                   	  <div class="form-group col-md-16">
                    <label for="exampleInputEmail1">Status</label>
                    <input type="checkbox" name="Status" value="1"  data-bootstrap-switch data-off-color="danger" data-on-color="success">
    
  
                  </div>


              </div>




<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>
<script src="{{asset('public/hj')}}/handlebars.min.lk.js"></script>
<script src="{{asset('public/hj')}}/notify.js"></script>

<script src="https://cdn.jsdelivr.net/npm/handlebars@latest/dist/handlebars.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.min.js"></script>

 <script src="{{asset('public')}}/notify.js"></script>


<script type="text/javascript">

     //ajax request send for collect childcategory
     $("#tname").change(function(){
      var id = $(this).val();
      $.ajax({
           url: "{{ url("/get-head/") }}/"+id,
           type: 'get',
           success: function(data) {
                $('select[name="ty"]').empty();
                   $.each(data, function(key,data){
                      $('select[name="ty"]').append('<option value="'+ data.id +'">'+ data.Employee_id +'</option>');
                });
           }
        });
     });





 



</script>
                
           
               
                  
                </div>
                <!-- /.card-body -->

              
             
              
                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">
              Submit




                </button>
                </div>
            
              </form>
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





  @endsection