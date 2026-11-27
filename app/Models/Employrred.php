<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employrred extends Model
{
    use HasFactory;

    protected $table='stafs';

public function des(){

     return $this->belongsTo(designated::class,'Desing','id');

}




}
