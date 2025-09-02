<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class studentsController extends Controller
{
    //

    public function dashboard() {

        // Students all courses ...............
        $courses = Auth::user()->lessons->count();
        // $course = Enrollment::join('courses', 'courses.id', '=', 'enrollments.course_id')
        // ->where('enrollments.enrolls', '=', Auth::id())->get();
        // $courses = $course->count();

        // the current user purchased courses........
        $purchased_courses = null;
        $complete_courses = null;

        if(Auth::check()) {
          $purchased_courses = Course::whereHas('students', function($query){
                $query->where('users.id', Auth::id());
            })->with('videos')
            ->orderBy('id', 'desc')->get();
        }

        // The current user complete courses............
        if(Auth::check()) {
            foreach($purchased_courses as $course) {
                if (Auth::user()->videoLessons->count() == $course->videos()->count()) {
                    $complete_courses = Course::whereHas('students', function($query){
                        $query->where('users.id', Auth::id());
                    })->with('videos')
                    ->orderBy('id', 'desc')->get()->count();
                }
            }
        }
    //    $complete_courses = $courses - $purchased_courses->count();


        return view('admin.dashboard.studentdashboard', 
            compact('courses', 'purchased_courses', 'complete_courses'));
    }

    public function index() {

        // $rows = Enrollment::distinct()->where('enrolls', '>', 0)->get('enrolls');
        $std = Enrollment::join('users', 'users.id', '=', 'enrollments.enrolls')
        ->where('enrolls', '>', 0)->get();
        $students = $std->unique();
        return view('admin.contents.students.all-students', compact('students'));
    }
}
