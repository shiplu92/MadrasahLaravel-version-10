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
            <h1 class="m-0">Employee Attandences</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">

               <button class="btn btn-primary" data-toggle="modal" data-target="#ADDModal" style="color:white;">
                <a href="{{route('AttandancesControployee.create')}}" style="color:white;">
                  <i class="fa fa-plus">
               create Employee Attandences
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
                      <th>SL.</th>
                      <th>Employee_id</th>
                      <th>Name</th>

                      <th>Date</th>
                      <th>Attandances_status</th>


                
            






                   
                    </tr>
                    </thead>
                    <tbody style="background-color: darkgoldenrod;">

                      @foreach($data as $key=>$row)
                        <tr>
                        <td>{{$key+1}}</td>
                        <td>{{$row->Employee_id}}</td>
                         <td>{{$row->Employee_name}}</td>
                          <td>{{$row->date}}</td>
                           <td>{{$row->Attendances_status}}</td>


                        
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

</div>

<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>


  

























@endsection