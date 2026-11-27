
@extends('layouts.teacher')

@section('teacher_content')







<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>
<script src="{{asset('public/hj')}}/handlebars.min.lk.js"></script>

<script src="https://cdn.jsdelivr.net/npm/handlebars@latest/dist/handlebars.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.min.js"></script>


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Monthly Salary List</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
           
         
         

            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
  
          
            <!-- /.card -->

            <div class="card">
              <div class="card-header">
                <h3 class="card-title"></h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped ">
                  <thead>
                  <tr>
                    <th>SL NO</th>
                    <th>Id NO</th>
               
                    <th>Salary</th>
                    <th>Date</th>  
                    <th>Payment</th>
                  </tr>
                  </thead>
                  <tbody>
                  	   	<tr>
                  	@foreach($TSalary as $key=>$row)
               


                  		<td>{{$key+1}}</td>
	<td>{{$row->Employee_id}}</td>
		<td>{{$row->Salary}}</td>
		<td>{{$row->date}}</td>
		<td>
			@if($row->status==1)

			<p class="text-success"><i class="fas fa-caret-down"></i>Paid</p>
			@else
			<p class="text-danger">unPaid<i class="fas fa-wrench"></i></p>
			@endif
			




		</td>
   	</tr>
@endforeach


               
           
              


                  </tbody>
            
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->












@endsection