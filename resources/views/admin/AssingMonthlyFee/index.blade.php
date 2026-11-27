@extends('layouts.admin')

@section('admin_content')









  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Student Monthly Free Assings</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
           
              <button  data-toggle="modal" data-target="#ADDModal"> +

<a href="{{route('AssignsFee.create')}}"class="btn btn-primary" >


             + Add New

</a>

          </button>


         

            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>








<h1>Filtering</h1>
 
              <div class="row p-2">


  <div class="col-md-3">
                        <div class="form-group">
                            <label for="father_nid"> please you select Month.
                             <span style="color:red;">*</span></label>
         <select class="form-control submitable" name="free_catagores_name" id="free_catagores_name" required style="color:green;">
  <option value="">-- অনুগ্রহ করে নির্বাচন করুন --</option>
  <option value="1">January</option>
  <option value="2">February</option>
  <option value="3">March</option>
  <option value="4">April</option>
  <option value="5">May</option>
  <option value="6">June</option>
  <option value="7">July</option>
  <option value="8">August</option>
  <option value="9">September</option>
  <option value="10">October</option>
  <option value="11">November</option>
  <option value="12">December</option>
             

                    </select>





                        </div>
                    </div>

























   
            
                <div class="form-group col-3">
                  <label>Class</label>
                   <select class="form-control submitable" name="class" id="class">
                       <option value="">ALL</option>
                       @foreach($class as $key=>$row)
                       <option value="{{$row->id}}">{{$row->class_name}}</option>

                       @endforeach
               
   
                   </select>
                </div>







               










              </div> 






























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
                    <th>Monthly Free</th>
            
                   <th>class_name</th>
                   <th>group/Department</th>
 <th>Date</th>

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
        "url": "{{route('AssignsFeeController.index')}}", 
        "data":function(e) {
      
              e.class =$("#class").val();
               e.free_catagores_name =$("#free_catagores_name").val();



         
        }
      },









            columns:[
                {data:'DT_RowIndex',name:'DT_RowIndex'},
 {data:'free_catagores_name',name:'free_catagores_name'}, 
        

         {data:'class_name',name:'class_name'},

  {data:'group_id',name:'group_id'},
       {data:'date',name:'date'},  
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