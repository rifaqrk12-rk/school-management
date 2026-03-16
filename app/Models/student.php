<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class student extends Model
{
    protected $fillable = ['name','father_name','dob','email','phone','address','admission_no','class_id','admission_date'];
}
