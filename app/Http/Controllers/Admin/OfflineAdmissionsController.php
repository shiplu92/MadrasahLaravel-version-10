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

class OfflineAdmissionsController extends Controller
{
    //



public function certificatet($id){

   $data=onlineAdmissioned::where('id',$id)->first();



return view('admin.admission.certificate',compact('data'));

}


















            
public function update(Request $request,$id){





 // $this->validate($request,[
 //        'username'=>'required|unique:admissions,student_id',
 //         'name_english'=>'required|unique:admissions,name_english'

 //    ]);











//     $imageName=null;
//        if(isset($request->txtPhoto)){

// //upload image
//        $imageName=uniqid().'.'.$request->txtPhoto->extension();
//        $request->txtPhoto->move(public_path('studentphoto'), $imageName);

//     }





//     $imageshiplu=null;
//        if(isset($request->birth_certificate)){

// //upload image
//        $imageshiplu=uniqid().'.'.$request->birth_certificate->extension();
//        $request->birth_certificate->move(public_path('studentNIDCard'), $imageshiplu);

//     }













$data=onlineAdmissioned::find($id);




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
 

  $data->date=date('y-m-d');




  $data->second_guardian_name=$request->guardian_name;
      $data->guardian_relationship=$request->guardian_relationship;
   $data->second_guardian_mobile=$request->guardian_mobile;




$data->save();


  






  





      $notification=array('messege' => 'save!', 'alert-type' => 'success');
         return redirect()->route('offline.index')->with($notification);






}




























































































































public function edit($id){


$data=DB::table('admissions')->where('id',$id)->first();

$year=DB::table('years')->orderBy('id','DESC')->get();

$class=DB::table('class')->orderBy('id','DESC')->get();
$group=DB::table('groups')->orderBy('id','DESC')->get();
$shift=DB::table('shift')->orderBy('id','DESC')->get();






  


 return view ('admin.admission.update',compact('data','year','class','group','shift')



);




}
























public function ddddelete($id){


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

    $name_english=$data->name_english;

$hd=$data->student_id;
     $appli=$data->rand_id;
    $username=$data->username;
     $password=$data->password;
     studentLoginged::insert(['student_id'=>$student_id,'username'=>$request->username,'password'=>$request->password]);


      paymentDetails::insert(['student_id'=>$hd,'student_Name'=>$name_english,'Amount'=>$request->adfree,'status'=>$request->status,'Applications_id'=>$appli]);

     

}







  





      $notification=array('messege' => 'save!', 'alert-type' => 'success');
         return redirect()->route('offline.index')->with($notification);






}























































































































public function create(){


$addfree=DB::table('amarpaybds')->first();
  $student_id=onlineAdmissioned::max('id');
  $student_id_rand=mt_rand(111609300011 .$student_id,111609300011 .$student_id);


$year=DB::table('years')->orderBy('id','DESC')->get();

$class=DB::table('class')->orderBy('id','DESC')->get();
$group=DB::table('groups')->orderBy('id','DESC')->get();
$shift=DB::table('shift')->orderBy('id','DESC')->get();








    return view('admin.admission.create',compact('student_id','student_id_rand','shift','year','class','group','addfree'));










}















public function offline(Request $request){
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


  <a href="'.route('of.edit',[$row->id]).'" class="btn btn-info btn-sm" ><i class="fas fa-edit"></i>
                         </a>



    <a href="'.route('ofdelete.io',[$row->id]).'" class="btn btn-danger btn-sm" id="delete"><i class="fas fa-trash"></i>
                         </a>


 



    <a href="'.route('certifi.stud',[$row->id]).'" class="btn btn-warning btn-sm" ><i class="fas fa-file"></i>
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

return view('admin.admission.offline',compact('data','year','group','cla'));


}













    
}
