
<!DOCTYPE html>
<html lang="en">
<head> 
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Teacher View Pages</title>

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
            <h1 class="m-0">Teacher View Page</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{url('/')}}">Back</a></li>
              <li class="breadcrumb-item active"></li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
<hr>



<div class="card" style="width: 18rem;">
	<strong><u><a><i><p style="text-align: center;">{{$ty->name}}</p></strong></u></a></i>
		<p style="text-align: center;">{{$ty->postion}}</p>
	<img src="{{asset('public/principal/'.$ty->image)}}" class="card-img-top" alt="">
	<div class="card">
		<p class="card-title"><h6>Information</h6></p>
		
<p class="card-text">{{$ty->details}}</p>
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






