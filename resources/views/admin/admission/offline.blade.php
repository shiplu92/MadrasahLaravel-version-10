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
             <h1>Offline Admission Details</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <button>
                <a href="{{route('createOffline.index')}}" class="btn btn-info"><i class="fas fa-plus">New Admission</i></a>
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


@foreach($data as $key=>$row)
<option>{{$row->name_english}}</option>

@endforeach


                    </select>





                        </div>

                    </div>











  <div class="col-md-3">
                        <div class="form-group">
                            <label for="father_nid"> please you select Year.
                             <span style="color:red;">*</span></label>
         <select class="form-control submitable" name="year" id="year" required style="color:green;">
  <option value="">-- অনুগ্রহ করে নির্বাচন করুন --</option>


@foreach($year as $key=>$row)
<option value="{{$row->id}}">{{$row->session}}</option>

@endforeach


                    </select>





                        </div>

                    </div>










  <div class="col-md-3">
                        <div class="form-group">
                            <label for="father_nid"> please you select group.
                             <span style="color:red;">*</span></label>
         <select class="form-control submitable" name="group" id="group" required style="color:green;">
  <option value="">-- অনুগ্রহ করে নির্বাচন করুন --</option>


@foreach($group as $key=>$row)
<option value="{{$row->id}}">{{$row->group_id}}</option>

@endforeach


                    </select>





                        </div>

                    </div>





   
        

  <div class="col-md-3">
                        <div class="form-group">
                            <label for="father_nid"> please you select Class.
                             <span style="color:red;">*</span></label>
         <select class="form-control submitable-input" name="cla" id="cla" style="color:green;">
  <option value="">-- অনুগ্রহ করে নির্বাচন করুন --</option>


@foreach($cla as $key=>$iteam)
<option value="{{$iteam->id}}">{{$iteam->class_name}}</option>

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
                    <th>Student_id</th>
                    <th>Student_name</th>
                    <th>father_name</th>
                    <th>Image</th>
                       <th>Year</th>
                     <th>Class</th>
                      <th>Group</th>
                     
                        <th>guardian_mobile</th>
               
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
        "url": "{{route('offline.index')}}", 
        "data":function(e) {
          e.student_Name =$("#student_Name").val();

e.year =$("#year").val();

e.group =$("#group").val();
e.cla =$("#cla").val();


         
        }
      },









            columns:[
                {data:'DT_RowIndex',name:'DT_RowIndex'},

                 {data:'student_id',name:'student_id'},
                 {data:'name_english',name:'name_english'},



{data:'father_name',name:'father_name'},
  {data:'txtPhoto',name:'txtPhoto', render: function(data, type ,full,meta){
                    return "<img src={{URL::to('/public')}}/studentphoto/" +data+" width='100' class='img-thumbnail'/>";
                }},



{data:'session',name:'session'},
{data:'class_name',name:'class_name'},
{data:'group_id',name:'group_id'},

{data:'guardian_mobile',name:'guardian_mobile'},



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
  $(document).on('change','.submitable-input', function(){
    $('.ytable').DataTable().ajax.reload();
  });





</script>









@endsection