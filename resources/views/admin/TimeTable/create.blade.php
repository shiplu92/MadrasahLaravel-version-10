@extends('layouts.admin')

@section('admin_content')
    


<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>
<script src="{{asset('public/hj')}}/handlebars.min.lk.js"></script>
<script src="{{asset('public/hj')}}/notify.js"></script>

<script src="https://cdn.jsdelivr.net/npm/handlebars@latest/dist/handlebars.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.min.js"></script>

 <script src="{{asset('public')}}/notify.js"></script>

<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>
<script src="{{asset('public/hj')}}/handlebars.min.lk.js"></script>
<script src="{{asset('public/hj')}}/notify.js"></script>

<script src="https://cdn.jsdelivr.net/npm/handlebars@latest/dist/handlebars.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.min.js"></script>

 <script src="{{asset('public')}}/notify.js"></script>



  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Time Table & Routing Ganarate</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
        

         

            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>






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
          


            <form action="{{route('TimeTaControstore')}}" method="Post" enctype="multipart/form-data"

              style="font-size: 13px;" class="admission-from">
            @csrf
            <div class="add_item">

                <div class="row">



















    <div class="col-md-3">
                        <div class="form-group">
                            <label for="name_bangla">Start   Time                        <span style="color:red;">*</span></label>
                            <input type="text"  name="time" class="form-control"
                            >
                                <font style="color:red;">{{($errors->has('username'))?($errors->first('username')):''}}</font>

                               
                            



                        </div>
                    </div>

    <div class="col-md-3">
                        <div class="form-group">
                            <label for="name_bangla">End Time                           <span style="color:red;">*</span></label>
                            <input type="text"  name="adfree" class="form-control"
                            >
                                <font style="color:red;">{{($errors->has('username'))?($errors->first('username')):''}}</font>

                             
                            



                        </div>
                    </div>










    <div class="col-md-3">
                        <div class="form-group">
                            <label for="name_bangla">Week                           <span style="color:red;">*</span></label>
                                  <select class="form-control select2" name="Week">
                              <option>select</option>
                              <option>Saturday</option>
                              <option>Sunday</option>
                              <option>Monday</option>
                              <option>Tuesday</option>
                              <option>Wednesday</option>
                              <option>Thursday</option>
                              <option>Friday</option>
                         


                          </select>

                             
                            



                        </div>
                    </div>

                     <div class="col-md-3">
                        <div class="form-group">
                            <label for="name_bangla">Class period                           <span style="color:red;">*</span></label>
                          
                          <select class="form-control select2" name="per">
                              <option>select</option>
                              <option>1st period</option>
                              <option>2nd period</option>
                              <option>3th period</option>
                              <option>4th period</option>
                              <option>5th period</option>
                              <option>6th period</option>
                              <option>7th period</option>
                              <option>8th period</option>
                              <option>9th period</option>
                              <option>10 period</option>
                              <option>11th period</option>
                              <option>12th period</option>
                                <option>13th period</option>
                                  <option>14th period</option>
                                    <option>15th period</option>
                                      <option>16th period</option>
                                        <option>17th period</option>
                                          <option>18th period</option>
                                            <option>19th period</option>
                                              <option>20th period</option>


                          </select>

                             
                            



                        </div>
                    </div>






























                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="name_bangla">Teacher Name                            <span style="color:red;">*</span></label>

                            <select class="form-control" name="tename" id="tename">
                            	<option>Select</option>
                            	@foreach($data as $key=>$row)

                            	<option >{{$row->name_english}}</option>


                            	@endforeach
                            	


                            </select>
                           







                        </div>
                    </div>

















                     <div class="col-md-3">
                        <div class="form-group">
                            <label for="name_bangla">Teacher Id NO                            <span style="color:red;">*</span></label>
                   <select class="form-control" name="Employee_id" id="Employee_id">
                            	<option>Select</option>
                            	


                            </select>






                        </div>
                    </div>





<script src="{{ asset('public/ajax/jquery.min.js') }}"></script>
<script src="{{asset('public/hj')}}/handlebars.min.lk.js"></script>
<script src="{{asset('public/hj')}}/notify.js"></script>

<script src="https://cdn.jsdelivr.net/npm/handlebars@latest/dist/handlebars.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/notify.js/2.0.0/notify.min.js"></script>

 <script src="{{asset('public')}}/notify.js"></script>


<script type="text/javascript">

     //ajax request send for collect childcategory
     $("#tename").change(function(){
      var id = $(this).val();
      $.ajax({
           url: "{{ url("/get-idno/") }}/"+id,
           type: 'get',
           success: function(data) {
                $('select[name="Employee_id"]').empty();
                   $.each(data, function(key,data){
                      $('select[name="Employee_id"]').append('<option value="'+ data.id +'">'+ data.Employee_id +'</option>');
                });
           }
        });
     });





 



</script>















                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="name_english">Subject                         
                                <span style="color:red;">*</span></label>
                          

                          <select class="form-control select2" name="subj">
                             <option>select</option>
                          		@foreach($sub as $key=>$row)

                            	<option value="{{$row->id}}" >{{$row->subject_name}}</option>


                            	@endforeach



                          </select>


                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="guardian_mobile">
                             Class/Semester                           <span style="color:red;">*</span></label>
                               <select class="form-control select2" name="classui">
                                 <option>select</option>
                          		@foreach($clb as $key=>$row)

                            	<option value="{{$row->id}}" >{{$row->class_name}}</option>


                            	@endforeach



                          </select>
                        </div>
                    </div>





                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="father_name">Year/Session
                                                         <span style="color:red;">*</span></label>
                                <select class="form-control select2" name="yearsd">
                                     <option>select</option>
                          		@foreach($yearsd as $key=>$row)

                            	<option value="{{$row->id}}" >{{$row->session}}</option>


                            	@endforeach



                          </select>
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="mother_name">Group                            &nbsp;<span style="color:red;">*</span></label>
                                  <select class="form-control select2" name="gty">
                                    <option>select</option>
                          		@foreach($gty as $key=>$row)

                            	<option value="{{$row->id}}" >{{$row->group_id}}</option>


                            	@endforeach



                          </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="father_nid">Class Rooms
                             <span style="color:red;">*</span></label>

                                  <select class="form-control select2" name="roomclass">
                                    <option>select</option>
                                @foreach($roomclass as $key=>$row)

                                <option value="{{$row->id}}" >{{$row->room_name}}--{{$row->old_room}}</option>


                                @endforeach



                          </select>







                        </div>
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
         </div>

         </form>



     </div>
 </section>



















































<div class="container">
    
<div class="container-fluid">
    <div class="content-wrapper">
        <div class="content-header">
            <a> First able to do  Ganarate if after had been doing routing download</a>
           <hr style="height:2px;border-width:0;color:gray;background-color:gray">



        </div>
        <div class="card">
            <form action="{{route('TimeTaCrouting')}}" method="Get" enctype="multipart/form-data" target="_blank">
                @csrf
                
           
                      
                        <div class="card-body">
                              <div class="card-header">
                            <p class="col-md-3"><i class="fas fa-search"></i>Search Routing</p>
                        </div>


                     <div class="row col-md-12">

                     



                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="father_name">Year/Session
                                                         <span style="color:red;">*</span></label>
                                <select class="form-control select2" name="yearsd">
                                     <option>select</option>
                                @foreach($yearsd as $key=>$row)

                                <option value="{{$row->id}}" >{{$row->session}}</option>


                                @endforeach



                          </select>
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="mother_name">Group                            &nbsp;<span style="color:red;">*</span></label>
                                  <select class="form-control select2" name="gty">
                                    <option>select</option>
                                @foreach($gty as $key=>$row)

                                <option value="{{$row->id}}" >{{$row->group_id}}</option>


                                @endforeach



                          </select>
                        </div>
                    </div>

      <div class="col-md-3">
                        <div class="form-group">
                            <label for="guardian_mobile">
                             Class/Semester                           <span style="color:red;">*</span></label>
                               <select class="form-control select2" name="classui">
                                 <option>select</option>
                                @foreach($clb as $key=>$row)

                                <option value="{{$row->id}}" >{{$row->class_name}}</option>


                                @endforeach



                          </select>
                        </div>
                    </div>

      <div class="col-md-3">
        <div class="form-group tr">
             <button type="submit" class="btn btn-primary">Search</button>


        </div>
          



      </div>


<style type="text/css">
    .card-body{
        background-position-x: round(1, 3, 10);

        backface-visibility: revert;
        box-align: baseline;
        box-shadow: red;
    }

    .tr{
        padding: 20px;
        border-radius: 3px;
    }
</style>







                         


                     </div>




















                        </div>


                    </div>
                    


          
                



            </form>
          
            


        </div>


    </div>



</div>




</div>













































 
<script>
  
$(document).on('click','#search',function(){
  var year_id =$('#year_id').val();
var group =$('#group').val();
var Class_id =$('#Class_id').val();
var type =$('#type').val();




$('.notifyjs-corner').html('');
if(year_id==''){
  $.notify("year_id required",{globalPosition:'top right',className:'error'});
  return false;
}


$('.notifyjs-corner').html('');
if(group==''){
  $.notify("group required",{globalPosition:'top right',className:'error'});
  return false;
}







$.ajax({
url:"{{route('markController.search')}}",

 type:"get",
data:{'year_id':year_id,'group':group,'Class_id':Class_id,'type':type},
beforeSend:function(){

},
success:function(data){
   var source = $("#document-template").html();
 var template = Handlebars.compile(source);
 var html=template(data);
 $('#DocumentResults').html(html);
 $('[data-toggle="tooltip"]').tooltip();

}

});





});


</script>




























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




































































</div>
</div>

</div>
















    @endsection