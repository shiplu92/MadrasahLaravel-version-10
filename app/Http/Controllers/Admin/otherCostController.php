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




class otherCostController extends Controller
{
    //

public function index(Request $request){



$Admission=DB::table('payment_detals')->get();


$monthly=DB::table('students_monthly_frees')->get();
$exam=DB::table('exam_free_collections')->get();
$employee=DB::table('em_salarys')->get();

$Other=DB::table('othercosts')->get();


$cost=DB::table('othercosts')->get();




    return view('admin.Othercost.index',compact('Admission','monthly','exam','employee','Other','cost'));
}






public function store(Request $request){


    $data=array();
    $data['name']=$request->name;
    $data['Cost']=$request->Amount;
     $data['date']=date('y-m-d');
     DB::table('othercosts')->insert($data);
       $notification=array('messege' => 'Othet Cost Insert!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);
}











}
