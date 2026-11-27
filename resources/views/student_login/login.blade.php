
 <!-- Font Awesome -->
  <link rel="stylesheet" href="{{asset('public/shiplu')}}/plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="{{asset('public/shiplu')}}/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('public/shiplu')}}/dist/css/adminlte.min.css">



<!-- jQuery -->
<script src="{{asset('public/shiplu')}}/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="{{asset('public/shiplu')}}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="{{asset('public/shiplu')}}/dist/js/adminlte.min.js"></script>

<style type="text/css">
    .login-box{

border-style: double;
border-style: initial;
border-color: red;


    }
        
body{

  background: greenyellow;
  background-image: url('job1');
  background-color: greenyellow;
}
    
</style>

<style type="text/css">
  .Login img{
   width: 120px;height: 120px;
   align-content: center;
   border-color: red;
   box-shadow: gold;

   
  }
  .Login img{
   background-blend-mode: color-dodge;
   border-color: red;
  }
.login-page{
background-image: url(public/st.png);
display: block;
justify-content: center;
justify-items: center;
align-content: center;
word-wrap: unset;
background: cover;
background-size: cover;
text-align: center;
background-blend-mode: normal;
background-position: center;
background-origin: content-box;
background-clip: content-box;
position: relative;

}

</style>








<div class="hold-transition login-page">
<div class="login-box">
  <!-- /.login-logo -->
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
         <div class="Login">

          <i class="fas fa-teacher"></i>

        <img src="{{asset('public/logo.png')}}" alt="">


      </div>
      <a href="#" class="h1"><b><strong style="text-align:rouder;text-underline-position:1px;border-radius: 12px;"><u>Student</u></strong></b>Login</a>
    </div>
    <div class="card-body">
      <p class="login-box-msg" style="color: darkred; ">

<marquee>

      Please contact of developer</marquee>

       </p>
  <form method="POST" action="{{url('/student-login')}}">
                        @csrf
     
        <div class="input-group mb-3">
       


       <input id="username" type="text" class="form-control @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" placeholder="username" required autocomplete="username" autofocus>

                                
                        @if (session('error'))
                                      <strong style="color: red;">  {{ session('error') }} </strong>
                                @endif

                                @error('username')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror



          <div class="input-group-append">
            <div class="input-group-text">
             <i class="fas fa-users"></i>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">

    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror


         
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
                <div class="form-check">
                                   
                                </div>
            </div>
          </div>
          <!-- /.col -->
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
          </div>
          <!-- /.col -->
        </div>
      </form>

     

      <p class="mb-1">
       
      </p>
    
    </div>
    <!-- /.card-body -->
  </div>
  <!-- /.card -->
</div>




</div>