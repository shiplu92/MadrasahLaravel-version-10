  
@extends('layouts.admin')
@section('admin_content')



 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Employee_leave</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item">


             
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content" style="width: 1600px;">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-6">
            <!-- general form elements -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">leave</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="{{route('EmployeeLea.store')}}" method="Post" enctype="multipart/form-data">
                @csrf

                <div class="card-body">

                  <div class="form-group">
                    <label for="exampleInputEmail1">Employee_name</label>
                   <select class="form-control" name="name">
                   	
                    <option>select</option>
                    @foreach($data as $key =>$row)
                    <option >{{$row->name_english}}</option>

                    @endforeach





                   </select>

                 
                  </div>




       	
                  <div class="form-group">
                    <label for="exampleInputEmail1">perpuse</label>
                   <select class="form-control" name="namepurpose">
                   	
                    <option>select</option>
                 <option>Family problem</option>
                 <option>Physical problem</option>
                 <option>Other's problem</option>





                   </select>

                 
                  </div>





















     <div class="form-group">
                    <label for="exampleInputEmail1">Start_date</label>
                    <input type="date" class="form-control"
                     name="stnam">
                   


                 
                  </div>













     <div class="form-group">
                    <label for="exampleInputEmail1">End_date</label>
                    <input type="date" class="form-control" id="exampleInputEmail1" placeholder="Enter time" name="edname">


                 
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