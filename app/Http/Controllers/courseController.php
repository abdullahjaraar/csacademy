<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Section;
use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class courseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $user = Auth::id();
        $courses = Course::where('teacher_id', '=', $user)->get();

        return view('admin.contents.courses.my-courses', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user = Auth::id();
        
        // $courses = Course::with('sections')->get();
        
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

        $user = Auth::id();
        // $enroll = new Enrollment();
        $course = new Course();

        $request->validate( [
            'title' => 'required|unique:courses|max:255|boolean',
            'short_description' => 'required|min:20',
            'long_description' => 'required|min:50',
            'level' => 'required|min:3',
            'category' => 'required|min:3',
            'status' => 'required',
            'isContent' => 'required',
            'isPashto' => 'required',
        ]);

        $request->validate([
            'thumbnail' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
            'icon' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
    
           ]);
            
            if($request->hasFile('thumbnail')){
                $nameWithExt = $request->file('thumbnail')->getClientOriginalName();
                $filename = pathinfo($nameWithExt, PATHINFO_FILENAME); 
                $extinsion = $request->file('thumbnail')->getClientOriginalExtension(); 
                $imageName = 'thumbnail'.time().'_course.'.$extinsion; 
                $image = $request->file('thumbnail')->storeAs('public/course', $imageName); 
                $imageNameToStore = '/storage/course/'.$imageName;    
            }

            if($request->hasFile('icon')){
                $nameWithExt = $request->file('icon')->getClientOriginalName();
                $filename = pathinfo($nameWithExt, PATHINFO_FILENAME); 
                $extinsion = $request->file('icon')->getClientOriginalExtension(); 
                $imageName = 'icon'.time().'_icon.'.$extinsion; 
                $image = $request->file('icon')->storeAs('public/icons', $imageName); 
                $iconNameToStore = '/storage/icons/'.$imageName;    
            }


        $course->title = $request->title;
        $course->short_description = $request->short_description;
        $course->level = $request->level;
        $course->category = $request->category;
        $course->status = $request->status;
        $course->isContent = $request->isContent;
        $course->isPashto = $request->isPashto;
        $course->teacher_id = $user;
        $course->long_description = $request->long_description;
        $course->thumbnail = $imageNameToStore;
        $course->icon = $iconNameToStore;

        $course->save();

        // $enroll->user_id = $user;
        // $enroll->course_id = $course->id;
        // $enroll->save();
        
        
        // return back()->with('Success', 'The course is added successfuly');
        return redirect(route('user.my-courses'))->with('Success', 'The course is added successfuly');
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
        $sections = Section::where('course_id', $id)->get();
      

        return view('admin.contents.courses.blank', compact('sections'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $course = Course::find($id);
        return view('admin.contents.courses.edit_course', compact('course'));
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
        $course = Course::find($id);

        $request->validate( [
            'title' => 'required',
            'short_description' => 'required|min: 20',
            'long_description' => 'required|min:50',
            'level' => 'required|min:3',
            'category' => 'required|min:3',
            'status' => 'required',
            'isContent' => 'required',
            // 'thumbnail' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
        ]);
            
            if($request->hasFile('thumbnail')){
                $nameWithExt = $request->file('thumbnail')->getClientOriginalName();
                $filename = pathinfo($nameWithExt, PATHINFO_FILENAME); 
                $extinsion = $request->file('thumbnail')->getClientOriginalExtension(); 
                $imageName = 'thumbnail'.time().'_course.'.$extinsion; 
                $image = $request->file('thumbnail')->storeAs('public/course', $imageName); 
                $imageNameToStore = '/storage/course/'.$imageName;    
            } else {
                $imageNameToStore = Course::find($id)->thumbnail; 
            }

            // icon update code here
            if($request->hasFile('icon')){
                $nameWithExt = $request->file('icon')->getClientOriginalName();
                $filename = pathinfo($nameWithExt, PATHINFO_FILENAME); 
                $extinsion = $request->file('icon')->getClientOriginalExtension(); 
                $imageName = 'icon'.time().'_icon.'.$extinsion; 
                $image = $request->file('icon')->storeAs('public/icons', $imageName); 
                $iconNameToStore = '/storage/icons/'.$imageName;    
            } else {
                $iconNameToStore = Course::find($id)->icon; 
            }

        $course->title = $request->title;
        $course->short_description = $request->short_description;
        $course->level = $request->level;
        $course->category = $request->category;
        $course->status = $request->status;
        $course->isContent = $request->isContent;
        $course->isPashto = $request->isPashto;
        $course->long_description = $request->long_description;
        $course->icon = $iconNameToStore;
        $course->thumbnail = $imageNameToStore;


        $course->save();
        
        return redirect(route('user.my-courses'))->with('Success', 'The course is Updated');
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
        // return $id;
        $course = Course::find($id);
        // return $course = Course::find($id);
        if(!is_null($id)){
            $course->delete();
            return back()->with('Success', 'The course is Deleted');
        }
        return back();
    }

    public function courseContenet($id) {
        return $videos = Video::find($id);
        return view('admin.contents.courses.blank', compact('videos'));
    }
}
