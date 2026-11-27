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

use App\Models\instituteimgage;

use DataTables;
use DB;
use Image;
use PDF;
use File;
class InstituteControllers extends Controller
{
    //



public function delete($id){

$notcs = instituteimgage::find($id);
$image_path=public_path('institutePhoto/'.$notcs->image);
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
       $request->image->move(public_path('institutePhoto'), $imageName);

    }

    $data=array();


    $data['name']=$request->name;

    $data['image']=$imageName;
    $data['status']=$request->Status;


$data['date']=date('y-m-d');
 DB::table('institutephotos')->insert($data);




  $notification=array('messege' => ' institutePhoto insert!', 'alert-type' => 'success');
        return redirect()->route('Insti.tuteControllers')->with($notification);







  
}

public function create(){
    return view('admin.AdminFrontedsetting.Institute.create'); 
}

public function index(Request $request){


  if($request->ajax()){

            $spi="";
            $query=DB::table('institutephotos');
 $spi=$query->select('institutephotos.*')->get();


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




                        <a href="'.route('nInstituteCos',[$row->id]).'" class="btn btn-danger btn-sm" id="delete"><i class="fas fa-trash"></i>
                        </a>








                        ';
                       return $actionbtn; 



})


->rawColumns(['action','status'])
       
->make(true);


}























    return view('admin.AdminFrontedsetting.Institute.index');
}


public function activephoto($id){

DB::table('institutephotos')->where('id',$id)->update(['status'=>1]);
return response()->json('institutephotos is activate');

}



public function noativephoto($id){

DB::table('institutephotos')->where('id',$id)->update(['status'=>0]);
return response()->json('institutephotos is INactivate');

}






}
