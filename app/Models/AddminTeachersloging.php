<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AddminTeachersloging extends Model
{
    use HasFactory;
 protected $table='stafs_loging';
    


public function time(){

    return $this->belongsTo(Times::class,'Employee_id','teacher_id');
}

public function clssub(){

    return $this->belongsTo(subject::class,'Subject','id');
}

public function clsroom(){

    return $this->belongsTo(Rooms::class,'status','id');
}
public function class(){

    return $this->belongsTo(classed::class,'Class','id');
}


    
}
