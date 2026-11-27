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

class noticeController extends Controller
{
    //

public function downloadnoticpdf($image){

    return response()->download(public_path('notices/'.$image));
}








    public function AllNotices(Request $request){

    $ALLnotice=DB::table('notices')->get();


        return view('fronteds.notices.allnotices',compact('ALLnotice'));
    }



    
}
