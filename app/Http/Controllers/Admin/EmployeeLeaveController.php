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
use App\Models\EmploLeaved;


use DataTables;
use DB;
use Image;
use PDF;
use File;
class EmployeeLeaveController extends Controller
{
    //





public function index(Request $request){

$data=EmploLeaved::all();
    return view('admin.Employee.EmployeeLeave.index',compact('data'));
}













public function create(Request $request){

$data=DB::table('stafs')->get();
    return view('admin.Employee.EmployeeLeave.create',compact('data'));
}


public function store(Request $request){

$data=array();
$data['em_name']=$request->name;
$data['perpuse']=$request->namepurpose;
$data['Start_leave']=$request->stnam;
$data['End_leave']=$request->edname;

$data['date']=date('d-m-y');
DB::table('emploeaves')->insert($data);
   $notification=array('messege' => 'Employee-Leave!', 'alert-type' => 'success');
        return redirect()->route('EmployeeLeaveController.index')->with($notification);


}





















}
