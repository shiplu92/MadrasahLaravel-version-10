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

use App\Models\noticed;



use DataTables;
use DB;
use Image;
use PDF;
use File;
class noticesControllers extends Controller
{
    //


public function delete($id){

$notcs = noticed::find($id);
$image_path=public_path('notices/'.$notcs->image);
if(file_exists($image_path)){

  unlink($image_path);
}





 $notcs->delete();

      



  $notification=array('messege' => ' delete notices!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);



}












public function store(Request $request){


        $imageName=null;
       if(isset($request->image)){

//upload image
       $imageName=uniqid().'.'.$request->image->extension();
       $request->image->move(public_path('notices'), $imageName);

    }

    $data=array();


    $data['name']=$request->name;

    $data['image']=$imageName;
    $data['status']=$request->Status;


$data['date']=date('y-m-d');
 DB::table('notices')->insert($data);




  $notification=array('messege' => ' notices insert!', 'alert-type' => 'success');
        return redirect()->route('notices.Controllers')->with($notification);







  
}










  public function index(Request   $request){
   if($request->ajax()){

            $spi="";
            $query=DB::table('notices');
 $spi=$query->select('notices.*')->get();


             return DataTables::of($spi)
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




                        <a href="'.route('no.tices',[$row->id]).'" class="btn btn-danger btn-sm" id="delete"><i class="fas fa-trash"></i>
                        </a>








                        ';
                       return $actionbtn; 



})


->rawColumns(['action','status'])
       
->make(true);


}





    return view('admin.notices.index');


  }



public function activenotice($id){

DB::table('notices')->where('id',$id)->update(['status'=>1]);
return response()->json('notices is activate');

}



public function noativenotice($id){

DB::table('notices')->where('id',$id)->update(['status'=>0]);
return response()->json('notices is INactivate');

}








public function create(){
return view('admin.notices.create');


}







}
