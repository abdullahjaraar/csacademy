 <!-- --------------------user Login page Sidebar-------------->

 <aside class="user-login-page-sidebar">

    <div class="user-login-page-sidebar-bio-container">
        <a href="{{route('dashboard') }}"><img src="{{ Auth::user()->user_image }}" alt="Profile"></a>
        <a href="{{route('dashboard') }}"><span>{{ Auth::user()->name  }}</span></a>
    </div>

    <div class="login-page-sidebar-username">
        <a href="#"><span>{{ Auth::user()->email  }}</span></a>
    </div>

    <div class="user-login-page-sidebar-links-container">
        <a href="#"> <img src="{{asset('userview/asset/icons/facebook.jpg')}}" alt=""></a>
        <a href="#"> <img src="{{asset('userview/asset/icons/twitter.png')}}" alt=""></a>
        <a href="#"> <img src="{{asset('userview/asset/icons/instagram2.jpg')}}" alt=""></a>
    </div>


    <div class="user-login-page-sidebar-courses-and-certificate-container">
        <div class="Courses">
            <a href=""><img src="{{asset('userview/asset/images/online-courses.png')}}" alt="online-course"></a>
            <span>
                @if (session('lan')=="پښتو")
                    {{__('pashto.کورس های من')}}
                @else
                    کورس های من
                @endif
            </span>
        </div>
        <div class="Certificates">
        <a href="#"><img src="{{asset('userview/asset/icons/certificate (2).png')}}" alt="Certificates"></a>
        <span>
            @if (session('lan'=="پښتو"))
                {{__('pashto.سرتیفیکیت')}}
            @else
                سرتیفیکیت
            @endif
        </span>
        </div>
    </div>


    <div class="user-login-page-sidebar-setting-and-mail-container">
        <div class="Setting">
            <a href="{{route('user.account-setting')}}"><img src="{{asset('userview/asset/images/setting.png')}}" alt="setting"></a>
            <span>
                @if (session('lan'=="پښتو"))
                    {{__('pashto.تنظیمات')}}
                @else
                    تنظیمات
                @endif
            </span>
        </div>
        <div class="Mail">
            <a href="#"><img src="{{asset('userview/asset/images/mymail.png')}}" alt="Mail"></a>
            <span>
                @if (session('lan'=="پښتو"))
                    {{__('pashto.ایمیل')}}
                @else
                   ایمیل
                @endif
            </span>
        </div>
    </div>

</aside>
