<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\File;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class fileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        //
        $files = File::where('course_id', '=', $id)->get();

        return view('admin.contents.courses.all-files', compact('files'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // $courses = Course::all();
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
        $file = new File();
        // return $request;
        $request->validate([
            'type' => 'required|min:3',
            'course_id' => 'required'
        ]);

        $request->validate([
            'file_name' => 'required|mimes:pdf,xlxs,xlx,docx,doc,csv,txt,png,gif,jpg,jpeg|max:2048',
    
        ]);


        if($request->hasFile('file_name')){
            $nameWithExt = $request->file('file_name')->getClientOriginalName();
            $filename = pathinfo($nameWithExt, PATHINFO_FILENAME); 
            $extinsion = $request->file('file_name')->getClientOriginalExtension(); 
            $imageName = 'file_name'.time().'_file.'.$extinsion; 
            $image = $request->file('file_name')->storeAs('public/files', $imageName); 
            $fileNameToStore = '/storage/files/'.$imageName;    
        }

        $file->file_name = $fileNameToStore;
        $file->type = $request->type;
        $file->course_id = $request->course_id;
        // return $file;
        $file->save();

        return redirect(route('user.all-files', $file->course_id ))->with('Success', 'The file is added successfuly');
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
        $file = File::find($id);

        return view('admin.contents.courses.edit-file', compact('file'));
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
        $file = File::find($id);

        $request->validate([
            'type' => 'required|min:3'
        ]);

        if($request->hasFile('file_name')){
            $nameWithExt = $request->file('file_name')->getClientOriginalName();
            $filename = pathinfo($nameWithExt, PATHINFO_FILENAME); 
            $extinsion = $request->file('file_name')->getClientOriginalExtension(); 
            $imageName = 'file_name'.time().'_file.'.$extinsion; 
            $image = $request->file('file_name')->storeAs('public/files', $imageName); 
            $fileNameToStore = '/storage/files/'.$imageName;    
        }else{
            $fileNameToStore = File::find($id)->file_name; 
        }

        $file->file_name = $fileNameToStore;
        $file->type = $request->type;

        $file->save();

        return redirect(route('user.all-files', $file->section_id))
        ->with('Success', 'The file Updated Successfuly');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $file = File::find($id);

        if(! is_null($id)){
            $file->delete();
            return back()->with('Success', 'The file was deleted!');
        }
        return back()->with('Success', 'The file is not delete!');
    }
}
