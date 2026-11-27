  
@extends('layouts.admin')
@section('admin_content')



 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Principal</h1>
          </div>
          <div class="col-sm-16">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item">

<button style="color:gold;" class="btn btn-warring">
                <a href="{{route('FrontentCon.trollers')}}">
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
              <form action="{{route('principalstore')}}" method="POST" 
                enctype="multipart/form-data">
                @csrf

                <div class="card-body">
                	<div class="row col-md-20">

                		  <div class="form-group col-md-6">
                    <label for="exampleInputEmail1"> Name</label>
                    <input type="text"   class="form-control "   name="name" >
                  </div>

                  	  <div class="form-group col-md-6">
                    <label for="exampleInputEmail1"> Position</label>
                    <input type="text"   class="form-control "   name="posti" >
                  </div>

	              <div class="form-group col-md-6">
                    <label for="exampleInputEmail1"> Details</label>
                    <textarea   class="form-control "   name="dtname" ></textarea>
                    </div>








                  	  <div class="form-group col-md-6">
                    <label for="exampleInputEmail1">Upload  Image</label>
                    <input type="file"  class="form-control" id="exampleInputEmail1"  name="image" accept=".jpg,.png,.jfsil">
                  </div>
                		</div>
                		<div class="row" >


                	  <div class="form-group col-md-16">
                    <label for="exampleInputEmail1">Principal Status</label>
                    <input type="checkbox" name="PrinStatus" value="1"  data-bootstrap-switch data-off-color="danger" data-on-color="success">
    
  
                  </div>

                  	  <div class="form-group col-md-16" style="margin:19px;">
                    <label for="exampleInputEmail1">Vices Principal Status</label>
                    <input type="checkbox" name="ViceStatus" value="1"  data-bootstrap-switch data-off-color="danger" data-on-color="success">
    
  
                  </div>
                			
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