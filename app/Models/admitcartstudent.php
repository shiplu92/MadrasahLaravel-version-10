<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class admitcartstudent extends Model
{

protected $table='admitcarts';

public function exty(){
    return $this->belongsTo(Examtype::class,'Exam_type','id');
}


public function timeexasubject(){
    return $this->belongsTo(timeadmitcard::class,'Amount','time');
}


public function studet(){
    return $this->belongsTo(onlineAdmissioned::class,'student_id','student_id');
}






public function year(){
    return $this->belongsTo(year::class,'year_id','id');
}

    use HasFactory;
}
