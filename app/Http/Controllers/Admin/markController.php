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


use DataTables;
use DB;
use Image;
use PDF;
use File;
class markController extends Controller
{
    //

  


public function spiupdate(Request $request){

$countmsd=count($request->student_id);

if ($countmsd !=Null) {
   
 for ($i=0; $i <$countmsd ; $i++) { 
    
 $trs=DB::table('marks')->where('student_id',$request->student_id[$i])->update(['marks'=>$request->mark[$i]]);





 }




}



  $notification=array('messege' => ' studentmark-update!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);

}


    public function searchupdate(Request $request){

    
$allstudent=marked::with(['marty'])->where('year_id',$request->year_id)->where('group_id',$request->group)

->where('class_id',$request->Class_id)

->where('examtype_id',$request->type)

->where('subject_id',$request->asubject)


->get();



$html['thsource']='<th style="color:white">SL-NO</th>';
$html['thsource'].='<th style="color:white">student_id</th>';
$html['thsource'].='<th style="color:white">Roll_no</th>';

$html['thsource'].='<th style="color:white">Name</th>';
$html['thsource'].='<th style="color:white">Phone number</th>';

$html['thsource'].='<th style="color:white">Prasent Address</th>';

$html['thsource'].='<th style="color:white">Father Name</th>';
$html['thsource'].='<th style="color:white">Mark</th>';







foreach ($allstudent as $key => $v) {


   





    $color='success';
    $html[$key]['tdsource']='<td>'.($key+1).'</td>';
       $html[$key]['tdsource'].='<td>'.$v->student_id.
       
 '<input type="hidden" name="student_id[]" value="'.$v->student_id.'" >'.

    



       '</td>';


//marty
 $html[$key]['tdsource'].='<td>'.$v->roll_id. 




 '<input type="hidden" name="roll_id[]" value="'.$v->roll_id.'" class="form-control">'.'</td>';

     $html[$key]['tdsource'].='<td>'.$v['marty']['name_english']. '<input type="hidden" name="name_english[]" value="'.$v['marty']['name_english'].'" class="form-control">'.'</td>';

 $html[$key]['tdsource'].='<td>'.$v['marty']['guardian_mobile'].
 '<input type="hidden" name="guardian_mobile[]" value="'.$v['marty']['guardian_mobile'].'" class="form-control">'.


 '</td>';



  $html[$key]['tdsource'].='<td>'.$v['marty']['present_address'].

'<input type="hidden" name="present_address[]" value="'.$v['marty']['present_address'].'" class="form-control">'.
  '</td>';













$html[$key]['tdsource'].='<td>'.$v['marty']['father_name'].

'<input type="hidden" name="father_name[]" value="'.$v['marty']['father_name'].'" class="form-control">'.

'</td>';




$html[$key]['tdsource'].='<td>'.

'<input type="text" name="mark[]" value="'.$v->marks.'" class="form-control">'.

'</td>';

















}

return response()->json(@$html);












    }































public function update(Request $request){

$ty=DB::table('catagory_frees')->get();

$rt=DB::table('years')->get();

$et=DB::table('groups')->get();

$tt=DB::table('class')->get();

 return view('admin.studentmark.mark.update',compact('rt','et','tt','ty'));


}


























public function Getmark($id)  //subcategory_id
    {
        $data=DB::table('subject_assings')->where('class_id',$id)

        ->leftjoin('subjects','subject_assings.subject_id','subjects.id')
        ->select('subject_assings.*','subjects.subject_name')


        ->get();
        return response()->json($data);
    }



public function store(Request $request){
    $countmark=count($request->student_id);

    if ($countmark !=Null) {
       

for ($i=0; $i <$countmark ; $i++) { 
   
    $data=array();
    $data['year_id']=$request->year_id;
     $data['class_id']=$request->Class_id;

 $data['group_id']=$request->group;
 $data['examtype_id']=$request->type;
 $data['subject_id']=$request->asubject;
 $data['student_id']=$request->student_id[$i];

 $data['roll_id']=$request->Roll_no[$i];
 $data['marks']=$request->mark[$i];



DB::table('marks')->insert($data);



}






    }





  $notification=array('messege' => ' studentmark-insert!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);





}









    public function search(Request $request){

    
$allstudent=DB::table('admissions')->where('year',$request->year_id)->where('group_id',$request->group)->where('class_id',$request->Class_id)->get();



$html['thsource']='<th style="color:white">SL-NO</th>';
$html['thsource'].='<th style="color:white">student_id</th>';
$html['thsource'].='<th style="color:white">Roll_no</th>';

$html['thsource'].='<th style="color:white">Name</th>';
$html['thsource'].='<th style="color:white">Phone number</th>';
$html['thsource'].='<th style="color:white">Date_of_birth</th>';
$html['thsource'].='<th style="color:white">Prasent Address</th>';

$html['thsource'].='<th style="color:white">Father Name</th>';
$html['thsource'].='<th style="color:white">Mark</th>';







foreach ($allstudent as $key => $v) {


   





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




$html[$key]['tdsource'].='<td>'.

'<input type="text" name="mark[]"  class="form-control">'.

'</td>';

















}

return response()->json(@$html);












    }


public function index(Request $request){

$ty=DB::table('catagory_frees')->get();

$rt=DB::table('years')->get();

$et=DB::table('groups')->get();

$tt=DB::table('class')->get();

 return view('admin.studentmark.mark.index',compact('rt','et','tt','ty'));


}






















}
