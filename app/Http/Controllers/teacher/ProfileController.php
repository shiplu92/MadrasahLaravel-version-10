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

class ProfileController extends Controller
{
    //



public function profile(Request $request){


    $TeacherProfile=AddminTeachersloging::join('stafs','stafs_loging.Employee_id','=','stafs.id')->where(['username'=>Session::get('teacherSession')])->first();

    return view('Teacher_login.dasboard.profile',compact('TeacherProfile'));
}














}
