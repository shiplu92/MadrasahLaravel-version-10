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

use App\Models\Employrred;
use App\Models\employeelog;

use DataTables;
use DB;
use Image;
use PDF;
use File;
class EmployeeController extends Controller
{
    //



public function increament(Request $request,$id){

$data=Employrred::find($id);
$prever_salary=$data->Salary;
$prever_salary=(float)$prever_salary+(float)$request->increament;
$data->Salary=$prever_salary;
$data->save();

        $notification=array('messege' => ' increament!', 'alert-type' => 'success');
        return redirect()->route('EmployeeController.index')->with($notification);



}


public function increamentSalary($id){

    $data=DB::table('stafs')->where('id',$id)->first();
return view('admin.Employee.employeeCreate.increamentSalary',compact('data'));



}



























public function print($id,Request $request){
$pi=DB::table('desis')->orderBy('id','DESC')->get();

$data=DB::table('stafs')



->where('id',$id)


->first();




$pdf=PDF::loadview('admin.Employee.employeeCreate.print',['pi'=>$pi,'data'=>$data]);





return $pdf->download('Employee.pdf');




}


















































































































































































































































public function delete($id){


$br = Employrred::find($id);
$image_path=public_path('EmployeePhoto/'.$br->txtPhoto);
if(file_exists($image_path)){

  unlink($image_path);
}


$image_path=public_path('EmplyeeNidcard/'.$br->birth_certificate_photo);
if(file_exists($image_path)){

  unlink($image_path);
}





$br->delete();

      



  $notification=array('messege' => ' delete!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);










}























public function update(Request $request,$id){





      $data= Employrred::find($id);








                     $data->name_bangla=$request->name_bangla;


  $data->name_english=$request->name_english;
      $data->Phone_mobile=$request->guardian_mobile;






  $data->father_name=$request->father_name;
      $data->father_name_bangla=$request->father_name_bangla;


  $data->father_nid=$request->father_nid;
      $data->father_mobile=$request->father_mobile;






  $data->mother_name=$request->mother_name;
      $data->mother_name_bangla=$request->mother_name_bangla;


  $data->mother_nid=$request->mother_nid;
      $data->mother_mobile=$request->mother_mobile;






  $data->nationality=$request->nationality;
      $data->date_of_birth=$request->date_of_birth;


  $data->birth_certificate_no=$request->birth_certificate_no;
      $data->gender=$request->gender;




  $data->religion_id=$request->religion_id;
      $data->blood_group_id=$request->blood_group_id;


  $data->present_address=$request->present_address;
      $data->Desing=$request->Postion;

   $data->Salary=$request->salary;










     $data->save();

 

    
     









  





      $notification=array('messege' => 'update!', 'alert-type' => 'success');
         return redirect()->route('EmployeeController.index')->with($notification);






}






















































































public function edit($id){


  $student_id=Employrred::max('id');
  $student_id_rand=mt_rand(111609300011 .$student_id,111609300011 .$student_id);





$pi=DB::table('desis')->orderBy('id','DESC')->get();


$data=DB::table('stafs')->where('id',$id)->first();








return view('admin.Employee.employeeCreate.update',compact('student_id','student_id_rand','pi','data'));

}














public function store(Request $request){
















    $imageName=null;
       if(isset($request->txtPhoto)){

//upload image
       $imageName=uniqid().'.'.$request->txtPhoto->extension();
       $request->txtPhoto->move(public_path('EmployeePhoto'), $imageName);

    }





    $imageshiplu=null;
       if(isset($request->birth_certificate)){

//upload image
       $imageshiplu=uniqid().'.'.$request->birth_certificate->extension();
       $request->birth_certificate->move(public_path('EmplyeeNidcard'), $imageshiplu);

    }














      $data=new Employrred;







      $data->Employee_id=$request->username;


                     $data->name_bangla=$request->name_bangla;


  $data->name_english=$request->name_english;
      $data->Phone_mobile=$request->guardian_mobile;






  $data->father_name=$request->father_name;
      $data->father_name_bangla=$request->father_name_bangla;


  $data->father_nid=$request->father_nid;
      $data->father_mobile=$request->father_mobile;






  $data->mother_name=$request->mother_name;
      $data->mother_name_bangla=$request->mother_name_bangla;


  $data->mother_nid=$request->mother_nid;
      $data->mother_mobile=$request->mother_mobile;






  $data->nationality=$request->nationality;
      $data->date_of_birth=$request->date_of_birth;


  $data->birth_certificate_no=$request->birth_certificate_no;
      $data->gender=$request->gender;




  $data->religion_id=$request->religion_id;
      $data->blood_group_id=$request->blood_group_id;


  $data->present_address=$request->present_address;
      $data->Desing=$request->Postion;

   $data->Salary=$request->salary;

$data->date=date('d-m-y');
   
  

$data->rand_id=rand(10000,9000000);




$data->txtPhoto=$imageName;
   $data->birth_certificate_photo=$imageshiplu;






     if ($data->save()) {
    $Employee_id=$data->id;

  

    $username=$data->username;
     $password=$data->password;



     employeelog::insert(['Employee_id'=>$Employee_id,'username'=>$request->username,'password'=>$request->password,'Amount'=>$request->salary]);


    
     

}







  





      $notification=array('messege' => 'save!', 'alert-type' => 'success');
         return redirect()->route('EmployeeController.index')->with($notification);






}



































































public function create(){

  $student_id=Employrred::max('id');
  $student_id_rand=mt_rand(111609300011 .$student_id,111609300011 .$student_id);





$pi=DB::table('desis')->orderBy('id','DESC')->get();











return view('admin.Employee.employeeCreate.create',compact('student_id','student_id_rand','pi'));



}


















public function index(Request $request){

if($request->ajax()){

$df="";
$query=DB::table('stafs')


 ->leftjoin('desis','stafs.Desing','desis.id')


 

 ->leftjoin('stafs_loging','stafs.id','stafs_loging.Employee_id');





if ($request->student_Name) {
   $query->where('stafs.name_english',$request->student_Name);
}



$df=$query->select('stafs.*','desis.postion','stafs_loging.Amount')->get();
return DataTables::of($df)
->addIndexColumn()
->addColumn('action',function($row){

    $actionbtn='











  <a href="'.route('print.print',[$row->id]).'" class="btn btn-warning btn-sm print" 
                          ><i class="fas fa-download"></i></a>















  <a href="'.route('edit.sddwed',[$row->id]).'" class="btn btn-info btn-sm edit" 
                          ><i class="fas fa-edit"></i></a>




                         <a href="'.route('delete.delete',[$row->id]).'" class="btn btn-danger btn-sm" id="delete"><i class="fas fa-trash"></i>
                         </a>





    
  <a href="'.route('increamentSalary.print',[$row->id]).'" class="btn btn-info btn-sm print" 
                          ><i class="fas fa-add"></i>+Increament</a>




    ';
    return $actionbtn;
})
->rawColumns(['action'])
->make(true);

}

$et=DB::table('stafs')->get();



return view('admin.Employee.employeeCreate.index',compact('et'));


}





















}
