
<!DOCTYPE html>
<html lang="en">
<head> 
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ভর্তির প্রয়োজনীয় ডকুমেন্টস</title>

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
            <h1 class="m-0">ভর্তির প্রয়োজনীয় ডকুমেন্টস</h1>
          </div><!-- /.col -->
     <!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
<hr>
<style type="text/css">
	tbody tr td{
		color: white;
		text-align: center;
		
           display: cover;
           background-position: center;
           display: flex;

	}
</style>

<div class="row row-cols-1 row-cols-md-3 g-3" style="border:1px;">
	
<div class="col">
	
<div class="card h-100">
	

	<div class="card-body">
		<div class="form-group">
			<div class="col-sm-6">
				<table class="table table-bordered table-striped" style="background-color: green;">
					
					<tbody>
						<tr>
							<td colspan="30%" ><strong><a><u>শিক্ষার্থীর</u></a></strong>    </td>
							<hr>
							<td>শিক্ষার্থীর ২ কপি ছবি</td>

						<td colspan="30%">শিক্ষার্থীর জন্ন নিবন্ধন ১ কপি  </td>
							<td>বাবা ও মাতার NID Card ১ কপি করে</td>
								
							<td>বাবা ও মাতার ১ কপি করে ছবি</td>
						<td colspan="30%">অনলাইনে আবেদন করার পর :- </td>
							<td>আবেদন পএর ১ প্রিন্ট কপি </td>
								<td colspan="30%">টাকা পরিশদের ১ কপি প্রিন্ট  রশিদ </td>
							<td> ঐ সকল ডকুমেন্টস  শিক্ষার্থীদের প্রশাসনিক ভবণে জমা দিতে হবে </td>
						<td colspan="30%">শিক্ষার্থীর ১০ থেকে ১২ মধ্যে জমা দিতে হবে । </td>
							<td>আদেশকর্মে ওত প্রতিষ্ঠানের অধ্যক্ষমহাধয়</td>





						</tr>
						
				


					</tbody>

				</table>



				
				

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

		size: 1130px;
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
width: 3200px;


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






