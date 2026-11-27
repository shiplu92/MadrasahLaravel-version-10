
@extends('layouts.app')

@section('content')



@include('layouts.frontend.news')


<!-----------------------Institute-photo-hearmaster-->

    <div class="container">
        <div class="row" style="margin-left: 0px;background:#f5f5f5;margin-right:0px;">
            <div class="col-lg-9" style="display:grid;margin-bottom:0px;margin-top:0px;padding:0px;">
                <div class="ssbox">
                       <div class="contentMiddle">
                <div class="contentOne">
                    <h2 id="allheadCaption">প্রতিষ্ঠান এর ছবি</h2>
                </div>
                <div class="contentTwo">
                    <div id="container">
                        <div id="lofslidecontent45" class="lof-slidecontent">
                            <div class="lof-main-outer">
                                <button class="lof-previous">❮</button>
                               
                                <ul class="lof-main-wapper" style="transform: translateX(-100%);">
                                     @foreach($instit as $key=>$row)
                                    <li>

                                       <img src="{{asset('public/institutePhoto/'.$row->image)}}"



                                         alt="{{$row->name}}">

                                    </li>



                                          <li>

                                       <img src="{{asset('public/institutePhoto/'.$row->image)}}"



                                         alt="{{$row->name}}">

                                    </li>









                                       <li>

                                       <img src="{{asset('public/institutePhoto/'.$row->image)}}"



                                         alt="{{$row->name}}">

                                    </li>


 @endforeach

                                
                                 
                                </ul>

                                    

                                <button class="lof-next">❯</button>
                                <div class="slider-dots">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>








            <style>
                .sbox p {
                    padding-top: 5px !important;
                }
            </style>
            <div class="col-lg-3" style="display:grid;margin-bottom:0px;margin-top:0px;text-align: justify;">
                <div class="sbox">
                    <h5 style="border-bottom: 2px solid #ccc;padding-bottom: 8px;">
                       Software Developer </h5>
                    <p align="center">
                        <img src="public/job.jpg" style="width:auto;height:150px;border-radius: 10%;
border: 5px solid #fff;
box-shadow: 0 3px 3px rgba(0, 0, 0, .1);" />
                    </p>
                    <strong style="color: #772b91;text-decoration: underline;">
                  Shiplu Khandaker              </strong><br />


                    <!--  -->

                    <!-- <a href="https://tpcs.com.bd/homes/getHeadteacherMessage" style="color: #FFFFFF;padding:.25rem .5rem;float: right;background-color: #6c757d;font-size: .875rem;
    line-height: 1.5;
    border-radius: .2rem;">আরও পড়ুন</a> -->
                    <p align="right" style="margin-top: -50px;"><br /><a href="{{url('/')}}" class="btn btn-sm btn-secondary">আরও পড়ুন</a></p>

                </div>
            </div>
        </div>
    </div>



    <style>
        .image_index {
            width: 100%;
            height: 250px;
            border-radius: 3%;
        }

        .header_notice {
            background-image: url(https://school360.bd/ADW/core_media/website/assets/img/emergency/bg_notice_board.png);
            background-repeat: no-repeat;
            padding: 0px 0 20px 85px;
            margin-bottom: 10px;
        }
    </style>



  


















    <style>
        .image_index {
            width: 100%;
            height: 250px;
            border-radius: 3%;
        }

        .header_notice {
            background-image: url(public/school360.bd/ADW/core_media/website/assets/img/emergency/notices.jpg);
            background-repeat: no-repeat;
            padding: 0px 0 20px 85px;
            margin-bottom: 10px;
        }
    </style>




    <section id="contact" class="contact" style="padding-top:35px;padding-bottom:0px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-4 d-flex align-items-stretch" data-aos="fade-up">
                    <div class="info-box">
                        <h3>বিজ্ঞপ্তি</h3>
                         <ul class="currentevent clearfix">
                                                <marquee direction="up" scrollamount="2">
                                                  @foreach($notice as $key=>$row)


    




        <a href="{{route('down.not',$row->image)}}" target="_blank" style="color:red;">
                                                            {{$row->name}}




    </a>
</td>
@endforeach
                                                </marquee>


                                            </ul>
    

                        <p align="right"><br /><a href="{{route('AllNot.ices')}}" class="btn btn-sm btn-secondary"> আরও পড়ুন</a></p>
                    </div>
                </div>










 @foreach($techr as $key=>$row)

                <div class="col-lg-4 d-flex align-items-stretch" data-aos="fade-up">
                   
                    <div class="info-box" style="text-align: center;">
                        <h3>
                            {{$row->name}}</h3>
                        <p align="center"><img class=" image_index" src=" {{asset('public/principal/'.$row->image)}}" /></p>
                        <strong>
                      {{$row->postion}}



                                        </strong><br />
                        <p>
                            <!--  -->
                        </p>
                        <p align="right"><br /><a href="{{route('viewtecher',$row->id)}}" class="btn btn-sm btn-secondary">আরও পড়ুন</a></p>
                    </div>
                      


                </div>
   @endforeach





 @foreach($vic as $key=>$row)

                <div class="col-lg-4 d-flex align-items-stretch" data-aos="fade-up">
                   
                    <div class="info-box" style="text-align: center;">
                        <h3>
                            {{$row->name}}</h3>
                        <p align="center"><img class=" image_index" src=" {{asset('public/principal/'.$row->image)}}" /></p>
                        <strong>
                      {{$row->postion}}



                                        </strong><br />
                        <p>
                            <!--  -->
                        </p>
                        <p align="right"><br /><a href="{{route('viewtecher',$row->id)}}" class="btn btn-sm btn-secondary">আরও পড়ুন</a></p>
                    </div>
                      


                </div>
   @endforeach

                
    











    </section>
































































    <section id="contact" class="contact" style="padding-top:15px;padding-bottom:0px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 d-flex align-items-stretch" data-aos="fade-up">
                    <div class="info-box">
                        <h3>শিক্ষার্থীদের ওভারভিউ</h3>
                        <div class="row no-gutters">
                            <div class="col-lg-6 col-md-6 content-item" data-aos="fade-up" style="border: 1px solid #f9f9f9;padding: 10px;">
                                <p style="background-color: #008000;
                                border-radius: 50px;
                                color: #FFFFFF;
                                font-size: 20px;" align="center">
                                    {{$studenttotal}} </p>
                                <p align="center">মোট শিক্ষার্থীর</p>
                            </div>

                            <div class="col-lg-6 col-md-6 content-item" data-aos="fade-up" style="border: 1px solid #f9f9f9;padding: 10px;">
                                <p style="background-color: #004d00;
                                border-radius: 50px;
                                color: #FFFFFF;
                                font-size: 20px;" align="center">
                                    {{$studentPresent}} </p>
                                <p align="center">উপস্থিত শিক্ষার্থীর</p>
                            </div>

                            <div class="col-lg-6 col-md-6 content-item" data-aos="fade-up" style="border: 1px solid #f9f9f9;padding: 10px;">
                                <p style="background-color: #ff4d4d;
                                border-radius: 50px;
                                color: #FFFFFF;
                                font-size: 20px;" align="center">
                                    {{$studentAbset}} </p>
                                <p align="center">অনুপস্থিত শিক্ষার্থীর</p>
                            </div>

                            <div class="col-lg-6 col-md-6 content-item" data-aos="fade-up" style="border: 1px solid #f9f9f9;padding: 10px;">
                                <p style="background-color: #e6b800;
                                border-radius: 50px;
                                color: #FFFFFF;
                                font-size: 20px;" align="center">
                                    {{$studentLeave}} </p>
                                <p align="center">ছুটি শিক্ষার্থীর</p>
                            </div>
                        </div>
















                        <h3>শিক্ষক/শিক্ষিকাদের ওভারভিউ</h3>
                        <div class="row no-gutters">
                            <div class="col-lg-6 col-md-6 content-item" data-aos="fade-up" style="border: 1px solid #f9f9f9;padding: 10px;">
                                <p style="background-color: #008000;
                                border-radius: 50px;
                                color: #FFFFFF;
                                font-size: 20px;" align="center">
                                    {{$stafs}} </p>
                                <p align="center">মোট শিক্ষক</p>
                            </div>

                            <div class="col-lg-6 col-md-6 content-item" data-aos="fade-up" style="border: 1px solid #f9f9f9;padding: 10px;">
                                <p style="background-color: #004d00;
                                border-radius: 50px;
                                color: #FFFFFF;
                                font-size: 20px;" align="center">
                                   {{$Present}} </p>
                                <p align="center">উপস্থিত শিক্ষক</p>
                            </div>

                            <div class="col-lg-6 col-md-6 content-item" data-aos="fade-up" style="border: 1px solid #f9f9f9;padding: 10px;">
                                <p style="background-color: #ff4d4d;
                                border-radius: 50px;
                                color: #FFFFFF;
                                font-size: 20px;" align="center">
                                    {{$Abset}} </p>
                                <p align="center">অনুপস্থিত শিক্ষক</p>
                            </div>

                            <div class="col-lg-6 col-md-6 content-item" data-aos="fade-up" style="border: 1px solid #f9f9f9;padding: 10px;">
                                <p style="background-color: #e6b800;
                                border-radius: 50px;
                                color: #FFFFFF;
                                font-size: 20px;" align="center">
                                    {{$Leave}} </p>
                                <p align="center">ছুটি শিক্ষক</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-5 d-flex align-items-stretch" data-aos="fade-up">
                    <div class="info-box">
                        <h3>
                            Welcome Message </h3>
                        <p align="center"><img class="image_index" src="{{asset('public/school360.bd')}}/ADW/ADW_media/images/welcome.jpg" /></p>
                        <p>
                        </p>
                        <p align="right"><br /><a href="" class="btn btn-sm btn-secondary"> আরও পড়ুন</a></p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-4" data-aos="fade-up">
                    <div class="row">
                        <div class="col-lg-12 col-md-12" data-aos="fade-up">
                            <div class="boxn">
                                <h5 class="boxt" style="background: #3DCC6D !important;">গুরুত্বপূর্ণ লিঙ্ক</h5>
                                <ul>
                                    <li><a target="_blank" href="https://www.facebook.com/shiplu.khandakar.31">facebook</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="boxn">
                    <h5 class="boxt" style="background: #3DCC6D !important;" >Services</h5>
                    <ul>
                        <li><a href="#">EGP</a></li>
                        <li><a href="#">Online App</a></li>
                        <li><a href="#">CIRT</a></li>
                        <li><a href="#">Ebook</a></li>
                        <li><a href="#">Forum</a></li>
                        <li><a href="#">Digital</a></li>
                        <li><a href="#">Newspaper</a></li>
                        <li><a href="#">CTO</a></li>
                    </ul>
                </div> -->
                </div>

            </div>
        </div>
    </section>



    <section id="contact" class="contact" style="padding-top:15px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-8" data-aos="fade-up">
                    <div class="row">



                        <div class="col-md-6" style="display: grid;">
                            <div class="boxm">
                                <h5>
                                    প্রতিষ্ঠান সংক্রান্ত তথ্য </h5>
                                <div class="row">
                                    <div class="col-md-4">
                                        <p align="center">
                                            <i style="color: #3DCC6D !important;" class="icofont-read-book-alt"></i>
                                        </p>
                                     </div>
                                    <div class="col-md-8">
                                        <ul>
                                            <li>
                                                <a href="{{url('/')}}">পাঠদানের অনুমতি ও স্বীকৃতি</a>

                                            </li>
                                            <li>
                                                <a target="_blank" href="https://tpcs.com.bd/homes/getAboutInfo">
                                                                প্রতিষ্ঠান পরিচিতি                                                          </a>

                                            </li>
                                            <li>
                                                <a href="{{url('/')}}">শ্রেণিভিত্তিক অনুমদিত শাখার তথ্য</a>

                                            </li>
                                            <li>
                                                <a href="{{url('/')}}">নিয়মাবলি ও বিধিমালা</a>

                                            </li>
                                            <li>
                                                <a target="_blank" href="{{route('StudentIn.formationControllers')}}">
                                                    
                                                                শ্রেণি ও লিঙ্গভিত্তিক শিক্ষার্থীদের তথ্য                                                            </a>

                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-6" style="display: grid;">
                            <div class="boxm">
                                <h5>
                                    পাঠদান সংক্রান্ত তথ্য </h5>
                                <div class="row">
                                    <div class="col-md-4">
                                        <p align="center">
                                            <i style="color: #3DCC6D !important;" class="icofont-brainstorming"></i>
                                        </p>
                                    </div>
                                    <div class="col-md-8">
                                        <ul>
                                            <li>
                                                <a href="{{url('/')}}">পাঠ্যসূচি</a>

                                            </li>
                                            <li>
                                                <a href="{{route('teacher_log')}}">শিক্ষক ও শিক্ষিকার নামসহ পূর্ণাঙ্গ রুটিন</a>

                                            </li>
                                            <li>
                                                <a href="{{route('AllNot.ices')}}">নোটিশ</a>

                                            </li>
                                            <li>
                                                <a href="{{url('/')}}">বিবিধ</a>

                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-6" style="display: grid;">
                            <div class="boxm">
                                <h5>
                                    বাজেট ও প্রকল্প </h5>
                                <div class="row">
                                    <div class="col-md-4">
                                        <p align="center">
                                            <i style="color: #3DCC6D !important;" class="icofont-taka-true"></i>
                                        </p>
                                    </div>
                                    <div class="col-md-8">
                                        <ul>
                                            <li>
                                                <a href="{{url('/')}}">বাজেট</a>

                                            </li>
                                            <li>
                                                <a href="{{url('/')}}">ক্রয় ও বাজেট বাস্তবায়ন পরিকল্পনা</a>

                                            </li>
                                            <li>
                                                <a href="{{url('/')}}">প্রকল্প/কর্মসূচি</a>

                                            </li>
                                            <li>
                                                <a href="{{url('/')}}">প্রতিবেদন/অফিস আদেশ</a>

                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-6" style="display: grid;">
                            <div class="boxm">
                                <h5>
                                    কো-কারিকুলার প্রোগ্রাম </h5>
                                <div class="row">
                                    <div class="col-md-4">
                                        <p align="center">
                                            <i style="color: #3DCC6D !important;" class="icofont-football-alt"></i>
                                        </p>
                                    </div>
                                    <div class="col-md-8">
                                        <ul>
                                            <li>
                                                <a href="{{url('/')}}">সুন্দর হাতের লেখা</a>

                                            </li>
                                            <li>
                                                <a href="{{url('/')}}">বিতর্ক প্রতিযোগিতা</a>

                                            </li>
                                            <li>
                                                <a href="{{url('/')}}">বিজ্ঞান, ইংলিশ ও গণিত অলিম্পিয়াড</a>

                                            </li>
                                            <li>
                                                <a href="{{url('/')}}">গানের/কবিতার আসর</a>

                                            </li>
                                            <li>
                                                <a href="{{url('/')}}">বিভিন্ন দিবস উদযাপন</a>

                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-6" style="display: grid;">
                            <div class="boxm">
                                <h5>
                                    পরীক্ষা সংক্রান্ত </h5>
                                <div class="row">
                                    <div class="col-md-4">
                                        <p align="center">
                                            <i style="color: #3DCC6D !important;" class="icofont-certificate-alt-1"></i>
                                        </p>
                                    </div>
                                    <div class="col-md-8">
                                        <ul>
                                            <li>
                                                <a href="{{url('/')}}">প্রাথমিক শিক্ষা সার্টিফিকেট </a>

                                            </li>
                                            <li>
                                                <a href="{{url('/')}}">জুনিয়র স্কুল সার্টিফিকেট</a>

                                            </li>
                                            <li>
                                                <a href="{{url('/')}}">মাধ্যমিক স্কুল সার্টিফিকেট</a>

                                            </li>
                                            <li>
                                                <a href="{{url('/')}}">উচ্চ মাধ্যমিক সার্টিফিকেট</a>

                                            </li>
                                            <li>
                                                <a href="{{url('/')}}">বৃত্তি পরীক্ষা/ফলাফল</a>

                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-6" style="display: grid;">
                            <div class="boxm">
                                <h5>
                                    ভর্তি সংক্রান্ত তথ্য </h5>
                                <div class="row">
                                    <div class="col-md-4">
                                        <p align="center">
                                            <i style="color: #3DCC6D !important;" class="icofont-notepad"></i>
                                        </p>
                                    </div>
                                    <div class="col-md-8">
                                        <ul>
                                      
                                            <li>
                                                <a href="{{route('ducoment')}}">ভর্তির প্রয়োজনীয় ডকুমেন্টস</a>

                                            </li>
                                            <li>
                                                <a href="{{route('ducofreement')}}">ভর্তির ফি সমূহ</a>

                                            </li>
                                            <li>
                                                <a href="{{url('/')}}">আসন সংখ্যা</a>

                                            </li>
                                            <li>
                                                <a href="{{route('create')}}">ভর্তি ফরম</a>

                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>

                <div class="col-lg-4 col-md-4" data-aos="fade-up">
                    <!-- <div class="row">
                    <div class="col-lg-12 col-md-12" data-aos="fade-up">
                        <div class="boxn">
                            <h5 class="boxt" style="background: #3DCC6D !important;" >Nation</h5>
                            <ul>
                                <li><a href="#">Forum</a></li>
                                <li><a href="#">Digital</a></li>
                                <li><a href="#">Newspaper</a></li>
                                <li><a href="#">CTO</a></li>
                            </ul>
                        </div>
                    </div>
                </div> -->

                    <div class="boxn">
                        <h5 class="boxt" style="background: #3DCC6D !important;"> জরুরী হটলাইন</h5>
                        <div class="text-center">
                            <img class="img-fluid" src="{{asset('public/school360.bd')}}/ADW/core_media/website/assets/img/emergency/hotline.png" />
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>
























    <!-- Video Gallery -->
    <section class="courses section" id="news" style="background: #f5f5f5;">
        <div class="container">

            <div class="row">

                <div class="col-md-12">

                    <p class="vde">ভিডিও গ্যালারী</p>

                    <div class="row">
                       

                            <div class="row row-cols-1 row-cols-md-3 g-4">
                        @foreach($video as $key=>$row)



                           <div class="col">
        <div class="card h-100">

                  <video width="320" height="240" controls>
                                  <source src="{{asset('public/institutevideos/'.$row->image)}}" type="video/mp4">
  
                                        Your browser does not support the video tag.
                                           </video>









                            <h6 align="center" style="padding:10px;font-size:15px;"> Danish Full Cream Milk Powder</h6>
           <div class="card-body">
         
               
           </div>
            
        </div>
        
    </div>


                     
 @endforeach
</div>



                    </div> 
                    </div>
                    <p align="right"><br><a href="https://www.youtube.com/@computereducation7712" class="btn btn-md btn-secondary"> আরও দেখুন</a></p>
                </div>

            </div>
            <style>
                .img-item {
                    height: 210px;
                    width: 300px;
                }
            </style>
            <hr />































            <div class="row">


                <div class="col-md-12">
                    <p class="vde"> ছবি গ্যালারী</p>

                    <div class="row lir">

<style type="text/css">
    .lir img{
        margin-right: 12px;
        padding: 12px;
    }
      .lir {
        margin-right: 12px;
        padding: 12px;
    }

       img{
        margin-right: 12px;
        padding: 12px;
    }
</style>

<div class="row row-cols-1 row-cols-md-3 g-4">
    @foreach($instit as $key=>$row)



    <div class="col">
        <div class="card h-100">

           <img src="{{asset('public/institutePhoto/'.$row->image)}}" class="card-img-top" alt="">
           <div class="card-body">
         
               
           </div>
            
        </div>
        
    </div>


 



    

















                     @endforeach


</div>
          


                    </div>

                    <p align="right"><br><a href="{{route('GallaryCon.troller')}}" class="btn btn-md btn-secondary"> আরও দেখুন</a></p>

                </div>


            </div>





        </div>
    </section>
    <!--/ Video Gallery -->



















    <div class="extra-content-bottom contentBottomResults">
        <div class="extra-bottom bottomRight">
            <div class="extra-singledown singledown clearfix">
                <img src="public/uploads/2025/10/software-engineer.png" alt="এডমিন লগিন">
                <h2><a href="{{url('admin-login')}}" target="_blank">এডমিন লগিন</a></h2>
            </div>
            <div class="extra-singledown singledown clearfix">
                <img src="public/uploads/2025/10/admin.png" alt="ইউজার লগিন ">
                <h2><a href="{{ route('login') }}" target="_blank">ইউজার লগিন </a></h2>
            </div>
            <div class="extra-singledown singledown clearfix">
                <img src="public/uploads/2025/10/classroom-lesson.png" alt="শিক্ষক লগিন">
                <h2><a href="{{url('teach')}}" target="_blank">শিক্ষক লগিন</a></h2>
            </div>
            <div class="extra-singledown singledown clearfix">
                <img src="public/uploads/2025/10/student.png" alt="শিক্ষার্থী লগিন">
                <h2><a href="{{url('student')}}" target="_blank">শিক্ষার্থী লগিন</a></h2>
            </div>
   <div class="extra-singledown singledown clearfix">
               
                <h2><a href="#" target="_blank">Order Tracking</a></h2>
            </div>











          
         
        </div>
    </div>

























    <style>
        .leftbox {
            background: red;
            padding: 10px;
            font-size: 15px;
            color: #fff;
        }

        .leftboxp {
            font-size: 16px;
            color: #777;
            padding: 15px;
            background: #f7f7f7;
            border: 1px solid #cccccc82;
        }

        .vde {
            font-size: 18px;
            color: #666;
            font-weight: 700;
            margin: 0px 0px 12px;
            padding-bottom: 5px;
        }

        .boxm i {
            font-size: 75px;
            color: #88288f;
        }

        .boxm h5 {
            font-size: 16px;
            font-weight: 700;
            padding-bottom: 10px;
        }

        .boxm {
            border-radius: 3px;
            border: 1px solid #f5f5f5;
            padding: 10px;
            background: #f9f9f9;
            margin-bottom: 20px;
        }

        .boxm a {
            font-size: 14px;
            color: #444;
        }

        .boxm ul {
            padding-left: 25px;
        }

        .boxm ul li {}

        .boxt {
            background: #88288f;
            padding: 10px;
            margin-left: -9px;
            margin-right: -9px;
            margin-top: -9px;
            color: #fff;
        }

        .boxn {
            border-radius: 3px;
            border: 1px solid #f5f5f5;
            padding: 10px;
            background: #f9f9f9;
            margin-bottom: 20px;
        }

        .boxn ul {
            list-style: square;
        }

        .boxn a {
            color: #444;
        }

        a:link {
            text-decoration: none;
        }

        a:visited {
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        a:active {
            text-decoration: underline;
        }
    </style>


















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



    @endsection