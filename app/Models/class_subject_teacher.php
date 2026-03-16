<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class class_subject_teacher extends Model
{
    protected $fillable = ['teacher_id','subject_id','class_id'];

    public function teacher(){
        return $this->belongsTo(teacher::class,'teacher_id','id');
    }

    public function subject(){

            return $this->belongsTo(Subject::class,'subject_id','id');
    }

    public function classe(){

        return $this->belongsTo(Classe::class,'class_id','id');

    }
}
