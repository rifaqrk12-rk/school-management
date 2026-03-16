<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\classe;
use App\Models\Subject;
use App\Models\teacher;
use App\Models\student;

class DashboardController extends Controller
{

    public function index()
    {

        $totalteachers = teacher::count();
        $totalclass = classe::count();
        $totalsubject = Subject::count();
        $totalstudents=student::count();

        $perclass=50;
        $totalcapacity=$totalclass * $perclass; //500

        $percentage=round(($totalstudents/$totalcapacity)*100);
        $availibleseats=$totalcapacity-$totalstudents;


        $data=[

            'totalteacher'=>$totalteachers,
            'totalclass'=>$totalclass,
            'totalsubject'=>$totalsubject,
            'totalstudent'=>$totalstudents,
            'availibleseats'=>$availibleseats,
            'percentage'=>$percentage

        ];


        return view('dashboard.admin-dashboard',$data);

      }
}
