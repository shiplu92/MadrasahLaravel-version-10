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
class resultStudentController extends Controller
{
    //




public function resultview(Request $request){

   $singlestudent=marked::where('year_id',$request->year_id)->where('group_id',$request->group)

->where('class_id',$request->Class_id)

->where('student_id',$request->student_id)


->where('examtype_id',$request->ty)



->first();





$count_fail =marked::where('year_id',$request->year_id)->where('group_id',$request->group)

->where('class_id',$request->Class_id)

->where('student_id',$request->student_id)

->where('examtype_id',$request->ty)

->where('marks','<','33')->get()->count();








if ($singlestudent==true) {
   
   $allstudent=marked::with(['examty','marty','spi','dpi','bpi','assinsub'])->where('year_id',$request->year_id)->where('group_id',$request->group)

->where('class_id',$request->Class_id)

->where('student_id',$request->student_id)

->where('examtype_id',$request->ty)


->get();

$getpoin=getpoint::all();



    return view('student_login.dashboard.print',compact('allstudent','getpoin','count_fail'));

}
else{
 $notification=array('messege' => ' sorry!', 'alert-type' => 'error');
        return redirect()->back()->with($notification);





}
















}



























































































public function result(Request $request){

    $ty=DB::table('catagory_frees')->get();

$rt=DB::table('years')->get();

$et=DB::table('groups')->get();

$tt=DB::table('class')->get();




  return view('student_login.dashboard.result',compact('rt','et','tt','ty'));

}














}
