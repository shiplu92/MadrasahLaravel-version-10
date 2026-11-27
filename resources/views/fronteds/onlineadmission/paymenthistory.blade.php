<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>পেমেন্ট</title>
    <meta content="টাঙ্গাইল প্রি ক্যাডেট স্কুল" name="descriptison">
    <meta content="টাঙ্গাইল প্রি ক্যাডেট স্কুল" name="keywords">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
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
                <a href="#" style="background:none;"> টাঙ্গাইল।</a>&nbsp;|&nbsp;
                <!-- <a href="#" style="background:none;">০১৭১৬৬৮০২৯০</a>&nbsp; -->
                <a href="{{url('/')}}" style="background:none;">

<button class="btn btn-success">
    <i class="fas fa-left">
        Return Home pages

    </i>
</button>






                </a>&nbsp;

              



            </div>
        </div>
    </section>


    <!-- ======= Top Bar ======= -->








    <section class="contact d-none d-lg-block" style="padding-top:0px;padding-bottom:0px;">
        <div class="container clearfix">
            <div class="row">
                <div class="col-md-12 col-sm-12" style="height:10px;width:10px; ">
                    <img class="img-fluid" src="" />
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
            </div>
            <nav class="nav-menu d-none d-lg-block">
                <ul class="float-left">
                    <li class="">
                        <a style="text-transform: uppercase !important;" href="
                        {{route('create')}}"><i
                class="icofont-home"></i>&nbsp;আবেদন করুন</a>
                    </li>


  
              
                
                </ul>
            </nav>

        </div>
    </header>
    </br>





    <section class="about" id="membership" style="padding-top:15px;">
        <div class="container">

            <div class="row">
                <div class="col-md-12" style="padding: 5px;">

                </div>
            </div>

            <div class="row">
                <div class="col-md-12" style="padding-left: 0px;padding-right: 0px;">
                    <h3 class="ad-hd">Enter your Application ID</h3>
                </div>
            </div>

  <form action="{{route('history.check')}}" method="GET" enctype="multipart/form-data" target="_blank">
                        @csrf

                <div class="row">

                    <div class="col-md-4">
                        <div class="form-group ">
                            <label for="pin" style="color:blue;">Application ID <span style="color:red;">*</span></label>
                            <input type="text"  name="check" autocomplete="off" class="form-control" id="pin" required>
                        </div>
                    </div>


                    <div class="col-md-12">
                        <hr style="height:2px;border-width:0;color:gray;background-color:gray">
                    </div>


                    <div class="col-md-12">
                        <div class="float-right">
                            <input type="submit" name="submit" value="submit" class="btn btn-success" style="height: 44px;background: #3DCC6D; color: #fff;text-transform: uppercase !important;">
                            <br /> <br />
                        </div>
                    </div>


                </div>

            </form>

        </div>
    </section>

    <script>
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
  
    <!-- End Footer -->

    <a href="#" class="back-to-top"><i class="icofont-simple-up"></i></a>

    <!-- Vendor JS Files -->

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
    















</body>

</html>