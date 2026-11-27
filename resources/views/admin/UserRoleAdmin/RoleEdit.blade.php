@extends('layouts.admin')
@section('admin_content')



  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Updete Role</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{route('userrole')}}" class="btn
                btn-info">Back</a></li>
              <li class="breadcrumb-item active">Update role</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
       <form action="{{route('upd.cedole',$data->id)}}" method="post" >
        @csrf
       	<div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- general form elements -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title"> Update Role</h3>
                <p></p>
              </div>
              <!-- /.card-header -->
                <div class="card-body">
                  <div class="row">
                    <div class="form-group col-lg-4">
                      <label for="exampleInputEmail1">Employee Name <span class="text-danger">*</span> </label>
                      <input type="text" class="form-control" name="name" 
                       value="{{$data->name}}"disabled="disabled">
                    </div>
                    <div class="form-group col-lg-4">
                      <label for="exampleInputPassword1">Employee Email <span class="text-danger">*</span> </label>
                      <input type="email" class="form-control"
                       value="{{$data->email}}" name="email" disabled="disabled">

    <font style="color:red;">{{($errors->has('email'))?($errors->first('email')):''}}</font>


                    </div>
                    <div class="form-group col-lg-4">
                      <label for="exampleInputPassword1">Password <span class="text-danger">*</span> </label>
                      <input type="password" class="form-control" value="{{ old('password') }}" name="password" required="" 
                      disabled="disabled">
                    </div>
                  </div>

                  <div class="row">
                  	<div class="col-3">
                        <h6> Employee Salary and Employee data Entry off</h6>
                       <input type="checkbox" name="computerOperatior" value="1" @if($data->operatior==1) checked @endif  >
                    </div>
                    <div class="col-3">
                        <h6>student_mark</h6>
                       <input type="checkbox" name="student_mark" value="1" @if($data->student_mark==1) checked @endif >
                    </div>
                    <div class="col-3">
                        <h6>Student UpdateMark</h6>
                       <input type="checkbox" name="student_markUpdate" value="1"@if($data->teacher==1) checked @endif >
                    </div>
                    <div class="col-3">
                        <h6>Manage student Admission System</h6>
                       <input type="checkbox" name="AdmissionStudent" value="1"  @if($data->student_admission==1) checked @endif>
                    </div>
                  </div>








                  <div class="row">

 	                 <div class="col-3">
                        <h6>Admin Login Access </h6>
                       <input type="checkbox" name="is_admin" value="1" @if($data->is_admin==1) checked @endif >
                    </div>
 <div class="col-3">
                        <h6>Role Access</h6>
                       <input type="checkbox" name="role_id" value="1" 
                       @if($data->role_id==1) checked @endif >
                    </div>





                 
                    <div class="col-3">
                        <h6>Student Monthly Free Access</h6>
                       <input type="checkbox" name="studentMonthlyFree" value="1"  @if($data->student_monthly==1) checked @endif  >
                    </div>


                    <div class="col-3">
                        <h6>Student Exam Free Access</h6>
                       <input type="checkbox" name="studentExamFree" value="1" @if($data->student_exam==1) checked @endif >
                    </div>

                  
                    <div class="col-3">
                        <h6>Report</h6>
                       <input type="checkbox" name="report" value="1" 
                       @if($data->report==1) checked @endif >
                    </div>
                  </div>

                  <div class="row">
                  	<div class="col-3">
                        <h6>Time Table</h6>
                       <input type="checkbox" name="timetable" value="1" 
                       @if($data->status==1) checked @endif >
                    </div>
                    <div class="col-3">
                        <h6>Student ALL Result</h6>
                       <input type="checkbox" name="streult" value="1" 
                       @if($data->student_allresult==1) checked @endif>
                    </div>
<div class="col-3">
                        <h6>Student ALL List</h6>
                       <input type="checkbox" name="stList" value="1" 
                       @if($data->studentList==1) checked @endif>
                    </div>

                    <div class="col-3">
                        <h6>Student ID Card</h6>
                       <input type="checkbox" name="stCard" value="1"
                        @if($data->student_idcard==1) checked @endif >
                    </div>

                       <div class="col-3">
                        <h6>Student AdmitCard</h6>
                       <input type="checkbox" name="stadmitCard" value="1" 
                       @if($data->userrole==1) checked @endif>
                    </div>



                    <div class="col-3">
                        <h6>Setting</h6>
                       <input type="checkbox" name="website" value="1" 
                       @if($data->website==1) checked @endif>
                    </div>


                     <div class="col-3">
                        <h6>Other Cost</h6>
                       <input type="checkbox" name="OtherCost" value="1" @if($data->othercost==1) checked @endif>
                    </div>



                 
                 
                  </div>
                    
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
            <button class="btn btn-info ml-2" type="submit">UpdateRole</button>
           </div>
            <!-- /.card -->

           
         </div>
        </form>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>


@endsection