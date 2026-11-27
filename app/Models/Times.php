<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Times extends Model
{
    use HasFactory;
    protected $table='time_tables';



public function gp(){

    return $this->belongsTo(group::class,'Group_id','id');
}

  

public function yea(){

    return $this->belongsTo(year::class,'Year','id');
}


public function cls(){

    return $this->belongsTo(classed::class,'Class','id');
}


public function sub(){

    return $this->belongsTo(subject::class,'Subject','id');
}

public function rooms(){

    return $this->belongsTo(Rooms::class,'status','id');
}








}
