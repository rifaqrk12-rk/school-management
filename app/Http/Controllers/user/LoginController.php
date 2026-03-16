<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\class_subject_teacher;
use Carbon\Carbon;
use App\Models\timetable;
class LoginController extends Controller
{
    public function index(Request $request){


        $data=User::where('email',$request->email)->where('password',$request->password)->first();

        if($data){

            session()->put('user_id',$data->id);
            session()->put('email',$data->email);
            session()->put('role',$data->role);
            return redirect()->route('admin-dashb')->with('success','Welcome To Dashboard');
        }
        else{
            return redirect()->route('login')->with('error','Something Went Wrong');
        }

    
    }

    public function logout(){

        session()->flush();
        return redirect()->route('login')->with('success','You are Successfully Logout');

    }

    public function testing(){

      $date=Carbon::now()->toDateString();
        $timetable = timetable::with(['classes', 'days', 'periods', 'subjects', 'teachers'])
            ->where('class_id', 1)->where('academic_year',$date)
            ->get();

            return $timetable->groupBy('day_id');
    }
}
