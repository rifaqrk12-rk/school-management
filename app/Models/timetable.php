<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class timetable extends Model
{
    protected $fillable = ['day_id','class_id','period_id','teacher_id','subject_id','academic_year'];

    public function days(){
        return $this->belongsTo(day::class,'day_id','id');
    }

    public function classes(){

        return $this->belongsTo(classe::class,'class_id','id');

    }

    public function periods(){

        return $this->belongsTo(period::class,'period_id','id');
    }

    public function teachers(){
        return $this->belongsTo(teacher::class,'teacher_id','id');
    }

    public function subjects(){
        return $this->belongsTo(subject::class,'subject_id','id');
    }

}
