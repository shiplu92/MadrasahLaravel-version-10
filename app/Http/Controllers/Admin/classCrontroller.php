<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use DataTables;

class classCrontroller extends Controller
{
    //



public function destroy($id){

  DB::table('class')->where('id',$id)->delete();
     $notification=array('messege' => 'delete!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);


}





public function edit($id){

  $data=DB::table('class')->where('id',$id)->first();
   return view('admin.class.edit',compact('data'));


}


public function update(Request $request){


    $data=array();
    $data['class_name']=$request->name;
    DB::table('class')->where('id',$request->id)->update($data);
     $notification=array('messege' => 'update!', 'alert-type' => 'success');
        return redirect()->route('class.index')->with($notification);



}












public function store(Request $request){
 $this->validate($request,[
        'name'=>'required|unique:class,class_name'

    ]);

    $data=array();
    $data['class_name']=$request->name;

  $data['status']=$request->status;



    
    DB::table('class')->insert($data);
     $notification=array('messege' => 'save!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);



}



























public function index(Request $request){

if($request->ajax()){

$df="";
$query=DB::table('class');
$df=$query->select('class.*')->get();
return DataTables::of($df)
->addIndexColumn()

->editColumn('status',function($row){
    if($row->status==1){
      return '
    
      
 <a href="#" data-id="'.$row->id.'" class="deactive_status">


 <i class="fas fa-thumbs-down text-success"></i> <span class="badge badge-success">


 Active</span> 



 </a>';

    }
    else{
 return '<a href="#" data-id="'.$row->id.'" class="active_status"><i class="fas fa-thumbs-down text-danger"></i> <span class="badge badge-danger">inActive</span> </a>';
    }
})



->addColumn('action',function($row){

    $actionbtn='

  <a href="'.route('class.edit',[$row->id]).'" class="btn btn-info btn-sm edit" 
                          ><i class="fas fa-edit"></i></a>



                         <a href="'.route('class.delete',[$row->id]).'" class="btn btn-danger btn-sm" id="delete"><i class="fas fa-trash"></i>
                         </a>












    ';
    return $actionbtn;
})
->rawColumns(['action','status'])
->make(true);

}





return view('admin.class.index');


}







public function Aactiveclass($id){

DB::table('class')->where('id',$id)->update(['status'=>1]);
return response()->json('class is activate');

}



public function deactiveclass($id){

DB::table('class')->where('id',$id)->update(['status'=>0]);
return response()->json('class is INactivate');

}





























}
