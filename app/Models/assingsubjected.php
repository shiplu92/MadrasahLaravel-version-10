<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class assingsubjected extends Model
{
    use HasFactory;

    protected $table='subject_assings';


public function sub(){

    return $this->belongsTo(subject::class,'subject_id','id');
}






}
