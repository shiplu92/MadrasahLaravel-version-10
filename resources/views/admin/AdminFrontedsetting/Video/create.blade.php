  
@extends('layouts.admin')
@section('admin_content')



 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Video Upload</h1>
          </div>
          <div class="col-sm-16">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item">

<button style="color:gold;" class="btn btn-warring">
                <a href="{{route('video.lers')}}">
<span style="font-size: 23px; margin: 12px;border-color: green; background-position: round(1, 4, 9);" >
  
<i class="fas float-sm-left">Black</i>


</span>


        </button>      </a></li>
             
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content lg-12 col-md-26">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-20">
            <!-- general form elements -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">create</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="{{route('vidostore')}}" method="POST" 
                enctype="multipart/form-data">
                @csrf

                <div class="card-body">
                	<div class="row col-md-20">

                		  <div class="form-group col-md-6">
                    <label for="exampleInputEmail1">Video Name</label>
                    <textarea   class="form-control "   name="name" ></textarea>
                  </div>

                  	  <div class="form-group col-md-6">
                    <label for="exampleInputEmail1">Upload Videos</label>
                    <input type="file"  class="form-control" id="exampleInputEmail1"  name="image" required>

                    @error('image')
<p class="text-danger">{{$message}}</p>

@enderror
        
                  </div>
                		</div>
      
                	  <div class="form-group col-md-16">
                    <label for="exampleInputEmail1">Status</label>
                    <input type="checkbox" name="Status" value="1"  data-bootstrap-switch data-off-color="danger" data-on-color="success">
    
  
                  </div>


                
           
               
                  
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