<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class adminController extends Controller
{
    //

    public function index() {

        // count all my website users
        $users = User::all()->count();

        // count all my courses and active courses
        $courses = Course::all()->count();
        $active = Course::where('courses.status', '=', true)->get()->count();

        // select the users which have the role teachers....
        $teachers = User::with("roles")->whereHas("roles", function($role){
            $role->where("name", "teacher");
        })->get();

        $myTeacher = $teachers->count();
       
        // select all courses and the video courses 
        $course = Course::all();
        $videocourses = Course::where('isContent','=', false)->get();

        $student = Enrollment::join('users', 'users.id', '=', 'enrollments.enrolls')->get();
        $students = $student->unique()->count('enrolls');

        return view('admin.dashboard.admindashboard' ,
            compact([
                'active',
                'students', 
                'courses',
                'videocourses',
                'students',
                'users',
                'teachers',
                'myTeacher',
                'course'
            ])        
        );

        return view('admin.dashboard.admindashboard', 
            compact('courses', 'active', 'course', 'videocourses', 'students', 
                'myTeacher', 'users','teachers'));
    }

    public function teachers() {

        $teachers = User::with("roles")->whereHas("roles", function($role){
            $role->where("name", "teacher");
        })->get();
        // return $teachers = $users->hasRole('teacher');
        return view('admin.contents.teachers.all-teachers', compact('teachers'));
    }

    
}
