<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\onlineAdmissioned;
use App\Models\studentLoginged;

use App\Models\year;


use App\Models\classed;
use App\Models\group;
use App\Models\shifted;



use DB;
use Image;
use PDF;
use File;
class onlineAdmissionControllers extends Controller
{
    //


public function create(){

  $student_id=onlineAdmissioned::max('id');
  $student_id_rand=mt_rand(111609300011 .$student_id,111609300011 .$student_id);


$year=DB::table('years')->orderBy('id','DESC')->get();


$group=DB::table('groups')->orderBy('id','DESC')->get();
$shift=DB::table('shift')->orderBy('id','DESC')->get();

 $class=DB::table('class')->where('status',1)->orderBy('id','ASC')->limit('20')->get();






    return view('fronteds.onlineadmission.index',compact('student_id','student_id_rand','shift','year','class','group'));
}


            
public function store(Request $request){





 $this->validate($request,[
        'username'=>'required|unique:admissions,student_id',
         'name_english'=>'required|unique:admissions,name_english'

    ]);











    $imageName=null;
       if(isset($request->txtPhoto)){

//upload image
       $imageName=uniqid().'.'.$request->txtPhoto->extension();
       $request->txtPhoto->move(public_path('studentphoto'), $imageName);

    }





    $imageshiplu=null;
       if(isset($request->birth_certificate)){

//upload image
       $imageshiplu=uniqid().'.'.$request->birth_certificate->extension();
       $request->birth_certificate->move(public_path('studentNIDCard'), $imageshiplu);

    }














      $data=new onlineAdmissioned;







      $data->student_id=$request->username;
      $data->name_bangla=$request->name_bangla;


  $data->name_english=$request->name_english;
      $data->guardian_mobile=$request->guardian_mobile;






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
      $data->year=$request->year;
   $data->class_id=$request->class_id;

$data->group_id=$request->group_id;
   $data->shift_id=$request->shift_id;

  $data->date=date('y-m-d');

$data->rand_id=rand(10000,9000000);



  $data->second_guardian_name=$request->guardian_name;
      $data->guardian_relationship=$request->guardian_relationship;
   $data->second_guardian_mobile=$request->guardian_mobile;

$data->txtPhoto=$imageName;
   $data->birth_certificate_photo=$imageshiplu;



















if ($data->save()) {
    $student_id=$data->id;
    $username=$data->username;
     $password=$data->password;
     studentLoginged::insert(['student_id'=>$student_id,'username'=>$request->username,'password'=>$request->password]);

}


$year=DB::table('years')->orderBy('id','DESC')->get();

$class=DB::table('class')->orderBy('id','DESC')->get();
$group=DB::table('groups')->orderBy('id','DESC')->get();
$shift=DB::table('shift')->orderBy('id','DESC')->get();






  


 return view ('fronteds.onlineadmission.bdpay.payment',['data'=>$data,'year'=>$year,'class'=>$class,'group'=>$group,'shift'=>$shift]);



      // $notification=array('messege' => 'save!', 'alert-type' => 'success');
      //    return redirect()->back()->with($notification);






}




public function print($id){
$data=onlineAdmissioned::where('id',$id)->first();


$pdf=PDF::loadview('fronteds.onlineadmission.print',['data'=>$data], ['format' => 'A4-L'

,'orientation'=>'landscape','paper'=>'A4'


]);







$pdf->SetProtection(['copy', 'print'], '', 'pass');














   

return $pdf->download('admissions.pdf');




  
}

































































}
