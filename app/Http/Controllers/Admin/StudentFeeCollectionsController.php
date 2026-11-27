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




use DataTables;
use DB;
use Image;
use PDF;
use File;
class StudentFeeCollectionsController extends Controller
{
    //





////examfeeecheck



public function listcheck(Request $request){



$examfeecheck=studentFessCollect::with(['exa'])->where('year_id',$request->year_id)->where('group_id',$request->group)->where('class_id',$request->Class_id)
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
$html['thsource'].='<th style="color:white">Amount</th>';
$html['thsource'].='<th style="color:white">Paid</th>';






foreach ($examfeecheck as $key => $v) {



   





    $color='success';
    $html[$key]['tdsource']='<td>'.($key+1).'</td>';
       $html[$key]['tdsource'].='<td>'.$v->student_id.
       
 '<input type="hidden" name="student_id[]" value="'.$v->student_id.'" >'.

    



       '</td>';


 $html[$key]['tdsource'].='<td>'.$v['exa']['Roll_no']. 




'</td>';

     $html[$key]['tdsource'].='<td>'.$v['exa']['name_english']. 
    
     '</td>';


        $html[$key]['tdsource'].='<td>'.$v['exa']['guardian_mobile']. 
    
     '</td>';

     $html[$key]['tdsource'].='<td>'.$v['exa']['date_of_birth']. 
    
     '</td>';


  $html[$key]['tdsource'].='<td>'.$v['exa']['present_address']. 
    
     '</td>';









  $html[$key]['tdsource'].='<td>'.$v['exa']['father_name']. 
    
     '</td>';



  $html[$key]['tdsource'].='<td>'.$v->Amount. 
    
     '</td>';





$html[$key]['tdsource'].='<td>'.

'<input type="checkbox" name="status[]" checked class="form-control" disabled="disabled">'.

'</td>';

















}

return response()->json(@$html);
}































public function check(Request $request){


$ty=DB::table('catagory_frees')->get();

$rt=DB::table('years')->get();

$et=DB::table('groups')->get();

$tt=DB::table('class')->get();


return view('admin.studentExamFree.checkExamFree',compact('rt','et','tt','ty'));



}



























































































































































/////Free Collection




public function exameertCollection(Request $request){


$checmsg=$request->status;
if ($checmsg !=Null) {

    for ($i=0; $i <count($checmsg) ; $i++) { 
        $data=array();

  $data['Exam_type']=$request->type;

$data['year_id']=$request->year_id;
$data['class_id']=$request->Class_id;

$data['group_id']=$request->group;
$data['status']=1;



       $data['student_id']=$request->student_id[$checmsg[$i]];


       $data['Amount']=$request->Amount[$checmsg[$i]];


       DB::table('exam_free_collections')->insert($data);




    }
  
}


   $notification=array('messege' => 'Exam FreeCollaction Insert!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);


}















































public function feeertCollection(Request $request){

$allstudent=DB::table('admissions')->where('year',$request->year_id)->where('group_id',$request->group)->where('class_id',$request->Class_id)->get();



$html['thsource']='<th style="color:white">SL-NO</th>';
$html['thsource'].='<th style="color:white">student_id</th>';
$html['thsource'].='<th style="color:white">Roll_no</th>';

$html['thsource'].='<th style="color:white">Name</th>';
$html['thsource'].='<th style="color:white">Phone number</th>';
$html['thsource'].='<th style="color:white">Date_of_birth</th>';
$html['thsource'].='<th style="color:white">Prasent Address</th>';

$html['thsource'].='<th style="color:white">Father Name</th>';
$html['thsource'].='<th style="color:white">Amount</th>';
$html['thsource'].='<th style="color:white">Status</th>';






foreach ($allstudent as $key => $v) {


$exam=DB::table('student_fee_adds')->where('free_catagores_name',$request->type)->where('class_id',$v->class_id)->where('group_id',$v->group_id)->first();
   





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



$html[$key]['tdsource'].='<td>'.$exam->Amount.

'<input type="hidden" name="Amount[]" value="'.$exam->Amount.'" class="form-control">'.

'</td>';

$html[$key]['tdsource'].='<td>'.

'<input type="checkbox" name="status[]" value="'.$key.'" class="form-control">'.

'</td>';

















}

return response()->json(@$html);
}






























































public function erCollection(Request $request){


$ty=DB::table('catagory_frees')->get();

$rt=DB::table('years')->get();

$et=DB::table('groups')->get();

$tt=DB::table('class')->get();


return view('admin.studentExamFree.FreeCollaction',compact('rt','et','tt','ty'));



}






















































































/////assing free





public function deleteexam($id){
  DB::table('student_fee_adds')->where('id',$id)->delete();

   $notification=array('messege' => 'delete!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);

}


















public function asStore(Request $request){
    $nameCount=count($request->Group);
    if ($nameCount !=Null) {
        for ($i=0; $i <$nameCount ; $i++) { 
            $data=array();
            $data['free_catagores_name']=$request->type;

            $data['class_id']=$request->Class;
            $data['group_id']=$request->Group[$i];
             $data['Amount']=$request->Amount[$i];
             DB::table('student_fee_adds')->insert($data);





        }
    }



   $notification=array('messege' => 'insert!', 'alert-type' => 'success');
        return redirect()->route('examStudindex')->with($notification);


}



























public function examTypecreate(){

$ty=DB::table('catagory_frees')->get();
  $class=DB::table('class')->get();

    $gp=DB::table('groups')->get();
return view('admin.studentExamFree.examTypecreate',compact('class','gp','ty'));

}
















public function eamtyindex(Request $request){

if($request->ajax()){

$dfw="";
$query=DB::table('student_fee_adds')->leftjoin('catagory_frees','student_fee_adds.free_catagores_name','catagory_frees.id')->leftjoin('class','student_fee_adds.class_id','class.id')->leftjoin('groups','student_fee_adds.group_id','groups.id');





$dfw=$query->select('student_fee_adds.*','catagory_frees.name','class.class_name','groups.group_id')->get();









return DataTables::of($dfw)
->addIndexColumn()
->addColumn('action',function($row){

    $actionbtn='




                         <a href="'.route('trexam',[$row->id]).'" class="btn btn-danger btn-sm" id="delete"><i class="fas fa-trash"></i>
                         </a>












    ';
    return $actionbtn;
})
->rawColumns(['action'])
->make(true);

}



$mo=DB::table('assigns_frees')->get();



$class=DB::table('class')->get();


return view('admin.studentExamFree.assing',compact('mo','class'));


}




















































public function update(Request $request){
$data=array();
$data['name']=$request->name;
DB::table('catagory_frees')->where('id',$request->id)->update($data);

     $notification=array('messege' => 'update!', 'alert-type' => 'success');
        return redirect()->route('Studindex')->with($notification);
}




























public function store(Request $request){
$data=array();
$data['name']=$request->name;
DB::table('catagory_frees')->insert($data);

     $notification=array('messege' => 'save!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);
}




public function edit($id){
$data=DB::table('catagory_frees')->where('id',$id)->first();

return view('admin.studentExamFree.update',compact('data'));

}























public function destroy($id){

DB::table('catagory_frees')->where('id',$id)->delete();

     $notification=array('messege' => 'delete!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);


}





public function ssindex(Request $request){

if($request->ajax()){

$df="";
$query=DB::table('catagory_frees');
$df=$query->select('catagory_frees.*')->get();
return DataTables::of($df)
->addIndexColumn()
->addColumn('action',function($row){

    $actionbtn='

  <a href="'.route('editexamtype',[$row->id]).'" class="btn btn-info btn-sm edit" 
                          ><i class="fas fa-edit"></i></a>




  <a href="'.route('rttpi',[$row->id]).'" class="btn btn-danger btn-sm delete" 
                          id="delete"><i class="fas fa-trash"></i></a>













    ';
    return $actionbtn;
})
->rawColumns(['action'])
->make(true);

}





return view('admin.studentExamFree.index');


}





















}
