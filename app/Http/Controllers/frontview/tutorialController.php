<?php

namespace App\Http\Controllers\frontview;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Video;
use Illuminate\Http\Request;

class tutorialController extends Controller
{
    //
    public function index() {

        if (request('title')){
            $courses = Course::where('title', 'like', '%'.request('title'). '%')->paginate(5);
        } else {
            $courses = Course::take(6)->get();
        }
        return view('frontEnd.video-course-main-page', compact('courses'));
    }

    public function allvideo() {

        $courses = Course::where('isContent', '=', false)->get();
        return view('frontEnd.video-all-courses', compact('courses'));
    }

}
