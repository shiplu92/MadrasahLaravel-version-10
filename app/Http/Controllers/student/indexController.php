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


class indexController extends Controller
{
    //































    public function logouwwt(Request $request){

return view('student_login.login');

}


    public function studentLogin(){

return view('student_login.login');

}



public function loginstudent(Request $request){
    if($request->isMethod('post')){
        $student=$request->all();
        $studentCount=studentLoginged::where(['username'=>$student['username'],
            'password'=> $student['password']])->count();//to chech student match okay
        if($studentCount > 0){
            Session::put('studentSession',$student['username']);
        
            
            return redirect('/studentloginaccount');
        }
        else{

            return redirect()->back()->with('error','Invalid email or password');
            ///log in page is okay


        }



    }

//return view('admin.student.login.dashboard');

}








public function account(){





if(Session::has('studentSession')){
    $student=onlineAdmissioned::all();


}
else{
    return redirect('/studentloginaccount')->with('error','please login access');

}

return view('student_login.dashboard.account',compact('student'));



}



















}
