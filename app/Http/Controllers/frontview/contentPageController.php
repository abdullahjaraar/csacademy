<?php

namespace App\Http\Controllers\frontview;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\Course;
use App\Models\Quizze;
use App\Models\Section;
use Illuminate\Http\Request;

use function PHPUnit\Framework\isNull;

class contentPageController extends Controller
{
    //
    
    public function index($name='Hypertext Markup Language') {
        
        if(session('lan') == 'پښتو'){
            $course = Course::where('title', '=', $name)->where('isPashto',1)->get();
        }else{
            $course = Course::where('title', '=', $name)->get();
        }

        foreach ($course as $course) {
           $sections = Section::with('contents')
            ->where('sections.course_id', '=', $course->id )->get();
        }
        if(count($sections)>0){
           return view('frontEnd.content-course-main-page', compact('sections')); 
        }else{
            return 'Coming Soon ... '; 
        }
        
    }

    public function pashtoContent($name='HTML 5.0 پښتو') {
        $course = Course::where('title', '=', $name)->get();

        foreach ($course as $course) {
           $sections = Section::with('contents')
            ->where('sections.course_id', '=', $course->id )->get();
        }
        
        return view('frontEnd.content-course-main-page', compact('sections'));
    }


    public function child($id=null) {

        if (request('ctitle')){
            return $content = Content::where('ctitle', 'like', '%'.request('ctitle'). '%')->get();
        } else {
            $content = Content::find($id);
        }
        $questions = Quizze::join('answers', 'answers.qId', '=', 'quizzes.id')
        ->where('quizzes.content_id', '=', $id)->get();
        return view('frontEnd.html-introduction-page', compact('content','questions'));
    }


    public function search() {

        // if (request('ctitle')){
        //     $contents = Content::where('title', 'like', '%'.request('ctitle'). '%')->paginate(5);
        // } else {
        //     $courses = Course::take(6)->get();
        // }
        return view('frontEnd.html-introduction-page');
    }


}
