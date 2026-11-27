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


use DataTables;
use DB;
use Image;
use PDF;
use File;
class ResultAllController extends Controller
{
    //





public function result(Request $request){

   $singlestudent=marked::where('year_id',$request->year_id)->where('group_id',$request->group)

->where('class_id',$request->Class_id)




->where('examtype_id',$request->ty)



->first();












if ($singlestudent==true) {
   
   $allstudent=marked::with(['examty','marty','spi','dpi','bpi','assinsub'])
->select('year_id','class_id','group_id','examtype_id','student_id')




   ->where('year_id',$request->year_id)->where('group_id',$request->group)

->where('class_id',$request->Class_id)



->where('examtype_id',$request->ty)

->groupBy('year_id')->groupBy('class_id')->groupBy('group_id')->groupBy('examtype_id')->groupBy('student_id')


->get();

$getpoin=getpoint::all();

$pdf=PDF::loadview('admin.AllResultstudent.result',['allstudent'=>$allstudent,'getpoin'=>$getpoin]);
return $pdf->stream('result.pdf');


    // return view('admin.AllResultstudent.result',compact('allstudent','getpoin'));

}
else{
 $notification=array('messege' => ' sorry!', 'alert-type' => 'error');
        return redirect()->back()->with($notification);





}
















}


























public function index(Request $request){


    $ty=DB::table('catagory_frees')->get();

$rt=DB::table('years')->get();

$et=DB::table('groups')->get();

$tt=DB::table('class')->get();


    return view('admin.AllResultstudent.index',compact('rt','et','tt','ty')); 
}



















}
