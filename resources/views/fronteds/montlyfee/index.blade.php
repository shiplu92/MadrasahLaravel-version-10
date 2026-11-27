<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1, minimal-ui, viewport-fit=cover">
    <meta name="theme-color" content="#2196f3">
    <meta name="author" content="Spate Initiative Limited" />
    <meta name="keywords" content="school college management system, school college management software, school college management system bd, school college management system bangladesh, school college management software in bd, school college management software bd, school college management software bangladesh, best school college management system in bangladesh, best school college management software, national university college management software, cloud based school college software, school college ERP"
    />
    <meta name="robots" content="index,allow" />
    <meta name="description" content="School360 is the best school college management software in Bangladesh. It's cloud based school, college management software developed by Spate Initiative Limited." />
    <meta property="og:title" content="School360 App - Best Education Management Application" />
    <meta property="og:description" content="School360 App - Best Education Management Application" />
    <meta property="og:image" content="images/organization-image.png" />
    <meta name="format-detection" content="telephone=no">

    <!-- Favicons Icon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('public/core_media-1')}}/mobile_app/images/favicon-up.png" />

    <!-- Title -->
    <title>School - Fees Payment</title>

    <!-- PWA Version -->
    <link rel="manifest" href="{{asset('public/core_media-1')}}/mobile_app/manifest.json">

    <!-- Stylesheets -->
    <link rel="stylesheet" type="text/css" href="{{asset('public/core_media-1')}}/mobile_app/css/style.css">
    <link rel="stylesheet" href="{{asset('public/core_media-1')}}/mobile_app/vendor/swiper/swiper-bundle.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet">




  <link rel="stylesheet" type="text/css" href="{{ asset('public/shiplu/plugins/toastr/toastr.css') }}">




    <style>
        .yearDropDownShowHide {
            display: revert;
        }

        .div_current_semester {
            display: none;
        }

        .div_term_list {
            display: none;
        }
    </style>


</head>

<body>
    <div class="page-wraper">


        <!-- Header -->
        <header class="header transparent">
            <div class="main-bar">
                <div class="container">
                    <div class="header-content">
                        <div class="left-content">
                            <a href="javascript:void(0);" class="menu-toggler">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path opacity="0.4" d="M16.0755 2H19.4615C20.8637 2 22 3.14585 22 4.55996V7.97452C22 9.38864 20.8637 10.5345 19.4615 10.5345H16.0755C14.6732 10.5345 13.537 9.38864 13.537 7.97452V4.55996C13.537 3.14585 14.6732 2 16.0755 2Z" fill="#a19fa8"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M4.53852 2H7.92449C9.32676 2 10.463 3.14585 10.463 4.55996V7.97452C10.463 9.38864 9.32676 10.5345 7.92449 10.5345H4.53852C3.13626 10.5345 2 9.38864 2 7.97452V4.55996C2 3.14585 3.13626 2 4.53852 2ZM4.53852 13.4655H7.92449C9.32676 13.4655 10.463 14.6114 10.463 16.0255V19.44C10.463 20.8532 9.32676 22 7.92449 22H4.53852C3.13626 22 2 20.8532 2 19.44V16.0255C2 14.6114 3.13626 13.4655 4.53852 13.4655ZM19.4615 13.4655H16.0755C14.6732 13.4655 13.537 14.6114 13.537 16.0255V19.44C13.537 20.8532 14.6732 22 16.0755 22H19.4615C20.8637 22 22 20.8532 22 19.44V16.0255C22 14.6114 20.8637 13.4655 19.4615 13.4655Z" fill="#a19fa8"/>
                                </svg>
                            </a>
                        </div>
                        <div class="mid-content">
                        </div>
                        <div class="right-content">
                            <a href="javascript:void(0);" class="theme-color" data-bs-toggle="offcanvas" data-bs-target="#offcanvasBottom" aria-controls="offcanvasBottom">
                                <svg class="color-plate" enable-background="new 0 0 512.214 512.214" height="24" viewBox="0 0 512.214 512.214" width="24" xmlns="http://www.w3.org/2000/svg"><g id="Color_Palette_1_"><g><path d="m247.523 512.214c-1.552 0-3.111-.04-4.68-.12-18.018-.919-36.245-3.725-54.178-8.339-92.826-23.89-161.982-96.467-182.181-189.601-9.88-45.557-8.432-90.341 4.304-133.109 23.822-80.001 86.489-145.327 170.276-170.276 42.766-12.735 87.55-14.183 133.108-4.303 93.122 20.195 165.672 89.343 189.565 182.18 4.615 17.933 7.421 36.161 8.339 54.177 1.854 36.362-17.939 68.259-51.657 83.242-34.298 15.243-73.443 8.112-99.723-18.167-15.537-15.538-37.242-15.538-52.779 0-15.611 15.597-15.676 37.153-.007 52.811.003.002.004.004.006.006 26.278 26.278 33.41 65.42 18.168 99.721-14.337 32.263-44.159 51.778-78.561 51.778zm7.237-472.209c-57.565 0-111.211 21.694-152.127 62.61-52.797 52.797-73.594 126.81-57.058 203.062 16.995 78.361 75.644 139.417 153.059 159.341 15.342 3.948 30.9 6.347 46.245 7.129 19.745 1.012 36.427-9.444 44.651-27.953 6.736-15.161 7.675-37.622-9.898-55.194-31.279-31.26-31.212-78.199.007-109.391 31.161-31.163 78.172-31.165 109.343.006 17.572 17.573 40.033 16.634 55.194 9.898 18.509-8.225 28.959-24.917 27.953-44.652-.782-15.344-3.181-30.902-7.13-46.244-23.476-91.222-104.657-158.612-210.239-158.612z"/></g><g><path d="m156.197 396.178c-33.084 0-60-26.916-60-60s26.916-60 60-60 60 26.916 60 60-26.916 60-60 60zm0-80c-11.028 0-20 8.972-20 20s8.972 20 20 20 20-8.972 20-20-8.972-20-20-20z"/></g><g><path d="m156.197 236.179c-33.084 0-60-26.916-60-60s26.916-60 60-60 60 26.916 60 60-26.916 60-60 60zm0-80c-11.028 0-20 8.972-20 20s8.972 20 20 20 20-8.972 20-20-8.972-20-20-20z"/></g><g><path d="m316.197 216.179c-33.084 0-60-26.916-60-60s26.916-60 60-60 60 26.916 60 60-26.916 60-60 60zm0-80c-11.028 0-20 8.972-20 20s8.972 20 20 20 20-8.972 20-20-8.972-20-20-20z"/></g></g></svg>
                            </a>
                            <a href="javascript:void(0);" class="theme-btn">
                                <svg class="dark" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"   stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                                </svg> 
                            <svg class="light" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- Header End -->

        <!-- Preloader -->
        <div id="preloader">
            <div class="spinner"></div>
        </div>
        <!-- Preloader end-->

        <!-- Sidebar -->

@include('fronteds.montlyfee.sidebar')



        <!-- Sidebar End -->



        <!-- Banner -->
        <div class="banner-wrapper author-notification">
            <div class="container inner-wrapper">
                <div class="dz-info">
                    <h6 class="name mb-0">Poraikhali Madrasah School</h6>
                    <span>Institute ID : 98648753 </span>

                    <br><span><b>Year: {{date('y')}}</b></span>
                </div>
                <div class="dz-media media-45 rounded-circle">
                    <img src="{{asset('public')}}/logo.png" alt="School Logo">
                </div>
            </div>
        </div>
        <!-- Banner End -->

        <!-- Page Content -->
        <div class="page-content">

            <div class="content-inner pt-0">



                <div class="container fb">
                    <div class="dashboard-area">

                        <!-- Profile -->

                        <div class="container profile-area" style="margin-bottom: -15px !important;">

                            <div class="profile">
                                <div class="media media-100">
                                    <img style="background-color: #FFFFFF !important;" src="
                                   {{asset('public')}}/logo.png" alt="Logo" />
                                </div>
                            </div>

                        </div>
                        <!-- End Profile -->






                        <script>
                            function verifyStudentCode() {
                                var student_code = document.getElementById("student_code").value;
                                var year = document.getElementById("year").value;
                                var term_id = document.getElementById("term_id").value;
                                var verify_type = document.getElementById("verify_type").value;
                                var error = 0;
                                if (verify_type == 'P') {
                                    var password = document.getElementById("txt_password").value;
                                    if (password == '') {
                                        error++;
                                        //alert("Please input Password Information");
                                        var msg = "Please input Password Information";
                                        errorSaveUpdateAlertAnimation(msg);
                                    }
                                } else {
                                    var mobile = document.getElementById("mobile").value;
                                    if (mobile == '') {
                                        error++;
                                        //alert("Please input Mobile Information");
                                        var msg = "Please input Mobile Information";
                                        errorSaveUpdateAlertAnimation(msg);
                                    }
                                }
                                if (student_code == '' || year == '' || term_id == '') {
                                    error++;
                                    //alert("Please input all valid Information");
                                    var msg = "Please input all valid Information";
                                    errorSaveUpdateAlertAnimation(msg);
                                }
                                document.getElementById("payment_sheet_div").innerHTML = "";
                                if (error == 0) {
                                    if (window.XMLHttpRequest) {
                                        xmlhttp = new XMLHttpRequest();
                                    } else {
                                        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
                                    }
                                    xmlhttp.onreadystatechange = function() {
                                        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {

                                            if (xmlhttp.responseText == '0') {
                                                //alert("Student Not Found");
                                                var msg = "Student Not Found";
                                                errorSaveUpdateAlertAnimation(msg);
                                            } else if (xmlhttp.responseText == '1') {
                                                //alert("Student Password do not match");
                                                var msg = "Student Password do not match";
                                                errorSaveUpdateAlertAnimation(msg);
                                            } else if (xmlhttp.responseText == '2') {
                                                //alert("Student Mobile Number do not match");
                                                var msg = "Student Mobile Number do not match";
                                                errorSaveUpdateAlertAnimation(msg);
                                            } else if (xmlhttp.responseText == '3') {
                                                //alert("Online payment gateway error found ! Please contact your institute");
                                                var msg = "Online payment gateway error found ! Please contact your institute";
                                                errorSaveUpdateAlertAnimation(msg);
                                            } else if (xmlhttp.responseText == '4') {
                                                //alert("Fees Paid History Not Found");
                                                var msg = "Fees Paid History Not Found";
                                                errorSaveUpdateAlertAnimation(msg);
                                            } else {
                                                document.getElementById("payment_sheet_div").innerHTML = xmlhttp.responseText;
                                            }
                                        }
                                    }
                                    xmlhttp.open("GET", "https://portal.tpcs.com.bd/osp/getPaymentFeesHistory?student_code=" + student_code + "&&verify_type=" + verify_type + "&&year=" + year + "&&password=" + password + "&&mobile=" + mobile + "&&term_id=" + term_id, true);
                                    xmlhttp.send();
                                }
                            }

                            function divHideShowOnverifyType() {
                                var verify_type = document.getElementById("verify_type").value;
                                if (verify_type == 'P') {
                                    document.getElementById("div_password").style.display = "block";
                                    document.getElementById("div_mobile").style.display = "none";
                                    document.getElementById("txt_password").required = true;
                                    document.getElementById("mobile").required = false;
                                } else {
                                    document.getElementById("div_mobile").style.display = "block";
                                    document.getElementById("div_password").style.display = "none";
                                    document.getElementById("mobile").required = true;
                                    document.getElementById("txt_password").required = false;
                                }
                            }
                            window.addEventListener('load', function() {
                                divHideShowOnverifyType();
                            });
                        </script>


@include('fronteds.montlyfee.input')


                      




                        <!-- End Form -->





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

                    </div>
                </div>




            </div>

        </div>
        <!-- Page Content End-->



        <!-- Menubar & Theme Color Settings -->


        <!-- Menubar -->
        <div class="menubar-area">
            <div class="toolbar-inner menubar-nav">
                <a href="https://portal.tpcs.com.bd/login/student" class="nav-link">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9.14373 20.7821V17.7152C9.14372 16.9381 9.77567 16.3067 10.5584 16.3018H13.4326C14.2189 16.3018 14.8563 16.9346 14.8563 17.7152V20.7732C14.8562 21.4473 15.404 21.9951 16.0829 22H18.0438C18.9596 22.0023 19.8388 21.6428 20.4872 21.0007C21.1356 20.3586 21.5 19.4868 21.5 18.5775V9.86585C21.5 9.13139 21.1721 8.43471 20.6046 7.9635L13.943 2.67427C12.7785 1.74912 11.1154 1.77901 9.98539 2.74538L3.46701 7.9635C2.87274 8.42082 2.51755 9.11956 2.5 9.86585V18.5686C2.5 20.4637 4.04738 22 5.95617 22H7.87229C8.19917 22.0023 8.51349 21.8751 8.74547 21.6464C8.97746 21.4178 9.10793 21.1067 9.10792 20.7821H9.14373Z" fill="#130F26"/>
            </svg>
                    </a>



                <a href="https://portal.tpcs.com.bd/student_guardian_panels/get_all_notice" class="nav-link">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-bell" viewBox="0 0 16 16">
                <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2M8 1.918l-.797.161A4 4 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4 4 0 0 0-3.203-3.92zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5 5 0 0 1 13 6c0 .88.32 4.2 1.22 6" fill="#a19fa8"/>
            </svg>
    
        </a>

                <a href="javascript:void(0);" class="menu-toggler  active">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path opacity="0.4" d="M16.0755 2H19.4615C20.8637 2 22 3.14585 22 4.55996V7.97452C22 9.38864 20.8637 10.5345 19.4615 10.5345H16.0755C14.6732 10.5345 13.537 9.38864 13.537 7.97452V4.55996C13.537 3.14585 14.6732 2 16.0755 2Z" fill="#a19fa8"/>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M4.53852 2H7.92449C9.32676 2 10.463 3.14585 10.463 4.55996V7.97452C10.463 9.38864 9.32676 10.5345 7.92449 10.5345H4.53852C3.13626 10.5345 2 9.38864 2 7.97452V4.55996C2 3.14585 3.13626 2 4.53852 2ZM4.53852 13.4655H7.92449C9.32676 13.4655 10.463 14.6114 10.463 16.0255V19.44C10.463 20.8532 9.32676 22 7.92449 22H4.53852C3.13626 22 2 20.8532 2 19.44V16.0255C2 14.6114 3.13626 13.4655 4.53852 13.4655ZM19.4615 13.4655H16.0755C14.6732 13.4655 13.537 14.6114 13.537 16.0255V19.44C13.537 20.8532 14.6732 22 16.0755 22H19.4615C20.8637 22 22 20.8532 22 19.44V16.0255C22 14.6114 20.8637 13.4655 19.4615 13.4655Z" fill="#a19fa8"/>
            </svg>
        </a>


            </div>
        </div>
        <!-- Menubar -->

        <!-- Theme Color Settings -->
        <div class="offcanvas offcanvas-bottom" tabindex="-1" id="offcanvasBottom">
            <div class="offcanvas-body small">
                <ul class="theme-color-settings">
                    <li>
                        <input class="filled-in" id="primary_color_8" name="theme_color" type="radio" value="color-primary" />
                        <label for="primary_color_8"></label>
                        <span>Default</span>
                    </li>
                    <li>
                        <input class="filled-in" id="primary_color_2" name="theme_color" type="radio" value="color-green" />
                        <label for="primary_color_2"></label>
                        <span>Green</span>
                    </li>
                    <li>
                        <input class="filled-in" id="primary_color_3" name="theme_color" type="radio" value="color-blue" />
                        <label for="primary_color_3"></label>
                        <span>Blue</span>
                    </li>
                    <li>
                        <input class="filled-in" id="primary_color_4" name="theme_color" type="radio" value="color-pink" />
                        <label for="primary_color_4"></label>
                        <span>Pink</span>
                    </li>
                    <li>
                        <input class="filled-in" id="primary_color_5" name="theme_color" type="radio" value="color-yellow" />
                        <label for="primary_color_5"></label>
                        <span>Yellow</span>
                    </li>
                    <li>
                        <input class="filled-in" id="primary_color_6" name="theme_color" type="radio" value="color-orange" />
                        <label for="primary_color_6"></label>
                        <span>Orange</span>
                    </li>
                    <li>
                        <input class="filled-in" id="primary_color_7" name="theme_color" type="radio" value="color-purple" />
                        <label for="primary_color_7"></label>
                        <span>Purple</span>
                    </li>
                    <li>
                        <input class="filled-in" id="primary_color_1" name="theme_color" type="radio" value="color-red" />
                        <label for="primary_color_1"></label>
                        <span>Red</span>
                    </li>
                    <li>
                        <input class="filled-in" id="primary_color_9" name="theme_color" type="radio" value="color-lightblue" />
                        <label for="primary_color_9"></label>
                        <span>Lightblue</span>
                    </li>
                    <li>
                        <input class="filled-in" id="primary_color_10" name="theme_color" type="radio" value="color-teal" />
                        <label for="primary_color_10"></label>
                        <span>Teal</span>
                    </li>
                    <li>
                        <input class="filled-in" id="primary_color_11" name="theme_color" type="radio" value="color-lime" />
                        <label for="primary_color_11"></label>
                        <span>Lime</span>
                    </li>
                    <li>
                        <input class="filled-in" id="primary_color_12" name="theme_color" type="radio" value="color-deeporange" />
                        <label for="primary_color_12"></label>
                        <span>Deeporange</span>
                    </li>
                </ul>
            </div>
        </div>
        <!-- Theme Color Settings End -->
        <!-- End Menubar & Theme Color Settings -->



    </div>
    <!--**********************************
        Scripts
    ***********************************-->
    <script src="{{asset('public/core_media-1')}}/mobile_app/js/jquery.js"></script>
    <script src="{{asset('public/core_media-1')}}/mobile_app/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('public/core_media-1')}}/mobile_app/js/settings.js"></script>
    <script src="{{asset('public/core_media-1')}}/mobile_app/js/custom.js"></script>
    <script src="{{asset('public/core_media-1')}}/mobile_app/js/dz.carousel.js"></script>
    <!-- Swiper -->
    <script src="{{asset('public/core_media-1')}}/mobile_app/vendor/swiper/swiper-bundle.min.js"></script>
    <!-- Swiper -->

    <!-- sweetalert2 -->
    <script src="{{asset('public/core_media-1')}}/mobile_app/js/sweetalert2.all.min.js"></script> 



<script type="text/javascript" src="{{ asset('public/shiplu/plugins/toastr/toastr.min.js') }}"></script>
<script src="{{ asset('public/shiplu/plugins/sweetalert/sweetalert.min.js') }}"></script>


    <script>
        function saveUpdateAlertAnimation() {
            Swal.fire({
                title: "Congrats!",
                text: "Save Successfully",
                imageUrl: "{{asset('public/core_media-1')}}/mobile_app/images/animation/Success.gif",
                imageWidth: 200,
                imageHeight: 200,
                imageAlt: "Success",
            });
        }

        function errorSaveUpdateAlertAnimation(msg = '') {
            Swal.fire({
                title: "Sorry!",
                text: msg,
                imageUrl: "https://portal.tpcs.com.bd/core_media/mobile_app/images/animation/error.gif",
                imageWidth: 120,
                imageHeight: 120,
                imageAlt: "error",
            });
        }
    </script>
    <!-- sweetalert2 -->

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-XJ0JYSSQ3M"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-XJ0JYSSQ3M');
    </script>


    <script defer src="https://static.cloudflareinsights.com/beacon.min.js/v8c78df7c7c0f484497ecbca7046644da1771523124516" integrity="sha512-8DS7rgIrAmghBFwoOTujcf6D9rXvH8xm8JQ1Ja01h9QX8EzXldiszufYa4IFfKdLUKTTrnSFXLDkUEOTrZQ8Qg==" data-cf-beacon='{"version":"2024.11.0","token":"b079d04f9f304b2f8281387df8da78c4","r":1,"server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}'
        crossorigin="anonymous"></script>
</body>

</html>