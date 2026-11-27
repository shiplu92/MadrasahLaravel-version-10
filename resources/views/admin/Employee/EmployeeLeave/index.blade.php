@extends('layouts.admin')

@section('admin_content')


<style>
  .content-wrapper{
    background-color: whitesmoke;
  }
</style>




  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper content-lg" >
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Employee leave</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">

               <button class="btn btn-primary" data-toggle="modal" data-target="#ADDModal" style="color:white;">
                <a href="{{route('EmployeeLeaveController.create')}}" style="color:white;">
                  <i class="fa fa-plus">
               create Employee leave 
</i>
</a>

           </button>
            </ol>
          </div>


















































          <!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->






   





















     <section class="content  " >
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card" style=" border-radius: 43px;">

                         

             




              <div class="card-header"style="background-color: darkgray; border-radius: 48px;">
                <h3 class="card-title"></h3>
              </div>
              
                <div class="card-body" >
                  <table id="" class="table table-bordered table-striped table-sm ytable">
                    <thead style="background-color: green; font-color:white ;">
                    <tr style="color:white; ">
                      <th>Employee_id</th>
                      <th>Name</th>
                      <th>Father_name</th>
                      <th> NID Card</th>

  <th>phone</th>
                      <th>start_date</th>
                   
                      <th> End_date</th>

                        <th>Purpose</th>
                
            






                   
                    </tr>
                    </thead>
                    <tbody >
                    @foreach($data as $key=>$value)
                      <tr>

                       <td>{{$value['leav']['Employee_id']}}</td>

                          <td>{{$value->em_name}}</td>

                                    <td>{{$value['leav']['father_name']}}</td>

                                     <td>{{$value['leav']['birth_certificate_no']}}</td>
                                 <td>{{$value['leav']['Phone_mobile']}}</td>
                                 <td>{{$value->Start_leave}}</td>
                                 <td>{{$value->End_leave}}</td>
                                 <td>{{$value->perpuse}}</td>






                       @endforeach
               
               
               </tr>
                    </tbody>
                  </table>
                </div>
              </div>
          </div>
      </div>
    </div>
</section>


</div>

</div>

<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>


  

























@endsection