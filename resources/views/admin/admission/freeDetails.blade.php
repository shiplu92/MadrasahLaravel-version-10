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
            <h1>Online Free Details</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
        

         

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
                            <label for="father_nid"> please you select Payment.
                             <span style="color:red;">*</span></label>
         <select class="form-control submitable" name="student_Name" id="student_Name" required style="color:green;">
  <option value="">-- অনুগ্রহ করে নির্বাচন করুন --</option>


@foreach($data as $key=>$row)
<option>{{$row->student_Name}}</option>

@endforeach


                    </select>





                        </div>
                    </div>



    





















   
        



<style type="text/css">
  .admission-from{
    text-align: center;
    float: left;
  }
</style>

 <div class="row admission-from " >
                <div class="col-md-12" style="padding-left: 180px;padding-right: 10px;">
                    <h3 class="ad-hd">
                         <strong><a href="{{route('pay.print')}}" class="btn btn-danger">
                            <i class="fas fa-print"></i>Print</a></strong></h3>
                    <sup class="ad-sup"></sup>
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
                    <th>Student_id</th>
                    <th>Student_name</th>
                    <th>Application_id</th>
                    <th>Amount</th>
                     <th>Payment</th>
               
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
        "url": "{{route('details.index')}}", 
        "data":function(e) {
          e.student_Name =$("#student_Name").val();
         
        }
      },









            columns:[
                {data:'DT_RowIndex',name:'DT_RowIndex'},

                 {data:'student_id',name:'student_id'},
                 {data:'student_Name',name:'student_Name'},



{data:'Applications_id',name:'Applications_id'},
{data:'Amount',name:'Amount'},
{data:'status',name:'status'},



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