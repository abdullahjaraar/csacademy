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
                    <li><a href="{{ route('user.complete_courses') }}" class="my-active-courses">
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
                    @if (Auth::user()->lessons()->count() == $course->videos()->count())
                        <div class="user-login-page-courses">
                            <img src="{{ $course->icon }}" alt="">
                            <div class="user-login-page-courses-content">
                                <h2>{{ $course->title }}</h2>
                                <span>استاد : {{ $course->user->name }}</span>
                                <span>تکمیل:  
                                 <strong style="font-weight: bolder; font-size:23px;"> 100% </strong>    
                                </span>
                                {{-- {{ $course- }} --}}
                            
                                <a href="{{asset('userview/asset/icons/Certificate.PNG') }}" target="bank"><span>
                                @if (session('lan')=="پښتو")
                                    {{__('pashto.سرتیفیکیت')}}
                                @else
                                    سرتیفیکیت
                                @endif
                                </span></a>
                            </div>
                        </div>
                    @endif   
                @endforeach
                @endif
            </div>
        </section>
@endsection