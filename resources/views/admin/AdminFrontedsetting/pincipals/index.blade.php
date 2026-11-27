@extends('layouts.admin')

@section('admin_content')







<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>
<script src="{{asset('public/hj')}}/handlebars.min.lk.js"></script>

<script src="https://cdn.jsdelivr.net/npm/handlebars@latest/dist/handlebars.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.min.js"></script>


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper" style="background-color: red;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6" style="border: 3px solid lightblue;">
            <h1>Principal</h1>
            <strong style="background-color: yellow;"><a><u><marquee direction="down" scrollamount="3">only 1 Active able to do  Principal and Vices Principal Status Active show Frontend Pages</marquee></u></a></strong>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
           
              <button class="btn btn-primary" data-toggle="modal" data-target="#ADDModal">

              	<a href="{{route('prin.create')}}" class="btn btn-primary">
              		<i class="fas fa-plus"></i>

              		  Create Principal Details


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
              <style type="text/css">
                table thead tr {

                  background-color: green;
                  text-align: center;
                  text-color:withe;
                }

                th{
                  color: white;
                }

              </style>
              <div class="card-body">
                <table id="" class="table table-bordered table-striped ytable">
                  <thead>
                  <tr>
                    <th>SL NO</th>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Image</th>
                    <th>Details</th>
                    <th>Principal-Status</th>
                    <th>Vices-Principal-Status</th>
                   
                  
                 
               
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
        "url": "{{route('FrontentCon.trollers')}}", 
        "data":function(e) {
          //e.class_name =$("#class_name").val();
         
        }
      },









            columns:[
                {data:'DT_RowIndex',name:'DT_RowIndex'},
         {data:'name',name:'name'},
         {data:'postion',name:'postion'},


    {data:'image',name:'image', render: function(data, type ,full,meta){
                    return "<image src={{URL::to('/public')}}/principal/" +data+" width='140' class='image'/>";
                }},


                 {data:'details',name:'details'},

   












 




 {data:'prinStatus',name:'prinStatus'},

                  
    {data:'vicesStatus',name:'vicesStatus'},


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

<!---principal--->

<script type="text/javascript">
  //deactive featured
  $('body').on('click','.deactive_status', function(){
      var id=$(this).data('id');

        var url = "{{ url('pincipals/deactiveprincipla') }}/"+id;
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

        var url = "{{ url('pincipals/activeprincipla') }}/"+id;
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




<!----vices principal-->


<script type="text/javascript">
  //deactive featured
  $('body').on('click','.vpdeactive_status', function(){
      var id=$(this).data('id');

        var url = "{{ url('pincipals/deactivevicesprincipla') }}/"+id;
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
  $('body').on('click','.pactive_status', function(){
      var id=$(this).data('id');

        var url = "{{ url('pincipals/activevicesprincipla') }}/"+id;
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