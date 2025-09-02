<?php

namespace App\Http\Controllers\frontview;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class playListController extends Controller
{
    //
    public function index($id) {
        $videos = Course::find($id)->videos;
        
        $course = Course::find($id);

        
        // $videos = Course::with('videos')->where('courses.id', $id)->get();
        $video = Course::find($id)->videos->first();
        $courses = Course::join('users', 'users.id', '=', 'courses.teacher_id')
        ->where('courses.id', '=', $id)->get();
        
        if(count($videos)>0){
            return view('frontEnd.playlist-page', compact('videos', 'courses', 'video', 'id'));
        }else{
            return view('frontEnd.comingsoon-page', compact('course')); 
        }
        
    }
    
    public function watchvideo($id , $tId) {

        $video = Video::find($id);

        $course = Video::with('course')->get();
      
        // ================================================================== //
            //  here is we check the progress of student lessons..........
        //  ================================================================== //
        if(Auth::check() && Auth::id() != $tId){
            if($video->count() > 0 && $course->value('teacher_id') != Auth::id() 
                 && !Auth::user()->videoLessons->contains($video->id)) {
                
                if ($video->count() != Auth::user()->videoLessons->count() ) {
                     $video->students()->attach(Auth::id());
                }
            }      
         }
       

        $courses = Course::with('user')
        ->where('courses.teacher_id', '=', $tId)->take(1)->get();
      
        // here is the comment section which we want to show the selected videos comments...
        $comments = Comment::join('users', 'users.id', '=', 'comments.user_id')
       ->join('videos', 'videos.id', '=', 'comments.video_id')
       ->where('videos.id', '=', $id)->get()->reverse();


       $user = Auth::id();

       if( Auth::check()) {  
           return view('frontEnd.watch-video-page' , compact('video', 'courses', 'comments'));
       } else {
            return redirect(route('register'));
       }

    // ===============   Enrollments code for users =============== //

    }
}
