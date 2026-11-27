<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use DataTables;
use PDF;
use Hash;
class subjectController extends Controller
{
    //

public function store(Request $request){

$data=array();
$data['subject_name']=$request->name;
$data['code']=$request->code;
DB::table('subjects')->insert($data);


    $notification=array('messege' => 'insert!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);
}































public function update(Request $request){

$data=array();
$data['subject_name']=$request->name;
$data['code']=$request->code;
DB::table('subjects')->where('id',$request->id)->update($data);


    $notification=array('messege' => 'update!', 'alert-type' => 'success');
        return redirect()->route('subjectController.index')->with($notification);
}






















public function edit($id){
    $data=DB::table('subjects')->where('id',$id)->first();
 return view('admin.subject.edit',compact('data'));


}




public function destroy($id){
    $data=DB::table('subjects')->where('id',$id)->delete();


    $notification=array('messege' => 'delete!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);

}











public function index(Request $request){


if ($request->ajax()) {
   
$sub="";
$query=DB::table('subjects');
$sub=$query->select('subjects.*')->get();
return DataTables::of($sub)
->addIndexColumn()
->addColumn('action',function($row){

    $actionbtn='
<a href="'.route('subjectC.edit',[$row->id]).'" class="btn btn-info"><i class="fas fa-edit"></i></a>
<a href="'.route('rtdelete',[$row->id]).'" class="btn btn-danger" id="delete"><i class="fas fa-trash"></i></a>


    ';
    return $actionbtn;
})

->rawColumns(['action'])
->make(true);


}


    return view('admin.subject.index');
}

























}
