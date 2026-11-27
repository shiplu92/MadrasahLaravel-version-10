@extends('layouts.admin')
@section('admin_content')
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.css">
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">User Role</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <a href="{{route('us.createrole')}}" class="btn btn-primary" > + Create New User</a>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
     <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">All user role</h3>
              </div>
              <!-- /.card-header -->
                <div class="card-body">
                  <table id="example1" class="table table-bordered table-striped table-sm">
                    <thead>
                    <tr>
                      <th>SL</th>
                      <th>Name</th>
                      <th>Email</th>
                      <th>Role</th>
                      <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>

                   @foreach($data as $key=>$row) 	
                    <tr>
                      <td>{{ $key+1 }}</td>
                      <td>{{ $row->name }}</td>
                      <td>{{ $row->email }}</td>
                      <td>
                      	@if($row->role_id==1) <span class="badge badge-danger">Role Active</span>@endif

                          @if($row->is_admin==1) <span class="badge badge-danger">Admin Access Active</span>@endif



                      	@if($row->operatior==1) <span class="badge badge-success">Employee  Active</span>@endif


                      	@if($row->student_mark==1) <span class="badge badge-success">Student Mark Active</span>@endif

                          @if($row->teacher==1) <span class="badge badge-success">Student UpdateMark Active</span>@endif




                      	@if($row->student_admission==1) <span class="badge badge-success"> student admission system Active</span>@endif



                        @if($row->student_monthly==1) <span class="badge badge-success">Student Monthly Free Active</span>@endif

  @if($row->student_exam==1) <span class="badge badge-success">Student Exam Free Active</span>@endif


 @if($row->status==1) <span class="badge badge-success">Time Table Active</span>@endif



  @if($row->student_allresult==1) <span class="badge badge-success">Student Allresult Active</span>@endif




  @if($row->studentList==1) <span class="badge badge-success">Student List Active</span>@endif




  @if($row->student_idcard==1) <span class="badge badge-success">Student ID Card Active</span>@endif





  @if($row->student_admitcard==1) <span class="badge badge-success">Student Admitcard Active</span>@endif




 






                      	@if($row->website==1) <span class="badge badge-success">Setting active</span>@endif
                     
                     

                      









	@if($row->othercost==1) <span class="badge badge-success">OtherCost</span>@endif









	@if($row->report==1) <span class="badge badge-success">Report Active</span>@endif


                      </td>
                     
                      <td>
                      	<a href="{{route('edit.cediterole',$row->id)}}" class="btn btn-info btn-sm edit" ><i class="fas fa-edit"></i></a>

                      	<a href="{{route('delete.cedidelete',$row->id)}}" class="btn btn-danger btn-sm" id="delete"><i class="fas fa-trash"></i></a>
                      </td>
                    </tr>
                   @endforeach	
                    </tbody>
                  </table>
                </div>
	          </div>
	      </div>
	  </div>
	</div>
</section>
</div>



<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.js"></script>





@endsection