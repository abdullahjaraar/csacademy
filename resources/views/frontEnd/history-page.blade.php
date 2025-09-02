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
            <li><a href="{{ route('user.learning') }}">
                @if (session('lan')=="پښتو")
                    {{__('pashto.کورس های جاری')}}
                @else
                    کورس های جاری
                @endif
            </a></li>
            <li><a href="{{ route('user.complete_courses') }}" >
                @if (session('lan')=="پښتو")
                    {{__('pashto.کورس های تکمیل شده')}}
                @else
                   کورس های تکمیل شده
                @endif
            </a></li>
            {{-- <li><a href="{{ route('user.history') }}" class="my-active-courses">تاریخچه</a></li> --}}
        </ul>

     


    </section>

@endsection    
      
