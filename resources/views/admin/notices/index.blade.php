@extends('layouts.admin')

@section('admin_content')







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
            <h1>Notices</h1>
            <strong><a><u><marquee>only 3 Active notices show Frontend Pages</marquee></u></a></strong>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
           
              <button class="btn btn-primary" data-toggle="modal" data-target="#ADDModal">

              	<a href="{{route('ertryy.createControllers')}}" class="btn btn-primary">
              		<i class="fas fa-plus"></i>

              		  Create Notices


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
                    <th>Notices Details</th>
                    <th>PDF</th>
                    <th> Status</th>
                    <th> Date</th>
                  
                 
               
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
        "url": "{{route('notices.Controllers')}}", 
        "data":function(e) {
          //e.class_name =$("#class_name").val();
         
        }
      },









            columns:[
                {data:'DT_RowIndex',name:'DT_RowIndex'},
         {data:'name',name:'name'},

    {data:'image',name:'image', render: function(data, type ,full,meta){
                    return "<iframe src={{URL::to('/public')}}/notices/" +data+" width='140' class='image'/>";
                }},

   












 




 {data:'status',name:'status'},

                  
    {data:'date',name:'date'},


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





</script>



<script type="text/javascript">
  //deactive featured
  $('body').on('click','.deactive_status', function(){
      var id=$(this).data('id');

        var url = "{{ url('notices/deactivenotices') }}/"+id;
    $.ajax({
      url:url,
      type:'get',
      success:function(data){  
          toastr.success(data);
          table.ajax.reload();
        }
    });
});


  //eactive featured
  $('body').on('click','.active_status', function(){
      var id=$(this).data('id');

        var url = "{{ url('notices/activenotice') }}/"+id;
    $.ajax({
      url:url,
      type:'get',
      success:function(data){  
          toastr.success(data);
          table.ajax.reload();
        }
    });
});





  
</script>
<script type="text/javascript">
	
	  //submitable class call for every change filtering
  $(document).on('change','.submitable', function(){
    $('.ytable').DataTable().ajax.reload();
  });

</script>

 




@endsection