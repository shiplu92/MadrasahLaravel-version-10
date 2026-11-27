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
use App\Models\HeadTeacherd;




use DataTables;
use DB;
use Image;
use PDF;
use File;
class HeadTeacherController extends Controller
{
    //

    public function delete($id){

DB::table('headteachers')->where('id',$id)->delete();
 $notification=array('messege' => ' delete!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);

}



public function store(Request $request){

$data=array();

$data['name']=$request->tname;
$data['postion']=$request->positon_id;



$data['details']=$request->ty;


$data['Status']=$request->Status;

$data['date']=date('y-m-d');

DB::table('headteachers')->insert($data);





  $notification=array('messege' => ' HeadTeacher!', 'alert-type' => 'success');
        return redirect()->route('head.index')->with($notification);
}





public function hedteacherid($id)  //subcategory_id
    {


        $data =DB::table('stafs')->where('name_english',$id)->leftjoin('desis','stafs.Desing','desis.id')

->select('stafs.*','desis.postion')
        ->get();
    return response()->json($data);

       

    


    }

public function create(){
    $data=DB::table('stafs')->get();
    return view('admin.AdminFrontedsetting.HeadTeacher.create',compact('data')); 
}



public function index(Request $request){




  if($request->ajax()){

            $spi="";
            $query=DB::table('headteachers')->leftjoin('stafs','headteachers.postion','stafs.id')
            ->leftjoin('desis','stafs.Desing','desis.id')
            ;
 $spi=$query->select('headteachers.*','stafs.Desing','desis.postion')->get();


             return DataTables::of($spi)
            ->addIndexColumn()


->editColumn('Status',function($row){
    if($row->Status==1){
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




      <a href="'.route('destory.dhead',[$row->id]).'" class="btn btn-danger btn-sm" id="delete"><i class="fas fa-trash"></i>
                         </a>







                        ';
                       return $actionbtn; 



})


->rawColumns(['action','Status'])
       
->make(true);


}



    return view('admin.AdminFrontedsetting.HeadTeacher.index');
}






public function AactiveHead($id){

DB::table('headteachers')->where('id',$id)->update(['Status'=>1]);
return response()->json('HeadTeacher is activate');

}



public function donoativHead($id){

DB::table('headteachers')->where('id',$id)->update(['Status'=>0]);
return response()->json('HeadTeacher is INactivate');

}















}
