<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class classe extends Model
{
    protected $fillable = ['class_name','section'];

    public function subjects(){

        return $this->hasMany(class_subject_teacher::class,'class_id','id');
    }
}
