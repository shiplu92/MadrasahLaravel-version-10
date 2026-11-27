<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class timeadmitcard extends Model
{

public function subject(){

    return $this->belongsTo(subject::class,'subject_id','id');
}


    protected $table='admitsubtimes';
    use HasFactory;
}
