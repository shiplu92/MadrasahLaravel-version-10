<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use DataTables;

class AssingSubjectController extends Controller
{
    //



public function index(Request $request){

if($request->ajax()){

$df="";
$query=DB::table('subject_assings')->leftjoin('subjects','subject_assings.subject_id','subjects.id');


$df=$query->select('subject_assings.*','subjects.subject_name')->get();
return DataTables::of($df)
->addIndexColumn()
->addColumn('action',function($row){

    $actionbtn='

 
                         <a href="'.route('destroy.io',[$row->id]).'" class="btn btn-danger btn-sm" id="delete"><i class="fas fa-trash"></i>
                         </a>




    ';
    return $actionbtn;
})
->rawColumns(['action'])
->make(true);

}





return view('admin.assingsubject.index');


}











public function store(Request $request){
    $nameCount=count($request->Subject);

if ($nameCount !=Null) {
    for ($i=0; $i <$nameCount ; $i++) { 
       $data=array();
       $data['class_id']=$request->Class;
        $data['group_id']=$request->group_id;

          $data['subject_id']=$request->Subject[$i];
 $data['subject_mark']=$request->FullMark[$i];

                 $data['pass_mark']=$request->PassMark[$i];
  $data['total_mark']=$request->GetMark[$i];
  DB::table('subject_assings')->insert($data);


    }
}





      $notification=array('messege' => 'save!', 'alert-type' => 'success');
        return redirect()->route('AssingSubjectController.index')->with($notification);

}






public function destroy($id){

DB::table('subject_assings')->where('id',$id)->delete();

      $notification=array('messege' => 'delete successfully!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);

}

















public function create(){

$rt=DB::table('years')->get();

$gp=DB::table('groups')->get();

$tt=DB::table('class')->get();
$io=DB::table('subjects')->get();


return view('admin.assingsubject.create',compact('rt','gp','tt','io'));


}


















}
