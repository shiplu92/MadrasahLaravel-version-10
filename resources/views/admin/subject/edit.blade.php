  
@extends('layouts.admin')
@section('admin_content')



 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>subject update</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item">

<button style="color:gold;" class="btn btn-warring">
                <a href="{{route('subjectController.index')}}">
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
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-6">
            <!-- general form elements -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">update</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="{{route('subje.update',$data->id)}}" method="POST" 
                enctype="multipart/form-data">
                @csrf

                <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">Name</label>
                    <input type="text" value="{{$data->subject_name}}" class="form-control" id="exampleInputEmail1"  name="name">
                  </div>











                      <div class="form-group">
                    <label for="exampleInputEmail1">code</label>
                    <input type="text" value="{{$data->code}}" class="form-control" id="exampleInputEmail1"  name="code">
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