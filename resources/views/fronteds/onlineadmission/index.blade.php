<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>অনলাইন আবেদন ফর্ম</title>
    <meta content="টাঙ্গাইল প্রি ক্যাডেট স্কুল" name="descriptison">
    <meta content="টাঙ্গাইল প্রি ক্যাডেট স্কুল" name="keywords">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <!-- Favicons -->
 <!-- Favicons -->
    <link href="{{asset('public/ADW')}}/ADW_media/logos/contact_1761019441_2025-10-21.jpg" rel="icon">
    <link href="{{asset('public/ADW')}}/ADW_media/logos/contact_1761019441_2025-10-21.jpg" rel="apple-touch-icon">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,600,600i,700,700i,900" rel="stylesheet">

  <link rel="stylesheet" type="text/css" href="{{ asset('public/shiplu/plugins/toastr/toastr.css') }}">
    <!-- Vendor CSS Files -->
    <link href="{{asset('public/core_media')}}/website/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{asset('public/core_media')}}/website/assets/vendor/icofont/icofont.min.css" rel="stylesheet">
    <link href="{{asset('public/core_media')}}/website/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="{{asset('public/core_media')}}/website/assets/vendor/animate.css/animate.min.css" rel="stylesheet">
    <link href="{{asset('public/core_media')}}/website/assets/vendor/venobox/venobox.css" rel="stylesheet">
    <link href="{{asset('public/core_media')}}/website/assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="{{asset('public/core_media')}}/website/assets/css/jquery.fancybox.min.css" rel="stylesheet">
    <!-- Template Main CSS File -->
    <link href="{{asset('public/core_media')}}/website/assets/css/style.css" rel="stylesheet">
    <script src="{{asset('public/core_media')}}/website/assets/vendor/jquery/jquery.min.js"></script>

   

    <!-- =======================================================
	* Template Name: Mamba - v2.0.1
	* Template URL: https://bootstrapmade.com/mamba-one-page-bootstrap-template-free/
	* Author: BootstrapMade.com
	* License: https://bootstrapmade.com/license/
	======================================================== -->
    <style>
        .page-item.active .page-link {
            color: #FFFFFF !important;
            background: #3DCC6D;
        }

        .btn-secondary {
            color: #fff !important;
            background-color: #3DCC6D !important;
            border-color: #3DCC6D !important;
        }

        .mobile-nav-toggle i {
            color: #44318D !important;
            border: 2px solid #44318D !important;
            border-radius: 5px;
        }
    </style>

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-142794531-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'UA-142794531-1');


        fetch("https://tpcs.com.bd/VisitorController/track_visitor");

        function updateVisitorStats() {
            fetch("https://tpcs.com.bd/VisitorController/get_visitor_count")
                .then(response => response.json())
                .then(data => {
                    document.getElementById('total-visitors').textContent = data.total_visitors;
                    document.getElementById('current-users').textContent = data.current_users;
                });
        }

        setInterval(updateVisitorStats, 5000); // Refresh every 5 seconds
        updateVisitorStats(); // Initial call
    </script>

</head>

<body>











    <script>
        $(document).ready(function() {
            $('#yearsPicker').datepicker({
                'viewMode': 'years'
            });
        });

      

        function verifyAgeForAdmission() {
            var dob = document.getElementById("date_of_birth").value;
            var year = document.getElementById("year").value;
            var class_id = document.getElementById("class_id").value;
            var group_id = document.getElementById("group_id").value;
            var semester_id = document.getElementById("shift_id").value;

            if (class_id !== '' && group_id !== '' && dob !== '' && semester_id !== '' && year !== '') {
                var xmlhttp;
                if (window.XMLHttpRequest) {
                    xmlhttp = new XMLHttpRequest();
                } else {
                    xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
                }

                // ⚠️  synchronous call (third param = false)
                xmlhttp.open(
                    "GET",
                    "https://tpcs.com.bd/online_admissions/verify_dob_range?dob=" +
                    encodeURIComponent(dob) +
                    "&year=" +
                    encodeURIComponent(year) +
                    "&class_id=" +
                    encodeURIComponent(class_id) +
                    "&group_id=" +
                    encodeURIComponent(group_id) +
                    "&semester_id=" +
                    encodeURIComponent(shift_id),
                    false
                );

                xmlhttp.send();

                if (xmlhttp.status === 200) {
                    return xmlhttp.responseText.trim(); // should be '1' or '0'
                } else {
                    return '0';
                }
            } else {
                return '0';
            }
        }




        function onlyOne(checkbox) {
            //alert(1);
            let group = checkbox.getAttribute("data-group");
            let checkboxes = document.querySelectorAll(".form-check-input[data-group='" + group + "']");

            checkboxes.forEach((item) => {
                if (item !== checkbox) item.checked = false;
            });
        }
    </script>





























    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v3.3&appId=2039330329504616&autoLogAppEvents=1">
    </script>

    <!-- ======= Top Bar ======= -->
    <section id="topbar" class="d-none d-lg-block" style="background:#3DCC6D;color:#fff;padding: 8px 0px;">
        <div class="container clearfix">
            <div class="contact-info float-left">

                   <a href="#" style="background-color: black; height: 50px;  color: #fff; " id="FRSDATE">
                   25 Oct 2025             </a>
                   <a href="#" style="background-color: black; height: 50px;color: #fff;" id="FRSTIME">
                   09 : 52 : 04 AM             </a>




            </div>
            <div class="float-right btnd">

<a href="{{url('/')}}">Back</a>




            </div>
        </div>
    </section>


    <!-- ======= Top Bar ======= -->
    <section class="contact d-none d-lg-block" style="padding-top:0px;padding-bottom:0px;">
        <div class="container clearfix">
            <div class="row">
                <div class="col-md-6 col-sm-6">
                    <img class="img-fluid" src="public/logo.png" style="height:40px;">
                </div>
            </div>
        </div>
    </section>





















    <!-- ======= Header ======= -->
    <header id="header">
        <div class="container">
            <div class="contact-info float-left d-block d-sm-none">
                <a href="{{url('/')}}">
                                        <img class="img-fluid"
                       src="{{asset('public')}}/logo.png" style="height:40px;" />
                                    </a>
                                    <br>







                </a>
            </div>
            <nav class="nav-menu d-none d-lg-block">
                <ul class="float-left">
                    <li class="">
                        <a style="text-transform: uppercase !important;" href="
                        {{route('create')}}"><i
                class="icofont-home"></i>&nbsp;আবেদন করুন</a>
                    </li>
            <!--         <li class=""><a style="text-transform: uppercase !important;" href="https://tpcs.com.bd/online_admissions/makePayment"><i class="icofont-pay"></i>
            পেমেন্ট</a></li>
                    <li class=""><a style="text-transform: uppercase !important;" href="https://tpcs.com.bd/online_admissions/getAdmitCard"><i class="icofont-diskette"></i>
            প্রবেশপত্র</a></li>
                    <li class=""><a style="text-transform: uppercase !important;" href="https://tpcs.com.bd/online_admissions/confirmAdmission"><i class="icofont-hand"></i>
            আবেদন নিশ্চিত করুন</a></li>
                    <!-   <li class=""><a style="text-transform: uppercase !important;" href="-->
                    <!--online_admissions/getLotteryResult"><i class="icofont-result-sport"></i> -->
                    <!--</a></li>-->
                   <!--  <li class=""><a style="text-transform: uppercase !important;" href="https://tpcs.com.bd/online_admissions/institute_instruction"><i class="icofont-ui-note"></i>
            নির্দেশনা</a></li>

  


                    <li class=""><a style="text-transform: uppercase !important;" href="https://tpcs.com.bd/online_admissions/how_to_apply"><i class="icofont-question-square"></i>
            কিভাবে আবেদন করবেন এবং টাকা জমা দিবেন ?</a></li>  -->





          



















                
                </ul>
            </nav>

        </div>
    </header>
    </br>





    <!-- <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script> -->





    <style>
        .div_current_semester {
            display: none;
        }

        .admission-from {}
    </style>

    <section class="about" id="membership" style="padding-top:15px;">
        <div class="container">

            <div class="row">
                <div class="col-md-12" style="padding-left: 0px;padding-right: 0px;">




                </div>
            </div>
            <div class="row admission-from">
                <div class="col-md-12" style="padding-left: 0px;padding-right: 0px;">
                    <h3 class="ad-hd">
                        অনলাইন ভর্তি আবেদনপত্র (শিক্ষার্থীর তথ্য) </h3>
                    <sup class="ad-sup">* Must be filled.</sup>
                </div>
            </div>


            <form action="{{route('admission.store')}}" method="Post" 

            onsubmit="return validateForm(event)" id="student-add-form" enctype="multipart/form-data" style="font-size: 13px;" class="admission-from">
            @csrf

                <div class="row">






    <div class="col-md-3">
                        <div class="form-group">
                            <label for="name_bangla">Student_id                            <span style="color:red;">*</span></label>
                            <input type="text"  name="username" class="form-control" value="{{$student_id_rand}}">
                                <font style="color:red;">{{($errors->has('username'))?($errors->first('username')):''}}</font>



                        </div>
                    </div>







                        <div class="col-md-3">
                        <div class="form-group">
                            <label for="name_bangla">student_password                             <span style="color:red;">*</span></label>
                          <input type="text"  name="password" class="form-control" value="{{$student_id_rand}}">

                        </div>
                    </div>

























                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="name_bangla">নাম (বাংলা)                             <span style="color:red;">*</span></label>
                            <input type="text" required name="name_bangla" autocomplete="off" class="form-control" id="name_bangla">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="name_english">নাম (ইংরেজি)                             
                                <span style="color:red;">*</span></label>
                            <input type="text" name="name_english" required autocomplete="off" class="form-control" id="name_english">

                               <font style="color:red;">{{($errors->has('name_english'))?($errors->first('name_english')):''}}</font>


                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="guardian_mobile">
                             মোবাইল নং                             <span style="color:red;">*</span></label>
                            <input type="text" maxlength="11" minlength="11" onkeypress="number_validate(event)" name="guardian_mobile" required class="form-control" id="guardian_mobile">
                        </div>
                    </div>





                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="father_name">পিতার নাম (ইংরেজি)
                                                         <span style="color:red;">*</span></label>
                            <input type="text" name="father_name" autocomplete="off" required class="form-control" id="father_name">
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="mother_name">পিতার নাম (বাংলা)                             &nbsp;<span style="color:red;">*</span></label>
                            <input type="text" name="father_name_bangla" autocomplete="off" required class="form-control" id="father_name_bangla">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="father_nid">পিতার জাতীয় পরিচয় নম্বর/Passport No.
                             <span style="color:red;">*</span></label>
                            <input type="text" name="father_nid" autocomplete="off" required class="form-control" id="father_nid">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="father_nid">পিতার মোবাইল নং                             </label>
                            <input type="text" name="father_mobile" autocomplete="off" maxlength="11" minlength="11" onkeypress="number_validate(event)" class="form-control" id="father_mobile">
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="mother_name">মাতার নাম (ইংরেজি)                             <span style="color:red;">*</span></label>
                            <input type="text" name="mother_name" autocomplete="off" required class="form-control" id="mother_name">
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="mother_name">মাতার নাম (বাংলা)                             &nbsp;<span style="color:red;">*</span></label>
                            <input type="text" name="mother_name_bangla" autocomplete="off" required class="form-control" id="mother_name_bangla">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="mother_nid">মাতার জাতীয় পরিচয় নম্বর/Passport
                             No.<span style="color:red;">*</span></label>
                            <input type="text" name="mother_nid" autocomplete="off" required class="form-control" id="mother_nid">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="mother_mobile">মাতার মোবাইল নং                             </label>
                            <input type="text" name="mother_mobile" autocomplete="off" maxlength="11" minlength="11" onkeypress="number_validate(event)" class="form-control" id="mother_mobile">
                        </div>
                    </div>




                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="nationality">Nationality <span style="color:red;">*</span></label>
                            <input type="text" name="nationality" required value="Bangladeshi" autocomplete="off" class="form-control" id="nationality">
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="date_of_birth">জন্ম তারিখ 
                            <span style="color:red;">*</span>                         </label>

                            <input onchange="calculate_age(this.value);" class="form-control" required id="date_of_birth" name="date_of_birth" type="date" />
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label id="label_two_birth_certificate_no" style="display:none;">জাতীয় পরিচয় নম্বর&nbsp;</label>


                            <label id="label_one_birth_certificate_no" for="birth_certificate_no">জন্ম নিবন্ধন নম্বর&nbsp;</label>


                            <input class="form-control" id="birth_certificate_no" name="birth_certificate_no" type="text" />

                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group" style="padding-bottom: -10%;margin-bottom: 10px;">
                            <label for="inlineRadio1">লিঙ্গ <span
                                 style="color:red;">*</span></label>
                            <br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gender" value="Male">
                                <label class="form-check-label" for="Male">Male</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gender" value="Female">
                                <label class="form-check-label" for="Female">Female</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="religion_id">ধর্ম <span
                                 style="color:red;">*</span></label>
                            <select name="religion_id" id="religion_id" class="form-control" required="required">
                             <option value="">-- অনুগ্রহ করে নির্বাচন করুন --</option>
                                                          <option value="1">Islam
</option>

                                                          <option value="2">Hinduism
</option>

                                                          <option value="3">Christianity
</option>

                                                          <option value="4">Buddhism
</option>

                                                          <option value="5">Others
</option>

                                                      </select>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="blood_group_id">রক্তের গ্রুপ <span
                                 style="color:red;">*</span></label>
                            <select name="blood_group_id" id="blood_group_id" class="form-control" required="required">
                             <option value="">-- অনুগ্রহ করে নির্বাচন করুন --</option>
                                                          <option value="1"
                                 >A+</option>
                                                          <option value="2"
                                 >B+</option>
                                                          <option value="3"
                                 >O+</option>
                                                          <option value="4"
                                 >AB+</option>
                                                          <option value="5"
                                 >A-</option>
                                                          <option value="6"
                                 >B-</option>
                                                          <option value="7"
                                 >O-</option>
                                                          <option value="8"
                                 >AB-</option>
                                                          <option value="9"
                                 selected>N/A</option>
                                                      </select>
                        </div>
                    </div>


                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="present_address">বর্তমান ঠিকানা 
                    
                           <span style="color:red;">*</span>                         </label>
                            <textarea class="form-control" cols="5" required id="present_address" name="present_address"></textarea>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="permanent_address">স্থায়ী ঠিকানা 
                               <span style="color:red;">*</span>                                <input type="checkbox"
                                 onchange="checkPresentAddress(this.checked);" id="chk_present_address" /> Same as
                             বর্তমান ঠিকানা</label>
                            <textarea class="form-control" cols="5" required id="permanent_address" name="permanent_address"></textarea>
                        </div>
                    </div>







                    <div class="col-md-12">
                        <hr style="height:2px;border-width:0;color:gray;background-color:gray">
                        <h5 class="ad-hd">
                            একাডেমিক তথ্য </h5><br>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="year">বছর / Session <span
                                 style="color:red;">*</span></label>
                        <select name="year" id="year" class="form-control" required="required">
                             <option value="" >-- অনুগ্রহ করে নির্বাচন করুন --</option>
                             @foreach($year as $key=>$row)
                             <option value="{{$row->id}}">{{$row->session}}</option>


                             @endforeach


                           

                        </select>
             
                     
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="blood_group_id">Class<span
                                 style="color:red;">*</span></label>

      <select name="class_id" id="class_id" class="form-control" required="required">
                             <option value="" >-- অনুগ্রহ করে নির্বাচন করুন --</option>
                                @foreach($class as $key=>$row)
                             <option value="{{$row->id}}">{{$row->class_name}}</option>


                             @endforeach

   
                           

                        </select>











                       
                        </div>
                    </div>
              

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="shift_id">শিফট <span style="color:red;">*
                                 
                                 প্রতি শিফট এর জন্য আলাদা ভাবে আবেদন করতে হবে                                </span></label>
                            <select name="shift_id" onchange="getGroupListByCLass();" id="shift_id" class="form-control" required="required">
                             <option >-- অনুগ্রহ করে নির্বাচন করুন --</option>


                        @foreach($shift as $key=>$row)
                             <option value="{{$row->id}}">{{$row->shift_name}}</option>


                             @endforeach









                                                      </select>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="group_id">Group                             <span style="color:red;">*</span></label>
                            <select name="group_id" id="group_id" class="form-control" required="required">
                                                          <option >-- অনুগ্রহ করে নির্বাচন করুন --</option>



                        @foreach($group as $key=>$row)
                             <option value="{{$row->id}}">{{$row->group_id}}</option>


                             @endforeach









                                                                                   </select>
                        </div>
                    </div>

                    <div class="col-md-3" style="display:none;">
                        <div class="form-group">
                            <label for="date">তারিখ <span
                                 style="color:red;">*</span></label>
                            <input class="form-control" value="2026-04-24" required id="date_of_application" readonly name="date_of_application" type="text" />
                        </div>
                    </div>


                    <div class="col-md-12" id="edu_qua_table">

                    </div>




                    <div class="col-md-12">
                        <hr style="height:2px;border-width:0;color:gray;background-color:gray">
                        <h5 class="ad-hd">
                            অভিভাবক তথ্য</h5><br>
                    </div>
              
                   









                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="second_guardian_name">নাম&nbsp;<span style="color:red;">*</span></label>
                            <input type="text" required name="guardian_name" autocomplete="off" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="guardian_relationship">সম্পর্ক                             &nbsp;<span style="color:red;">*</span>                         </label>
                            <input type="text" required name="guardian_relationship" autocomplete="off" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="second_guardian_mobile">মোবাইল নং                             &nbsp;<span style="color:red;">*</span>                         </label>
                            <input type="text" required maxlength="11" minlength="11" onkeypress="number_validate(event)" name="guardian_mobile" class="form-control">
                        </div>
                    </div>







                    <div class="col-md-12">
                        <hr style="height:2px;border-width:0;color:gray;background-color:gray">
                        <h5 class="ad-hd">সংযুক্ত ফাইল</h5>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="exampleInputPhone">শিক্ষার্থীর ছবি<span
                                 style="color:red;">*</span></label>
                            <span style="color:red;font-size:12px;">&nbsp;height:300px-width:300px OR
                             height:570px-width:450px</span>
                            <input type="file" name="txtPhoto" class="form-control" required accept=".png, .jpg, .jpeg" id="txtphoto" style="height: 44px;">
                        </div>
                    </div>



                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="exampleInputPhone" style="display:none;" id="level_two_birth_certificate">জাতীয় পরিচয় নম্বর&nbsp;</label>
                            <label for="exampleInputPhone" id="level_one_birth_certificate">জন্ম নিবন্ধন/জাতীয় পরিচয় নম্বর&nbsp;</label>
                            <input type="file" name="birth_certificate" accept=".png, .jpg, .jpeg,.pdf" class="form-control" id="birth_certificate" style="height: 44px;">
                        </div>
                        <input type="hidden" id="birth_certificate_required" value="0" />
                    </div>

               

                 
                  


                 <div class="col-md-12">
                     <hr style="height:2px;border-width:0;color:gray;background-color:gray">
                 </div>


                 <div class="col-md-12">
                     <div class="float-right">

                       

                         <div class="cf-turnstile" data-sitekey="0x4AAAAAABz107gIEWWuJIRu"></div>



                             <button name="submit_btn" type='submit'
                             style="float: right;height: 44px;background: #3DCC6D; color: #fff;text-transform: uppercase !important;">





                             Submit






                         </button>


                           



                         <br /> <br />
                         
                     </div>
                 </div>


             </div>

         </form>


     </div>
 </section>

 <script>
$(document).on('click', '.deleteEducation', function() {
    var row = $(this).closest("tr");
    row.remove();
    var i = 0;
    $(".txt_edu_qua_id").each(function() {
        var row = $(this).closest("tr");
        row.find('.txt_edu_qua_id').attr('name', 'edu_qua_id_' + i);
        row.find('.txt_institute_name').attr('name', 'institute_name_' + i);
        row.find('.ddl_board_id').attr('name', 'board_id_' + i);
        row.find('.ddl_group_id').attr('name', 'group_id_' + i);
        row.find('.txt_roll_no').attr('name', 'roll_no_' + i);
        row.find('.txt_reg_no').attr('name', 'reg_no_' + i);
        row.find('.txt_gpa').attr('name', 'gpa_' + i);
        row.find('.txt_passing_year').attr('name', 'passing_year_' + i);
        i = i + 1;
    });
    $('#total_num_of_edu_qua').val(i);
});







function validateForm(e) {
    var okay = false;


    const response = document.querySelector('input[name="cf-turnstile-response"]').value;
    if (!response) {
     alert('Please verify the Turnstile checkbox.');
     okay = false; // Prevent form submission
     e.preventDefault();
    }
    

     // 🔹 Verify DOB with server
    var dobMessage = verifyAgeForAdmission();

    if (dobMessage == '0') {
      alert("⚠️ Please select a valid Date of Birth first.");
      okay = false;
     e.preventDefault();
    }


        okay = true;
        if (!okay) {
        alert("Please Check at least one subject");
        e.preventDefault();
    }
    
    return true;


}
window.addEventListener('load', function() {
    divHideShowOnBusiness();

});

function checkPresentAddress(checked) {
    if (checked) {
        document.getElementById("permanent_address").value = document.getElementById("present_address").value;
    } else {
        document.getElementById("permanent_address").value = '';
    }

}

function divHideShowOnBusiness() {
    var any_business_conduct = document.getElementById("any_business_conduct");
    if (any_business_conduct) {
        if (any_business_conduct.value == 'y') {
            document.getElementById("div_business_name").style.display = "block";
            document.getElementById("div_business_type").style.display = "block";
            document.getElementById("business_name").required = true;
            document.getElementById("business_type").required = true;
        } else {
            document.getElementById("div_business_name").style.display = "none";
            document.getElementById("div_business_type").style.display = "none";
            document.getElementById("business_name").required = false;
            document.getElementById("business_type").required = false;
        }
    } else {
        document.getElementById("div_business_name").style.display = "none";
        document.getElementById("div_business_type").style.display = "none";
        document.getElementById("business_name").required = false;
        document.getElementById("business_type").required = false;
    }

}


function setOtherQuotaTextBox() {
    var checkBox = document.getElementById("have_other_quota");
    document.getElementById("other_quota_text").value = "";
    if (checkBox.checked == true) {
        document.getElementById("other_quota_text").required = true;
        document.getElementById("other_quota_text").readOnly = false;
    } else {
        document.getElementById("other_quota_text").required = false;
        document.getElementById("other_quota_text").readOnly = true;
    }
}

function calculate_age(dob) {
    var mydate = new Date(dob);
    var diff_ms = Date.now() - mydate.getTime();
    var age_dt = new Date(diff_ms);
    var age = Math.abs(age_dt.getUTCFullYear() - 1970);
    var isrequired = document.getElementById("birth_certificate_required").value;
    if (age > 19) {
        document.getElementById("level_two_birth_certificate").style.display = "block";
        document.getElementById("level_one_birth_certificate").style.display = "none";
        //document.getElementById("birth_certificate").required = true;
        document.getElementById("label_two_birth_certificate_no").style.display = "block";
        document.getElementById("label_one_birth_certificate_no").style.display = "none";

    } else {
        document.getElementById("level_two_birth_certificate").style.display = "none";
        document.getElementById("level_one_birth_certificate").style.display = "block";
        //document.getElementById("birth_certificate").required = false;
        document.getElementById("label_two_birth_certificate_no").style.display = "none";
        document.getElementById("label_one_birth_certificate_no").style.display = "block";
    }
}

function guardian_number_copy() {
    var guardian_mobile = document.getElementById("guardian_mobile").value;
    document.getElementById("first_guardian_mobile").value = guardian_mobile;
}

function number_validate(evt) {
    var theEvent = evt || window.event;

    // Handle paste
    if (theEvent.type === 'paste') {
        key = event.clipboardData.getData('text/plain');
    } else {
        // Handle key press
        var key = theEvent.keyCode || theEvent.which;
        key = String.fromCharCode(key);
    }
    var regex = /[0-9]|\./;
    if (!regex.test(key)) {
        theEvent.returnValue = false;
        if (theEvent.preventDefault) theEvent.preventDefault();
    }
}
 </script>

 <style>
.ad-hd {
    padding: 10px;
    border-radius: 0px;
    text-align: center;
    background-color: rgb(237, 232, 232);
}

.ad-sup {
    font-weight: bold;
    color: red;
    padding: 10px;
}
 </style>




    <!-- ======= Footer ======= -->
    
     <!-- ======= Footer ======= -->
    <footer id="footer">
        <div class="footer-top" style="background-color: #3DCC6D;background-size: cover;">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6 footer-info">
                        <h3>যোগাযোগ</h3>
                        <p>
                            <strong>ঠিকানা</strong><br /> পড়াইখালী মাদ্রাসা স্কুল <br>পড়াইখালী দেলদুয়ার রোড, পড়াইখালী পাড়া, টাঙ্গাইল। <br><br />

                            <strong>মোবাইল</strong><br /> ০১৩১৪৪৫৩১৮৪
                            <br><br />

                            <strong>ই-মেইল</strong><br />
                            <a href="/cdn-cgi/l/email-protection#d4a0b5bab3b5bdb8a0a4b7a794b3b9b5bdb8fab7bbb9"><span class="__cf_email__" data-cfemail="96e2f7f8f1f7fffae2e6f5e5d6f1fbf7fffab8f5f9fb">[shiplukhandakar91@gmail.com]</span></a>

                        </p>
                        <div class="social-links mt-3">
                            <a target="_blank" href="
                            #" class="facebook"><i
                                    class="bx bxl-facebook"></i></a>
                            <a target="_blank" href="https://www.youtube.com/@computereducation7712" class="twitter"><i class="bx bxl-youtube"></i></a>
                        </div>
                    </div>


                    <div class="col-lg-4 col-md-6 footer-links">
                        <h4>সরাসরি লিঙ্ক</h4>
                        <ul>
                            <li class=""><i class="bx bx-chevron-right"></i> <a href="{{url('/')}}">প্রথম পাতা</a>
                            </li>
                            <li class=""><i class="bx bx-chevron-right"></i> <a href="{{url('/')}}">আমাদের সম্পর্কে</a>
                            </li>
                            <li class=""><i class="bx bx-chevron-right"></i> <a href="{{url('/')}}">ইতিহাস</a>
                            </li>
                            <li class=""><i class="bx bx-chevron-right"></i> <a href="{{route('AllNot.ices')}}">বিজ্ঞপ্তি</a>
                            </li>
                            <!-- <li class=""><i class="bx bx-chevron-right"></i> <a href="https://tpcs.com.bd/homes/student_code_search">আইডি অনুসন্ধান</a></li> -->
                            <li class=""><i class="bx bx-chevron-right"></i> <a href="{{url('/')}}">যোগাযোগ</a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-lg-4 col-md-6 footer-newsletter">
                        <h4>আমাদের সাথে থাকুন</h4>
                        <iframe src="https://www.youtube.com/@computereducation7712" width="300" height="250"
                            style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true" allow="encrypted-media"></iframe> </div>

                </div>
            </div>
        </div>

        <div class="container">
            <div class="copyright">
                কপিরাইট &copy; 2015-2050, সর্বস্বত্ব সংরক্ষিত, পড়াইখালী মাদ্রাসা স্কুল <br> কারিগরি সহযোগিতায় - <a target="_blank" href="https://skgroup.com">
                    <span style="color:#0059b3;"></span><span style="color:#ff8080;"></span>
                </a>
                <br>
                <a target="_blank" href="https://spatei.com/">
                    <span
                        style="font-size: 11px;color: #b3b3b3;">(স্পেট ইনিশিয়েটিভ লিমিটেডের একটি পণ্য)</span>
                </a><br>
                <img style="width: 15%;" src="public/logo.png">
            </div>
        </div>
    </footer>







    <!-- End Footer -->

    <a href="#" class="back-to-top"><i class="icofont-simple-up"></i></a>

   <!-- Vendor JS Files -->

    <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src="{{asset('public/core_media')}}/website/assets/vendor/bootstrap/js/bootstrap.bundle.min.js">
    </script>
    <script src="{{asset('public/core_media')}}/website/assets/vendor/jquery.easing/jquery.easing.min.js"></script>
    <script src="{{asset('public/core_media')}}/website/assets/vendor/php-email-form/validate.js"></script>
    <script src="{{asset('public/core_media')}}/website/assets/vendor/jquery-sticky/jquery.sticky.js"></script>
    <script src="{{asset('public/core_media')}}/website/assets/vendor/venobox/venobox.min.js"></script>
    <script src="{{asset('public/core_media')}}/website/assets/vendor/waypoints/jquery.waypoints.min.js"></script>
    <script src="{{asset('public/core_media')}}/website/assets/vendor/counterup/counterup.min.js"></script>
    <script src="{{asset('public/core_media')}}/website/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="{{asset('public/core_media')}}/website/assets/vendor/aos/aos.js"></script>
    <script src="{{asset('public/core_media')}}/website/assets/js/facnybox.min.js"></script>
    <script src="{{asset('public/core_media')}}/website/assets/js/main.js"></script>

    <script defer src="https://static.cloudflareinsights.com/beacon.min.js/v8c78df7c7c0f484497ecbca7046644da1771523124516" integrity="sha512-8DS7rgIrAmghBFwoOTujcf6D9rXvH8xm8JQ1Ja01h9QX8EzXldiszufYa4IFfKdLUKTTrnSFXLDkUEOTrZQ8Qg==" data-cf-beacon='{"version":"2024.11.0","token":"b079d04f9f304b2f8281387df8da78c4","r":1,"server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}'
        crossorigin="anonymous"></script>



<script type="text/javascript" src="{{ asset('public/shiplu/plugins/toastr/toastr.min.js') }}"></script>
<script src="{{ asset('public/shiplu/plugins/sweetalert/sweetalert.min.js') }}"></script>




    <script>
        // Mobile menu toggle functionality
        document.addEventListener('DOMContentLoaded', function() {

            // SLIDER FUNCTIONALITY
            const slider = document.querySelector('.lof-main-wapper');
            const slides = document.querySelectorAll('.lof-main-wapper li');
            const prevButton = document.querySelector('.lof-previous');
            const nextButton = document.querySelector('.lof-next');
            const dotsContainer = document.querySelector('.slider-dots');

            let currentSlide = 0;
            const totalSlides = slides.length;

            // Create dots
            for (let i = 0; i < totalSlides; i++) {
                const dot = document.createElement('button');
                dot.classList.add('slider-dot');
                if (i === 0) dot.classList.add('active');
                dot.addEventListener('click', () => goToSlide(i));
                dotsContainer.appendChild(dot);
            }

            const dots = document.querySelectorAll('.slider-dot');

            // Function to go to specific slide
            function goToSlide(slideIndex) {
                currentSlide = slideIndex;
                if (currentSlide >= totalSlides) currentSlide = 0;
                if (currentSlide < 0) currentSlide = totalSlides - 1;

                slider.style.transform = `translateX(-${currentSlide * 100}%)`;

                // Update active dot
                dots.forEach((dot, index) => {
                    dot.classList.toggle('active', index === currentSlide);
                });
            }

            // Next slide function
            function nextSlide() {
                goToSlide(currentSlide + 1);
            }

            // Previous slide function
            function prevSlide() {
                goToSlide(currentSlide - 1);
            }

            // Event listeners for buttons
            if (prevButton && nextButton) {
                prevButton.addEventListener('click', prevSlide);
                nextButton.addEventListener('click', nextSlide);
            }

            // Auto slide every 5 seconds
            let slideInterval = setInterval(nextSlide, 5000);

            // Pause auto slide on hover
            const sliderContainer = document.querySelector('.lof-slidecontent');
            if (sliderContainer) {
                sliderContainer.addEventListener('mouseenter', () => {
                    clearInterval(slideInterval);
                });

                sliderContainer.addEventListener('mouseleave', () => {
                    slideInterval = setInterval(nextSlide, 5000);
                });
            }

            // Touch swipe support for mobile
            let startX = 0;
            let endX = 0;

            if (sliderContainer) {
                sliderContainer.addEventListener('touchstart', (e) => {
                    startX = e.touches[0].clientX;
                });

                sliderContainer.addEventListener('touchend', (e) => {
                    endX = e.changedTouches[0].clientX;
                    handleSwipe();
                });
            }

            function handleSwipe() {
                const swipeThreshold = 50;

                if (startX - endX > swipeThreshold) {
                    // Swipe left - next slide
                    nextSlide();
                } else if (endX - startX > swipeThreshold) {
                    // Swipe right - previous slide
                    prevSlide();
                }
            }

            // Time and date functionality
            function getTime() {
                var timer = new Date();
                var sec = timer.getSeconds();
                var hour = timer.getHours();
                var minutes = timer.getMinutes();

                var MonthArray = new Array("Jan", "Feb", "Mar", "April", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec");

                var frsTime = document.getElementById("FRSTIME");
                var frsDate = document.getElementById("FRSDATE");
                var mon = timer.getMonth();

                if (sec < 10) {
                    sec = '0' + sec;
                }

                if (minutes < 10) {
                    minutes = '0' + minutes;
                }

                if (hour > 0 && hour < 13) {
                    if (hour == 12) {
                        frsTime.innerHTML = hour + ' : ' + minutes + ' : ' + sec + ' PM';
                    } else {
                        frsTime.innerHTML = hour + ' : ' + minutes + ' : ' + sec + ' AM';
                    }
                } else if (hour > 12 && hour < 24) {
                    var i = parseInt(hour);
                    i = i - 12;

                    if (i < 10) {
                        i = '0' + i;
                    }

                    frsTime.innerHTML = i + ' : ' + minutes + ' : ' + sec + ' PM';
                } else {
                    frsTime.innerHTML = '12 : ' + minutes + ' : ' + sec + ' AM';
                }

                frsDate.innerHTML = timer.getDate() + '&nbsp' + MonthArray[parseInt(mon)] + '&nbsp' + timer.getFullYear();

                setTimeout(getTime, 1000);
            }

            window.onload = getTime;
        });


        // Teacher Slider Functionality
        let currentTeacherSlide = 0;
        const teacherSlider = document.getElementById('teacherSlider');
        const teacherSlides = document.querySelectorAll('.teacher-slide');
        const slidesToShow = window.innerWidth < 768 ? 2 : 4;

        function updateTeacherSlider() {
            const slideWidth = teacherSlides[0].offsetWidth + 15; // width + gap
            teacherSlider.style.transform = `translateX(-${currentTeacherSlide * slideWidth}px)`;
        }

        function slideTeachers(direction) {
            const maxSlides = teacherSlides.length - slidesToShow;
            currentTeacherSlide += direction;

            if (currentTeacherSlide < 0) {
                currentTeacherSlide = 0;
            } else if (currentTeacherSlide > maxSlides) {
                currentTeacherSlide = maxSlides;
            }

            updateTeacherSlider();
        }

        // Auto slide teachers every 5 seconds
        setInterval(() => {
            if (currentTeacherSlide < teacherSlides.length - slidesToShow) {
                slideTeachers(1);
            } else {
                currentTeacherSlide = 0;
                updateTeacherSlider();
            }
        }, 5000);



        // Handle window resize for teacher slider
        window.addEventListener('resize', function() {
            updateTeacherSlider();
        });

        // Initialize teacher slider
        window.onload = function() {
            updateTeacherSlider();
        };
    </script>
    




<script>  
         $(document).on("click", "#delete", function(e){
             e.preventDefault();
             var link = $(this).attr("href");
                swal({
                  title: "Are you Want to delete?",
                  text: "Once Delete, This will be Permanently Delete!",
                  icon: "warning",
                  buttons: true,
                  dangerMode: true,
                })
                .then((willDelete) => {
                  if (willDelete) {
                       window.location.href = link;
                  } else {
                    swal("Safe Data!");
                  }
                });
            });
    </script>
   {{-- before  logout showing alert message --}}
     <script>  
         $(document).on("click", "#logout", function(e){
             e.preventDefault();
             var link = $(this).attr("href");
                swal({
                  title: "Are you Want to logout?",
                  text: "",
                  icon: "warning",
                  buttons: true,
                  dangerMode: true,
                })
                .then((willDelete) => {
                  if (willDelete) {
                       window.location.href = link;
                  } else {
                    swal("Not Logout!");
                  }
                });
            });
    </script>


    <script>
        @if(Session::has('messege'))
          var type="{{Session::get('alert-type','info')}}"
          switch(type){
              case 'info':
                   toastr.info("{{ Session::get('messege') }}");
                   break;
              case 'success':
                  toastr.success("{{ Session::get('messege') }}");
                  break;
              case 'warning':
                 toastr.warning("{{ Session::get('messege') }}");
                  break;
              case 'error':
                  toastr.error("{{ Session::get('messege') }}");
                  break;
                }
        @endif
      </script>


</body>

</html>