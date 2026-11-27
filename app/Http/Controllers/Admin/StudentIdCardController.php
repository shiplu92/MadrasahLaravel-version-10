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
class StudentIdCardController extends Controller
{
    //








public function idcard(Request $request){

$card=onlineAdmissioned::where('year',$request->year_id)->where('class_id',$request->Class_id)
->where('group_id',$request->group)->first();
if ($card==true) {

   $sidcard=onlineAdmissioned::where('year',$request->year_id)->where('class_id',$request->Class_id)
->where('group_id',$request->group)->get();



$df=PDF::loadview('admin.studentidcard.card',['sidcard'=>$sidcard]);




return $df->stream('student-all-id-card.pdf');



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


    return view('admin.studentidcard.index',compact('rt','et','tt','ty')); 
}













}
