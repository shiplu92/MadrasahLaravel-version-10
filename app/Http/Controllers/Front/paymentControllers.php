<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\onlineAdmissioned;
use App\Models\studentLoginged;

use Dompdf\Dompdf;
use Dompdf\Options;
use DB;
use Image;
use PDF;
use File;



class paymentControllers extends Controller
{
    //




public function Getdeparment($id)  //
    {
        $data=DB::table('students_fee_details')->where('group_id',$id)->get();
        return response()->json($data);
    }













  



    public function payment(Request $request){

     



        $pyau=DB::table('amarpaybds')->first();



        if ($pyau->store_id==null) {
           
       $notification=array('messege' => 'save!', 'alert-type' => 'error');
          return redirect()->back()->with($notification);

        }else{
              

              if ($pyau->status==1) {
                 $url = "https://​secure​.aamarpay.com/jsonpost.php";
              }

              else{
          $url = "https://​sandbox​.aamarpay.com/jsonpost.php";

              }
              
        $tran_id = "test".rand(1111111,9999999);//unique transection id for every transection 

        $currency= "BDT"; //aamarPay support Two type of currency USD & BDT  

        $amount = $pyau->Amount;   //10 taka is the minimum amount for show card option in aamarPay payment gateway
        
        //For live Store Id & Signature Key please mail to support@aamarpay.com
        $store_id =$pyau->store_id; 

        $signature_key = $pyau->signature_key; 

        // $url = "https://​sandbox​.aamarpay.com/jsonpost.php"; // for Live Transection use "https://secure.aamarpay.com/jsonpost.php"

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
            "success_url": "'.route('success').'",
            "fail_url": "'.route('fail').'",
            "cancel_url": "'.route('cancel').'",
            "amount": "'.$amount.'",
            "currency": "'.$currency.'",
            "signature_key": "'.$signature_key.'",
            "desc": "Merchant Registration Payment",
            "cus_name": "'.$request->name_english.'",
            "cus_email": "payer@merchantcusomter.com",
            "cus_add1": "",
            "cus_add2": "",
            "cus_city": "",
            "cus_state": "Dhaka",

            "cus_postcode": "1206",
            "cus_country": "Bangladesh",
            "cus_phone": "+8801704",
 


            "opt_a":"'.$request->passpord.'",
            "opt_b":"'.$request->username.'",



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



    }

    public function success(Request $request){





        
$pyau=DB::table('amarpaybds')->first();
        $request_id= $request->mer_txnid;

 $data=array();
 
  $data['student_Name']=$request->cus_name;

 $data['Applications_id']=$request->opt_a;
$data['student_id']=$request->opt_b;


 $data['Amount']=$pyau->Amount;


$data['status']=1;
$data['date']=date('y-m-d');
DB::table('payment_detals')->insert($data);
 

  



$ey=PDF::loadview('fronteds.onlineadmission.bdpay.print',['data'=>$data],


    ['format' => 'A4-L']);



$ey->SetProtection(['copy', 'print'], '', 'pass');

return $ey->stream('paymentDetails.pdf');

   


    }

    public function fail(Request $request){
         return $request;


     


       
    }

    public function cancel(){
        return 'Canceled';
    }












































}
