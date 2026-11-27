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
class SalarymonthlyControllers extends Controller
{
    //

public function salaryList(Request $request){


    $TSalary=AddminTeachersloging::join('em_salarys','stafs_loging.username','=','em_salarys.Employee_id')->where(['username'=>Session::get('teacherSession')])->get();






    return view('Teacher_login.dasboard.salaryList',compact('TSalary'));
}


















}
