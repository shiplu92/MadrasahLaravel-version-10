<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poraikhali Madrasah Admit Card</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 40;
            padding: 40;
        }
        body {
            font-family: "Times New Roman", Times, serif;
            background-color: green;
            padding: 50px;
            display: flex;
            justify-content: center;
        }

   
        .admit-card-container {



 





















            width: 800px;
            background: #fff;
            padding: 25px 35px;
            border: 1px solid #ccc;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            position: relative;
        }
        /* Header Section */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }
        .logo-box {
            width: 110px;
            display: flex;
            justify-content: center;
            align-items: center;
            padding-top: 5px;
        }
        .logo-placeholder {
            width: 75px;
            height: 75px;
            border: 2px solid #1b5e20;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            color: #1b5e20;
            background: #e8f5e9;
        }
        .university-info {
            text-align: center;
flex: 1;
            padding: 0 10px;
        }
        .university-info h1 {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        .university-info h2 {
            font-size: 16px;
            font-weight: normal;
            margin-bottom: 8px;
        }
        .university-info h3 {
            font-size: 14px;
            font-weight: normal;
        }
        .photo-box {
            width: 115px;
            height: 135px;
            border: 1.5px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 13px;
            padding: 5px;
        }
        /* Admit Card Badge */
        .badge-wrapper {
            text-align: center;
            margin: -15px 0 15px 0;
        }
        .admit-badge {
            display: inline-block;
            border: 1.5px solid #000;
            border-radius: 20px;
            padding: 3px 22px;
            font-size: 18px;
            font-weight: bold;
            background: #fff;
        }
        /* Main Grid Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 13px;
        }
        td, th {
            border: 1px solid #000;
            padding: 5px 8px;
            vertical-align: middle;
        }
        .bold {
            font-weight: bold;
        }
        .center {
            text-align: center;
        }
        /* Top Info Split Layout */
        .top-tables-wrapper {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 10px;
        }
        .left-info-table {
            width: 63%;
            margin-bottom: 0;
        }
        .right-info-table {
            width: 35%;
            margin-bottom: 0;
        }
        /* Subject Table */
        .subject-header {
            font-weight: bold;
            background-color: #fff;
            text-align: left;
        }
        .subject-code-col {
            width: 65px;
            text-align: center;
            font-weight: bold;
        }
        .subject-title-col {
            font-size: 12px;
            font-weight: bold;
        }
        /* Signature Section */
        .signature-box {
            border: 1px solid #000;
            height: 95px;
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
            padding: 8px 15px;
            font-size: 13px;
            font-weight: bold;
        .sig-right {
            text-align: center;
        }
        .sig-script {
            font-family: 'Brush Script MT', cursive;
            font-size: 24px;
            font-weight: normal;
            margin-bottom: 2px;
            color: #111;
        }
        /* Bengali Instructions */
        .instructions {
            font-family: 'Noto Sans Bengali', sans-serif;
            font-size: 10.5px;
            line-height: 1.55;
            margin-top: 12px;
            color: #111;
        }
        .instructions-title {
            text-align: center;
            font-weight: 700;
            font-size: 12px;
            text-decoration: underline;
            margin-bottom: 6px;
        }
        .instructions ol {
            list-style: none;
            padding-left: 0;
        }
        .instructions li {
            margin-bottom: 2px;
        }
        /* Footer Notes */
        .footer-notes {
            margin-top: 12px;
            font-size: 12px;
            font-weight: bold;
            line-height: 1.4;
        }
        .footer-bottom-line {
            border-top: 1px solid #000;
            margin-top: 8px;
            padding-top: 6px;
            font-size: 11px;
            font-family: Arial, sans-serif;
        }
        /* Print Settings */
        @media print {
            body {
                background: none;
                padding: 0;

            }
            .admit-card-container {
                box-shadow: none;
                border: none;
                width: 100%;
                padding: 10px;
            }
        }
    </style>
</head>
<body>
<div class="admit-card-container" >

	@foreach($allstudentadmit as $key=>$row)
  

    

    <!-- Header -->
    <div class="header">
        <div class="logo-box">
            <!-- Replace with actual <img> tag if needed -->
            <div class="logo-placeholder">
                
    <img src="{{asset('public/logo.png')}}" style="width: 120px;height: 120px; float: right;">



            </div>
        </div>
        <div class="university-info">
            <h1>Poraikhali Madrasah School</h1>
            <h2>Poraikhali-Borni-Delduar-Tangail, Bangladesh</h2>
            <h3>{{$allstudentadmit['0']['exty']['name']}} - {{$allstudentadmit['0']['year']['session']}} </h3>
        </div>
        <div class="photo-box">
                <img src="{{asset('public/studentphoto/'.$row['studet']['txtPhoto'])}}" style="height: 135px; width: 115px;  border-radius: 5px;" class="profile-user-img img-fluid img-circle" alt="User profile picture">

        </div>
    </div>
    <!-- Admit Card Pill Badge -->
    <div class="badge-wrapper">
        <span class="admit-badge">Admit Card</span>
    </div>
    <!-- Student & Exam Details -->
    <div class="top-tables-wrapper">
        <table class="left-info-table">
            <tr>
                <td class="bold" style="width: 38%;">Subject Code & Name</td>
                <td ></td>
            </tr>
            <tr>
                <td class="bold">Name of Examinee</td>
                <td class="bold">{{$row['studet']['name_english']}}  </td>
            </tr>
            <tr>
                <td class="bold">Father's Name</td>
                <td class="bold">{{$row['studet']['father_name']}}</td>
            </tr>
            <tr>
                <td class="bold">Mother's Name</td>
                <td class="bold">{{$row['studet']['mother_name']}}</td>
            </tr>
        </table>
        <table class="right-info-table">
            <tr>
                <td class="bold" style="width: 52%;">Exam. Time</td>
                <td class="bold">{{$allstudentadmit['0']->Amount}}</td>
            </tr>
            <tr>
                <td class="bold">Roll No.</td>
                <td>{{$row['studet']['Roll_no']}}</td>
            </tr>
            <tr>
                <td class="bold">Registration No.</td>
                <td class="bold center">{{$row['studet']['student_id']}}</td>
            </tr>
            <tr>
                <td class="bold">Session & Type</td>
                <td class="bold">{{$row['studet']['date']}} / REG.</td>
            </tr>
        </table>
    </div>
    <!-- College & Center Details -->
    <table>
        <tr>
            <td class="bold" style="width: 24%;">College Code & Name</td>
            <td class="bold center">Poraikhali Madrasah School</td>
            <td rowspan="4">Ell No:3867896</td>
        </tr>
        <tr>
            <td class="bold">Center Code & Name</td>
            <td class="bold center">Poraikhali Madrasah School</td>

        </tr>
    </table>
    <!-- Subject Code & Title List -->
    <table>
        <tr>
            <th colspan="2" class="subject-header">Subject Code & Title</th>
        </tr>
        @php


      $sub=App\Models\timeadmitcard::where('year_id',$row->year_id)->where('class_id',$row->class_id)
->where('group_id',$row->group_id)->where('Exam_type',$row->Exam_type)->get();

        @endphp
        @foreach($sub as $key=>$data)
        <tr>
            <td class="subject-code-col">{{$data['subject']['code']}}</td>
            <td class="subject-title-col">{{$data['subject']['subject_name']}}</td>
        </tr>
        @endforeach
 
    </table>
    <!-- Signatures -->
    <div class="signature-box">
        <div>Seal and Signature of Principal</div>
<div class="center">
            <div class="sig-script"><hr></div>
            <div>Principal of Examinations</div>
        </div>


        <div class="sig-right">
            <div class="sig-script">Enamul Karim</div>
            <div>Controller of Examinations</div>
        </div>
    </div>
  
    <!-- Bengali Instructions -->
    <div class="instructions">
        <a>Print-Date:{{date('d-m-y')}}</a>
  <div class="bold">
    	<table border="0">
    		<tbody>
    			<tr>
    				
    			</tr>
    		</tbody>
    	</table>
    	<table border="0">
    		<tbody>
    			<tr>
    				
    			</tr>
    		</tbody>
    	</table>
    	<table border="0">
    		<tbody>
    			<tr>
    				
    			</tr>
    		</tbody>
    	</table>
        <hr class="dashed-line">
    	<table border="0">
    		<tbody>
    			<tr>
    				
    			</tr>
    		</tbody>
    	</table>

    	<table border="0">
    		<tbody>
    			<tr>
    				
    			</tr>
    		</tbody>
    	</table>
    	
    </div>
    <style type="text/css">
        .dashed-line{
            border: none;
            border-top: 1px dashed #000;
            width: 60%;
            margin: 40px auto;
        }
    </style>
</div>
    @endforeach



<script>
  window.addEventListener("load", window.print());
</script>

    </div>


</body>
</html>