
@extends('frontEnd.layout.main')
@section('title', 'Home Page - CSAcademy')

@section('header')
 <div class="wrapper">
      <!-------------------Header Section--------------->
    @if (!Auth::check() )
        <section id="header-section">
            <div class="header-wrapper">
                <div class="language-container">
                    <form action="{{ route('language') }}" method="POST">
                        @csrf
                        <a href="">
                            <button type="submit" name="lang" value="دری" style="background: none; border: none; color: white; font-size: 16px; cursor: pointer">دری</button>
                        </a>
                        <a href="" style="margin-right: 5px">
                            <button type="submit" name="lang" value="پښتو" style="background: none; border: none; color: white; font-size: 16px; cursor: pointer">پښتو</button>
                        </a>
                    </form>  
                </div>
            <div id="log-btn-container">
                
                <div class="sign-in-btn">
                    @if (session('lan')=="پښتو")
                        <a href="{{route('register')}}"> {{__('pashto.افتتاح حساب')}}</a>
                    @else
                        <a href="{{route('register')}}">افتتاح حساب</a>
                    @endif
                </div>
                <div class="login-btn">
                    @if (session('lan')=="پښتو")
                        <a href="{{route('login')}}"> {{__('pashto.داخل شدن')}}</a>
                    @else
                        <a href="{{ route('login')}}">داخل شدن</a>
                    @endif
                    
                </div>
            </div>
        @endif
    </section>

@endsection

@section('main-content')
        <!-----------------------Heading section ------------- -->
        <section id="heading-section">
            <h1 class="title">CSAcademy</h1>
            <div id="search-bar-container">
                <form action="{{ route('frontview.index') }}" method="GET">
                    @if (session('lan')=="پښتو")
                    <a href="{{route('frontview.index')}}" class="search-btn">{{__('pashto.جستجو')}}</a>
                    <input type="search" name="title" placeholder="موضوع ولټوی">
                    @else     
                        <a type="submit" href="{{route('frontview.index')}}" class="search-btn">جستجو</a>
                        <input type="search" name="title" placeholder=" موضوع را جستجو کنید">
                    @endif
                    
                </form>
            </div>
        </section>

        <!----------------- contact section ------------------>
        <section class="contact-section">  
            <div class="contact-content-container">
             <div class="contact-right-sidebar">
                    <h3>
                        @if (session('lan') == 'پښتو')  
                            {{ __('pashto.مهارت های نو راتجربه کنید')}}
                            <br>
                            {{__('pashto.آینده خود را معلوم کنید!')}}
                        @else
                            مهارت های  نو را تجربه کنید
                         <br>
                            آینده خود را معلوم کنید!
                        @endif
                     </h3>
                     <p>
                        @if (session('lan') == 'پښتو')
                            {{__('pashto.کورس هاي کتبي و تصویری بواسطه استادان افغاني ')}}
                            <br>
                            {{__('pashto.همین حالا با ما یکجا شوی')}}     
                        @else
                            کورس های کتبی و تصویری بواسطه استادان افغانی
                            <br>
                            همین حالا با ما یکجا شوید!
                        @endif
                     </p>
                <div class="contact-link-container">
                    @if (session('lan') == 'پښتو')                       
                        <a href="#free-courses" class="link-btn">{{__('pashto.کورس هاي کتبی ')}}</a>
                        <a href="#video-courses" class="contact-btn">{{ __('pashto. کورس های تصویري ما') }}</a>
                    @else                       
                        <a href="#free-courses" class="link-btn">کورس های کتبی</a>
                        <a href="#video-courses" class="contact-btn">کورس های تصویری</a>
                    @endif
                </div>
                </div>
             <div class="contact-left-sidebar">
                <img src="{{asset('userview/asset/images/home1.png')}}" alt="">
             </div>
         </div>
    </section>
         <!------------------------Video Courses Section----------- -->

    <section class="course-show-section" id="video-courses">
        <h3 class="title">
            @if (session('lan') == "پښتو")
                {{__('pashto. کورس های تصویري ما')}}
            @else
                کورس های تصویری ما     
            @endif
        </h3>
            <div class="owl-carousel owl-theme">
                @foreach ($Video_courses as $course)
                    <div class="item">
                        <img src="{{ $course->icon }}" alt="">
                        <div class="cards-container">
                        <span>{{ $course->title }}</span>
                        <span>{{ $course->user->name }}</span>
                        <span> {{$loop->iteration+2 }} ساعت</span>
                        <a href="{{ route('playlist', $course->id) }}" class="btn-link" >
                            @if (session('lan') == "پښتو")
                                {{__('pashto.ثبت نام کنید')}}
                            @else
                                ثبت نام کنید      
                            @endif
                        </a>
                        </div>
                    </div>  
                @endforeach
              </div>
         </div>
     </section>

            <!-- -------------Populor Course Section-------------- -->

     <section class="populor-courses-section" id="free-courses">
                <h3 class="title">
                    @if (session('lan') == "پښتو")
                        {{__('pashto.کورس های رایګان ما')}}
                    @else
                        کورس های رایگان ما
                    @endif
                </h3>
                <div class="populor-courses-container">
                  @foreach ($courses as $course)
                    <div class="populor-courses-parts">
                        <img src="{{ $course->icon }}" alt="">
                        <h3>{{ $course->title }}</h3>
                        <p>
                            {{$course->long_description}}
                        </p>
                        @if ( $course->has('sections') == null )
                            {{-- {{$course->sections}} --}}
                            <a href="{{ route('frontview.index') }}">
                                @if (session('lan') == "پښتو")
                                {{__('pashto.بیشتر بیا موزید ')}}
                                @else
                                بیشتر بیاموزید
                                @endif
                            </a>
                        @else
                            <a href="{{ route('content-course-main.index', $course->title ) }}">
                                @if (session('lan') == "پښتو")
                                {{__('pashto.بیشتر بیا موزید ')}}
                                @else
                                بیشتر بیاموزید
                                @endif
                            </a>
                        @endif
                    </div>
                  @endforeach
                </div>

            </section>
      
<!-- ---------------------Instructor section----------------- -->


<div class="slideshow-container">
    <div class="mySlides fade">
      <section class="instructor-section">
        <h2 class=" title"> 
            @if (session('lan') == "پښتو")
                {{__('pashto.استادان ما')}}
            @else
               استادان ما  
            @endif
        </h2>
        <div id="instructor-container">
            <div class="instructor-column">
                <div class="instructor-image-container">
                    <img src="{{asset('userview/asset/images/faiz.jpg')}}" alt="">
                </div>
  
                <div id="instructor-content-container">
                    <div id="instructor-bio-container">
                        <h3>فیض الله</h3>
                        <p>Front End Developer</p>
                    </div>
                    <p class="instructor-info">
                        په ډيزاین سوی ویب پاڼي باندي د مختلفو سټایلو عملي کول یی 
                        عمده دنده ده. د رنګ بدلول، د انځور شکل بدلول، د خط اندازه بدلول، د خط رنګ بدلول، د انځور تیریدني شکل بدلول...... اونور یی د سټایلو مهم ډولونه دي. په پاي کی ویلي سو چي د ویب پاڼي د سینګار کول یی هغه عمده اوظیفه ده.
                    </p>
                </div>
            </div>
  
            <div class="instructor-column">
                <div class="instructor-image-container">
                    <img src="{{asset('userview/asset/images/abdullah.jpeg')}}" alt="">
                </div>
                <div id="instructor-content-container">
                    <div id="instructor-bio-container">
                        <h3>عبد الله</h3>
                        <p>Translator</p>
                    </div>
                    <p class="instructor-info">
                        په ډيزاین سوی ویب پاڼي باندي د مختلفو سټایلو عملي کول یی 
                        عمده دنده ده. د رنګ بدلول، د انځور شکل بدلول، د خط اندازه بدلول، د خط رنګ بدلول، د انځور تیریدني شکل بدلول...... اونور یی د سټایلو مهم ډولونه دي. په پاي کی ویلي سو چي د ویب پاڼي د سینګار کول یی هغه عمده اوظیفه ده.
                    </p>
                </div>
            </div>
        </div>
       </section> 
    </div>
  
    <div class="mySlides fade">
      
      <section class="instructor-section">
        <h2 class=" title">
            @if (session('lan') == "پښتو")
                {{__('pashto.استادان ما')}}
            @else
               استادان ما  
            @endif
        </h2>
        <div id="instructor-container">
            <div class="instructor-column">
                <div class="instructor-image-container">
                    <img src="{{asset('userview/asset/images/rahmatullah.jpeg')}}" alt="">
                </div>
  
                <div id="instructor-content-container">
                    <div id="instructor-bio-container">
                        <h3>رحمت الله دانش</h3>
                        <p>Back End Developer</p>
                    </div>
                    <p class="instructor-info">
                        په ډيزاین سوی ویب پاڼي باندي د مختلفو سټایلو عملي کول یی 
                        عمده دنده ده. د رنګ بدلول، د انځور شکل بدلول، د خط اندازه بدلول، د خط رنګ بدلول، د انځور تیریدني شکل بدلول...... اونور یی د سټایلو مهم ډولونه دي. په پاي کی ویلي سو چي د ویب پاڼي د سینګار کول یی هغه عمده اوظیفه ده.
                    </p>
                </div>
            </div>
  
            <div class="instructor-column">
                <div class="instructor-image-container">
                    <img src="{{asset('userview/asset/images//wahidullah.jpeg')}}" alt="">
                </div>
                <div id="instructor-content-container">
                    <div id="instructor-bio-container">
                        <h3>وحیدالله</h3>
                        <p>Database Administrator</p>
                    </div>
                    <p  class="instructor-info">
                        په ډيزاین سوی ویب پاڼي باندي د مختلفو سټایلو عملي کول یی 
                        عمده دنده ده. د رنګ بدلول، د انځور شکل بدلول، د خط اندازه بدلول، د خط رنګ بدلول، د انځور تیریدني شکل بدلول...... اونور یی د سټایلو مهم ډولونه دي. په پاي کی ویلي سو چي د ویب پاڼي د سینګار کول یی هغه عمده اوظیفه ده.
                    </p>
                </div>
            </div>
        </div>
       </section>   
    </div>
  
    <div class="mySlides fade">
      <section class="instructor-section">
        <h2 class=" title">
            @if (session('lan') == "پښتو")
                {{__('pashto.استادان ما')}}
            @else
               استادان ما  
            @endif
        </h2>
        <div id="instructor-container">
            <div class="instructor-column">
                <div class="instructor-image-container">
                    <img src="{{asset('userview/asset/images/muhib.jpg')}}" alt="">
                </div>
  
                <div id="instructor-content-container">
                    <div id="instructor-bio-container">
                        <h3>محیب الله</h3>
                        <p>UI Designer</p>
                    </div>
                    <p class="instructor-info">
                        په ډيزاین سوی ویب پاڼي باندي د مختلفو سټایلو عملي کول یی 
                        عمده دنده ده. د رنګ بدلول، د انځور شکل بدلول، د خط اندازه بدلول، د خط رنګ بدلول، د انځور تیریدني شکل بدلول...... اونور یی د سټایلو مهم ډولونه دي. په پاي کی ویلي سو چي د ویب پاڼي د سینګار کول یی هغه عمده اوظیفه ده.
                    </p>
                </div>
            </div>
  
            <div class="instructor-column">
                <div class="instructor-image-container">
                    <img src="{{asset('userview/asset/images/ahmad-wali.jpeg')}}" alt="">
                </div>
                <div id="instructor-content-container">
                    <div id="instructor-bio-container">
                        <h3>احمد ولی </h3>
                        <p>Blogger/Writter</p>
                    </div>
                    <p class="instructor-info">
                        په ډيزاین سوی ویب پاڼي باندي د مختلفو سټایلو عملي کول یی 
                        عمده دنده ده. د رنګ بدلول، د انځور شکل بدلول، د خط اندازه بدلول، د خط رنګ بدلول، د انځور تیریدني شکل بدلول...... اونور یی د سټایلو مهم ډولونه دي. په پاي کی ویلي سو چي د ویب پاڼي د سینګار کول یی هغه عمده اوظیفه ده.
                    </p>
                </div>
            </div>
        </div>
       </section>
    </div>
    <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
    <a class="next" onclick="plusSlides(1)">&#10095;</a>
  </div>
  <br>
  <div class="dots-wrapper"style="text-align:center">
    <span class="dot" onclick="currentSlide(1)"></span>
    <span class="dot" onclick="currentSlide(2)"></span>
    <span class="dot" onclick="currentSlide(3)"></span>
  </div>
  <script src="{{asset('userview/asset/javascript/instructor-section-script.js')}}"></script>

        <!--------------- Addmission Section------------------>

    <section class="addmission-section">
        
           <div class="addmission-content">
            <p>
                @if (session('lan') == "پښتو")
                    {{__('pashto.منتظر چه هستیند؟ همین حالا از آموزش های با کیفیت عالي')}}
                @else
                    منتظر چه هستید؟ همین حالا از آموزش های با کیفیت عالی
                @endif
            </p>
            <p>
                @if (session('lan') == "پښتو")
                    {{__('pashto.را با ما تجربه کنید')}}
                @else
                    را  با ما تجربه کنید
                @endif
            </p>
            <a href="{{ route('tutorial.index') }}">
                @if (session('lan') == "پښتو")
                    {{__('pashto.همین حالا آموزش راشروع کنید')}}
                @else
                    همین حالا آموزش راشروع کنید
                @endif
            </a>
            </div>
        
    </section>

@endsection
