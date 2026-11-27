<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class onlineAdmissioned extends Model
{
    use HasFactory;

    protected $table='admissions';


     public function yeare()
    {
        return $this->belongsTo(year::class,'year','id');
    } 

   public function class()
    {
        return $this->belongsTo(classed::class,'class_id','id');
    } 

     public function group()
    {
        return $this->belongsTo(group::class,'group_id','id');
    } 

   public function shift()
    {
        return $this->belongsTo(shifted::class,'shift_id','id');
    } 


   public function monthlyfeed()
    {
        return $this->belongsTo(monthlyfeed::class,'class_id','class_id');
    } 


   public function monthlyfeeder()
    {
        return $this->belongsTo(monthlyfeed::class,'group_id','group_name');
    } 







}
