@extends('layouts.admin')

@section('admin_content')









  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Student Exam Free Assings</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
           
              <button  data-toggle="modal" data-target="#ADDModal"> +

<a href="{{route('examFreeas.create')}}"class="btn btn-primary" >


             + Add New

</a>

          </button>


         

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
                <table id="" class="table table-bordered table-striped ytable">
                  <thead>
                  <tr>
                    <th>SL NO</th>
                    <th>Exam Free</th>
            
                   <th>class_name</th>
                   <th>group/Department</th>


                    <th>Amount</th>
               
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
           
              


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





<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>


<script type="text/javascript">
    $(function shiplu(){
        var table=$('.ytable').DataTable({
            processing:true,
            serverSide:true,
           "searching":true,



    "ajax":{
        "url": "{{route('examStudindex')}}", 
        "data":function(e) {
      
              // e.class =$("#class").val();
              //  e.free_catagores_name =$("#free_catagores_name").val();



         
        }
      },









            columns:[
                {data:'DT_RowIndex',name:'DT_RowIndex'},
 {data:'name',name:'name'}, 
        

         {data:'class_name',name:'class_name'},

  {data:'group_id',name:'group_id'},
        
   {data:'Amount',name:'Amount'}, 


{data:'action',name:'action',orderable:true,searchingable:true},
              
              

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

    //submitable class call for every change
  $(document).on('change','.submitable_input', function(){
    $('.ytable').DataTable().ajax.reload();
  });





</script>









@endsection