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

use DataTables;
use DB;
use Image;
use PDF;
use File;
class AllListStudentController extends Controller
{
    //


 
public function index(Request $request){
$rt=DB::table('years')->get();

$et=DB::table('groups')->get();

$tt=DB::table('class')->get();
return view('admin.AllStudentList.index',compact('rt','et','tt'));
}



public function search(Request $request){


$alls=onlineAdmissioned::where('year',$request->year_id)->where('class_id',$request->Class_id)->where('group_id',$request->group)->first();


if ($alls==true) {
   
$allstudentlist=onlineAdmissioned::where('year',$request->year_id)->where('class_id',$request->Class_id)->where('group_id',$request->group)->get();

$pdf=PDF::loadview('admin.AllStudentList.search',['allstudentlist'=>$allstudentlist]);


        return $pdf->stream('AllStudentList.pdf');

}
else{
    $notification=array('messege' => ' Invaid!Wrong Data', 'alert-type' => 'error');
        return redirect()->back()->with($notification);

}



  




}














}
