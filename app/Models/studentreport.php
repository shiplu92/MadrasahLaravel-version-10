<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class studentreport extends Model
{
    use HasFactory;

    protected $table='student_attandances';

    public function sreport(){

        return $this->belongsTo(onlineAdmissioned::class,'student_id','student_id');
    }

    public function cld(){

        return $this->belongsTo(classed::class,'class','id');
    }







}
