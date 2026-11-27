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
class studentAttandancesControllers extends Controller
{
    //


public function attans(Request $request){


$tanaad=DB::table('admissions')->where('year',$request->year_id)
->where('class_id',$request->Class_id)->where('group_id',$request->group)->first();

if ($tanaad==true) {

$data=onlineAdmissioned::with(['group','yeare','class'])->where('year',$request->year_id)
->where('class_id',$request->Class_id)->where('group_id',$request->group)->get();

$assin=assingsubjected::with(['sub'])->get();

    return view('Teacher_login.dasboard.studentAttandancesheet',compact('data','assin'));
}
else{


  $notification=array('messege' => ' invaild admissions!', 'alert-type' => 'error');
        return redirect()->back()->with($notification);

}







}
















    public function attandancadd(Request $request){

    $subCount=count($request->teacher_id);
    if ($subCount !=Null) {
        // code...


for ($i=0; $i <$subCount ; $i++) { 
    $data=array();
    $data['subject_id']=$request->subj;
    $data['date']=date('y-m-d');
$data['student_id']=$request->teacher_id[$i];
$data['student_Name']=$request->FrName[$i];
$data['student_Roll']=$request->Roll_no[$i];
$data['Attendances_status']=$request->Attendances_status[$i];

    $data['group_name']=$request->group;


 $data['year']=$request->year;


 $data['class']=$request->class_id;







    DB::table('student_attandances')->insert($data);


 
}





    }
 $notification=array('messege' => ' insert!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);







    }

public function attandances(){

$data=DB::table('admissions')->get();
$assin=assingsubjected::with(['sub'])->get();

 $ty=DB::table('catagory_frees')->get();

$rt=DB::table('years')->get();

$et=DB::table('groups')->get();

$tt=DB::table('class')->get();

    return view('Teacher_login.dasboard.studentAttandances',compact('data','assin','rt','et','tt','ty'));
}










}
