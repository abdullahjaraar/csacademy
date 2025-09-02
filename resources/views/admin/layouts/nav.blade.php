<!-- nav bar -->
   
   <body class="vertical-layout vertical-menu-modern  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="">
<!-- BEGIN: Header-->  
   <nav class="header-navbar navbar navbar-expand-lg align-items-center floating-nav navbar-dark navbar-shadow">
    <div class="navbar-container d-flex content">
        <div class="bookmark-wrapper d-flex align-items-center">
            <ul class="nav navbar-nav d-xl-none">
                <li class="nav-item"><a class="nav-link menu-toggle" href="javascript:void(0);"><i class="ficon" data-feather="menu"></i></a></li>
            </ul>
        </div>
        <ul class="nav navbar-nav align-items-center ml-auto">
            <li class="nav-item" style="margin-left: 50px">
                <a class="form-group" href="{{ route('frontview.index')}}">
                    <span class="bi bi-eye-fill" style="font-size: 20px" > View front-end</span> 
                </a>
            </li>
            <li class="nav-item d-none d-lg-block"><a class="nav-link nav-link-style"><i class="ficon" data-feather="sun"></i></a></li>
            <li class="nav-item nav-search"><a class="nav-link nav-link-search"></a>
                
            </li>

            
            <li class="nav-item dropdown dropdown-user"><a class="nav-link dropdown-toggle dropdown-user-link" id="dropdown-user" href="javascript:void(0);" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <div class="user-nav d-sm-flex d-none"><span class="user-name font-weight-bolder">{{Auth::user()->name}}</span></div><span class="avatar"><img class="round" src="{{Auth::user()->user_image }}" alt="avatar" height="40" width="40"><span class="avatar-status-online"></span></span>
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdown-user">
                    {{-- <a target="blank" class="dropdown-item" href="{{route('user.account-setting')}}"><i class="mr-50" data-feather="user"></i> Profile</a> --}}
                    @unlessrole('admin|teacher')
                        <a class="dropdown-item" target="blank" href="{{ route('user.learning') }}"><i class="mr-50" data-feather="briefcase"></i>آمورش من</a>
                    @endunlessrole
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('user.account-setting') }}"><i class="mr-50" data-feather="settings"></i>تنظیمات</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="dropdown-item"><i class="mr-50" data-feather="power"></i> خارج شدن</button>
                    </form>
                </div>
            </li>
        </ul>
    </div>
</nav>

<!-- END: Header-->