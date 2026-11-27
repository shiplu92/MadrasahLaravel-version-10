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
use App\Models\EmploLeaved;
use App\Models\EmAttentans;


use DataTables;
use DB;
use Image;
use PDF;
use File;
class EmployeeSalaryController extends Controller
{
    //


public function store(Request $request){
    $coundmasg=$request->checkmasg;
    if ($coundmasg !=Null) {
       
       for ($i=0; $i <count($coundmasg) ; $i++) { 
           $data=array();

           $data['Employee_id']=$request->Employee_id[$coundmasg[$i]];

            $data['Salary']=$request->Totalsalary[$coundmasg[$i]];
            $data['date']=date('y-m-d');
            $data['status']=1;
            DB::table('em_salarys')->insert($data);


       }
    }




      $notification=array('messege' => 'save!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);
}




public function salary(Request $request){

    $date=date('y-m',strtotime($request->date));
    if($date!=''){
        $where[]=['date','like',$date.'%'];
    }
$allstudent=EmAttentans::where($where)
->with(['empa'])
->get();



$html['thsource']='<th style="color:white">SL-NO</th>';
$html['thsource'].='<th style="color:white">Employee_id</th>';
$html['thsource'].='<th style="color:white">Name</th>';
$html['thsource'].='<th style="color:white">Phone</th>';
$html['thsource'].='<th style="color:white">Father_Name</th>';
$html['thsource'].='<th style="color:white">salary</th>';
$html['thsource'].='<th style="color:white">Paid</th>';







foreach ($allstudent as $key => $v) {


$total=EmAttentans::with(['empa'])->where($where)->where('Employee_id',$v->Employee_id)->get();

$abset=count($total->where('Attendances_status','Absent'));
   





    $color='success';
    $html[$key]['tdsource']='<td>'.($key+1).'</td>';
       $html[$key]['tdsource'].='<td>'.$v->Employee_id.
       
 '<input type="hidden" name="Employee_id[]" value="'.$v->Employee_id.'" >'.

    



       '</td>';


   $salart=(float)$v['empa']['Salary'];
       $salaryDay=(float)$salart/30;
       $totalsalaryminis=(float)$abset*(float)$salaryDay;
       $Totalsalary=(float)$salart-(float)$totalsalaryminis;


   $html[$key]['tdsource'].='<td>'.$v['empa']['name_english'].'</td>';
  

   $html[$key]['tdsource'].='<td>'.$v['empa']['Phone_mobile'].'</td>';

   $html[$key]['tdsource'].='<td>'.$v['empa']['father_name'].




   '</td>';




     $html[$key]['tdsource'].='<td>'.$Totalsalary.
       
 '<input type="hidden" name="Totalsalary[]" value="'.$Totalsalary.'" >'.

    



       '</td>';






$html[$key]['tdsource'].='<td>'


.'<input type="checkbox" name="checkmasg[]" value="'.$key.'"  class="form-control">'.



   '</td>';







}

return response()->json(@$html);

}

















    public function index(Request $request){
       
     if ($request->ajax()) {
        

    $ty="";

    $query=DB::table('em_salarys');
         $ty=$query->select('em_salarys.*')->get();
         return DataTables::of($ty)
         ->addIndexColumn()
         ->editColumn('status',function($row){
            if($row->status==1){



                return'

                 <p class="btn btn-danger text-center" >Paid</p>


            ';
            }
            else{
    return'

                 <p>UnPaid</p>


            ';


            }
           
         })

         ->addColumn('action',function($row){

            $actionbtn='';
            return $actionbtn;
         })
         ->rawColumns(['action','status'])
         ->make(true);

     }












        return view('admin.Employee.EmployeeSalary.index');
    }


















    

    public function create(Request $request){


        return view('admin.Employee.EmployeeSalary.create');
    }

















}
