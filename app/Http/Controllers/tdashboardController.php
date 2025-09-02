<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class tdashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        // teacher all courses 
        $courses = Course::where('teacher_id', '=', Auth::id())->get();

        // teacher all videos base courses
        $Vcourses = Course::where('teacher_id', '=', Auth::id())->where('isContent', false)->get()->count();
        // dari courses
        $dcourses = Course::where('teacher_id', '=', Auth::id())->where('isPashto', false)->get()->count();

        // top courses 
        $topcourse = Course::with('users')->join('enrollments', 'enrollments.course_id', '=', 'courses.id')
        ->where('teacher_id', Auth::id())
        ->get();
        
        // my top course
        $name = $topcourse->value('title');

        $student = Enrollment::join('users', 'users.id', '=', 'enrollments.enrolls')
        ->where('enrollments.user_id', '=', Auth::id())->get();
        $students = $student->unique()->count();
       
        $active = Course::where('teacher_id', '=', Auth::id())
        ->where('status', '=', true)->get()->count();

        return view('teacher.dashboard', 
        compact('courses', 'students', 'active', 'Vcourses','topcourse', 'dcourses'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
