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

use App\Models\videod;

use DataTables;
use DB;
use Image;
use PDF;
use File;
class videoControllers extends Controller
{
    //

public function delete($id){

$notcs = videod::find($id);
$image_path=public_path('institutevideos/'.$notcs->image);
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
       $request->image->move(public_path('institutevideos'), $imageName);

    }

    $data=array();


    $data['name']=$request->name;

    $data['image']=$imageName;
    $data['status']=$request->Status;


$data['date']=date('y-m-d');
 DB::table('videos')->insert($data);




  $notification=array('messege' => ' videos insert!', 'alert-type' => 'success');
        return redirect()->route('video.lers')->with($notification);







  
}
public function create(){
    return view('admin.AdminFrontedsetting.Video.create'); 
}

public function index(Request $request){




  if($request->ajax()){

            $spi="";
            $query=DB::table('videos');
 $spi=$query->select('videos.*')->get();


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




                        <a href="'.route('vi.ds',[$row->id]).'" class="btn btn-danger btn-sm" id="delete"><i class="fas fa-trash"></i>
                        </a>








                        ';
                       return $actionbtn; 



})


->rawColumns(['action','status'])
       
->make(true);


}



    return view('admin.AdminFrontedsetting.Video.index');
}









public function Aactivevideo($id){

DB::table('videos')->where('id',$id)->update(['status'=>1]);
return response()->json('videos is activate');

}



public function donoativevideo($id){

DB::table('videos')->where('id',$id)->update(['status'=>0]);
return response()->json('videos is INactivate');

}


















}
