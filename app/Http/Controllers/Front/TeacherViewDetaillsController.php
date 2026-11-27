<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\onlineAdmissioned;
use App\Models\studentLoginged;

use App\Models\paymentDetails;


use App\Models\year;


use App\Models\monthlyfeed;

use App\Models\classed;
use App\Models\group;
use App\Models\shifted;
use App\Models\HeadTeacherd;
use App\Models\Employrred;
use App\Models\employeelog;
use App\Models\designated;


use DB;
use PDF;
class TeacherViewDetaillsController extends Controller
{
    //  

    public function index($id){
        $ty=DB::table('principals')->where('id',$id)->first();

        return view('fronteds.techerview.index',compact('ty'));


    }

public function headTeacher(Request $request){

  $data=HeadTeacherd::all();


 return view('fronteds.techerview.headTeacher',compact('data'));

}










}
