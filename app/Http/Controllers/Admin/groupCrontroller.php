<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use DB;
use DataTables;

class groupCrontroller extends Controller
{
    //


public function store(Request $request){


    $data=array();
    $data['group_id']=$request->name;
    DB::table('groups')->insert($data);
     $notification=array('messege' => 'save!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);



}




public function destroy($id){

  DB::table('groups')->where('id',$id)->delete();
     $notification=array('messege' => 'delete!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);


}


public function edit($id){

  $data=DB::table('groups')->where('id',$id)->first();
   return view('admin.group.update',compact('data'));


}

public function update(Request $request){


    $data=array();
    $data['group_id']=$request->name;
    DB::table('groups')->where('id',$request->id)->update($data);
     $notification=array('messege' => 'update!', 'alert-type' => 'success');
        return redirect()->route('group.index')->with($notification);



}







public function index(Request $request){

if($request->ajax()){

$df="";
$query=DB::table('groups');
$df=$query->select('groups.*')->get();
return DataTables::of($df)
->addIndexColumn()
->addColumn('action',function($row){

    $actionbtn='

  <a href="'.route('grouped.edit',[$row->id]).'" class="btn btn-info btn-sm edit" 
                          ><i class="fas fa-edit"></i></a>




                         <a href="'.route('group.delete',[$row->id]).'" class="btn btn-danger btn-sm" id="delete"><i class="fas fa-trash"></i>
                         </a>





    ';
    return $actionbtn;
})
->rawColumns(['action'])
->make(true);

}





return view('admin.group.index');


}





























    
}
