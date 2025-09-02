<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Content;
use App\Models\Course;
use App\Models\Quizze;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class quizzeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $questions = Quizze::join('answers', 'answers.qId' , '=', 'quizzes.id')->paginate(10);

        return view('admin.contents.quizzes.all-questions', compact('questions'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $teacher = Auth::user()->id;

        // $sections = Section::with('contents')->join('courses', 'courses.id', 'sections.course_id')
        // ->where('courses.teacher_id', '=', $teacher)->get();
        $contents = Content::take(10)->latest()->get();
        return view('admin.contents.quizzes.add-quizze', compact('contents'));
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
        $ques = new Quizze();
        $anwser = new Answer();

        $request->validate([
            'question' => 'required',
            'answer_1' => 'required',
            'answer_2' => 'required',
            'isCorrect' => 'required',
        ]);

        $ques->content_id = $request->content_id;
        $ques->question = $request->question;

        $ques->save();

        $anwser->qId = $ques->id;
        $anwser->answer_1 = $request->answer_1;
        $anwser->answer_2 = $request->answer_2;
        $anwser->answer_3 = $request->answer_3;
        $anwser->answer_4 = $request->answer_4;
        $anwser->isCorrect = $request->isCorrect;


        $anwser->save();

        return redirect(route('user.all-question'))->with('Success', 'The question is added successfuly');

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
    public function edit($qId,  $id)
    {
        //
        $ques = Quizze::find($qId);
        $answer = Answer::find($id);
        // $ques = Quizze::join('answers', 'answers.qId' , '=', 'quizzes.id')
        // ->where('quizzes.id', '=', $id)->get();
        return view('admin.contents.quizzes.edit-quizze', compact('ques', 'answer'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id, $qId)
    {
        //
        $ques = Quizze::find($id);
        $answer = Answer::find($qId);

        $ques->question = $request->question;

        $answer->answer_1 = $request->answer_1;
        $answer->answer_2 = $request->answer_2;
        $answer->answer_3 = $request->answer_3;
        $answer->answer_4 = $request->answer_4;
        $answer->isCorrect = $request->isCorrect;

        $ques->save();
        $answer->save();

        return redirect(route('user.all-question'))->with('Success', 'The question and Answers updated');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id, $qId)
    {
        
        $ques = Quizze::find($id);
        $answer = Answer::find($qId);

        $ques->delete();
        $answer->delete();

        return back()->with('Success', 'The Questions is Deleted');
    }
}
