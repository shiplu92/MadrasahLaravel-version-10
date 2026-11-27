<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class paymentDetails extends Model
{
    use HasFactory;

    protected $table='payment_detals';


    public function details(){

        return $this->belongsTo(onlineAdmissioned::class,'student_id','student_id');
    }
}
