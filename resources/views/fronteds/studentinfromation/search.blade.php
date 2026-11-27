
<!DOCTYPE html>
<html lang="en">
<head> 
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Search List</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{asset('public/shiplu')}}/plugins/fontawesome-free/css/all.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="{{asset('public/shiplu')}}/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="{{asset('public/shiplu')}}/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="{{asset('public/shiplu')}}/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('public/shiplu')}}/dist/css/adminlte.min.css">
</head>



<body>
	
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Information-Student</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{route('StudentIn.formationControllers')}}">Back</a></li>
              <li class="breadcrumb-item active"></li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
<hr>

<div class="row row-cols-1 row-cols-md-3 g-3" style="border:1px;">
	
<div class="col">
	
<div class="card h-100">
	 <img src="{{asset('public/studentphoto/'.$info['0']->txtPhoto)}}" class="card-img-top" alt="">

	<div class="card-body">
		<div class="form-group">
			<div class="col-sm-6">
				<table class="table table-bordered table-striped">
					<tbody>
						
						<tr>
							<td colspan="30">নাম</td>
							<td>{{$info['0']->name_bangla}}</td>
						</tr>

							<tr>
							<td colspan="30">শিক্ষার্থীর আইডি নং</td>
							<td>{{$info['0']->student_id}}</td>
						</tr>




						<tr>
							<td colspan="30">রোল</td>
							<td>{{$info['0']->Roll_no}}</td>
						</tr>


						<tr>
							<td colspan="30">লিঙ্গ</td>
							<td>{{$info['0']->gender}}</td>
						</tr>



						<tr>
							<td colspan="30">শ্রেনি</td>
							<td>{{$info['0']['class']['class_name']}}</td>
						</tr>

						<tr>
							<td colspan="30">গ্রুপ</td>
							<td>{{$info['0']['group']['group_id']}}</td>
						</tr>


						<tr>
							<td colspan="30">বছর</td>
							<td>{{$info['0']['yeare']['session']}}</td>
						</tr>

						<tr>
							<td colspan="30">জাতীয়তা</td>
							<td>{{$info['0']->nationality}}</td>
						</tr>
						<tr>
							<td colspan="30">জম্ন তারিখ</td>
							<td>{{$info['0']->date_of_birth}}</td>
						</tr>
							<tr>
							<td colspan="30">বাবার নাম</td>
							<td>{{$info['0']->father_name_bangla}}</td>
						</tr>

							<tr>
							<td colspan="30">মাতার নাম</td>
							<td>{{$info['0']->mother_name_bangla}}</td>
						</tr>


					</tbody>

				</table>
<button>
                     	<a href="{{route('StudentIn.formationControllers')}}" class="btn btn-primary">More </a>
                     </button>


				
				

			</div>
			

		</div>












	</div>
</div>

</div>








</div>














</div>







<style type="text/css">
	.content-wrapper{

		background-color: white;
	}
	.col{
		padding: 9px;
		border: 2px solid green;

	}
	.card-body p{
		height: 60px;
		width: 60px;
	}
	.card{

		size: 130px;
	}
	.h-100 img{
		width: 129px;
		height: 121px;
		border-radius: 9px;
		position:center;
		text-align: center;
		background-position: center;
		image-orientation:;
		display: flex;
		justify-content: center;
		justify-items: center;

	}
	.g-3{
width: 2040px;


	}
</style>
















	<!-- jQuery -->
<script src="{{asset('public/shiplu')}}/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="{{asset('public/shiplu')}}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="{{asset('public/shiplu')}}/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="{{asset('public/shiplu')}}/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="{{asset('public/shiplu')}}/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="{{asset('public/shiplu')}}/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="{{asset('public/shiplu')}}/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="{{asset('public/shiplu')}}/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="{{asset('public/shiplu')}}/plugins/jszip/jszip.min.js"></script>
<script src="{{asset('public/shiplu')}}/plugins/pdfmake/pdfmake.min.js"></script>
<script src="{{asset('public/shiplu')}}/plugins/pdfmake/vfs_fonts.js"></script>
<script src="{{asset('public/shiplu')}}/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="{{asset('public/shiplu')}}/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="{{asset('public/shiplu')}}/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- AdminLTE App -->
<script src="{{asset('public/shiplu')}}/dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="{{asset('public/shiplu')}}/dist/js/demo.js"></script>
<!-- Page specific script -->
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": []
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
</body>














</html>






