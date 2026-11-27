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


use DataTables;
use DB;
use Image;
use PDF;
use File;

class DesignutreController extends Controller
{
    //


public function store(Request $request){
 $this->validate($request,[
        'name'=>'required|unique:desis,postion'

    ]);

    $data=array();
    $data['postion']=$request->name;
    DB::table('desis')->insert($data);
     $notification=array('messege' => 'save!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);



}



public function delete($id){
DB::table('desis')->where('id',$id)->delete();
  $notification=array('messege' => 'delete!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);


}



public function edit($id){
$data=DB::table('desis')->where('id',$id)->first();


return view('admin.Employee.AddEmployee.update',compact('data'));


}



public function update(Request $request){


    $data=array();
    $data['postion']=$request->name;
    DB::table('desis')->where('id',$request->id)->update($data);



     $notification=array('messege' => 'update!', 'alert-type' => 'success');
        return redirect()->route('DesignutreController.index')->with($notification);



}













public function index(Request $request){

if($request->ajax()){

$df="";
$query=DB::table('desis');
$df=$query->select('desis.*')->get();
return DataTables::of($df)
->addIndexColumn()
->addColumn('action',function($row){

    $actionbtn='

  <a href="'.route('DesignutreCon.edit',[$row->id]).'" class="btn btn-info btn-sm edit" 
                          ><i class="fas fa-edit"></i></a>




                         <a href="'.route('DesignutreCon.delete',[$row->id]).'" class="btn btn-danger btn-sm" id="delete"><i class="fas fa-trash"></i>
                         </a>








    ';
    return $actionbtn;
})
->rawColumns(['action'])
->make(true);

}





return view('admin.Employee.AddEmployee.index');


}


















}
