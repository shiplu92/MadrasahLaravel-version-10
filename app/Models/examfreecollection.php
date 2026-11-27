<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class examfreecollection extends Model
{

    
   protected $table='exam_free_collections';

   public function year(){

      return $this->belongsTo(year::class,'year_id','id');
   }


 public function class(){

      return $this->belongsTo(classed::class,'class_id','id');
   }



 public function typ(){

      return $this->belongsTo(Examtype::class,'Exam_type','id');
   }





 public function gp(){

      return $this->belongsTo(group::class,'group_id','id');
   }















    use HasFactory;
}
