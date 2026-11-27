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
use Hash;
class roleController extends Controller
{
    //



public function index(Request $request){


$data=DB::table('users')->get();


    return view('admin.UserRoleAdmin.index',compact('data'));
}





public function create(){
return view('admin.UserRoleAdmin.usercreate');

}





public function edit($id){
$data=DB::table('users')->where('id',$id)->first();

    return view('admin.UserRoleAdmin.RoleEdit',compact('data'));
}


public function delete($id){
    DB::table('users')->where('id',$id)->delete();

   $notification=array('messege' => 'Admin Access Acount Delete!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);

}







    public function update(Request $request)
    {
       

        $data=array();
       
        $data['operatior']=$request->computerOperatior;

        $data['student_mark']=$request->student_mark;
        $data['teacher']=$request->student_markUpdate;

        $data['student_admission']=$request->AdmissionStudent;

      $data['is_admin']=$request->is_admin;

        $data['role_id']=$request->role_id;
        $data['website']=$request->website;

  $data['othercost']=$request->OtherCost;


        $data['student_monthly']=$request->studentMonthlyFree;
        $data['student_exam']=$request->studentExamFree;
        $data['report']=$request->report;
        $data['status']=$request->timetable;
        $data['student_allresult']=$request->streult;
        $data['studentList']=$request->stList;
         $data['student_idcard']=$request->stCard;

  $data['userrole']=$request->stadmitCard;
        DB::table('users')->where('id',$request->id)->update($data);
        $notification=array('messege' => 'Role Update!', 'alert-type' => 'success');
        return redirect()->route('userrole')->with($notification);
    }

































    public function addrolestore(Request $request)
    {
        $validated = $request->validate([
           'email' => 'required|unique:users,email',
       ]);

        $data=array();
        $data['name']=$request->name;
        $data['email']=$request->email;
        $data['password']=Hash::make($request->password);
        $data['operatior']=$request->computerOperatior;

        $data['student_mark']=$request->student_mark;
        $data['teacher']=$request->student_markUpdate;

        $data['student_admission']=$request->AdmissionStudent;

      $data['is_admin']=$request->is_admin;

        $data['role_id']=$request->role_id;
        $data['website']=$request->website;

  $data['othercost']=$request->OtherCost;


        $data['student_monthly']=$request->studentMonthlyFree;
        $data['student_exam']=$request->studentExamFree;
        $data['report']=$request->report;
        $data['status']=$request->timetable;
        $data['student_allresult']=$request->streult;
        $data['studentList']=$request->stList;
         $data['student_idcard']=$request->stCard;

  $data['userrole']=$request->stadmitCard;
        DB::table('users')->insert($data);
        $notification=array('messege' => 'Role Created!', 'alert-type' => 'success');
        return redirect()->route('userrole')->with($notification);
    }














}
