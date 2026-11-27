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
class admissionsControllers extends Controller
{
    //





public function onlineadmissionprint($id){
$data=onlineAdmissioned::where('id',$id)->first();
$pdf=PDF::loadview('admin.admission.onlineadmissiondetailsprint',['data'=>$data]);

  return $pdf->stream('Online Admissions Details.pdf');


}

















public function alprint($id){
$data=DB::table('payment_detals')->where('id',$id)->first();
$pdf=PDF::loadview('admin.admission.onlyprint',['data'=>$data]);

  return $pdf->stream('Online Free Details.pdf');

}

 public function print(Request $request){

    

$data=DB::table('payment_detals')->get();
$pdf=PDF::loadview('admin.admission.admissionpaymentPrint',['data'=>$data]);

  return $pdf->download('Online Free Details.pdf');
 }


























































































































public function serdelete($id){

    DB::table('payment_detals')->where('id',$id)->delete();
  $notification=array('messege' => ' delete!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);

}

public function delete($id){


$br = onlineAdmissioned::find($id);
$image_path=public_path('studentphoto/'.$br->txtPhoto);
if(file_exists($image_path)){

  unlink($image_path);
}


$image_path=public_path('studentNIDCard/'.$br->birth_certificate_photo);
if(file_exists($image_path)){

  unlink($image_path);
}





$br->delete();

      



  $notification=array('messege' => ' delete!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);










}

public function Admissions(Request $request){

if($request->ajax()){

$dfrt="";
$query=DB::table('admissions')->leftjoin('years','admissions.year','years.id')
->leftjoin('class','admissions.class_id','class.id')

->leftjoin('groups','admissions.group_id','groups.id')


;


if ($request->student_Name) {
   $query->where('admissions.name_english',$request->student_Name);
}



if ($request->year) {
   $query->where('admissions.year',$request->year);
}



if ($request->group) {
   $query->where('admissions.group_id',$request->group);
}










$dfrt=$query->select('admissions.*','years.session','class.class_name','groups.group_id')->get();
return DataTables::of($dfrt)
->addIndexColumn()

->addColumn('action',function($row){

    $actionbtn='

      <a href="'.route('online.io',[$row->id]).'" class="btn btn-danger btn-sm" id="delete"><i class="fas fa-trash"></i>
                         </a>

         
 <a href="'.route('onadprint',[$row->id]).'" class="btn btn-info btn-sm" ><i class="fas fa-print"></i>
                         </a>



    ';
    return $actionbtn;
})
->rawColumns(['action'])
->make(true);

}


$data=DB::table('admissions')->get();
$year=DB::table('years')->get();

$group=DB::table('groups')->get();

return view('admin.admission.onlineAd',compact('data','year','group'));


}

































































public function index(Request $request){

if($request->ajax()){

$df="";
$query=DB::table('payment_detals');


if ($request->student_Name) {
   $query->where('payment_detals.student_Name',$request->student_Name);
}




$df=$query->select('payment_detals.*')->get();
return DataTables::of($df)
->addIndexColumn()
->editColumn('status',function($row){

    if ($row->status==1) {
        return'
        <a href="" class="btn btn-info">Recieved</a>


        ';
    }
else{
   return'
        <a href="" class="btn btn-danger">Unpaid</a>


        ';


}




})
->addColumn('action',function($row){

    $actionbtn='

 
      <a href="'.route('paymet.io',[$row->id]).'" class="btn btn-danger btn-sm" id="delete"><i class="fas fa-trash"></i>
                         </a>

        <a href="'.route('po.print',[$row->id]).'" class="btn btn-danger btn-sm" "><i class="fas fa-print"></i>
                         </a>



    ';
    return $actionbtn;
})
->rawColumns(['action','status'])
->make(true);

}


$data=DB::table('payment_detals')->get();


return view('admin.admission.freeDetails',compact('data'));


}







}
