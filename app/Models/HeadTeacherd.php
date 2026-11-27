<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeadTeacherd extends Model
{   

    protected $table='headteachers';


public function stap(){

     return $this->belongsTo(Employrred::class,'name','name_english');

}





    
    use HasFactory;
}
