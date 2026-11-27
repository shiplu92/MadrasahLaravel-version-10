<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;





use App\Models\onlineAdmissioned;
use App\Models\studentLoginged;

use App\Models\year;


use App\Models\classed;
use App\Models\group;
use App\Models\shifted;
use App\Models\paymentDetails;

use App\Models\studentFessCollect;

use App\Models\marked;

use App\Models\getpoint;
use App\Models\Examtype;

use App\Models\assingsubjected;
use App\Models\subject;
use Session;
use Flash;
use DB;
use DataTables;


class StudentController extends Controller
{
    //

    public function PasswordUpdate(Request $request)
    {
     
  
    

    $studentcount=studentLoginged::where(['username'=>Session::get('studentSession'),
        'password'=>$request->old_password])->count();

    if ($studentcount ==1) {
        
        $new_password=$request->new_password;

studentLoginged::where('username',Session::get('studentSession'))->update(['password'=>$new_password]);

            return redirect()->route('stud.log');
    }
    else{
        return redirect()->back();

    }





 
    }

























public function password(Request $request){






  return view('student_login.dashboard.password');

}



















public function profile(Request $request){



$hotelRecode=studentLoginged::join('admissions','student_loging.student_id','=','admissions.id')

->where(['username'=>Session::get('studentSession')])->first();



  return view('student_login.dashboard.profile',compact('hotelRecode'));

}

































}
