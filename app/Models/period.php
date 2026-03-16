<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class period extends Model
{
    protected $fillable = ['name','start_time','end_time'];
}
