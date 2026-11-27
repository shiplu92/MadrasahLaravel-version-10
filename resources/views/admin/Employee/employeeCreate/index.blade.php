@extends('layouts.admin')

@section('admin_content')







<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>
<script src="{{asset('public/hj')}}/handlebars.min.lk.js"></script>

<script src="https://cdn.jsdelivr.net/npm/handlebars@latest/dist/handlebars.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.min.js"></script>


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper content-lg" style="width:1200px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Employee</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
           
              <button class="btn btn-primary" data-toggle="modal" data-target="#ADDModal">



     <a href="{{route('EmployeeController.create')}}" class="btn btn-info"><i class="fas fa-plus">New Employee</i></a>





               </button>
         

            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
  

<h1>Filtering</h1>
 
              <div class="row p-2">


  <div class="col-md-3">
                        <div class="form-group">
                            <label for="father_nid"> please you select name.
                             <span style="color:red;">*</span></label>
         <select class="form-control submitable" name="student_Name" id="student_Name" required style="color:green;">
  <option value="">-- অনুগ্রহ করে নির্বাচন করুন --</option>


@foreach($et as $key=>$row)
<option>{{$row->name_english}}</option>

@endforeach


                    </select>





                        </div>

                    </div>
</div>
          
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
                    <th>Employee_id</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Phone number</th>
                       <th>Father Name</th>
                          <th>Father Phone number</th>
                 

                             <th>Position</th>

                             <th>PrSalary</th>
                             <th>Increament</th>
               
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    <tr>
                    </tr>
           
              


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
        "url": "{{route('EmployeeController.index')}}", 
        "data":function(e) {
          e.student_Name =$("#student_Name").val();
         
        }
      },









            columns:[
                {data:'DT_RowIndex',name:'DT_RowIndex'},

                 {data:'Employee_id',name:'Employee_id'},



                   {data:'txtPhoto',name:'txtPhoto', render: function(data, type ,full,meta){
                    return "<img src={{URL::to('/public')}}/EmployeePhoto/" +data+" width='100' class='img-thumbnail'/>";
                }},


 {data:'name_english',name:'name_english'},

{data:'Phone_mobile',name:'Phone_mobile'},



{data:'father_name',name:'father_name'},



{data:'father_mobile',name:'father_mobile'},


{data:'postion',name:'postion'},


{data:'Amount',name:'Amount'},

{data:'Salary',name:'Salary'},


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









@endsection