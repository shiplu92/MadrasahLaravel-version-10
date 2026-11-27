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
class AttandancesControllerEmployee extends Controller
{
    //





public function store(Request $request){

$countemployee=count($request->teacher_id);

if ($countemployee !=Null) {
   for ($i=0; $i <$countemployee ; $i++) { 
     
$data=array();
$data['Employee_id']=$request->teacher_id[$i];
$data['Employee_name']=$request->FrName[$i];
$data['Attendances_status']=$request->Attendances_status[$i];

$data['date']=date('y-m-d');

DB::table('attandansemployyes')->insert($data);





   }




}

   $notification=array('messege' => 'Employee_Attandances!', 'alert-type' => 'success');
        return redirect()->route('AttandancesControployee.index')->with($notification);


}



























public function create(Request $request){

$data=DB::table('stafs')->get();




    return view('admin.Employee.EmployeeAttandances.create',compact('data'));




}























public function index(Request $request){

$data=DB::table('attandansemployyes')->get();

    return view('admin.Employee.EmployeeAttandances.index',compact('data'));
}




















}
