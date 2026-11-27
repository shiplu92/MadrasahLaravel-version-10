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
use App\Models\admitcartstudent;

use App\Models\Examtype;

use App\Models\timeadmitcard;
use App\Models\subject;

use DataTables;
use DB;
use Image;
use PDF;
use File;
class AdmitcarddownloadController extends Controller
{
    //


public function search(Request $request){

    $admit=admitcartstudent::where('year_id',$request->year_id)->where('class_id',$request->Class_id)
->where('group_id',$request->group)->where('Exam_type',$request->type)->first();


    if ($admit==true) {


        $allstudentadmit=admitcartstudent::where('year_id',$request->year_id)->where('class_id',$request->Class_id)
->where('group_id',$request->group)->where('Exam_type',$request->type)->get();


        $rsub=admitcartstudent::where('year_id',$request->year_id)->where('class_id',$request->Class_id)
->where('group_id',$request->group)->where('Exam_type',$request->type)->get();


      return view('admin.Admitcart.admitcardDownload.download',compact('allstudentadmit','rsub'));



    }else{
         $notification=array('messege' => ' Invaid!Active Admitcard   ', 'alert-type' => 'error');
        return redirect()->back()->with($notification);
    }


    
}

     




public function index(Request $request){
$sb=DB::table('subjects')->get();




 




$ty=DB::table('catagory_frees')->get();

$rt=DB::table('years')->get();

$et=DB::table('groups')->get();

$tt=DB::table('class')->get();


return view('admin.Admitcart.admitcardDownload.index',compact('sb','rt','et','tt','ty'));
}





}
