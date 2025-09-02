
@extends('frontEnd.videopagelayouts.main')
@section('title', 'video playlist')
@section('page-css')
  <link rel="stylesheet" href="{{asset('userview/asset/css/video-page-style.css')}}" />
@endsection
    <!-- ------------------Nav bar Section--------------- -->

@section('main-menue')
    <section class="playlist-details">
      <h1 class="heading">
        @if (session('lan') == 'پښتو')
          {{__('pashto.معلومات لست')}}
        @else
          معلومات لست
        @endif
      </h1>
      @foreach ($courses as $course)
      <div class="row">
          <div class="column">
            <div class="tutor">
              <img src="{{ $course->user->user_image }}" alt="" />
              <div>
                {{-- <h3>فیض الله همدرد</h3> --}}
                <h3>{{ $course->user->name }}</h3>
                <span>۱۰-۹-۲۰۲۲</span>
              </div>
            </div>

            <div class="details">
              {{-- <h3>کورس مکمل HTML</h3> --}}      
              <h3> {{ $course->title }} </h3>
              <p>
                {{ $course->long_description }}
                {{-- {{ $course->videos->course_id }} --}}
              </p> 
              @if (Auth::check())
                <form action="{{ route('enrollment', [$course->teacher_id, $id ]) }}" method="POST" onsubmit="return confirm('Do you want take the course') ">
                  @csrf
                  @if (session('lan') == 'پښتو')
                      <button type="submit" class="btn btn-primary">{{__('pashto.ثبت نام')}}</button> 
                  @else
                      <button type="submit" class="btn btn-primary">ثفت نام</button>                   
                  @endif    
                </form>
              @else
                <form action="{{ route('enrollment', [$course->teacher_id, $id ]) }}" method="POST">
                  @csrf
                  @if (session('lan') == 'پښتو')
                      <button type="submit" class="btn btn-primary">{{__('pashto.ثبت نام')}}</button> 
                  @else
                      <button type="submit" class="btn btn-primary">ثفت نام</button>                   
                  @endif    
                </form>
              @endif
            </div>
          </div>

          <div class="column" >
            <div class="thumb" >
              {{-- <img src="{{ $course->thumbnail }}" alt="" /> --}}
              <video style="width: 100%; height: 100%" controls poster="" id="video">
                <source src="{{ $video->url }}" type="video/mp4">
              </video>
              <span>۱۰ ویدیو</span>
            </div>
          </div>
        </div>
      @endforeach
    </section>

    <section class="playlist-videos">
      <h1 class="heading">
        @if (session('lan')=='پښتو')
          {{__('pashto.لست ویدیو ها')}}
        @else
          لست ویدیو ها
        @endif
      </h1>
      <div class="box-container">
          @foreach ( $videos as $video )
            <a class="box" href="{{ route('watch-videos', [$video->id, $video->course->teacher_id ] ) }} ">
              @if (Auth::check() )
                <img src="{{ $video->poster }}" alt="" />
              @else
                <img src="{{ asset('userview/asset/icons/security.png') }}" alt="" />
              @endif
              <span class="bi bi-lock"></span>
              <h3> {{ $video->title }}</h3>
            </a>
          @endforeach

      </div>
    </section>

    <div class="more-btn">
      <a href="{{ route('tutorial.index') }}" class="inline-option-btn">
        @if (session('lan') == 'پښتو')
          {{__('pashto.به صفحه عمومي ویدیو ها')}}
        @else
          به صفحه عمومی ویدیوها بروید 
        @endif
      </a>
    </div>

@endsection

@section('page-js')
<script src="{{asset('userview/asset/javascript/vide-page-script.js')}}"></script>
@endsection
 