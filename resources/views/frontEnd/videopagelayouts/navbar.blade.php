

    <!-- ------------------Nav bar Section--------------- -->
    <nav class="navbar-section sticky">
      <div class="topnav" id="myTopnav">
        <a href="{{ route('frontview.index') }}" class="active">
          @if (session('lan') == "پښتو")
              {{__('pashto.اصلي')}}
          @else
              اصلی
          @endif
          </a>
          <a href="{{ route('tutorial.index') }}">
              @if (session('lan') == "پښتو")
                  {{__('pashto.ویدیو ها')}}
              @else
                  ویدیو ها
              @endif
          </a>
          <div class="dropdown">
          <button class="dropbtn">
              <img src="{{asset('userview/asset/icons/down1.jpg')}}" alt="">
              @if (session('lan') == "پښتو")
                  {{__('pashto.کورس ها')}}
              @else
                  کورس ها
              @endif
              {{-- <i class="fa fa-caret-down"></i> --}}
          </button>
            <div class="dropdown-content">
                {{-- we use appServiceProviders to share the  same content with all route --}}
                @if (session('lan')== 'پښتو')
                @foreach ($content_pashtoCourses as $Pcourse)
                    <a href="{{ route('content-course-main.index', $Pcourse->title) }}">{{$Pcourse->button }}</a>
                @endforeach
                @else
                    @foreach ($content_courses as $course)
                        <a href="{{ route('content-course-main.index', $course->title) }}">{{$course->button }}</a>
                    @endforeach
                @endif
            </div>
       </div>
          <a href="{{ route('contact-us.index') }}">
              @if (session('lan') == "پښتو")
                  {{__('pashto.ارتباط')}}
              @else
                  ارتباط
              @endif
          </a>
          <a href="{{ route('about-us.index') }}"> 
              @if (session('lan') == "پښتو")
              {{__('pashto.درباره ما')}}
              @else   
                  درباره ما
              @endif
          </a>
          <a href="javascript:void(0);" class="icon" onclick="myFunction()">&#9776;</a>
      </div>
      <div class="logo-container">
        @if (Auth::check())
                <a style="text-decoration: none; color:white; line-height: 8vh;"
                href="{{ route('dashboard') }}">
                @if (session('lan') == "پښتو")
                    {{__('pashto.داشبورد')}}
                @else
                    داشبورد
                @endif
                </a>
        @else   
            <img src="{{asset('userview/asset/icons/logo.png')}}" alt="">
        @endif
      </div>
    </nav>

<!-- ------------------Nav bar Section--------------- -->