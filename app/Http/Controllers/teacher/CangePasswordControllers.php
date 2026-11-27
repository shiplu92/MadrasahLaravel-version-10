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



use App\Models\AddminTeachersloging;

use App\Models\Employrred;
class CangePasswordControllers extends Controller
{
    //


public function passwordchange(){


    return view('Teacher_login.dasboard.changePassword');
}


public function Passwordpdate(Request $request){

    $teachercount=AddminTeachersloging::where(['username'=>Session::get('teacherSession'),
        'password'=>$request->old_password])->count();

    if ($teachercount ==1) {
        
        $new_password=$request->new_password;

AddminTeachersloging::where('username',Session::get('teacherSession'))->update(['password'=>$new_password]);

            return redirect()->route('teacher_log');
    }
    else{
        return redirect()->back();

    }





}
















}
