<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmAttentans extends Model
{
    use HasFactory;
    protected $table='attandansemployyes';

    public function empa(){

        return $this->belongsTo(Employrred::class,'Employee_id','Employee_id');
    }
}
