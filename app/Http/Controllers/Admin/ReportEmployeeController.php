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

use App\Models\studentFessCollect;

use App\Models\marked;

use App\Models\getpoint;
use App\Models\Examtype;

use App\Models\assingsubjected;
use App\Models\subject;

use App\Models\Employrred;
use App\Models\employeelog;
use App\Models\EmploLeaved;
use App\Models\EmAttentans;


use DataTables;
use DB;
use Image;
use PDF;
use File;
class ReportEmployeeController extends Controller
{
    // $date=date('y-m',strtotime($request->date));
    // if($date!=''){
    //     $where[]=['date','like',$date.'%'];
    // }


public function eRepoet(Request $request){

 $date=date('y-m',strtotime($request->date));
     if($date!=''){
         $where[]=['date','like',$date.'%'];
     }
     $Employee_name=$request->Employee_name;
     if ($Employee_name !='') {
         $where[]=['Employee_name','like',$Employee_name.'%'];
     }



$ydata=EmAttentans::with(['empa'])->where($where)

->first();

if ($ydata==true) {
    

$rdata=EmAttentans::with(['empa'])->where($where)


->get();

$abset=EmAttentans::with(['empa'])->where($where)->where('Attendances_status','Absent')->get()->count();






$Leave=EmAttentans::with(['empa'])->where($where)->where('Attendances_status','Leave')->get()->count();

$Present=EmAttentans::with(['empa'])->where($where)->where('Attendances_status','Present')->get()->count();

$monthly=date('y-m',strtotime($request->date));

$pdf=PDF::loadview('admin.Report.EmployeeReport.Print',['rdata'=>$rdata,'abset'=>$abset,'Leave'=>$Leave,
    'Present'=>$Present,'monthly'=>$monthly]);


return $pdf->stream('EmployeeReport.pdf');



}else{



  $notification=array('messege' => ' Invaid!', 'alert-type' => 'error');
        return redirect()->back()->with($notification);


}


 



}









public function index(Request $request){

$data=DB::table('attandansemployyes')->select('Employee_id','Employee_name')
->groupBy('Employee_id')->groupBy('Employee_name')

->get();

    return view('admin.Report.EmployeeReport.index',compact('data'));
}











}
