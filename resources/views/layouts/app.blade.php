<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">



    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
   <!-- Scripts -->
    <script src="{{ asset('public/js/app.js') }}" defer></script>
      <!-- Styles -->
    <link href="{{ asset('public/css/app.css') }}" rel="stylesheet">
    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])





   <title>পড়াইখালী মাদ্রাসা স্কুল</title>
   
  <link rel="stylesheet" type="text/css" href="{{ asset('public/shiplu/plugins/toastr/toastr.css') }}">
    <!-- Favicons -->
    <link href="{{asset('public')}}/logo.png" rel="icon">
    <link href="{{asset('public')}}/logo.png" rel="apple-touch-icon">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,600,600i,700,700i,900" rel="stylesheet">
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


        fetch("{{asset('public/VisitorController')}}/track_visitor");

        function updateVisitorStats() {
            fetch("{{asset('public/VisitorController')}}/get_visitor_count")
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
<body >



    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" src="{{asset('public/connect.facebook.net')}}/en_GB/sdk.js#xfbml=1&version=v3.3&appId=2039330329504616&autoLogAppEvents=1">
    </script>

    <!-- ======= Top Bar ======= -->
    <section id="topbar" class="d-none d-lg-block" style="background:#3DCC6D;color:#fff;padding: 8px 0px;">
        <div class="container clearfix">
            <div class="contact-info float-left" >









                <a href="{{url('/')}}" style="background-color: black; height: 50px;  color: #fff; " id="FRSDATE">
                   25 Oct 2025             </a>
                   <a href="{{url('/')}}" style="background-color: black; height: 50px;color: #fff;" id="FRSTIME">
                   09 : 52 : 04 AM             </a>



            </div>
              
            <div class="float-right btnd">
                <a href="#" style="background:none;">পড়াইখালী, দেলদুয়ার রোড,    টাঙ্গাইল।</a>&nbsp;|&nbsp;
                <!-- <a href="#" style="background:none;">০১৭১৬৬৮০২৯০</a>&nbsp; -->
                <a href="#" style="background:none;">01314453184</a>&nbsp;






                
   @guest
                            @if (Route::has('login'))
                             
                               <a href="{{ route('login') }}" style="background: #b30000;color: #fff;padding: 3px 10px;border: 1px white solid;">{{ __('Login') }}


                </a>

                          
                            @endif

                            @if (Route::has('register'))
                        

                                   <a href="{{ route('register') }}" style="background: #b30000;color: #fff;padding: 3px 10px;border: 1px white solid;">{{ __('Register') }}


                </a>

                        
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <ul>
                                       <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>
</li>
                                             <br>



                                        <li>
                                 <li>

                              
                            

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest

              















































            </div>
        </div>
    </section>


    <!-- ======= Top Bar ======= -->
    <section class="contact d-none d-lg-block" style="padding-top:0px;padding-bottom:0px;">
        <div class="container clearfix">
            <div class="row">
                <div class="col-md-12 col-sm-12">
                    <img class="img-fluid" src="{{asset('public')}}/logo.png" style="height: 90px;" />
                </div>
            </div>
        </div>
    </section>

    <!-- ======= navbar main ======= -->
   
@include('layouts.frontend.navbar')







    </br>


    <style>
        .img-slider {
            max-height: 420px !important;
            min-height: 420px !important;
            width: 100% !important;
        }
    </style>


   

<style>
    /* Base styles */

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    li {
        list-style-type: none;
    }

    body {
        font-family: Arial, sans-serif;
        line-height: 1.6;
        color: #333;
        background: #fff url(public/logo.png) repeat center top;
        max-width: 1100px;
        margin: 0 auto;
        background-blend-mode:color-burn ;
    }

    /* Mobile-first responsive wrapper */

    .wrapperSection {
        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
        background: #ECECEC;
        border: 10px solid #fff;
        box-shadow: #999 0px 0px 15px;
    }

    /* Header and Banner */

    .banerZone {
        width: 100%;
        background: #004e5d;
        overflow: hidden;
    }

    .banerZone img {
        width: 100%;
        height: auto;
        display: block;
    }

    /* Menu Section */

    .menuSection {
        background: #004e5d;
        padding: 10px;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
    }

    .menuLeft {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 10px;
    }

    .menuLeft p {
        color: #FFF;
        padding: 6px 7px;
        border-radius: 3px;
        font-family: Arial;
        font-size: 14px;
        background: #2a0122;
        margin: 0;
    }

    .menuRight {
        width: 100%;
    }

    .nav-c {
        display: flex;
        flex-wrap: wrap;
        list-style: none;
        gap: 10px;
        justify-content: center;
    }

    .nav-c li {
        border-right: 1px solid #F00;
        padding-right: 10px;
    }

    .nav-c li:last-child {
        border-right: none;
    }

    .quickSection .markermenu ul li:last-child {
        margin: 0;
    }

    .nav-c li a {
        text-decoration: none;
        font-family: Arial;
        font-size: 12px;
        color: #FFFFFF;
    }

    .nav-c li a:hover {
        color: #ff0000;
    }

    /* Main Content Layout */

    .TechContentTop {
        display: flex;
        flex-direction: column;
        background: #ECECEC;
        border-top: 5px solid #fff;
    }

    .topHolder {
        display: flex;
        flex-direction: column;
        width: 100%;
    }

    /* Left Sidebar */

    .contentLeftMain {
        /* order: 2; */
        width: 100%;
        background: #ECECEC;
        padding: 10px;
    }

    /* Quick Section Submenu Styles */

    .quickSection {
        background: #004e5d;
        padding: 0 10px;
        /* margin-bottom: 10px; */
        /* border-radius: 10px; */
        position: relative;
    }

    .markermenu ul {
        list-style: none;
    }

    .markermenu ul li {
        margin-bottom: 0px;
        position: relative;
        /* background: #004e5d; */
    }

    .markermenu ul li a {
        background: url('public/campus-theme/assets/images/current-theme-img/bulletlist.gif') no-repeat 3px center;
        font: bold 13px "Lucida Grande", "Trebuchet MS", Verdana, Helvetica, sans-serif;
        color: #ffffff;
        display: block;
        width: auto;
        padding: 10px 0;
        padding-left: 20px !important;
        text-decoration: none;
        border-bottom: 1px solid #B5B5B5;
        transition: all 0.3s ease;
    }

    .markermenu ul li a:hover {
        background-color: #033d48;
        padding-left: 25px;
    }

    .submenu {
        display: none;
        position: absolute;
        left: 100%;
        top: 0;
        background: #ffffe0;
        min-width: 200px;
        border-radius: 5px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        z-index: 1000;
    }

    @media (min-width: 900px) {
        /* .markermenu ul li:hover .submenu {
            display: block;
        } */
        /* ✅ Show submenu on hover */
        .markermenu li:hover>.submenu {
            display: block;
        }
        .markermenu .submenu .has-submenu:after {
            right: 10px;
        }
    }

    .submenu li {
        margin: 0;
    }

    .submenu li a {
        color: #000 !important;
        border-bottom: 1px solid #004e5d !important;
        padding: 8px 15px !important;
    }

    .submenu li a:hover {
        color: #ffffff !important;
    }

    .submenu li:last-child a {
        border-bottom: none !important;
    }

    .has-submenu:after {
        content: " ▶";
        position: absolute;
        top: 26%;
        right: 0;
        font-size: 13px;
        color: #d51920;
    }

    /* Mobile submenu adjustments */

    @media (max-width: 767px) {
        .submenu {
            /* position: static; */
            left: auto;
            top: auto;
            width: 100%;
            margin-top: 5px;
            border-radius: 0 0 5px 5px;
        }
        /* .markermenu ul li:hover .submenu {
        display: block;
    } */
        .has-submenu:after {
            display: none;
        }
    }

    /* Mobile menu toggle for submenus */

    .submenu-toggle {
        display: none;
        background: none;
        border: none;
        color: #ff0000;
        font-size: 16px;
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
    }

    @media (max-width: 767px) {
        .submenu-toggle {
            display: block;
        }
        .submenu {
            display: none;
        }
        .submenu.active {
            display: block;
        }
    }

    .digitalContent {
        background: #fff url('public/campus-theme/assets/images/current-theme-img/digital-content-bg.png') no-repeat center 45px;
        border-radius: 0px;
        padding: 20px;
        text-align: center;
        height: 200px;
        box-shadow: #000 0px 0px 4px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .digitalContent h2 {
        font-size: 17px;
        color: #ff0000;
        text-shadow: #999 0px 3px 2px;
        font-family: "Poppins", sans-serif;
        margin-bottom: 10px;
    }

    .digitalContent h3 a {
        font-family: Arial;
        font-size: 15px;
        color: #ff0000;
        text-decoration: none;
        text-shadow: #999 0px 3px 2px;
    }

    /* Improved Teacher Slider */

    .teacher-slider-container {
        width: 100%;
        position: relative;
        margin-top: 10px;
        overflow: hidden;
    }

    .teacher-slider {
        display: flex;
        transition: transform 0.1s ease-in-out;
        gap: 15px;
        padding: 10px 0;
    }

    .teacher-slide {
        flex: 0 0 auto;
        width: 180px;
        text-align: center;
        background: #f9f9f9;
        border-radius: 2px;
        padding: 10px;
        box-shadow: 3px 2px 4px 3px rgb(96 125 139 / 66%);
    }

    .teacher-slide img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #004e5d;
        margin: 0 auto;
        display: block;
    }

    .teacher-slide p {
        margin: 8px 0 4px;
        font-size: 12px;
        font-weight: bold;
        color: #333;
    }

    .teacher-slide .designation {
        background: #004e5d;
        color: white;
        padding: 4px 8px;
        border-radius: 15px;
        font-size: 10px;
        margin-top: 5px;
    }
      

    /* Middle Content - SLIDER SECTION */

    .contentMiddle {
        /* order: 1; */
        width: 100%;
        background: #fff;
        padding: 10px;
        border-bottom: 1px solid #ddd;
    }

    .contentOne {
        width: 100%;
        background:red;
        padding: 10px;
    }

    #allheadCaption {
        border-bottom: 2px solid #004e5d;
        color: #000;
        background: url('public/campus-theme/assets/images/current-theme-img/caption-bg.jpg');
        padding: 8px 10px;
        font-size: 16px;
        font-weight: bold;
        text-align: center;
        font-family: 'Siyam Rupali', Arial;
        width: 100%;
    }

    .contentTwo {
        width: 100%;
        margin-top: 10px;
        border: 3px solid #dedede;
        overflow: hidden;
        position: relative;
    }

    /* SLIDER STYLES */

    .lof-slidecontent {
        position: relative;
        width: 100%;
        height: 300px;
        overflow: hidden;
    }

    .lof-main-outer {
        width: 100%;
        height: 100%;
        position: relative;
    }

    .lof-main-wapper {
        margin: 0;
        padding: 0;
        position: relative;
        width: 100%;
        height: 100%;
        display: flex;
        transition: transform 0.5s ease-in-out;
    }

    .lof-main-wapper li {
        list-style: none;
        width: 100%;
        height: 100%;
        flex-shrink: 0;
        position: relative;
    }

    .lof-main-wapper li img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    /* Slider Navigation */

    .lof-previous,
    .lof-next {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: #004e5d;
        color: white;
        border: none;
        padding: 15px 10px;
        cursor: pointer;
        z-index: 10;
        font-size: 18px;
        transition: background 0.3s;
    }

    .lof-previous:hover,
    .lof-next:hover {
        background: rgba(0, 0, 0, 0.8);
    }

    .lof-previous {
        left: 10px;
    }

    .lof-next {
        right: 10px;
    }

    /* Slider Dots */

    .slider-dots {
        position: absolute;
        bottom: 15px;
        left: 0;
        right: 0;
        display: flex;
        justify-content: center;
        gap: 8px;
        z-index: 10;
    }

    .slider-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.5);
        border: none;
        cursor: pointer;
        transition: background 0.3s;
    }

    .slider-dot.active {
        background: #004e5d;
    }

    /* Right Sidebar */

    .contentRight {
        order: 3;
        width: 100%;
        background: #e2e3e3;
        padding: 10px;
    }

    .topNews {
        width: 100%;
        background: #fff;
        margin-bottom: 10px;
    }

    #noticeHead {
        background: url('home_asset/images/caption-bg.jpg') repeat-x;
        border-bottom: 2px solid #004e5d;
        padding: 8px 12px;
        font-family: sans-serif;
        font-size: 16px;
        color: #000;
        font-weight: bold;
    }

    .noticeDivision {
        width: 100%;
        max-height: 300px;
        overflow-y: auto;
    }

    #bartable {
        width: 100%;
        border: 1px solid #004e5d;
        border-collapse: collapse;
    }

    .currentevent {
        margin: 0;
        padding: 0;
    }

    .currentevent li {
        list-style: none;
        background: #fff url('public/campus-theme/assets/images/current-theme-img/notice_icon.png') no-repeat center left;
        border-bottom: 1px dotted red;
        padding: 10px 0;
    }

    .currentevent li a {
        text-decoration: none;
        color: #000;
        display: block;
        padding: 0 0 0 40px;
        font-size: 14px;
    }

    .currentevent li a:hover {
        background: #E7E7E7;
        color: red;
    }

    #noticeDay {
        color: #17bf01;
        border-top: 1px dashed red;
        padding-top: 3px;
        display: block;
        font-size: 12px;
    }

    /* Notice Bar */

    .noticeBar {
        width: 100%;
        background: #004e5d;
        margin: 10px 0;
        padding: 5px 10px 0 10px;
    }

    .noticeBar marquee {
        color: white;
        font-family: 'Siyam Rupali', Arial;
        font-weight: bold;
    }

    .noticeBar marquee a {
        text-decoration: none;
        color: white;
        margin-right: 20px;
    }

    /* Bottom Content Sections */

    .contentBottom {
        display: flex;
        flex-direction: column;
        flex-wrap: wrap;
        width: 100%;
        background: none;
        padding: 10px;
        gap: 20px;
        justify-content: space-between;
    }

    .bottomLeft,
    .bottomRight {
        width: 100%;
        background: #fff;
        padding: 10px;
        box-shadow: #000 0px 0px 3px;
        margin-bottom: 10px;
    }

    #Beangladiscrription2 {
        font-size: 13px;
        line-height: 21px;
        color: #424242;
        text-align: justify;
        font-family: 'Siyam Rupali', Arial;
    }

    #disImage {
        float: left;
        padding: 10px;
        border-right: 2px solid #004e5d;
        margin: 0 10px 10px 0;
        width: 120px;
        height: 135px;
        object-fit: cover;
        object-position: top;
    }

    /* Services Section */

    .scServices {
        width: 100%;
        background: #004e5d;
        padding: 10px;
        display: flex;
        flex-direction: column;
        gap: 20px;
        overflow: hidden;
        /* Prevent overlapping */
        justify-content: space-between;
    }

    .bottomLeftfoot {
        width: 80%;
        background: #fff;
        padding: 10px;
        box-shadow: #999 0px 0px 5px;
        margin-bottom: 10px;
        overflow: hidden;
        /* Clear floats */
    }

    .managingBoard {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        font-size: 14px;
    }

    .managingBoard tr th {
        background: #004e5d;
        color: #ffffff;
        padding: 8px;
        text-align: left;
        font-weight: bold;
    }

    .managingBoard tr {
        border-bottom: 1px solid #fff;
    }

    .managingBoard tr td {
        background: #f1f0f0;
        color: #707070;
        padding: 8px;
    }

    .tSlider {
        width: 100%;
        margin-top: 10px;
        background: #fff;
        border-bottom: 1px solid #ddd;
        overflow: hidden;
    }

    #tScrollzone {
        height: 200px;
        background: #ecebeb;
    }

    #tScrollzone ul {
        display: flex;
        gap: 10px;
        padding: 10px;
        font-size: 12px;
        text-align: center;
    }

    #tScrollzone ul li {
        flex: 0 0 auto;
        width: 110px;
    }

    #tScrollzone ul li img {
        width: 100%;
        height: auto;
        border-radius: 50%;
    }

    /* Attendance Section */

    .TechContent {
        display: flex;
        flex-direction: column;
        background: #fff;
        border-top: 5px solid #fff;
        padding: 10px;
    }

    .contentLeftMainll {
        width: 100%;
        background: #fff;
        /* padding: 10px; */
        margin-bottom: 20px;
    }

    .otherSectionLeft {
        background: #F2F2F2;
        padding: 10px 5px;
        margin-bottom: 20px;
        border-top: 3px solid #004e5d;
        border-radius: 0px;
    }

    #noteheadText {
        background: #004e5d;
        height: 40px;
        padding: 8px 10px 10px 10px;
        display: block;
        font-family: Arial, Verdana;
        font-size: 16px;
        color: #FFF;
        font-weight: bold;
        border-radius: 0;
    }

    .linkItem {
        margin: 0px 0px 0px 15px;
        padding: 5px;
        background: #fff;
    }

    .linkItem li {
        list-style: none;
        list-style-image: url('public/campus-theme/assets/images/current-theme-img/arrow.gif');
        padding: 1px;
        border-bottom: 1px dashed #14a601;
    }

    .linkItem li:last-child {
        border-bottom: none;
    }

    .linkItem li a {
        text-decoration: none;
        font-family: Arial;
        font-size: 12px;
        color: #004e5d;
        /* padding-top: 5px; */
        display: block;
    }

    .linkItem li a:hover {
        color: #fe0101;
    }

    .contentMiddleBot {
        width: 100%;
        background: #ECECEC;
        padding: 10px;
        /* margin-bottom: 20px; */
    }

    #allheadCaptionbc {
        color: #000;
        background: url('public/campus-theme/assets/images/current-theme-img/caption-bg.jpg');
        padding: 8px 10px;
        font-size: 14px;
        font-weight: bold;
        text-align: center;
        font-family: 'Siyam Rupali', Arial;
    }

    .footcontentMiddle {
        display: flex;
        flex-direction: column;
        gap: 20px;
        margin-top: 10px;
    }

    .dpartmnt,
    .dpartmntf {
        width: 100%;
        background: #fff;
        padding: 15px;
        border: 2px solid #004e5d;
        /* box-shadow: #004e5d 0px 2.5px 0px; */
        margin-bottom: 15px;
    }

    .dpartmnt table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        color: #000;
        margin-top: 10px;
    }

    .dpartmnt table tr {
        border: 1px solid #004e5d;
    }

    .dpartmnt table tr th {
        color: #ffffff;
        font-size: 14px;
        padding: 5px;
        text-align: left;
        background: #004e5d;
    }

    .dpartmnt table tr td {
        padding: 3px;
    }

    #departMentCaption6,
    #departMentCaption01 {
        background: url('public/campus-theme/assets/images/current-theme-img/tradeicon6.png') no-repeat 15px 10px;
        padding: 20px 0px 0px 80px;
        height: 40px;
        display: block;
        font-family: Arial, Verdana;
        font-size: 13px;
        color: #004e5d;
        font-weight: bold;
        text-decoration: none;
        line-height: 18px;
    }

    #departMentCaption01 {
        background: url('public/campus-theme/assets/images/current-theme-img/tradeicon0.png') no-repeat 15px 10px;
        color: #004e5d;
    }

    #click {
        text-decoration: none;
        display: block;
        text-align: center;
        margin-top: 10px;
    }

    #click img {
        width: 90px;
        margin: 10px auto;
    }

    .dpartmntf {
        background: #fff url('public/campus-theme/assets/images/current-theme-img/imagedddds.jpg') no-repeat top center;
        text-align: center;
        padding: 20px;
    }

    .dpartmntf h3 {
        font-size: 17px;
        color: #fff;
        /* padding: 10px 0px; */
        font-family: Arial;
        text-shadow: #000 0px 1px 0px;
        font-weight: bold;
    }

    .dpartmntf h2 {
        font-size: 33px;
        color: #000;
        /* padding: 10px 0px; */
        font-family: Arial;
        text-shadow: #fff 0px 1px 0px;
        font-weight: bold;
    }

    .dpartmntf h4 {
        font-size: 20px;
        color: #d52d2b;
        /* padding: 10px 0px; */
        font-family: Arial;
        text-shadow: #fff 0px 1px 0px;
        font-weight: bold;
    }

    .dpartmntf p {
        font-size: 12px;
        color: #6c6d6d;
        text-align: center;
        line-height: 20px;
        margin-top: 35px;
    }

    .studentHolder {
        width: 100%;
        background: #D8D8D8;
        padding: 10px;
        /* border-radius: 10px; */
    }

    .otherSection {
        background: #F2F2F2;
        padding: 10px;
        /* margin-bottom: 20px; */
        border-top: 3px solid #004e5d;
        /* border-radius: 10px; */
    }

    .linkItemStu {
        margin: 0px 0px 0px 13px;
        padding: 5px;
        background: none;
    }

    .linkItemStu li {
        list-style: none outside url('public/campus-theme/assets/images/current-theme-img/arrow.gif');
        padding: 0px 0px 6px;
        border-bottom: 1px dotted #14A601;
    }

    .linkItemStu li a {
        text-decoration: none;
        font-family: Arial;
        font-size: 13px;
        color: #004e5d;
    }

    .linkItemStu li a:hover {
        color: #ff0000;
    }

    .hitC {
        height: auto;
        width: 100%;
        margin-bottom: 20px;
    }

    .buttonc {
        color: #ffffff;
        background-color: #004e5d;
        font-size: 19px;
        border: 3px solid #004e5d;
        padding: 15px 10px;
        cursor: pointer;
        text-align: center;
        /* border-radius: 15px; */
        font-family: fantasy;
        width: 100%;
    }

    .buttonc:hover {
        color: #2d63c8;
        background-color: #ffffff;
    }

    /* Results Section */

    .contentBottomResults {
        display: flex;
        flex-direction: column;
        width: 100%;
        background: none;
        padding: 10px;
        gap: 20px;
    }

    #allheadCaptionb {
        color: #000;
        background: url('public/campus-theme/assets/images/current-theme-img/caption-bg.jpg');
        padding: 8px 10px;
        font-size: 14px;
        font-weight: bold;
        text-align: center;
        font-family: 'Siyam Rupali', Arial;
    }

    .bottomLeft table,
    .bottomRight table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .bottomLeft table tr,
    .bottomRight table tr {
        border: 1px solid #ddd;
    }

    .bottomLeft table tr th,
    .bottomRight table tr th {
        padding: 4px;
        font-weight: bold;
        color: #004e5d;
        background: #f0f0f0;
    }

    .bottomLeft table tr td,
    .bottomRight table tr td {
        border: 1px solid #ddd;
        text-align: center;
        padding: 3px;
    }

    .singledown {
        height: 75px;
        /* margin: 10px 0px; */
        border: 1px solid #004e5d;
        border-radius: 5px;
        background: #fff;
        display: flex;
        align-items: center;
        padding: 5px;
        width: 48%;
    }

    .singledown img {
        float: left;
        padding-right: 10px;
        margin-left: 5px;
        height: 40px;
    }

    .singledown h2 {
        margin-left: 10px;
    }

    .singledown h2 a {
        font-family: Arial;
        font-size: 14px;
        color: #585858;
        text-decoration: none;
        text-transform: uppercase;
        display: block;
        font-weight: 600;
    }

    .singledown h2 a:hover {
        color: #ff0000;
    }

    /* Footer Area */

    .prefooterArea {
        border-top: 5px solid #0a0c0c;
        background: #004e5d;
        padding: 20px 20px 0;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .footerLeft,
    .footerMid,
    .footerRight {
        width: 100%;
    }

    .medireshare h2,
    .footerMid h2 {
        font-family: Arial;
        font-size: 16px;
        color: #FFF;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .medireshare a img {
        margin: 5px;
        opacity: 0.8;
    }

    .medireshare a img:hover {
        opacity: 1;
    }

    #bodylowerRightPan {
        width: 100%;
        margin-bottom: 20px;
    }

    #bodylowerRightPan ul {
        width: 100%;
        background: none;
        color: #fff;
    }

    #bodylowerRightPan ul li {
        width: 100%;
        height: auto;
        border-bottom: 1px solid #887B53;
        padding: 5px 0;
    }

    #bodylowerRightPan ul li a {
        width: 100%;
        background: url('public/campus-theme/assets/images/current-theme-img/arrow4.gif') 8px 6px no-repeat;
        color: #fff;
        text-decoration: none;
        padding: 0 0 0 20px;
        font-family: Arial;
        font-size: 13px;
        display: block;
    }

    .footerArea {
        height: auto;
        background: #000;
        padding: 10px;
        text-align: center;
        color: #cdcccc;
        font-size: 13px;
    }

    .footerArea h2 {
        font-size: 14px;
    }

    .footerArea h2 a {
        color: yellow;
        text-decoration: none;
        font-size: 15px;
    }

    span#fDetails {
        color: #efe35a;
    }

    ul.linktypes.clearfix {
        color: #fff;
        font-size: 14px;
        margin: 20px 0;
    }

    /* Mobile Menu Toggle */

    .mobile-menu-toggle {
        display: none;
        background: #004e5d;
        color: white;
        border: none;
        padding: 10px 0;
        width: 100%;
        text-align: center;
        font-size: 16px;
        cursor: pointer;
    }

    @media (max-width: 767px) {
        .mobile-menu-toggle {
            display: block;
            width: 20%;
            text-align: end;
        }
        .menuRight {
            display: flex;
            align-items: center;
            padding: 0 10px;
        }
        .info-link-top {
            width: 80%;
            justify-content: flex-start;
        }
        audio {
            width: 100%;
        }
        .banerZone img {
            height: 100px;
            object-fit: cover;
        }
        .leftActop {
            height: 320px !important;
        }
        .hitC {
            height: auto;
        }
        .bottomRight {
            flex-direction: column;
        }
        .singledown {
            width: 100%;
        }
    }

    /* Media Queries for Larger Screens */

    @media (min-width: 768px) {
        .footerArea {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .menuSection {
            flex-wrap: nowrap;
        }
        .menuLeft {
            margin-bottom: 0;
            width: auto;
        }
        .menuRight {
            width: auto;
        }
        .topHolder {
            flex-direction: row;
        }
        .contentLeftMain {
            order: 1;
            width: 200px;
        }
        .contentMiddle {
            order: 2;
            width: 620px;
        }
        .contentRight {
            order: 3;
            width: 270px;
        }
        .contentBottom {
            flex-direction: row;
        }
        .bottomLeft,
        .bottomRight {
            width: 49%;
        }
        .scServices {
            flex-direction: row;
        }
        .bottomLeftfoot {
            width: 49%;
        }
        .TechContent {
            flex-direction: row;
        }
        .contentLeftMainll {
            width: 200px;
            margin-right: 10px;
        }
        .contentMiddleBot {
            width: 620px;
            margin-right: 10px;
        }
        .studentHolder {
            width: 210px;
        }
        .footcontentMiddle {
            flex-direction: row;
        }
        .dpartmntf {
            width: 100%;
        }
        .dpartmnt {
            width: 100%;
        }
        .contentBottomResults {
            flex-direction: row;
        }
        .prefooterArea {
            flex-direction: row;
        }
        .footerRight {
            width: 22%;
        }
        .footerMid {
            width: 56%;
        }
        .footerLeft {
            width: 22%;
        }
        #bodylowerRightPan {
            display: flex;
        }
        /* Larger slider for desktop */
        .lof-slidecontent {
            height: 350px;
        }
    }

    @media (min-width: 992px) {
        .wrapperSection {
            width: 1100px;
        }
        .lof-slidecontent {
            height: 400px;
        }
    }

    /* Print Styles */

    @media print {
        .menuSection,
        .prefooterArea,
        .footerArea,
        .noticeBar,
        .digitalContent {
            display: none;
        }
        body {
            background: white;
            color: black;
        }
        .wrapperSection {
            border: none;
            box-shadow: none;
            width: 100%;
        }
    }

    .hajira-holder {
        width: 100%;
    }

    .bottomRight {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
    }

    .newsboard.clearfix .currentevent.clearfix marquee {
        height: 215px;
    }

    .desktop-logo {
        display: block;
        max-width: 1080px;
        max-height: 195px;
    }

    .mobile-logo {
        display: none !important;
    }

    @media (max-width: 767px) {
        .desktop-logo {
            display: none !important;
        }
        .mobile-logo {
            display: block !important;
        }
        .prefooterArea {
            padding: 20px;
        }
    }

    @media (min-width: 900px) {
        #bodylowerRightPan ul {
            display: flex;
            flex-wrap: wrap;
        }
        #bodylowerRightPan ul li {
            width: 50%;
        }
    }
</style>

<style>
    .extra-bottom.bottomRight {
        width: 100%;
    }

    .extra-singledown.singledown.clearfix {
        width: 15.5%;
        border: 2px solid #004e5d;
    }

    .extra-singledown.singledown.clearfix:hover {
        background: #004e5d;
        border-color: #45b6cb;
    }

    .extra-singledown.singledown.clearfix:hover h2 a {
        color: #fff;
    }

    .extra-singledown.singledown.clearfix img {
        border-radius: 50%;
        width: 50px;
        height: 50px;
        padding-right: 0px;
        margin-left: 0px;
        object-fit: cover;
        object-position: top;
    }

    @media (max-width: 767px) {
        .extra-singledown.singledown.clearfix {
            width: 47%;
            flex-direction: column;
            row-gap: 10px;
            height: auto;
        }
        .bottomRight {
            row-gap: 20px;
            flex-direction: row;
        }
        .extra-singledown.singledown.clearfix h2 a {
            font-size: 11px;
        }
    }
</style>
<script>
    // Mobile menu toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
        const menuToggle = document.querySelector('.mobile-menu-toggle');
        const menuSections = document.querySelectorAll('.quickSection');
        let isOpen = false;

        function applyDisplay() {
            const isMobile = window.innerWidth < 768;
            menuSections.forEach(section => {
                section.style.display = isMobile ? (isOpen ? 'block' : 'none') : 'block';
            });
        }

        if (menuToggle) {
            menuToggle.addEventListener('click', () => {
                isOpen = !isOpen;
                applyDisplay();
            });

            window.addEventListener('resize', applyDisplay);
            applyDisplay(); // initial
        }
    });
    // Submenu functionality for mobile
    document.addEventListener('DOMContentLoaded', function() {
        const submenuToggles = document.querySelectorAll('.submenu-toggle');

        submenuToggles.forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const submenu = this.parentElement.nextElementSibling;
                submenu.classList.toggle('active');

                // Rotate arrow
                this.textContent = this.textContent === '▼' ? '▲' : '▼';
            });
        });

        // Close submenus when clicking outside
        document.addEventListener('click', function() {
            document.querySelectorAll('.submenu').forEach(menu => {
                menu.classList.remove('active');
            });
            document.querySelectorAll('.submenu-toggle').forEach(toggle => {
                toggle.textContent = '▼';
            });
        });

        // Prevent submenu from closing when clicking inside
        document.querySelectorAll('.submenu').forEach(menu => {
            menu.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        });
    });
</script>  




<!-----------------end------Institute-photo-hearmaster-->
 <main class="py-4">
            @yield('content')
        </main>




 <main class="py-4">
          
        </main>







   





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