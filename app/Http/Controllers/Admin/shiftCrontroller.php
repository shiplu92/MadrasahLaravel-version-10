<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use DataTables;

class shiftCrontroller extends Controller
{
    //




public function store(Request $request){
 $this->validate($request,[
        'name'=>'required|unique:shift,shift_name'

    ]);

    $data=array();
    $data['shift_name']=$request->name;
    DB::table('shift')->insert($data);
     $notification=array('messege' => 'save!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);



}

public function update(Request $request){


    $data=array();
    $data['shift_name']=$request->name;
    DB::table('shift')->where('id',$request->id)->update($data);
     $notification=array('messege' => 'update!', 'alert-type' => 'success');
        return redirect()->route('Shift.index')->with($notification);



}




public function destroy($id){

  DB::table('shift')->where('id',$id)->delete();
     $notification=array('messege' => 'delete!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);


}


public function edit($id){

  $data=DB::table('shift')->where('id',$id)->first();
   return view('admin.shift.update',compact('data'));


}












public function index(Request $request){

if($request->ajax()){

$df="";
$query=DB::table('shift');
$df=$query->select('shift.*')->get();
return DataTables::of($df)
->addIndexColumn()
->addColumn('action',function($row){

    $actionbtn='

  <a href="'.route('shifter.edit',[$row->id]).'" class="btn btn-info btn-sm edit" 
                          ><i class="fas fa-edit"></i></a>




                         <a href="'.route('shiftde.delete',[$row->id]).'" class="btn btn-danger btn-sm" id="delete"><i class="fas fa-trash"></i>
                         </a>








    ';
    return $actionbtn;
})
->rawColumns(['action'])
->make(true);

}





return view('admin.shift.index');


}




















}
