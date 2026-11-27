<!DOCTYPE html>
<html lang="en">
 
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Payments page</title>
    <meta content="টাঙ্গাইল প্রি ক্যাডেট স্কুল" name="descriptison">
    <meta content="টাঙ্গাইল প্রি ক্যাডেট স্কুল" name="keywords">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <!-- Favicons -->
 <!-- Favicons -->
    <link href="{{asset('public')}}/logo.png" rel="icon">
    <link href="{{asset('public')}}/logo.png" rel="apple-touch-icon">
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
  

</head>

<body>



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
                       src="public/images.png" style="height:40px;" />
                                    </a>
            </div>
            <nav class="nav-menu d-none d-lg-block">
      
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

 <marquee scrollamount="5" onMouseOver="this.setAttribute('scrollamount', 0, 0);this.stop();" OnMouseOut="this.setAttribute('scrollamount', 2, 0);this.start();">Please you will do arrange put Admission info Print copy and Payment Print copy </marquee>


                </div>
            </div>
            <div class="row admission-from">
                <div class="col-md-12" style="padding-left: 0px;padding-right: 0px;">
                    <h3 class="ad-hd">
                        অনলাইন ভর্তি আবেদনপত্র (শিক্ষার্থীর তথ্য) <strong><a href="{{route('ad.print',$data->id)}}" class="btn btn-danger">
                            <i class="fas fa-print"></i>Print</a></strong></h3>
                    <sup class="ad-sup">* Must be filled.</sup>
                </div>
            </div>


            <form action="{{route('payment.p')}}" method="Get" 

          enctype="multipart/form-data" style="font-size: 13px;">
            @csrf

                <div class="row">






    <div class="col-md-3">
                        <div class="form-group">
                            <label for="name_bangla">Student_id                            <span style="color:red;">*</span></label>
                            <input type="text"  name="username" class="form-control" 
                            value="{{$data->student_id}}">


                              <font style="color:red;">{{($errors->has('username'))?($errors->first('username')):''}}</font>
                        </div>
                    </div>







                        <div class="col-md-3">
                        <div class="form-group">
                            <label for="name_bangla">Application_id               <span style="color:red;">*</span></label>
                          <input type="text"  name="passpord" class="form-control" value="{{$data->rand_id}}">
                        </div>
                    </div>

























                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="name_bangla">নাম (বাংলা)                             <span style="color:red;">*</span></label>
                            <input type="text" required name="name_bangla" autocomplete="off" class="form-control" id="name_bangla" value="{{$data->name_bangla}}">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="name_english">নাম (ইংরেজি)                             <span style="color:red;">*</span></label>
                            <input type="text" name="name_english" required autocomplete="off" class="form-control" id="name_english" value="{{$data->name_english}}">

                              <font style="color:red;">{{($errors->has('name_english'))?($errors->first('name_english')):''}}</font>
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="guardian_mobile">
                             মোবাইল নং                             <span style="color:red;">*</span></label>
                            <input type="text" maxlength="11" minlength="11" onkeypress="number_validate(event)" name="guardian_mobile" required class="form-control"

value="{{$data->guardian_mobile}}"



                             id="guardian_mobile">
                        </div>
                    </div>





                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="father_name">পিতার নাম (ইংরেজি)                             <span style="color:red;">*</span></label>
                            <input type="text" name="father_name" autocomplete="off" required class="form-control"
value="{{$data->father_name}}"



                             id="father_name">
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="mother_name">পিতার নাম (বাংলা)                             &nbsp;<span style="color:red;">*</span></label>
                            <input type="text" name="father_name_bangla" autocomplete="off" required class="form-control"

value="{{$data->father_name_bangla}}"


                             id="father_name_bangla">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="father_nid">পিতার জাতীয় পরিচয় নম্বর/Passport No.
                             <span style="color:red;">*</span></label>
                            <input type="text" name="father_nid" 
                            value="{{$data->father_nid}}"



                            autocomplete="off" required class="form-control" id="father_nid">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="father_nid">পিতার মোবাইল নং                             </label>
                            <input type="text" name="father_mobile" autocomplete="off" maxlength="11" minlength="11" onkeypress="number_validate(event)" 

value="{{$data->father_mobile}}"


                            class="form-control" id="father_mobile">
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="mother_name">মাতার নাম (ইংরেজি)                             <span style="color:red;">*</span></label>
                            <input type="text" name="mother_name" autocomplete="off" 
value="{{$data->mother_name}}"



                            required class="form-control" id="mother_name">
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="mother_name">মাতার নাম (বাংলা)                             &nbsp;<span style="color:red;">*</span></label>
                            <input type="text" name="mother_name_bangla"

value="{{$data->mother_name_bangla}}"


                             autocomplete="off" required class="form-control" id="mother_name_bangla">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="mother_nid">মাতার জাতীয় পরিচয় নম্বর/Passport
                             No.<span style="color:red;">*</span></label>
                            <input type="text" name="mother_nid" autocomplete="off"

value="{{$data->mother_nid}}"



                             required class="form-control" id="mother_nid">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="mother_mobile">মাতার মোবাইল নং                             </label>
                            <input type="text" name="mother_mobile" autocomplete="off" maxlength="11" minlength="11" onkeypress="number_validate(event)" 


value="{{$data->mother_mobile}}"



                            class="form-control" id="mother_mobile">
                        </div>
                    </div>




                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="nationality">Nationality <span style="color:red;">*</span></label>
                            <input type="text" name="nationality" required  autocomplete="off" class="form-control"

value="{{$data->nationality}}"


                             id="nationality">
                        </div>
                    </div>




      <div class="col-md-3">
                        <div class="form-group">
                            <label for="nationality">
Date

                       <span style="color:red;">*</span></label>
                            <input type="text" name="date"

                              autocomplete="off" class="form-control"

value="{{$data->date}}"


                             id="date">
                        </div>
                    </div>



















                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="date_of_birth">জন্ম তারিখ 
                            <span style="color:red;">*</span>                         </label>

                            <input onchange="calculate_age(this.value);" class="form-control" required id="date_of_birth" name="date_of_birth" 


value="{{$data->date_of_birth}}"



                            type="date" />
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label id="label_two_birth_certificate_no" style="display:none;">জাতীয় পরিচয় নম্বর&nbsp;</label>


                            <label id="label_one_birth_certificate_no" for="birth_certificate_no">জন্ম নিবন্ধন নম্বর&nbsp;</label>


                            <input class="form-control" id="birth_certificate_no"

value="{{$data->birth_certificate_no}}"


                             name="birth_certificate_no" type="text" />

                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group" style="padding-bottom: -10%;margin-bottom: 10px;">
                            <label for="inlineRadio1">লিঙ্গ <span
                                 style="color:red;">*</span></label>
                            <br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gender" value="Male" 

 @if($data->gender=="Male") checked @endif


                                >
                                <label class="form-check-label" for="Male">Male</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gender" value="Female" 


                @if($data->gender=="Female") checked @endif            >




                                <label class="form-check-label" for="Female">Female</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="religion_id">ধর্ম <span
                                 style="color:red;">*</span></label>
                            <select name="religion_id" id="religion_id" class="form-control" required="required">
                             <option >-- অনুগ্রহ করে নির্বাচন করুন --</option>
                                                          <option value="1"


@if($data->religion_id==1) selected @endif


                                                          >Islam
</option>

                                                          <option value="2"



@if($data->religion_id==2)selected @endif

                                                          >Hinduism
</option>

                                                          <option value="3"


@if($data->religion_id==3)selected @endif


                                                          >Christianity
</option>

             

                                            <option value="4"
                                            @if($data->religion_id==4)selected @endif





                                                          >Buddhism
</option>

                                                          <option value="5"
@if($data->religion_id==5)selected @endif  



                                                          >Others
</option>

                                                      </select>
                        </div>
                    </div>

                  

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="present_address">বর্তমান ঠিকানা 
                    
                           <span style="color:red;">*</span>                         </label>
                            <textarea class="form-control" cols="5" required id="present_address" name="present_address">{{$data->present_address}}</textarea>
                        </div>
                    </div>

                    





















               

                 
                  


                 <div class="col-md-12">
                     <hr style="height:2px;border-width:0;color:gray;background-color:gray">
                 </div>


                 <div class="col-md-12">
                     <div class="float-right">

                       

                         <div class="cf-turnstile" data-sitekey="0x4AAAAAABz107gIEWWuJIRu"></div>



                             <button name="submit_btn" type='submit'
                             style="float: right;height: 44px;background: #3DCC6D; color: #fff;text-transform: uppercase !important;">Payment</button>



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