<?php

namespace App\Http\Controllers\teacher;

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

use Auth;

use App\Models\AddminTeachersloging;
class indexTeacherController extends Controller
{
    //



 public function teacheLogin(Request $request)
{
   return view('Teacher_login.dasboard.login');
}

  public function logout(){


return view('Teacher_login.dasboard.login');

}




public function loginteacher(Request $request){
    if($request->isMethod('post')){
        $teacher=$request->all();
        $teacherCount=AddminTeachersloging::where(['username'=>$teacher['username'],
            'password'=> $teacher['password']])->count();//to chech student match okay
        if($teacherCount > 0){
            Session::put('teacherSession',$teacher['username']);
        
            
            return redirect('/teacher_account');
        }
        else{

            return redirect()->back()->with('error','Invalid email or password');
            ///log in page is okay
      

        }



    }

//return view('admin.student.login.dashboard');

}






public function teacheradd(){


if(Session::has('teacherSession')){
    $teacher=AddminTeachersloging::all();


}
else{
    return redirect('/teacher')->with('error','please login access');

}

return view('Teacher_login.dasboard.index',compact('teacher'));



}






































}
