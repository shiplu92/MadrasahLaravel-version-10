<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class marked extends Model
{
    use HasFactory;
    protected $table='marks';



public function marty(){

    return $this->belongsTo(onlineAdmissioned::class,'student_id','student_id');
}




public function examty(){

    return $this->belongsTo(Examtype::class,'examtype_id','id');
}



public function spi(){

    return $this->belongsTo(classed::class,'class_id','id');
}



public function dpi(){

    return $this->belongsTo(group::class,'group_id','id');
}

public function bpi(){

    return $this->belongsTo(year::class,'year_id','id');
}


public function assinsub(){

    return $this->belongsTo(assingsubjected::class,'subject_id','id');
}










}
