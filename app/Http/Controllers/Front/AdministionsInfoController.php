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

use DB;
use PDF;
class AdministionsInfoController extends Controller
{
    //

public function index(Request $request){

$data=DB::table('principals')
 ->get();

return view('fronteds.Administations.administation',compact('data'));

}








}
