<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmploLeaved extends Model
{
    use HasFactory;
    protected $table='emploeaves';
public function leav(){
    return $this->belongsTo(Employrred::class,'em_name','name_english');
}



}
