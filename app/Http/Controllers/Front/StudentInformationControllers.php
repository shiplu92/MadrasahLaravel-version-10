<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;




use App\Models\onlineAdmissioned;
use App\Models\studentLoginged;

use App\Models\year;


use App\Models\classed;
use App\Models\group;
use App\Models\shifted;



use DB;
use Image;
use PDF;
use File;

class StudentInformationControllers extends Controller
{
    //

    






    public function free(Request $request){


        $data=DB::table('amarpaybds')->get();

    return view('fronteds.instutionDocument.free',compact('data'));

    }


   public function docu(Request $request){

    return view('fronteds.instutionDocument.index');

   }




















 public function prtujf(Request $request){

$search=onlineAdmissioned::where('year',$request->year)->where('class_id',$request->txcls)
->where('group_id',$request->group_id)->where('shift_id',$request->shift)
->where('gender',$request->gedn)->where('student_id',$request->stid)
->where('guardian_mobile',$request->stmob)->first();
if ($search==true) {

$info=onlineAdmissioned::where('year',$request->year)->where('class_id',$request->txcls)
->where('group_id',$request->group_id)->where('shift_id',$request->shift)
->where('gender',$request->gedn)->where('student_id',$request->stid)
->where('guardian_mobile',$request->stmob)->get();

   return view('fronteds.studentinfromation.search',compact('info'));
}

else{


     $notification=array('messege' => 'You are Data Invalid!', 'alert-type' => 'error');
        return redirect()->back()->with($notification);

}

    
 }















public function SInformation($id){

 $data=onlineAdmissioned::where('id',$id)->first();

    return view ('fronteds.studentinfromation.view',compact('data'));

}
















public function StudentInformation(Request $request){


      $data=DB::table('admissions')->select('gender')->groupBy('gender')->orderBy('id','DESC')->get();
        $year=DB::table('years')->get();

        $group=DB::table('groups')->get();
$class=DB::table('class')->get();


$shift=DB::table('shift')->get();
 $stin=DB::table('admissions')->leftjoin('class','admissions.class_id','class.id')

->leftjoin('groups','admissions.group_id','groups.id')


->select('admissions.*','class.class_name','groups.group_id')->get();

    return view ('fronteds.studentinfromation.index',compact('data','year','group','class','shift','stin'));










}






















}
