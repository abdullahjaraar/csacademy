<!DOCTYPE html>
<html lang="en" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Home Page - CSAcademy</title>
    <link rel="stylesheet" href="{{asset('userview/asset/css/html-course-pages-style.css')}}" />
    {{-- <link rel="stylesheet" href="{{asset('userview/asset/css/content-course-main-page-style.css')}}"> --}}
  </head>

  <body>
    <div class="wrapper">
      <main id="content-course-main-section">
        <h1 id="content-course-title">{{ $content->sub_title }}</h1>

        {!! $content->contents !!}
      
        <div class="quiz-wrapper">

          @foreach ($questions as $question)
            @if (!empty($question->question))
              @if (session('lang') == 'پښتو')
                <h1>د HTML سوالونه</h1>
              @else
                <h1>سوالات HTML</h1> 
              @endif
            @endif
            <p class="quiz">{!! $question->question !!}</p>
            <form action="" class="options-wrapper">
              <div class="single-option-wrapper">
                <input type="radio" name="options" />
                  <span>{{ $question->answer_1 }}</span
                >
              </div>
              <div class="single-option-wrapper">
                <input type="radio" name="options" />
                  <span>{{ $question->answer_2 }}</span>
              </div>
              @if (!empty($question->answer_3))
                <div class="single-option-wrapper">
                  <input type="radio" name="options" />
                    <span>{{ $question->answer_3 }}</span>
                </div>
              @endif
              @if (!empty($question->answer_4))
                <div class="single-option-wrapper">
                  <input type="radio" name="options" />
                    <span>{{ $question->answer_4 }}</span>
                </div>
              @endif
            </form>
          @endforeach
        </div>

        <div id="page-change-buttons">
          @if (session('lang') == 'پښتو')
            <a href="{{route('child', $content->id+1)}}">{{__('pashto.پیش')}}</a>
          @else
            <a href="{{route('child', $content->id+1)}}">پیش</a>
          @endif
          <a href="{{route('child', $content->id-1)}}">
            @if (session('lang') == 'پښتو')
              {{__('pashto.عقب')}}
            @else
              عقب
            @endif
          </a>
        </div>
      </main>
    </div>
  </body>
</html>
