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

use App\Models\stuLogin;

use Session;
use Flash;
use DB;
use DataTables;
class FreeListController extends Controller
{
    //





public function exam(Request $request){

    

$eexam=stuLogin::join('exam_free_collections','student_loging.username','=','exam_free_collections.student_id')
->leftjoin('catagory_frees','exam_free_collections.Exam_type','catagory_frees.id')

->leftjoin('years','exam_free_collections.year_id','years.id')


->select('exam_free_collections.*','catagory_frees.name','years.session')



->where(['username'=>Session::get('studentSession')])->get();




//$montly=DB::table('students_monthly_frees')->get();
    


    return view('student_login.dashboard.exam',compact('eexam'));
}


















public function monthly(Request $request){



$montly=studentLoginged::join('students_monthly_frees','student_loging.username','=','students_monthly_frees.student_id')

->where(['username'=>Session::get('studentSession')])->get();

   


//$montly=DB::table('students_monthly_frees')->get();



    return view('student_login.dashboard.monthly',compact('montly'));
}





















}
