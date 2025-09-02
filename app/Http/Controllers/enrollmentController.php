<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class enrollmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $courses = Course::all();
        return view('admin.contents.courses.all-courses', compact('courses'));
    }

    public function enroll($tId, $cId)
    {
     
        $enrol = new Enrollment();
        $user = Auth::id();

        $mycourse = Enrollment::where('enrolls', $user)->get();

        $course = Course::find($cId);

        if(Auth::check() && Auth::id() != $tId){
            if (($course->videos->count() > 0) && ($user != $mycourse->value('enrolls') )
                && ($cId != $mycourse->value('course_id')) ) {
                    $course->users()->attach([$tId => [
                        'enrolls' => $user
                    ]]);
            }          
        }

        // ================================================================== //
            //  here is we check the course of student ..........
        //  ================================================================== //

        if(Auth::check() && Auth::id() != $tId){
            if($course->videos->count() > 0 && $course->value('teacher_id') != Auth::id()
            && !Auth::user()->Lessons->contains($course->id)) {
                
                // if ($cId != $mycourse->value('course_id')) {
                    // return "call////";
                    $course->students()->attach(Auth::id());
                // }
            }      
        }

        return back();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        // $courses = Course::all();
        // // return $courses = Enrollment::all();
        // return $courses = Course::join('enrollments', 'enrollments.course_id', '=', 'courses.id')
        //     ->join('users', 'users.id', '=', 'enrollments.user_id')->select('users.name')
        //     ->first()->get();
        // return view('admin.contents.courses.all-courses', compact('courses'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $id)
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
