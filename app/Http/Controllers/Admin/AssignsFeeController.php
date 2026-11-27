<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use DataTables;
use PDF;
class AssignsFeeController extends Controller
{






public function printlistdelecte($id){


    DB::table('students_monthly_frees')->where('id',$id)->delete();



    $notification=array('messege' => 'student-monthly-free--collection-delete!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);
}

























/////student free list check



public function printlist($Monthly_free){

$data=DB::table('students_monthly_frees')->where('Monthly_free',$Monthly_free)->get();





 return view('admin.monthlyFreeCollection.print',compact('data'));


}





















    public function listcheck(Request $request){



$listcheck=DB::table('students_monthly_frees')->where('year_id',$request->year_id)->where('group_id',$request->group)->where('class_id',$request->Class_id)

->where('Monthly_free',$request->month_id)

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

$html['thsource'].='<th style="color:white">Delete</th>';


foreach ($listcheck as $key => $v) {


    // $registation=feesed::where('semester_id',$v->semester_id)->where('FeeCatagories_id',$request->FeeCatagories_id)->where('Department_id',$request->Department_id)

    // ->first();

  




    $color='success';
    $html[$key]['tdsource']='<td>'.($key+1).'</td>';
       $html[$key]['tdsource'].='<td>'.$v->student_id.
       
 '<input type="hidden" name="student_id[]" value="'.$v->student_id.'" >'.

    



       '</td>';


$html[$key]['tdsource'].='<td>'.$v->roll_no. '<input type="hidden" name="roll_no[]" value="'.$v->roll_no.'" class="form-control">'.'</td>';

     $html[$key]['tdsource'].='<td>'.$v->student_name. '<input type="hidden" name="student_name[]" value="'.$v->student_name.'" class="form-control">'.'</td>';

 $html[$key]['tdsource'].='<td>'.$v->student_phone.
 '<input type="hidden" name="student_phone[]" value="'.$v->student_phone.'" class="form-control">'.


 '</td>';

  $html[$key]['tdsource'].='<td>'.$v->date.


  '</td>';



  $html[$key]['tdsource'].='<td>'.$v->present_address.

'<input type="hidden" name="present_addressstudent_Father[]" value="'.$v->present_address.'" class="form-control">'.
  '</td>';













$html[$key]['tdsource'].='<td>'.$v->student_Father.

'<input type="hidden" name="student_Father[]" value="'.$v->student_Father.'" class="form-control">'.

'</td>';











 $html[$key]['tdsource'].='<td>'. $v->Amount.


'<input type="hidden" name="Amount[]" value="'.$v->Amount.'" class="form-control">'.

 '</td>';


 $html[$key]['tdsource'].='<td>'

 .


 '<input type="checkbox" name="status[]" value="'.$v->status.'" checked disabled="disabled"  class="form-control" style="color:green">'.



 '</td>';




 $html[$key]['tdsource'].='<td>';



 $html[$key]['tdsource'].='

<a href="'.route('printlist.delete',[$v->id]).'" class="btn btn-danger" id="delete"><i class="fas fa-trash"></i></a>

 ';





 $html[$key]['tdsource'].='</td>';













}

return response()->json(@$html);














}










































    //student free 


public function freecreate(Request $request){



$allstudent=DB::table('admissions')->where('year',$request->year_id)->where('group_id',$request->group)->where('class_id',$request->Class_id)->get();



$html['thsource']='<th style="color:white">SL-NO</th>';
$html['thsource'].='<th style="color:white">student_id</th>';
$html['thsource'].='<th style="color:white">Roll_no</th>';

$html['thsource'].='<th style="color:white">Name</th>';
$html['thsource'].='<th style="color:white">Phone number</th>';
$html['thsource'].='<th style="color:white">Date_of_birth</th>';
$html['thsource'].='<th style="color:white">Prasent Address</th>';

$html['thsource'].='<th style="color:white">Father Name</th>';

$html['thsource'].='<th style="color:white">FREE</th>';
$html['thsource'].='<th style="color:white">select</th>';




foreach ($allstudent as $key => $v) {


    // $registation=feesed::where('semester_id',$v->semester_id)->where('FeeCatagories_id',$request->FeeCatagories_id)->where('Department_id',$request->Department_id)

    // ->first();

    $assingsFree=DB::table('assigns_frees')->where('free_catagores_name',$request->month_id)

    ->where('class_id',$v->class_id)->where('group_name',$v->group_id)->first();





    $color='success';
    $html[$key]['tdsource']='<td>'.($key+1).'</td>';
       $html[$key]['tdsource'].='<td>'.$v->student_id.
       
 '<input type="hidden" name="student_id[]" value="'.$v->student_id.'" >'.

    



       '</td>';


$html[$key]['tdsource'].='<td>'.$v->Roll_no. '<input type="hidden" name="Roll_no[]" value="'.$v->Roll_no.'" class="form-control">'.'</td>';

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











 $html[$key]['tdsource'].='<td>'. $assingsFree->Amount.


'<input type="hidden" name="Amount[]" value="'.$assingsFree->Amount.'" class="form-control">'.

 '</td>';


 $html[$key]['tdsource'].='<td>'

 .


 '<input type="checkbox" name="status[]" value="'.$key.'"  class="form-control" style="color:green">'.



 '</td>';






}

return response()->json(@$html);














}







public function monthlystore(Request $request){


$comn=$request->status;
if ($comn !=Null) {
    for ($i=0; $i <count($comn) ; $i++) { 
       
       $data=array();

  $data['Monthly_free']=$request->month_id;
$data['year_id']=$request->year_id;
$data['class_id']=$request->Class_id;

$data['group_id']=$request->group;
$data['status']=1;
$data['date']=date('d-m-y');


       $data['student_id']=$request->student_id[$comn[$i]];



 $data['student_name']=$request->name_english[$comn[$i]];


 $data['student_phone']=$request->guardian_mobile[$comn[$i]];



 $data['present_address']=$request->present_address[$comn[$i]];


 $data['student_Father']=$request->father_name[$comn[$i]];





 $data['roll_no']=$request->Roll_no[$comn[$i]];











       $data['Amount']=$request->Amount[$comn[$i]];


       DB::table('students_monthly_frees')->insert($data);








    }









}




    $notification=array('messege' => 'student-monthly-free--collection!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);




}


























public function collectlist(){


$rt=DB::table('years')->get();

$et=DB::table('groups')->get();

$tt=DB::table('class')->get();






    return view('admin.monthlyFreeCollection.list',compact('rt','et','tt'));
}

























public function collectionindex(){


$rt=DB::table('years')->get();

$et=DB::table('groups')->get();

$tt=DB::table('class')->get();






    return view('admin.monthlyFreeCollection.index',compact('rt','et','tt'));
}




















































































































































































































































































































































////assing student free




public function index(Request $request){

if($request->ajax()){

   
$fre="";
$query=DB::table('assigns_frees')->leftjoin('class','assigns_frees.class_id','class.id')->leftjoin('groups','assigns_frees.group_name','groups.id');






if($request->class){
    $query->where('assigns_frees.class_id',$request->class);
}







if($request->free_catagores_name==1){
    $query->where('assigns_frees.free_catagores_name',$request->free_catagores_name);
}



if($request->free_catagores_name==2){
    $query->where('assigns_frees.free_catagores_name',$request->free_catagores_name);
}



if($request->free_catagores_name==3){
    $query->where('assigns_frees.free_catagores_name',$request->free_catagores_name);
}





if($request->free_catagores_name==4){
    $query->where('assigns_frees.free_catagores_name',$request->free_catagores_name);
}

if($request->free_catagores_name==5){
    $query->where('assigns_frees.free_catagores_name',$request->free_catagores_name);
}



if($request->free_catagores_name==6){
    $query->where('assigns_frees.free_catagores_name',$request->free_catagores_name);
}

if($request->free_catagores_name==7){
    $query->where('assigns_frees.free_catagores_name',$request->free_catagores_name);
}






if($request->free_catagores_name==8){
    $query->where('assigns_frees.free_catagores_name',$request->free_catagores_name);
}


if($request->free_catagores_name==9){
    $query->where('assigns_frees.free_catagores_name',$request->free_catagores_name);
}


if($request->free_catagores_name==10){
    $query->where('assigns_frees.free_catagores_name',$request->free_catagores_name);
}


if($request->free_catagores_name==11){
    $query->where('assigns_frees.free_catagores_name',$request->free_catagores_name);
}



if($request->free_catagores_name==12){
    $query->where('assigns_frees.free_catagores_name',$request->free_catagores_name);
}








$fre=$query->select('assigns_frees.*','class.class_name','groups.group_id')->get();
return DataTables::of($fre)








->addIndexColumn()


->editColumn('free_catagores_name',function($row){
if ($row->free_catagores_name==1) {
   return'
<p class="btn btn-info" >January</p>

   ';
}
elseif ($row->free_catagores_name==2) {
       return'
<p class="btn btn-info" >February</p>

   ';
}




elseif ($row->free_catagores_name==3) {
       return'
<p class="btn btn-info" >March</p>

   ';
}

elseif ($row->free_catagores_name==4) {
       return'
<p class="btn btn-info" >April</p>

   ';
}

elseif ($row->free_catagores_name==5) {
       return'
<p class="btn btn-info" >May</p>

   ';
}

elseif ($row->free_catagores_name==6) {
       return'
<p class="btn btn-info" >June</p>

   ';
}

elseif ($row->free_catagores_name==7) {
       return'
<p class="btn btn-info" >July</p>

   ';
}

elseif ($row->free_catagores_name==8) {
       return'
<p class="btn btn-info" >August</p>

   ';
}
elseif ($row->free_catagores_name==9) {
       return'
<p class="btn btn-info" >September</p>

   ';
}

elseif ($row->free_catagores_name==10) {
       return'
<p class="btn btn-info" >October</p>

   ';
}
elseif ($row->free_catagores_name==11) {
       return'
<p class="btn btn-info" >November</p>

   ';
}


elseif ($row->free_catagores_name==12) {
       return'
<p class="btn btn-info" >December</p>

   ';
}















})








->addColumn('action',function($row){

    $actionbtn='


  <a href="'.route('Assign.Assigns',[$row->id]).'" class="btn btn-info btn-sm edit" 
                          ><i class="fas fa-edit"></i></a>



                         <a href="'.route('AssignsFee.delete',[$row->id]).'" class="btn btn-danger btn-sm" id="delete"><i class="fas fa-trash"></i>
                         </a>












    ';
    return $actionbtn;
})
->rawColumns(['action','free_catagores_name'])
->make(true);

}





$mo=DB::table('assigns_frees')->get();



$class=DB::table('class')->get();


    return view('admin.AssingMonthlyFee.index',compact('mo','class'));



}
































public function edit($id){

$data=DB::table('assigns_frees')->where('id',$id)->first();

    $class=DB::table('class')->get();

    $gp=DB::table('groups')->get();


    return view('admin.AssingMonthlyFee.update',compact('data','class','gp'));
 

}























public function destroy($id){

DB::table('assigns_frees')->where('id',$id)->delete();

    $notification=array('messege' => 'delete!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);

}




public function update(Request $request){

          
  $data=array();
  $data['free_catagores_name']=$request->Month;
   $data['group_name']=$request->Group;

   $data['class_id']=$request->Class;
$data['Amount']=$request->Amount;

 $data['date']=date('d-m-y');
DB::table('assigns_frees')->where('id',$request->id)->update($data);

    $notification=array('messege' => 'student-free-Assing-update!', 'alert-type' => 'success');
        return redirect()->route('AssignsFeeController.index')->with($notification);



}


    public function store(Request $request){
     $nameCount=count($request->Group);
        if ($nameCount !=Null) {

            for ($i=0; $i <$nameCount ; $i++) { 
            
  $data=array();
  $data['free_catagores_name']=$request->Month;


   $data['class_id']=$request->Class;

      $data['group_name']=$request->Group[$i];


$data['Amount']=$request->Amount[$i];

 $data['date']=date('d-m-y');
DB::table('assigns_frees')->insert($data);



            }
         
        }






    $notification=array('messege' => 'student-free-Assing-insert!', 'alert-type' => 'success');
        return redirect()->route('AssignsFeeController.index')->with($notification);






    }

















































public function create(Request $request){

    $class=DB::table('class')->get();

    $gp=DB::table('groups')->get();


    return view('admin.AssingMonthlyFee.create',compact('class','gp'));
}







}
