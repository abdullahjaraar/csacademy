<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Section;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class videoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        $videos = Video::where('course_id', '=', $id)->get();

        return view('admin.contents.courses.all-videos', compact('videos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user = Auth::id();
    
        $courses = Course::where('courses.teacher_id', '=', $user)->get();

        return view('admin.contents.courses.add-course', compact('courses'));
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
        $video = new Video();

        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'course_id' => 'required'
        ]);

        $request->validate([
            'poster' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
            'url' => 'required|file|mimetypes:video/mp4',
    
           ]);
            
            if($request->hasFile('url')){
                $nameWithExt = $request->file('url')->getClientOriginalName();
                $filename = pathinfo($nameWithExt, PATHINFO_FILENAME); 
                $extinsion = $request->file('url')->getClientOriginalExtension(); 
                $imageName = 'url'.time().'_url.'.$extinsion; 
                $image = $request->file('url')->storeAs('public/videos', $imageName); 
                $path = '/storage/videos/'.$imageName;    
            }

            if($request->hasFile('poster')){
                $nameWithExt = $request->file('poster')->getClientOriginalName();
                $filename = pathinfo($nameWithExt, PATHINFO_FILENAME); 
                $extinsion = $request->file('poster')->getClientOriginalExtension(); 
                $imageName = 'poster'.time().'_poster.'.$extinsion; 
                $image = $request->file('poster')->storeAs('public/videos', $imageName); 
                $imageNameToStore = '/storage/videos/'.$imageName;    
            }

        $video->title = $request->title;
        $video->url = $path;
        $video->poster = $imageNameToStore;
        $video->duration = $request->duration;
        $video->course_id = $request->course_id;

        $video->save();

        return redirect( route('user.all-video', $video->course_id ))->with('Success', 'The video is added Successfuly');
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
        $video = Video::find($id);

        return view('admin.contents.courses.edit-video', compact('video'));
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
        $video = Video::find($id);

        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            // 'course_id' => 'required'
        ]);

        // $request->validate([
        //     'poster' => 'image|mimes:jpg,png,jpeg,gif,svg|max:2048',
        //     'url' => 'file|mimetypes:video/mp4',
    
        //    ]);
            
            if($request->hasFile('url')){
                $nameWithExt = $request->file('url')->getClientOriginalName();
                $filename = pathinfo($nameWithExt, PATHINFO_FILENAME); 
                $extinsion = $request->file('url')->getClientOriginalExtension(); 
                $imageName = 'url'.time().'_url.'.$extinsion; 
                $image = $request->file('url')->storeAs('public/videos', $imageName); 
                $path = '/storage/videos/'.$imageName;    
            }else{
                $path  = Video::find($id)->url; 
            }

            if($request->hasFile('poster')){
                $nameWithExt = $request->file('poster')->getClientOriginalName();
                $filename = pathinfo($nameWithExt, PATHINFO_FILENAME); 
                $extinsion = $request->file('poster')->getClientOriginalExtension(); 
                $imageName = 'poster'.time().'_poster.'.$extinsion; 
                $image = $request->file('poster')->storeAs('public/videos', $imageName); 
                $imageNameToStore = '/storage/videos/'.$imageName;    
            }else{
                $imageNameToStore = Video::find($id)->poster; 
            }

            $video->title = $request->title;
            $video->url = $path;
            $video->poster = $imageNameToStore;
            $video->duration = $request->duration;

        $video->save();

        return redirect(route('user.all-video', $video->course_id))
            ->with('Success', 'The video is Updated Successfuly');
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
        $video = Video::find($id);

        if(!is_null($id)){
            $video->delete();
            return back()->with('Success', 'The video was deleted!');
        }
         
        return back()->with('Success', 'The video is not delete!');
    }
}
