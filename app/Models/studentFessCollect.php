<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class studentFessCollect extends Model
{
    use HasFactory;

    protected $table='exam_free_collections';

    public function exa(){
        return $this->belongsTo(onlineAdmissioned::class,'student_id','student_id');
    }

      public function yer(){
        return $this->belongsTo(year::class,'year_id','id');
    }
      

}
