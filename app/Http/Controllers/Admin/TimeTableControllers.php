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
use App\Models\Times;
use App\Models\subject;
use App\Models\Rooms;



use DataTables;
use DB;
use Image;
use PDF;
use File;
class TimeTableControllers extends Controller
{
    // 
   










public function delete($id){

DB::table('time_tables')->where('id',$id)->delete();
 $notification=array('messege' => ' delete!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);

}



























public function routing(Request $request){

$tyu=DB::table('time_tables')->where('Year',$request->yearsd)
->where('Class',$request->classui)->where('Group_id',$request->gty)->first();

if ($tyu==true) {


   $tpi=Times::with(['gp','yea','cls','sub','rooms'])->where('Year',$request->yearsd)
->where('Class',$request->classui)->where('Group_id',$request->gty)->get();

return view('admin.TimeTable.routing',compact('tpi'));



      $notification=array('messege' => ' success!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);
}
else{

      $notification=array('messege' => ' Invaid data!', 'alert-type' => 'error');
        return redirect()->back()->with($notification);
}







}




















public function store(Request $request){

$data=array();
$data['start_time']=$request->time;
$data['end_time']=$request->adfree;
$data['teacher_name']=$request->tename;
$data['teacher_id']=$request->Employee_id;
$data['Subject']=$request->subj;
$data['Class']=$request->classui;
$data['Year']=$request->yearsd;
$data['Group_id']=$request->gty;
$data['status']=$request->roomclass;


$data['week']=$request->Week;
$data['period']=$request->per;

DB::table('time_tables')->insert($data);





  $notification=array('messege' => ' TimeTable!', 'alert-type' => 'success');
        return redirect()->route('TimeTaContro.inde')->with($notification);
}


















public function teacherid($id)  //subcategory_id
    {


        $data =DB::table('stafs')->where('name_english',$id)->get();
    return response()->json($data);

       

    


    }











public function create(){
$data=DB::table('stafs')->get();
$sub=DB::table('subjects')->get();

$clb=DB::table('class')->get();

$yearsd=DB::table('years')->get();
$gty=DB::table('groups')->get();

$roomclass=DB::table('roomclass')->get();

return view('admin.TimeTable.create',compact('data','sub','clb','yearsd','gty','roomclass'));


}
















    public function index(Request $request){

  if ($request->ajax()) {
      $dg='';
      $query=DB::table('time_tables')->leftjoin('years','time_tables.Year','years.id')
      ->leftjoin('groups','time_tables.Group_id','groups.id')

      ->leftjoin('class','time_tables.Class','class.id') 

      ->leftjoin('roomclass','time_tables.status','roomclass.id');


      $dg=$query->select('time_tables.*','groups.group_id','years.session','class.class_name','roomclass.room_name','roomclass.old_room')->get();
      return DataTables::of($dg)
      ->addIndexColumn()
      ->addColumn('action',function($row){

        $actionbtn='

                         <a href="'.route('TimeTaCro.uting',[$row->id]).'" class="btn btn-danger btn-sm" id="delete"><i class="fas fa-trash"></i>
                         </a>






        ';
        return $actionbtn;
      })
      ->rawColumns(['action'])
      ->make(true);

  }

    return view('admin.TimeTable.index');

    }


















}
