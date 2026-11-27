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
use App\Models\AddminTeachersloging;
use App\Models\subject;
use App\Models\Times;
use App\Models\Rooms;
use Session;
use Flash;
use DB;
use DataTables; 

class TimeTableControllers extends Controller
{
   



public function Timetable(Request $request){


    $Time=AddminTeachersloging::join('time_tables','stafs_loging.Employee_id','=','time_tables.teacher_id')


    ->where(['username'=>Session::get('teacherSession')])->get();

     
    return view('Teacher_login.dasboard.Timetable',compact('Time'));
}












}
