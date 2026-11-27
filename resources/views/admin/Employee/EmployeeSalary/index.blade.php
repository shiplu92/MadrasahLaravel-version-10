@extends('layouts.admin')

@section('admin_content')


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Employee Salary</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <button class="btn btn-primary" data-toggle="modal" data-target="#ADDModal">

             <a href="{{route('EmployeeSalaryController.create')}}">


<i class="fa fa-plus" style="color:white;">Employee Salary create</i></a>





             </button>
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
                <h3 class="card-title">All Employee Salary list here</h3>
              </div>
              
                <div class="card-body">
                  <table id="" class="table table-bordered table-striped table-sm ytable">
                    <thead>
                    <tr>
                      <th>SL</th>
                      <th> Employee_id</th>
<th>Date</th>
<th>Salary</th>

                      <th>Paid</th>
                    
               

                    </tr>
                    </thead>
                    <tbody>

               
               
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


<script type="text/javascript">
    $(function childcategory(){
        var table=$('.ytable').DataTable({
            processing:true,
            serverSide:true,
           "searching":true,



    "ajax":{
        "url": "{{ route('EmployeeSalaryController.index') }}", 
        "data":function(e) {
          //e.class_name =$("#class_name").val();
         
        }
      },









            columns:[
                {data:'DT_RowIndex',name:'DT_RowIndex'},

                 {data:'Employee_id',name:'Employee_id'},



                 {data:'date',name:'date'},


                 {data:'Salary',name:'Salary'},
                  {data:'status',name:'status'},
              
              

            ]
        });
    });




  $('body').on('click','.edit', function(){
    let id=$(this).data('id');
    $.get("warehouse/edit/"+id, function(data){
        $("#modal_body").html(data);
    });
  });

  //form submit
  $('#add-form').on('submit',function(){
      $('.loader').removeClass('d-none');
      $('.submit_btn').addClass('d-none');
  });


    //submitable class call for every change
  $(document).on('change','.submitable', function(){
    $('.ytable').DataTable().ajax.reload();
  });





</script>



@endsection