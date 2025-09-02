<?php

namespace App\Http\Controllers;
use App\Models\Pashto;
use App\Models\Content;
use App\Models\Course;
use App\Models\Section;
use Dotenv\Store\File\Paths;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use function GuzzleHttp\Promise\all;

class contentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::id();

        $contents = Section::join('courses','courses.id', '=', 'sections.course_id')
        ->join('contents', 'contents.section_id', '=', 'sections.sec_id')
        ->where('courses.teacher_id', '=', $user)->paginate(10);
        // $contents = Content::all();
        return view('admin.contents.courses.all-contents', compact('contents'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user = Auth::id();

        $sections = Section::join('courses', 'courses.id','=', 'sections.course_id')
        ->where('courses.teacher_id', '=', $user)->get();
        // $sections
        return view('admin.contents.courses.add-contents', compact('sections'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
       $pashto = new Content();

       $request->validate([
            'ctitle' => 'required|min:5',
            'sub_title' => 'required|min:5',
            'contents' => 'required|min:50',
       ]);

       $pashto->ctitle = $request->ctitle;
       $pashto->sub_title = $request->sub_title;
       $pashto->contents = $request->contents;
       $pashto->isPashto = $request->isPashto;
       $pashto->section_id = $request->section_id;

       $pashto->save();
       return redirect(route('all.contents'))->with('Success', 'Contents Added');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
       
        $content = Content::find($id);
        
        return view('admin.contents.courses.edit-contents', compact('content'));
    }

   
    public function update(Request $request, $id)
    {
        $p = Content::find($id);

        $request->validate([
            'ctitle' => 'required|min:5',
            'sub_title' => 'required|min:5',
            'contents' => 'required|min:50',
       ]);

        $p->ctitle = $request->ctitle;
        $p->sub_title = $request->sub_title;
        $p->contents = $request->contents;

        $p->save();
        return redirect(route('all.contents'))->with('Success', 'Content Updated');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $content = Content::find($id);
        if(!is_null($id)){
            $content->delete();
            return back()->with('Success', 'Content Deleted Successfuly');
        }
        return redirect()->back();
    }

    
    

   

   
}
