@extends('layouts.student')

@section('student_content')



 <div class="content-wrapper"style="background-color: yellow;">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Profile</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
 <section class="content">
      <div class="container-fluid">



<!-- {{$hotelRecode->name_english}} -->

<div class="card" >
	<div class="card-footer" style="background-color: orange;">
		<div class="container-fluid"style="background-color: darkred;">
			<div class="card-header">
			<strong >
			
					
					<img src="{{asset('public/studentphoto/'.$hotelRecode->txtPhoto)}}" alt="{{$hotelRecode->name_english}}"style="height:80px; width: 93px;border-radius: 19px;">
			
			</strong>

				



			</div>
			<div class="card-body" style="border: solid 1px green; background-color: gainsboro;">
				<div class="card-header">
					<p>
						Name:
					<u><i>{{$hotelRecode->name_english}}</i></u>
</p>


				</div>
				<style type="text/css">
					table tbody tr td{

						color: black;
					}

						table  {
background-color: deepskyblue;
box-shadow: gold;
					}
				</style>
				<div class="row">
					<div class="col-md-12">
						<table width="100%" border="1" cellspacing="1" cellpadding="1">
							<tbody>
								<tr>
									<td width="50%"><strong>student_id</strong></td>
									<td width="50%">{{$hotelRecode->student_id}}</td>


								</tr>

									<tr>
									<td width="50%"><strong>Phone Number</strong></td>
									<td width="50%">{{$hotelRecode->guardian_mobile}}</td>


								</tr>

									<tr>
									<td width="50%"><strong>Father_name</strong></td>
									<td width="50%">{{$hotelRecode->father_name}}</td>


								</tr>
									<tr>
									<td width="50%"><strong>father_mobile</strong></td>
									<td width="50%">{{$hotelRecode->father_mobile}}</td>


								</tr>

									<tr>
									<td width="50%"><strong>mother_name</strong></td>
									<td width="50%">{{$hotelRecode->mother_name}}</td>


								</tr>

										<tr>
									<td width="50%"><strong>mother_mobile</strong></td>
									<td width="50%">{{$hotelRecode->mother_mobile}}</td>


								</tr>
								
									<tr>
									<td width="50%"><strong>nationality</strong></td>
									<td width="50%">{{$hotelRecode->nationality}}</td>


								</tr>

									<tr>
									<td width="50%"><strong>gender</strong></td>
									<td width="50%">{{$hotelRecode->gender}}</td>


								</tr>


                                        <tr>
									<td width="50%"><strong>present_address</strong></td>
									<td width="50%">{{$hotelRecode->present_address}}</td>


								</tr>

                                         <tr>
									<td width="50%"><strong>Student NID/Date of Briths</strong></td>
									<td width="50%">
										<iframe src="{{asset('public/studentNIDCard/'.$hotelRecode->birth_certificate_photo)}}"></iframe>



										





									</td>


								</tr>














							</tbody>
							




						</table>
						




					</div>
		
					




				</div>
				



			</div>
			


		</div>
		


	</div>
	


</div>






  </section>
  </div>











</div>
















@endsection