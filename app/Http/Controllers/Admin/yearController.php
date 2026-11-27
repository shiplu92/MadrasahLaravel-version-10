<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use DataTables;
class yearController extends Controller
{
    //

public function destroy($id){

  DB::table('years')->where('id',$id)->delete();
     $notification=array('messege' => 'delete!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);


}







public function edit($id){

  $data=DB::table('years')->where('id',$id)->first();
   return view('admin.year.update',compact('data'));


}














public function update(Request $request){


    $data=array();
    $data['session']=$request->name;
    DB::table('years')->where('id',$request->id)->update($data);
     $notification=array('messege' => 'update!', 'alert-type' => 'success');
        return redirect()->route('year.index')->with($notification);



}























public function store(Request $request){
 $this->validate($request,[
        'name'=>'required|unique:years,session'

    ]);

    $data=array();
    $data['session']=$request->name;
    DB::table('years')->insert($data);
     $notification=array('messege' => 'save!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);



}

















public function index(Request $request){

if($request->ajax()){

$df="";
$query=DB::table('years');
$df=$query->select('years.*')->get();
return DataTables::of($df)
->addIndexColumn()
->addColumn('action',function($row){

    $actionbtn='






   <a href="'.route('sk.edit',[$row->id]).'" class="btn btn-info btn-sm edit" 
                         ><i class="fas fa-edit"></i></a>



                        <a href="'.route('yearController.delete',[$row->id]).'" class="btn btn-danger btn-sm" id="delete"><i class="fas fa-trash"></i>
                        </a>











    ';
    return $actionbtn;
})
->rawColumns(['action'])
->make(true);

}





return view('admin.year.index');


}






















}
