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



class IndexController extends Controller
{


///notices


public function infocontact(Request $request){
    return view('fronteds.insistute_contact.infoContact');
}













public function admitcssard(Request $request){
    return view('fronteds.admitcontact.index');
}

public function contact(Request $request){
    return view('fronteds.insistute_contact.insistuteContactIndex');
}







public function downloadnotices($image){
    
return response()->download(public_path('notices/'.$image));


}

public function note($image){
    
return response()->download(public_path('notices/'.$image));


}



















    //mothnspayment




  public function monthpayment(){

        $tran_id = "test".rand(1111111,9999999);//unique transection id for every transection 

        $currency= "BDT"; //aamarPay support Two type of currency USD & BDT  

        $amount = "10";   //10 taka is the minimum amount for show card option in aamarPay payment gateway
        
        //For live Store Id & Signature Key please mail to support@aamarpay.com
        $store_id = "aamarpaytest"; 

        $signature_key = "dbb74894e82415a2f7ff0ec3a97e4183"; 

        $url = "https://​sandbox​.aamarpay.com/jsonpost.php"; // for Live Transection use "https://secure.aamarpay.com/jsonpost.php"

        $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
            "store_id": "'.$store_id.'",
            "tran_id": "'.$tran_id.'",
            "success_url": "'.route('ysuccess').'",
            "fail_url": "'.route('fail').'",
            "cancel_url": "'.route('cancel').'",


            "amount": "'.$amount.'",
            "currency": "'.$currency.'",
            "signature_key": "'.$signature_key.'",
            "desc": "Merchant Registration Payment",
            "cus_name": "Name",
            "cus_email": "payer@merchantcusomter.com",
            "cus_add1": "House B-158 Road 22",
            "cus_add2": "Mohakhali DOHS",
            "cus_city": "Dhaka",
            "cus_state": "Dhaka",
            "cus_postcode": "1206",
            "cus_country": "Bangladesh",
            "cus_phone": "+8801704",
            "type": "json"
        }',
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json'
        ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        // dd($response);
        
        $responseObj = json_decode($response);

        if(isset($responseObj->payment_url) && !empty($responseObj->payment_url)) {

            $paymentUrl = $responseObj->payment_url;
            // dd($paymentUrl);
            return redirect()->away($paymentUrl);

        }else{
            echo $response;
        }



    }

    public function psuccess(Request $request){

        $request_id= $request->mer_txnid;

        //verify the transection using Search Transection API 

        $url = "http://sandbox.aamarpay.com/api/v1/trxcheck/request.php?request_id=$request_id&store_id=aamarpaytest&signature_key=dbb74894e82415a2f7ff0ec3a97e4183&type=json";
        
        //For Live Transection Use "http://secure.aamarpay.com/api/v1/trxcheck/request.php"
        
        $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        echo $response;

    }

    public function fail(Request $request){
        return $request;
    }

    public function cancel(){
        return 'Canceled';
    }




















































































































































   






    public function monthlyFree(Request $request){


  $tas=onlineAdmissioned::where('student_id',$request->student_id)->where('year',$request->year)



->first();



if ($tas==true ) {
  
  $data=onlineAdmissioned::where('student_id',$request->student_id)->where('year',$request->year)


 ->get();





     $class=DB::table('class')->get();


     $yeear=DB::table('assigns_frees')->get();




     return view('fronteds.montlyfee.paymented.index',compact('data','class','yeear'));
}

else{


       $notification=array('messege' => 'Invalid_id!', 'alert-type' => 'error');
          return redirect()->back()->with($notification);

}





       
    }

















    public function monthly(Request $request){


     $group=DB::table('groups')->get();

$class=DB::table('class')->get();


$Months=DB::table('assigns_frees')->get();



     $yeear=DB::table('years')->get();

        return view('fronteds.montlyfee.index',compact('yeear','group','class','Months'));
    }
































public function index(Request $request){




$Leave=DB::table('attandansemployyes')->where('Attendances_status','Leave')->get()->count();




$Abset=DB::table('attandansemployyes')->where('Attendances_status','Absent')->get()->count();


$Present=DB::table('attandansemployyes')->where('Attendances_status','Present')->get()->count();


$stafs=DB::table('stafs')->get()->count();



$studentLeave=DB::table('student_attandances')->where('Attendances_status','Leave')->get()->count();



$studentAbset=DB::table('student_attandances')->where('Attendances_status','Absent')->get()->count();

$studentPresent=DB::table('student_attandances')->where('Attendances_status','Present')->get()->count();

$instit=DB::table('institutephotos')->where('status',1)->orderBy('id','DESC')->limit(3)->get();
   

$video=DB::table('videos')->where('status',1)->orderBy('id','DESC')->limit(3)->get();

$notice=DB::table('notices')->where('status',1)->orderBy('id','DESC')->limit(3)->get();


$alnotices=DB::table('notices')->where('status',1)->orderBy('id','DESC')->limit(3)->get();




$studenttotal=DB::table('student_attandances')->get()->count();

$techr=DB::table('principals')->where('prinStatus',1)->orderBy('id','DESC')->limit(1)->get();
$vic=DB::table('principals')->where('vicesStatus',1)->orderBy('id','DESC')->limit(1)->get();


    return view('fronteds.index',compact('alnotices','notice','instit','video','Leave','Abset','Present','stafs','studentLeave','studentAbset','studentPresent','studenttotal','techr','vic'));
}

















public function history(){

  return view('fronteds.onlineadmission.paymenthistory');

}



   public function check(Request $request){


$ty=DB::table('payment_detals')->where('Applications_id',$request->check)->first();
if ($ty==true) {
  $checked=paymentDetails::with(['details'])->where('Applications_id',$request->check)->get();



$pdf=PDF::loadview('fronteds.onlineadmission.check',['checked'=>$checked]);

return $pdf->stream('payment-Details.pdf');



     // return view('fronteds.onlineadmission.check',compact('checked'));
}
else{



       $notification=array('messege' => 'Invalid_id!', 'alert-type' => 'error');
          return redirect()->back()->with($notification);

}




 

}





























}
