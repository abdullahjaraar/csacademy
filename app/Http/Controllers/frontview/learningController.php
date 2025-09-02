<?php

namespace App\Http\Controllers\frontview;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class learningController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $course = Course::with('videos')->get();
        $purchased_courses = null;

        // we cheack the course which taken by user....
        if(Auth::check()) {
                $purchased_courses = Course::whereHas('students', function($query){
                    $query->where('users.id', Auth::id());
                })->with('videos')
                ->orderBy('id', 'desc')->get();

        }
        // retu$purchased_courses;
        
        
        return view('frontEnd.progress-page', compact('purchased_courses'));
    }

    
    public function complete()
    {
        
        $purchased_courses = null;
        // cheak the the lessons that was complete by student....

        if(Auth::check()) {
           $purchased_courses = Course::whereHas('students', function($query){
                $query->where('users.id', Auth::id());
            })->with('videos')
            ->orderBy('id', 'desc')->get();

        }

        return view('frontEnd.completed-page', compact('purchased_courses'));
    }

    public function history()
    {
        //
        return view('frontEnd.history-page');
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
