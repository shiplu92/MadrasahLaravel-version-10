<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use DataTables;
class getpointController extends Controller
{
    //



public function edit( $id){
   $data=DB::table('getpoints')->where('id',$id)->first();
   return view('admin.studentmark.studentgetpoint.update',compact('data'));
}


public function update(Request $request){


   $data=array();
   $data['Grade_name']=$request->gname;
   $data['Grade_point']=$request->Grade_point;

   $data['start_mark']=$request->start_mark;
   $data['end_mark']=$request->end_mark;

   $data['start_point']=$request->start_point;
   $data['end_point']=$request->end_point;

    $data['point_range']=$request->point_range;
   $data['Remark']=$request->Remark;

  DB::table('getpoints')->where('id',$request->id)->update($data);



 $notification=array('messege' => ' update!', 'alert-type' => 'success');
      return redirect()->route('getpointConer.index')->with($notification);


}



public function store(Request $request){


   $data=array();
   $data['Grade_name']=$request->gname;
   $data['Grade_point']=$request->Grade_point;

   $data['start_mark']=$request->start_mark;
   $data['end_mark']=$request->end_mark;

$data['start_point']=$request->start_point;
   $data['end_point']=$request->end_point;





    $data['point_range']=$request->point_range;
   $data['Remark']=$request->Remark;

  DB::table('getpoints')->insert($data);

 $notification=array('messege' => ' insert!', 'alert-type' => 'success');
      return redirect()->route('getpointConer.index')->with($notification);


}


public function create(){



    return view('admin.studentmark.studentgetpoint.create');


}






















    public function index(Request $request){

if($request->ajax()){

$df="";
$query=DB::table('getpoints');
$df=$query->select('getpoints.*')->get();
return DataTables::of($df)
->addIndexColumn()
->addColumn('action',function($row){
   $actionbtn='



<a href="'.route('getpointController.edit',[$row->id]).'" class="btn btn-info"><i class="fa fa-edit"></i></a>









   ';
   return $actionbtn;
})
->rawColumns(['action'])
->make(true);


}
















    return view('admin.studentmark.studentgetpoint.index');
}



































} 
