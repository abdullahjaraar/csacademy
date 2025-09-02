
@extends('frontEnd.videopagelayouts.main')
@section('title', 'courses')
@section('page-css')
   <link rel="stylesheet" href="{{asset('userview/asset/css/video-page-style.css')}}">
@endsection

@section('main-menue')
<section class="courses">

   <h1 class="heading">
      @if (session('lan') == 'پښتو')
         {{__('pashto.تمام کورس های تصویری ما')}}
      @else  
         تمام کورس های تصویری ما
      @endif
   </h1>
   <div class="box-container">

      @foreach ($courses as $course)
         <div class="box">
            <div class="tutor">
               <img src="{{ $course->user->user_image }}" alt="">
               <div class="info">
                  <h3>{{ $course->user->name }}</h3>
                  <span>{{ $course->created_at->format('d-m-y') }}</span>
               </div>
            </div>
            <div class="thumb">
               <img src="{{ $course->thumbnail }}" alt="">
               {{-- <span>10 ویدیو</span> --}}
               <span>{{$course->videos->count()}} ویدیو</span>
            </div>
            <h3 class="title">{{ $course->title }}</h3>
            <p> محصلین: {{ $course->students->count() }}</p>
            <a href="{{ route('playlist', $course->id) }}" class="inline-btn">
               @if (session('lan') == 'پښتو')
                  {{__('pashto.لست را ببنید')}}
               @else  
                  لست را ببنید
               @endif
            </a>
         </div>
      @endforeach

      {{-- <div class="box">
         <div class="tutor">
            <img src="{{asset('userview/asset/images/faiz pictooooo.png')}}" alt="">
            <div class="info">
               <h3>فیض الله همدرد</h3>
               <span>۹-۲-۲۰۲۲</span>
            </div>
         </div>
         <div class="thumb">
            <img src="{{asset('userview/asset/images/react.png')}}" alt="">
            <span>۱۰ ویدیو</span>
         </div>
         <h3 class="title">کورس مکمل React</h3>
         <a href="{{ route('playlist') }}" class="inline-btn">لست را ببنید</a>
      </div> --}}

   </div>
</section>

<div class="more-btn">
   <a href="{{ route('tutorial.index') }}" class="inline-option-btn">
      @if (session('lan') == 'پښتو')
         {{__('pashto.به صفحه قبلي بروید')}}
      @else  
         به صفحه قبلی بروید
      @endif
   </a>
</div>

@endsection
@section('page-js')
   <script src="{{asset('userview/asset/javascript/vide-page-script.js')}}"></script>
@endsection
