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

use App\Models\examfreecollection;
use App\Models\admitcartstudent;

use DataTables;
use DB;
use Image;
use PDF;
use File;
class admitcartcontroller extends Controller
{
    //


public function delete(Request $request){
    $dt=$request->status;
       for ($i=0; $i <count($dt) ; $i++) { 
           DB::table('admitcarts')->delete();


 $notification=array('messege' => ' delete!admit card Deactive', 'alert-type' => 'error');
        return redirect()->back()->with($notification);
    }


}



public function destroyty(Request $request){

$allstud=admitcartstudent::with(['studet'])->where('year_id',$request->year_id)->where('group_id',$request->group)->where('class_id',$request->Class_id)

->where('Exam_type',$request->type)

->get();



$html['thsource']='<th style="color:white">SL-NO</th>';
$html['thsource'].='<th style="color:white">student_id</th>';
$html['thsource'].='<th style="color:white">Roll_no</th>';

$html['thsource'].='<th style="color:white">Name</th>';
$html['thsource'].='<th style="color:white">Phone number</th>';
$html['thsource'].='<th style="color:white">Date_of_birth</th>';
$html['thsource'].='<th style="color:white">Prasent Address</th>';

$html['thsource'].='<th style="color:white">Father Name</th>';
$html['thsource'].='<th style="color:white">Exam Time</th>';

$html['thsource'].='<th style="color:white">Admit card Status</th>';

$html['thsource'].='<th style="color:white">Admit card Delete</th>';




foreach ($allstud as $key => $v) {


   





    $color='success';
    $html[$key]['tdsource']='<td>'.($key+1).'</td>';
       $html[$key]['tdsource'].='<td>'.$v->student_id.
       
 '<input type="hidden" name="student_id[]" value="'.$v->student_id.'" >'.

    



       '</td>';


$html[$key]['tdsource'].='<td>'.$v->roll. 




'<input type="hidden" name="Roll_no[]" class="form-control">'.'</td>';

     $html[$key]['tdsource'].='<td>'.$v['studet']['name_english']. '<input type="hidden" name="name_english[]"  class="form-control">'.'</td>';

 $html[$key]['tdsource'].='<td>'.$v['studet']['guardian_mobile'].
  '<input type="hidden" name="guardian_mobile[]" class="form-control">'.


  '</td>';

   $html[$key]['tdsource'].='<td>'.$v['studet']['date_of_birth'].


   '</td>';



  $html[$key]['tdsource'].='<td>'.$v['studet']['present_address'].

 '<input type="hidden" name="present_address[]" class="form-control">'.
   '</td>';













$html[$key]['tdsource'].='<td>'.$v['studet']['father_name'].

'<input type="hidden" name="father_name[]" class="form-control">'.

'</td>';



$html[$key]['tdsource'].='<td>'.$v->Amount.

'<input type="hidden" name="time[]"  class="form-control">'.

'</td>';

$html[$key]['tdsource'].='<td>'.

'<a class="btn btn-danger">admit card Active</a>'.

'</td>';








$html[$key]['tdsource'].='<td>'.

'<input type="checkbox" name="status[]" value="'.$key.'" class="form-control">'.

'</td>';





  













}

return response()->json(@$html);
}











































   public function dindex(Request $request){

$data=DB::table('admitcarts')->first();

 $ty=DB::table('catagory_frees')->get();

$rt=DB::table('years')->get();

$et=DB::table('groups')->get();

$tt=DB::table('class')->get();
$sb=DB::table('subjects')->get();

    return view('admin.Admitcart.assingadmitcard.delete',compact('data','rt','et','tt','ty','sb'));

   }


































































public function store(Request $request){

 $this->validate($request,[
        'time'=>'required|unique:admitsubtimes,time'

    ]);









    $stub=count($request->subjects);
    if ($stub !=Null) {
       for ($i=0; $i <$stub ; $i++) { 
           // code...

        $data=array();
        $data['time']=$request->time;

        $data['year_id']=$request->year;
          $data['class_id']=$request->class;
          $data['group_id']=$request->Group;
           $data['Exam_type']=$request->Exam;
              $data['date']=date('y-m-d');
            
              

             $data['subject_id']=$request->subjects[$i];

DB::table('admitsubtimes')->insert($data);


       }



    }










 $notification=array('messege' => ' insert   ', 'alert-type' => 'success');
        return redirect()->back()->with($notification);


}





















public function index(Request $request){
   $ty=DB::table('catagory_frees')->get();

$rt=DB::table('years')->get();

$et=DB::table('groups')->get();

$tt=DB::table('class')->get();
$sb=DB::table('subjects')->get();

    return view('admin.Admitcart.assingadmitcard.index',compact('rt','et','tt','ty','sb'));
}







public function search(Request $request){

$card=examfreecollection::where('year_id',$request->year_id)->where('class_id',$request->Class_id)
->where('group_id',$request->group)->where('Exam_type',$request->type)->first();


if ($card==true) {

   $sidcard=examfreecollection::where('year_id',$request->year_id)->where('class_id',$request->Class_id)
->where('group_id',$request->group)->where('Exam_type',$request->type)->get();

$sb=DB::table('subjects')->get();









$ty=DB::table('catagory_frees')->get();

$rt=DB::table('years')->get();

$et=DB::table('groups')->get();

$tt=DB::table('class')->get();


return view('admin.Admitcart.assingadmitcard.create',compact('sidcard','sb','rt','et','tt','ty'));








}
else{
 $notification=array('messege' => ' sorry!Do not give Exam Free   ', 'alert-type' => 'error');
        return redirect()->back()->with($notification);


}





    
}












public function cardadmitactive(Request $request){

$allstudent=DB::table('admissions')->where('year',$request->year_id)->where('group_id',$request->group)->where('class_id',$request->Class_id)->get();



$html['thsource']='<th style="color:white">SL-NO</th>';
$html['thsource'].='<th style="color:white">student_id</th>';
$html['thsource'].='<th style="color:white">Roll_no</th>';

$html['thsource'].='<th style="color:white">Name</th>';
$html['thsource'].='<th style="color:white">Phone number</th>';
$html['thsource'].='<th style="color:white">Date_of_birth</th>';
$html['thsource'].='<th style="color:white">Prasent Address</th>';

$html['thsource'].='<th style="color:white">Father Name</th>';
$html['thsource'].='<th style="color:white">Exam Time</th>';

$html['thsource'].='<th style="color:white">Status</th>';






foreach ($allstudent as $key => $v) {


$exam=DB::table('admitsubtimes')->where('Exam_type',$request->type)->where('class_id',$v->class_id)->where('group_id',$v->group_id)->first();
   





    $color='success';
    $html[$key]['tdsource']='<td>'.($key+1).'</td>';
       $html[$key]['tdsource'].='<td>'.$v->student_id.
       
 '<input type="hidden" name="student_id[]" value="'.$v->student_id.'" >'.

    



       '</td>';


$html[$key]['tdsource'].='<td>'.$v->Roll_no. 




'<input type="hidden" name="Roll_no[]" value="'.$v->Roll_no.'" class="form-control">'.'</td>';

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



$html[$key]['tdsource'].='<td>'.$exam->time.

'<input type="hidden" name="time[]" value="'.$exam->time.'" class="form-control">'.

'</td>';

$html[$key]['tdsource'].='<td>'.

'<input type="checkbox" name="status[]" value="'.$key.'" class="form-control">'.

'</td>';





  













}

return response()->json(@$html);
}







public function statusstore(Request $request){




$checmsg=$request->status;
if ($checmsg !=Null) {

    for ($i=0; $i <count($checmsg) ; $i++) { 
        $data=array();

  $data['Exam_type']=$request->type;

$data['year_id']=$request->year_id;
$data['class_id']=$request->Class_id;

$data['group_id']=$request->group;
$data['status']=1;
$data['date']=date('y-m-d');



       $data['student_id']=$request->student_id[$checmsg[$i]];


       $data['Amount']=$request->time[$checmsg[$i]];


       $data['roll']=$request->Roll_no[$checmsg[$i]];


       DB::table('admitcarts')->insert($data);




    }
  
}


   $notification=array('messege' => 'Admit-card-status-Active!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);







}




















}
