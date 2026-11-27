<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
     use App\Models\onlineAdmissioned;
use App\Models\studentLoginged;

use App\Models\year;


use App\Models\classed;
use App\Models\group;
use App\Models\shifted;
use App\Models\paymentDetails;
use App\Models\Times;
use App\Models\subject;
use App\Models\Rooms;
use App\Models\studentreport;


use DataTables;
use DB;
use Image;
use PDF;
use File;
class studentAttandancesController extends Controller
{
    //




public function studentAttandat(Request $request){



    
$student=studentreport::with('sreport')

->select('student_id')->groupBy('student_id')


->where('year',$request->year_id)->where('group_name',$request->group)

->where('class',$request->Class_id)




->first();
if ($student==true) {
$allstudent=studentreport::with('sreport')

->select('student_id','student_Roll','student_Name')->groupBy('student_id')->groupBy('student_Roll')

->groupBy('student_Name')
->where('year',$request->year_id)->where('group_name',$request->group)

->where('class',$request->Class_id)





->get();



                        $abset=studentreport::with('sreport')

->where('year',$request->year_id)->where('group_name',$request->group)

->where('class',$request->Class_id)




->where('Attendances_status','Absent')





->get()->count();








                   $Leave=studentreport::with('sreport')

->where('year',$request->year_id)->where('group_name',$request->group)

->where('class',$request->Class_id)




->where('Attendances_status','Leave')





->get()->count();





           $Present=studentreport::with('sreport')

->where('year',$request->year_id)->where('group_name',$request->group)

->where('class',$request->Class_id)




->where('Attendances_status','Present')





->get()->count();













$pdf=PDF::loadview('admin.Report.studentAttandancesReport.Print',['allstudent'=>$allstudent,'abset'=>$abset,'Leave'=>$Leave,'Present'=>$Present]);

   
return $pdf->stream('studentReport.pdf');






}
else{

        $notification=array('messege' => ' Invaid Data!', 'alert-type' => 'error');
        return redirect()->back()->with($notification);


}









}















public function studentAttandancesList(Request $request){

    $ty=DB::table('catagory_frees')->get();

$rt=DB::table('years')->get();

$et=DB::table('groups')->get();

$tt=DB::table('class')->get();


return view('admin.Report.studentAttandancesReport.allStudentAttandances',compact('rt','et','tt','ty'));



}



























































public function Repoet(Request $request){
    $date=date('y',strtotime($request->date));
    if ($date !='') {
       $where[]=['date','like',$date.'%'];
    }
    $student_Name=$request->student_Name;

    if ($student_Name !='') {
       $where[]=['student_Name','like',$student_Name.'%'];
    }

 

  $class=$request->class;

    if ($class !='') {
       $where[]=['class','like',$class.'%'];
    }











    $sre=DB::table('student_attandances')->where($where)->first();

    if ($sre==true) {
        $sture=studentreport::where($where)->get();




$abset=studentreport::where($where)->where('Attendances_status','Absent')->get()->count();

$Leave=studentreport::where($where)->where('Attendances_status','Leave')->get()->count();
$Present=studentreport::where($where)->where('Attendances_status','Present')->get()->count();

$pdf=PDF::loadview('admin.Report.studentAttandancesReport.Print',['sture'=>$sture,'abset'=>$abset,'Leave'=>$Leave,'Present'=>$Present]);

   
return $pdf->stream('studentReport.pdf');



    }
    else{



        $notification=array('messege' => ' Invaid Data!', 'alert-type' => 'error');
        return redirect()->back()->with($notification);
    }

  


    
}















public function index(Request $request){
$data=studentreport::select('student_Name','student_id')->groupBy('student_Name')
->groupBy('student_id')

->get();
$class=DB::table('class')->get();


    return view('admin.Report.studentAttandancesReport.studentReport',compact('data','class'));
}



















}
