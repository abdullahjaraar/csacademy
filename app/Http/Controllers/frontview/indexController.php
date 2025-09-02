<?php

namespace App\Http\Controllers\frontview;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class indexController extends Controller
{
    //
    public function index() {

        // if (request('title')){

        //     $courses = Course::where('title', 'like', '%'.request('title'). '%')->get();
        //     return view('frontEnd.content-course-main-page');
        // } else {

            $Video_courses = Course::where('isContent', '=', false)
            ->take(6)->get();

            if (session('lan') == "پښتو") {
                $courses = Course::where('isContent', '=', true)
                    ->where('isPashto', '=', true)->take(3)->get();
            } else {
                $courses = Course::where('isContent', '=', true)
                    ->where('isPashto', '=', false)->take(3)->get();
            }
            
            
        // }
        return view('frontEnd.index', compact('courses', 'Video_courses'));
    }
    
}
