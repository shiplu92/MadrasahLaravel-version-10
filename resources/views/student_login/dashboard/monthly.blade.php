@extends('layouts.student')

@section('student_content')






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
            <h1>Monthly Free Paid List</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
           
          
         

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
                <table id="example1" class="table table-bordered table-striped ">
                  <thead>
                   <tr>
                    <th>SL NO:</th>
                    <th>Name</th>
                    <th>Phone number</th>
               
                    <th>Father Name</th>
                    <th>Months</th>
                    <th>Amount</th>
                    <th>status</th>

                  </tr>
                  </thead>
                  <tbody>
                 @foreach($montly as $key=>$montly)
                    <tr>
                      <td>{{$key+1}}</td>
                       <td>{{$montly->student_name}}</td>
                          <td>{{$montly->student_phone}}</td>
                           <td>{{$montly->student_Father}}</td>
                  
                           <td>
                            @if($montly->Monthly_free==1)
                            <p class="btn  btn-primary">January</p>

                            @elseif($montly->Monthly_free==2)
                             <p class="btn  btn-primary">February</p>
                              @elseif($montly->Monthly_free==3)
                             <p class="btn  btn-primary">March</p>


                              @elseif($montly->Monthly_free==4)
                             <p class="btn  btn-primary">April</p>

                              @elseif($montly->Monthly_free==5)
                             <p class="btn  btn-primary">May</p>

                              @elseif($montly->Monthly_free==6)
                             <p class="btn  btn-primary">June</p>
                               @elseif($montly->Monthly_free==7)
                             <p class="btn  btn-primary">July</p>


                              @elseif($montly->Monthly_free==8)
                             <p class="btn  btn-primary">August</p>

                              @elseif($montly->Monthly_free==9)
                             <p class="btn  btn-primary">September</p>

                              @elseif($montly->Monthly_free==10)
                             <p class="btn  btn-primary">October</p>

                              @elseif($montly->Monthly_free==11)
                             <p class="btn  btn-primary">November</p>

                               @elseif($montly->Monthly_free==12)
                             <p class="btn  btn-primary">December</p>






                            @endif
                             



                           </td>

                                  <td>{{$montly->Amount}}</td>

                           <td>
                            @if($montly->status)
                             <p class="btn  btn-info ">Paid</p>

                            @else
                          <p class="btn  btn-danger ">UnPaid</p>



                            @endif
                             



                           </td>


 


                          


 @endforeach
                        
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
        "url": "", 
        "data":function(e) {
          //e.class_name =$("#class_name").val();
         
        }
      },









            columns:[
                {data:'DT_RowIndex',name:'DT_RowIndex'},

                 {data:'class_name',name:'class_name'},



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