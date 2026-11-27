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

 <marquee scrollamount="5" onMouseOver="this.setAttribute('scrollamount', 0, 0);this.stop();" OnMouseOut="this.setAttribute('scrollamount', 2, 0);this.start();">Please you will do arrange put  and Payment Print copy </marquee>


                </div>
            </div>

            <div class="row admission-from">

                <div class="col-md-12" style="padding-left: 0px;padding-right: 0px;">
                       
                    <h3 class="ad-hd">
                        {{date('d-m-y')}}
                        <p>Monthly Free System</p>
            
                        <strong>
                          Class:  {{$data['0']['class']['class_name']}}

                        </strong>

                      
                  


                        </h3>
                    <sup class="ad-sup">* Must be filled.</sup>
                </div>
            </div>


            <form action="{{route('payment.mot_name')}}" method="Get" 

          enctype="multipart/form-data" style="font-size: 13px;">
            @csrf

                <div class="row">




@foreach($data as $key=>$data)


@php
$ty=DB::table('assigns_frees')->where('class_id',$data->class_id)
->where('group_name',$data->group_id)

->first();

@endphp





         <div class="col-md-3">
                        <div class="form-group">
                            <label for="father_nid"> please you select Month.
                             <span style="color:red;">*</span></label>
         <select class="form-control select2" name="Month" id="Month" required style="color:green;">
  <option>-- অনুগ্রহ করে নির্বাচন করুন --</option>
  <option value="1">January</option>
  <option value="2">February</option>
  <option value="3">March</option>
  <option value="4">April</option>
  <option value="5">May</option>
  <option value="6">June</option>
  <option value="7">July</option>
  <option value="8">August</option>
  <option value="9">September</option>
  <option value="10">October</option>
  <option value="11">November</option>
  <option value="12">December</option>
             

                    </select>





                        </div>
                    </div>










   <div class="col-md-3">
                        <div class="form-group">
                            <label for="father_nid"> Student Free Amount.
                             <span style="color:red;">*</span></label>
      <input type="text"  name="paytotal" class="form-control" value="{{$ty->Amount}}">





                        </div>
                    </div>







<script type="text/javascript">

     //ajax request send for collect childcategory
     $("#Class_id").change(function(){
      var id = $(this).val();
      $.ajax({
           url: "{{ url("/get-child-category/") }}/"+id,
           type: 'get',
           success: function(data) {
                $('select[name="group_id"]').empty();
                   $.each(data, function(key,data){
                      $('select[name="group_id"]').append('<option value="'+ data.id +'">'+ data.group_id +'</option>');
                });
           }
        });
     });





 



</script>










































    <div class="col-md-3">
                        <div class="form-group">
                            <label for="name_bangla">Student_id                            <span style="color:red;">*</span></label>
                            <input type="text"  name="username" class="form-control" disabled="disabled"
                            value="{{$data->student_id}}">


                              <font style="color:red;">{{($errors->has('username'))?($errors->first('username')):''}}</font>
                        </div>
                    </div>







                        <div class="col-md-3">
                        <div class="form-group">
                            <label for="name_bangla">Application_id               <span style="color:red;">*</span></label>
                          <input type="text"  name="passpord"disabled="disabled" class="form-control" value="{{$data->rand_id}}">
                        </div>
                    </div>























                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="name_bangla">নাম (বাংলা)                             <span style="color:red;">*</span></label>
                            <input type="text" required name="name_bangla" autocomplete="off" class="form-control"disabled="disabled" id="name_bangla" value="{{$data->name_bangla}}">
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
                            <input type="text" maxlength="11" minlength="11" onkeypress="number_validate(event)" name="guardian_mobile" disabled="disabled"required class="form-control"

value="{{$data->guardian_mobile}}"



                             id="guardian_mobile">
                        </div>
                    </div>





                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="father_name">পিতার নাম (ইংরেজি)                             <span style="color:red;">*</span></label>
                            <input type="text" name="father_name" disabled="disabled"autocomplete="off" required class="form-control"
value="{{$data->father_name}}"



                             id="father_name">
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="mother_name">পিতার নাম (বাংলা)                             &nbsp;<span style="color:red;">*</span></label>
                            <input type="text" name="father_name_bangla" disabled="disabled" autocomplete="off" required class="form-control"

value="{{$data->father_name_bangla}}"


                             id="father_name_bangla">
                        </div>
                    </div>

           

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="father_nid">পিতার মোবাইল নং                             </label>
                            <input type="text" name="father_mobile"disabled="disabled" autocomplete="off" maxlength="11" minlength="11" onkeypress="number_validate(event)" 

value="{{$data->father_mobile}}"


                            class="form-control" id="father_mobile">
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="mother_name">মাতার নাম (ইংরেজি)                             <span style="color:red;">*</span></label>







                            <input type="text" name="mother_name"disabled="disabled" autocomplete="off" 
value="{{$data->mother_name}}"



                            required class="form-control" id="mother_name">
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="mother_name">মাতার নাম (বাংলা)                             &nbsp;<span style="color:red;">*</span></label>
                            <input type="text" name="mother_name_bangla"
disabled="disabled"
value="{{$data->mother_name_bangla}}"


                             autocomplete="off" required class="form-control" id="mother_name_bangla">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="mother_nid">মাতার জাতীয় পরিচয় নম্বর/Passport
                             No.<span style="color:red;">*</span></label>
                            <input type="text" name="mother_nid"disabled="disabled" autocomplete="off"

value="{{$data->mother_nid}}"



                             required class="form-control" id="mother_nid">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="mother_mobile">মাতার মোবাইল নং                             </label>
                            <input type="text" name="mother_mobile"disabled="disabled" autocomplete="off" maxlength="11" minlength="11" onkeypress="number_validate(event)" 


value="{{$data->mother_mobile}}"



                            class="form-control" id="mother_mobile">
                        </div>
                    </div>




                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="nationality">Nationality <span style="color:red;">*</span></label>
                            <input type="text" name="nationality" disabled="disabled"required  autocomplete="off" class="form-control"

value="{{$data->nationality}}"


                             id="nationality">
                        </div>
                    </div>




      <div class="col-md-3">
                        <div class="form-group">
                            <label for="nationality">
Date

                       <span style="color:red;">*</span></label>
                            <input type="text" name="date"disabled="disabled"

                              autocomplete="off" class="form-control"

value="{{$data->date}}"


                             id="date">
                        </div>
                    </div>



















                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="date_of_birth">জন্ম তারিখ 
                            <span style="color:red;">*</span>                         </label>

                            <input onchange="calculate_age(this.value);" class="form-control" required id="date_of_birth" name="date_of_birth" disabled="disabled"


value="{{$data->date_of_birth}}"



                            type="date" />
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label id="label_two_birth_certificate_no" style="display:none;">জাতীয় পরিচয় নম্বর&nbsp;</label>


                            <label id="label_one_birth_certificate_no" for="birth_certificate_no">জন্ম নিবন্ধন নম্বর&nbsp;</label>


                            <input class="form-control" id="birth_certificate_no"

value="{{$data->birth_certificate_no}}"disabled="disabled"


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
disabled="disabled"
 @if($data->gender=="Male") checked @endif


                                >
                                <label class="form-check-label" for="Male">Male</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gender" value="Female" 
disabled="disabled"

                @if($data->gender=="Female") checked @endif            >




                                <label class="form-check-label" for="Female">Female</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="religion_id">ধর্ম <span
                                 style="color:red;">*</span></label>
                            <select name="religion_id" id="religion_id" disabled="disabled"class="form-control" required="required">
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
                            <textarea class="form-control" disabled="disabled"cols="5" required id="present_address" name="present_address">{{$data->present_address}}</textarea>
                        </div>
                    </div>

                    



@endforeach

















               

                 
                  


                 <div class="col-md-12">
                     <hr style="height:2px;border-width:0;color:gray;background-color:gray">
                 </div>


                 <div class="col-md-12">
                     <div class="float-right">

                       

                         <div class="cf-turnstile" data-sitekey="0x4AAAAAABz107gIEWWuJIRu"></div>



                             <button name="submit" type='submit'
                             style="float: right;height: 44px;background: #3DCC6D; color: #fff;text-transform: uppercase !important;">Payment</button>



                         <br /> <br />








                     </div>
                 </div>


             </div>

         </form>


     </div>
 </section>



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