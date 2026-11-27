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
use App\Models\pincipile;



use DataTables;
use DB;
use Image;
use PDF;
use File;
class FrontentControllers extends Controller
{
    //
  




public function delete($id){

$princ = pincipile::find($id);
$image_path=public_path('principal/'.$princ->image);
if(file_exists($image_path)){

  unlink($image_path);
}





 $princ->delete();

      



  $notification=array('messege' => ' delete !', 'alert-type' => 'success');
        return redirect()->back()->with($notification);



}

















public function index(Request $request){


  if($request->ajax()){

            $wspi="";
            $query=DB::table('principals');
 $wspi=$query->select('principals.*')->get();


             return DataTables::of($wspi)
            ->addIndexColumn()


->editColumn('prinStatus',function($row){
    if($row->prinStatus==1){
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



->editColumn('vicesStatus',function($row){
    if($row->vicesStatus==1){
      return '
    
      
 <a href="#" data-id="'.$row->id.'" class="vpdeactive_status">


 <i class="fas fa-thumbs-down text-success"></i> <span class="badge badge-success">


 Active</span> 



 </a>';

    }
    else{
 return '<a href="#" data-id="'.$row->id.'" class="pactive_status"><i class="fas fa-thumbs-down text-danger"></i> <span class="badge badge-danger">inActive</span> </a>';
    }
})
















































->addColumn('action',function($row){


        $actionbtn='




                        <a href="'.route('pin.gh',[$row->id]).'" class="btn btn-danger btn-sm" id="delete"><i class="fas fa-trash"></i>
                        </a>








                        ';
                       return $actionbtn; 



})


->rawColumns(['action','prinStatus','vicesStatus'])
       
->make(true);


}














    return view('admin.AdminFrontedsetting.pincipals.index');

}


public function create(){

return view('admin.AdminFrontedsetting.pincipals.create');



}








public function store(Request $request){


        $imageName=null;
       if(isset($request->image)){

//upload image
       $imageName=uniqid().'.'.$request->image->extension();
       $request->image->move(public_path('principal'), $imageName);

    }





    $data=array();


    $data['name']=$request->name;

    $data['image']=$imageName;

$data['postion']=$request->posti;
$data['details']=$request->dtname;



    $data['prinStatus']=$request->PrinStatus;

    $data['vicesStatus']=$request->ViceStatus;


 DB::table('principals')->insert($data);




  $notification=array('messege' => ' principals insert!', 'alert-type' => 'success');
        return redirect()->route('FrontentCon.trollers')->with($notification);







  
}













public function Aactiveprincipla($id){

DB::table('principals')->where('id',$id)->update(['prinStatus'=>1]);
return response()->json('principals is activate');

}



public function detiveprincipla($id){

DB::table('principals')->where('id',$id)->update(['prinStatus'=>0]);
return response()->json('principals is INactivate');

}


///////vices principal Status

public function activevices($id){

DB::table('principals')->where('id',$id)->update(['vicesStatus'=>1]);
return response()->json('Vicesprincipals is activate');

}






public function deactivices($id){

DB::table('principals')->where('id',$id)->update(['vicesStatus'=>0]);
return response()->json('Vicesprincipals is  INactivate');

}












}
