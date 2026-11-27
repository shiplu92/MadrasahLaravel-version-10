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

use DataTables;
use DB;
use Image;
use PDF;
use File;
class classRoomController extends Controller
{
    //




public function edit($id){
$data=DB::table('roomclass')->where('id',$id)->first();
return view('admin.ClassRooms.edit',compact('data'));

}



















public function delete($id){


    DB::table('roomclass')->where('id',$id)->delete();


     $notification=array('messege' => 'delete!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);
}

















public function store(Request $request){

 // $this->validate($request,[
 //        'room_name'=>'required|unique:roomclass,room_name'

 //    ]);
 $data=array();
 $data['room_name']=$request->room_name;
 $data['old_room']=$request->Building;

DB::table('roomclass')->insert($data);
 $notification=array('messege' => 'insert!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);


}



public function update(Request $request){

 
 $data=array();
 $data['room_name']=$request->room_name;
 $data['old_room']=$request->Building;

DB::table('roomclass')->where('id',$request->id)->update($data);
 $notification=array('messege' => 'update!', 'alert-type' => 'success');
        return redirect()->route('TclassRoomController')->with($notification);


}




















public function index(Request $request){

if($request->ajax()){

$df="";
$query=DB::table('roomclass');
$df=$query->select('roomclass.*')->get();
return DataTables::of($df)
->addIndexColumn()
->addColumn('action',function($row){

    $actionbtn='

 <a href="'.route('TclassRoomController.edit',[$row->id]).'" class="btn btn-info btn-sm edit" 
                          ><i class="fas fa-edit"></i></a>


                         <a href="'.route('TclassRoomCont.delete',[$row->id]).'" class="btn btn-danger btn-sm" id="delete"><i class="fas fa-trash"></i>
                         </a>











    ';
    return $actionbtn;
})
->rawColumns(['action'])
->make(true);

}




    return view('admin.ClassRooms.index');
}























}
