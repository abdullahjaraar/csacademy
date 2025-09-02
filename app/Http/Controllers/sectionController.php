<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\File;
use App\Models\Section;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function Symfony\Component\String\b;

class sectionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        $user = Auth::id();
        // $courses = Course::all();
        // $sections = Section::join('courses','courses.id' , '=', 'sections.course_id' )
        //     ->where('user_id', '=', $user)
        //     ->get();
        $sections = Section::where('sections.course_id', '=', $id)->get();
        return view('admin.contents.courses.all-sections', compact('sections'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user = Auth::id();
        
        // $courses = Course::all();
        $courses = Course::where('courses.teacher_id', '=', $user)->get();

        $sections = Section::all();
        return view('admin.contents.courses.add-course', compact('courses', 'sections'));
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
        $section = new Section();

        $request->validate([
            'name' => 'required',
            'priority' => 'required'
        ]);

        $section->name = $request->name;
        $section->priority = $request->priority;
        $section->course_id = $request->course_id;
        $section->save();
        // return $section;
        return redirect(route('user.section.index', $request->course_id))->with('Success', 'The course section is added successfuly');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = Auth::id();
        // $courses = Course::where('user_id', $user)->get();
        $course = Enrollment::join('courses', 'courses.id', '=', 'enrollments.course_id')
        ->where('enrollments.user_id', '=', $user)->get();
        $courses = $course->unique();

        $sections = Section::where('course_id', $id)->get();
        return view('admin.contents.courses.all-sections', compact('courses','sections'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $section = Section::find($id);
        return view('admin.contents.courses.edit-section', compact('section'));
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

        $section = Section::find($id);

        $request->validate([
            'name' => 'required',
            'priority' => 'required'
        ]);

        $section->name = $request->name;
        $section->priority = $request->priority;

        $section->save();

        return redirect(route('user.section.index', $section->course_id ))
        ->with('Success', 'Section Updated');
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
        $section = Section::find($id);
        if(!empty($id)){
            $section->delete();
            return back()->with('Success', 'The section is Deleted');
        }

        return back()->with('Success', 'Ooops');
    }
}
