@extends('layouts.admin')

@section('admin_content')



 @include('admin.Othercost.create')



<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>
<script src="{{asset('public/hj')}}/handlebars.min.lk.js"></script>

<script src="https://cdn.jsdelivr.net/npm/handlebars@latest/dist/handlebars.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.min.js"></script>


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper" style="background-color:skyblue;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Other's Cost</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
           
              <button class="btn btn-primary" data-toggle="modal" data-target="#ADDModal"> <i class="fas fa-plus" > Add Other Cost</i></button>
         

            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
  @php
                                                $total_admission_free=0;
                                                $montly=0;
                                                $totalExam=0;
                                             $total=0;

                                             $eTotal=0;
                                             $esalary=0;
                                             $othertotalcost=0;
                                             
                                                @endphp
    <!-- Main content -->

  
      @foreach($Admission as $key=>$free)
       @php
                  	
                  		$td=$free->Amount;
                  		$total_admission_free=(float)$total_admission_free+(float)$td;
                  @endphp
                  	
                       @endforeach






                        @foreach($monthly as $key=>$row)
                           @php
                    
                      $mon=$row->Amount;
                      $montly=(float)$montly+(float)$mon;
                           @endphp
                    
                       @endforeach




          @foreach($exam as $key=>$row)
                           @php
                    
                      $exam=$row->Amount;
                      $totalExam=(float)$totalExam+(float)$exam;
                           @endphp
                    
                       @endforeach


          @foreach($cost as $key=>$row)
                           @php
                    
                      $ui=$row->Cost;
                      $othertotalcost=(float)$othertotalcost+(float)$ui;
                           @endphp
                    
                       @endforeach

















          @foreach($employee as $key=>$row)
                           @php
                    
                      $yu=$row->Salary;
                      $eTotal=(float)$eTotal+(float)$yu;
                           @endphp
                    
                       @endforeach




@php
$total=(float)$total_admission_free+(float)$montly+(float)$totalExam+(float)$total;
 $esalary=(float)$total-(float)$eTotal;


 $TotalAmont=(float)$othertotalcost-(float)$esalary;


 $TotalCodt=(float)$esalary-(float)$othertotalcost;

@endphp




          
            <!-- /.card -->

            <div class="card">
              <div class="card-header">
                <h3 class="card-title"></h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body"style="background-color:saddlebrown;">

        
           
                <table id="" class="table table-bordered table-striped ">
                  <thead style="background-color: gainsboro;">
                  <tr>
                    <th>SL No.</th>
                
                 
                    <th>(+)Total Admission Free</th>
                     <th>(+)Total Monthly Free</th>
                     <th>(+)Total Exam Free</th>


               
                    <th>(+)Total</th>
                    <th>Total Employee salary</th>
                    <th>(-)Employee salary after Total Amount </th>
                    <th>(-)Other Cost Name</th>
                    <th>Other Amount</th>
                    <th>(+)Total Other Cost </th>
                    <th>(-)Total Amount</th>
                    <th>Total</th>
                  </tr>
                  </thead>

                  <tbody style="background-color: lightyellow;">
                  
@foreach($Other as $key=>$it)

                    <tr>
                      <td>{{$key+1}}</td>
                      
                      <td>{{$total_admission_free}}</td>
                     

                    
                      <td>{{$montly}}</td>
                      <td>{{$totalExam}}</td>
                      <td>{{$total}}</td>

                      <td>{{$eTotal}}</td>
                        <td>{{$esalary}}</td>
                         <td>{{$it->name}}</td>
                         <td>{{$it->Cost}}</td>
                          <td>{{$othertotalcost}}</td>
                         <td>{{$TotalAmont}}</td>
                         <td style="border:solid 2px gold;border-radius: 2px;" >{{$TotalCodt}}</td>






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



<script>
  window.addEventListener("load", window.print());
</script>






@endsection