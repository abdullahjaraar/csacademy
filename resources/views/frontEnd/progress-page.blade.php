@extends('frontEnd.learning.main')

@section('main-content')
   <!-- --------------------Main Content--------- -->

   <section class="user-login-page-main-section" >

     <h2 class="courses-title ">
        @if (session('lan')=="پښتو")
          {{__('pashto.کورس های من')}}
        @else
          کورس های من
        @endif
     </h2>
     <ul class="user-login-page-main-content-navbar">
          <li><a href="{{ route('user.learning') }}" class="my-active-courses">
            @if (session('lan')=="پښتو")
                {{__('pashto.کورس های جاری')}}
            @else
                کورس های جاری
            @endif
          </a></li>
          <li><a href="{{ route('user.complete_courses') }}">
            @if (session('lan')=="پښتو")
                {{__('pashto.کورس های تکمیل شده')}}
            @else
              کورس های تکمیل شده
            @endif
          </a></li>
        {{-- <li><a href="{{ route('user.history') }}">تاریخچه</a></li> --}}
     </ul>

  <div class="user-login-page-cards-wrapper">
    @if (!is_null($purchased_courses))
      @foreach ($purchased_courses as $course)
        <div class="user-login-page-courses">
            <img src="{{ $course->icon }}" alt="">
            <div class="user-login-page-courses-content">
              <h2>{{ $course->title }}</h2>
              <span>استاد : {{ $course->user->name }}</span>
              <span>تکمیل:
                {{-- show the course progress by percent.. --}}
                @if(((100 * Auth::user()->videoLessons()->count()) / ($course->videos()->count())) == 100 )
                  %<strong style="font-weight: bolder; fovnt-size:23px;">100</strong> 
                @else 
                  %<strong style="font-weight: bolder; fovnt-size:23px;">{{ round((100 * Auth::user()->videoLessons()->count()) / ($course->videos()->count()), 2)  }}</strong> 
                @endif
              
              </span>
              {{-- {{ $course- }} --}}
              @if (Auth::user()->videoLessons->where('course_id', $course->id)->count() != $course->videos()->count())
                <a href="{{ route('playlist', $course->id ) }}"><span>
                  @if (session('lan')=="پښتو")
                      {{__('pashto.شروع')}}
                    @else
                      شروع
                    @endif
                </span></a>
              @else
                <a href="{{ asset('userview/asset/icons/Certificate.PNG') }}" target="blank"><span>
                  @if (session('lan')=="پښتو")
                      {{__('pashto.سرتیفیکیت')}}
                    @else
                      سرتیفیکیت
                    @endif
                </span></a>
              @endif  
            </div>   
        </div>
      @endforeach
    @endif
  </div>

</section>

@endsection
