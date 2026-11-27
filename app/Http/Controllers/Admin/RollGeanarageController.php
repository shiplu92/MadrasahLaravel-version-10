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

class RollGeanarageController extends Controller
{
    //








public function sdpayment(Request $request){


 $surjopay=DB::table('amarpaybds')->skip(1)->first();
            $ssl=DB::table('amarpaybds')->skip(2)->first();

        $aamarpay=DB::table('amarpaybds')->first();
         return view('admin.RollGranarate.payment',compact('aamarpay','surjopay','ssl'));
}







    public function Aamarpay(Request $request){


    $data=array();

    $data['store_id']=$request->store_id;

    $data['signature_key']=$request->signature_key;
     $data['Amount']=$request->Amount;

    $data['status']=$request->status;
    DB::table('amarpaybds')->where('id',$request->id)->update($data);






  $notification=array('messege' => ' Aamarpay!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);



    }
















            
public function wertupdate(Request $request,$id){




























$data=onlineAdmissioned::find($id);

$data->year=$request->year;



$data->class_id=$request->class_id;



$data->shift_id=$request->shift_id;


$data->group_id=$request->group_id;









$data->save();


  






  





      $notification=array('messege' => 'promot student!', 'alert-type' => 'success');
         return redirect()->route('RollGeanarag.promot')->with($notification);






}































































public function editer($id){


$data=DB::table('admissions')->where('id',$id)->first();

$year=DB::table('years')->orderBy('id','DESC')->get();

$class=DB::table('class')->orderBy('id','DESC')->get();
$group=DB::table('groups')->orderBy('id','DESC')->get();
$shift=DB::table('shift')->orderBy('id','DESC')->get();






  


 return view ('admin.RollGranarate.update',compact('data','year','class','group','shift')



);




}





































































public function promot(Request $request){
if($request->ajax()){

$offg="";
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


if ($request->cla) {
   $query->where('admissions.class_id',$request->cla);
}







$offg=$query->select('admissions.*','years.session','class.class_name','groups.group_id')->get();
return DataTables::of($offg)
->addIndexColumn()

->addColumn('action',function($row){

    $actionbtn='


  <a href="'.route('et.edit',[$row->id]).'" class="btn btn-info btn-sm" ><i class="fas fa-edit"></i>
                         </a>


















    ';
    return $actionbtn;
})
->rawColumns(['action'])
->make(true);

}


$cla=DB::table('class')->get();

$data=DB::table('admissions')->get();
$year=DB::table('years')->get();

$group=DB::table('groups')->get();

return view('admin.RollGranarate.index',compact('data','year','group','cla'));


}











































public function create(Request $request){

  
$allstudent=DB::table('admissions')->where('year',$request->year_id)->where('group_id',$request->group)->where('class_id',$request->Class_id)->get();



$html['thsource']='<th style="color:white">SL-NO</th>';
$html['thsource'].='<th style="color:white">student_id</th>';
$html['thsource'].='<th style="color:white">Roll_no</th>';

$html['thsource'].='<th style="color:white">Name</th>';
$html['thsource'].='<th style="color:white">Phone number</th>';
$html['thsource'].='<th style="color:white">Date_of_birth</th>';
$html['thsource'].='<th style="color:white">Prasent Address</th>';

$html['thsource'].='<th style="color:white">Father Name</th>';







foreach ($allstudent as $key => $v) {



   





    $color='success';
    $html[$key]['tdsource']='<td>'.($key+1).'</td>';
       $html[$key]['tdsource'].='<td>'.$v->student_id.
       
 '<input type="hidden" name="student_id[]" value="'.$v->student_id.'" >'.

    



       '</td>';


$html[$key]['tdsource'].='<td>'. 




'<input type="text" name="Roll_no[]" value="'.$v->Roll_no.'" class="form-control">'.'</td>';

     $html[$key]['tdsource'].='<td>'.$v->name_english. '<input type="hidden" name="name_english[]" value="'.$v->name_english.'" class="form-control">'.'</td>';

 $html[$key]['tdsource'].='<td>'.$v->guardian_mobile.
 '<input type="hidden" name="guardian_mobile[]" value="'.$v->guardian_mobile.'" class="form-control">'.


 '</td>';

  $html[$key]['tdsource'].='<td>'.$v->date_of_birth.


  '</td>';



  $html[$key]['tdsource'].='<td>'.$v->present_address.

'<input type="hidden" name="present_address[]" value="'.$v->present_address.'" class="form-control">'.
  '</td>';













$html[$key]['tdsource'].='<td>'.$v->father_name.

'<input type="hidden" name="father_name[]" value="'.$v->father_name.'" class="form-control">'.

'</td>';


















}

return response()->json(@$html);

}






public function store(Request $request){
   $nameCount=count($request->student_id);

    if ($nameCount !=Null) {
        

        for ($i=0; $i <$nameCount ; $i++) { 
            
          $data=DB::table('admissions')->where('student_id',$request->student_id[$i])
          ->update(['Roll_no'=>$request->Roll_no[$i]]);




        }
    }

  $notification=array('messege' => ' save!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);
}



















public function index(Request $request){

$rt=DB::table('years')->get();

$et=DB::table('groups')->get();

$tt=DB::table('class')->get();






    return view('admin.RollGranarate.create',compact('rt','et','tt'));
}




















}
