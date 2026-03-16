<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\user\LoginController;
use App\Http\Middleware\CheckUser;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('user.login');
})->name('login');

Route::get('login-process', [LoginController::class, 'index']);



Route::middleware(CheckUser::class)->group(function () {

   

    Route::get('admin-dashb',[DashboardController::class,'index'])->name('admin-dashb');

    Route::get('logout', [LoginController::class, 'logout']);

    //classes
    Route::view('classes','classes.add-class');

    //teacher
    Route::view('teacher','teacher.add-teacher');
        //subject

    Route::view('subject','Subject.addsubject');

    //class subject teacher
    Route::view('assign','assign.class_subject_teacher');

    //days
    Route::view('days','timetable.days');

    //periods

    Route::view('periods','timetable.periods');

    Route::view('generate','timetable.generatetimetable');

    Route::get('test',[LoginController::class,'testing']);

    //view timetable
    Route::view('view-timetable','timetable.view-timetable');

    //view assing
    Route::view('view-Assign','assign.view-assign');

    //add students
    Route::view('add-students','student.add-student');

    //view students

    Route::view('view-students','student.view-student');

});
