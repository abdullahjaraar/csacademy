
@extends('frontEnd.pagelayout.main')
@section('title', 'home')

@section('page-css')
   <link rel="stylesheet" href="{{asset('userview/asset/css/video-page-style.css')}}">
@endsection

@section('main-page')
      <section class="courses">

         <form action="{{ route('tutorial.index') }}" method="GET" class="search-tutor">
            {{-- @csrf --}}
            <input type="search" name="title" placeholder="کورس ها را جستجو کنید!" required maxlength="100">
               <a href="{{ route('tutorial.index') }}">
                  <img src="{{asset('userview/asset/icons/download.png')}}" alt="" id="search-icon">
               </a>
         </form>

         <h1 class="heading ">
            @if (session('lan') == 'پښتو')
               {{__('pashto. کورس های تصویري ما')}}
            @else  
               کورس های تصویری ما   
            @endif
         </h1>

         <div class="box-container">
            @foreach ($courses as $course)
            <div class="box">
                  <div class="tutor">
                     <img src="{{ $course->user->user_image }}" alt="">
                     <div class="info">
                        <h3>{{ $course->user->name }}</h3>
                        {{-- <h3>فیض الله همدرد</h3> --}}
                        <span>{{ $course->created_at->format('d-m-y') }}</span>
                     </div>
                  </div>
                  <div class="thumb">
                     {{-- <img src="{{asset('userview/asset/images/html1.png')}}" alt=""> --}}
                     <img src="{{ $course->thumbnail }}" alt="">
                     {{-- <span>10 ویدیو</span> --}}
                     <span>{{$course->videos->count()}} ویدیو</span>
                  </div>
                  {{-- <h3 class="title">کورس مکمل HTML</h3> --}}
                  <h3 class="title"> {{ $course->title }} </h3>
                  <p> محصلین: {{ $course->students->count() }}</p>
                  
                  <a href="{{ route('playlist', $course->id )}}" class="inline-btn">
                     @if (session('lan') == 'پښتو')
                        {{__('pashto.لست را ببنید')}}
                     @else  
                        لست را ببنید
                     @endif
                  </a>
               </div>
            @endforeach

         </div>

         <div class="more-btn">
            <a href="{{ route('all-videos.courses') }}" class="inline-option-btn">
               @if (session('lan') == 'پښتو')
                  {{__('pashto.تمام کورس ها را ببنید')}}
               @else  
                  تمام کورس ها را ببنید
               @endif
            </a>
         </div>

      </section>
@endsection

@section('page-js')
   <script src="{{asset('userview/asset/javascript/vide-page-script.js')}}"></script>
@endsection
 