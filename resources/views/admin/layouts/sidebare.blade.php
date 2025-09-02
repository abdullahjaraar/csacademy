    <!-- BEGIN: Main Menu-->

<div class="main-menu menu-fixed menu-dark menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="navbar-header">
        <ul class="nav navbar-nav flex-row">
            <li class="nav-item mr-auto"><a class="navbar-brand" href="#"><span class="brand-logo">
            <li class="nav-item mr-auto"><a class="navbar-brand" href="#"><span class="brand-logo">
            <li class="nav-item mr-auto"><a class="navbar-brand" href=""><span class="brand-logo">
                    <h2 class="brand-text">CSAcademy</h2>
            </a></span></li>
            <li class="nav-item nav-toggle"><a class="nav-link modern-nav-toggle pr-0" data-toggle="collapse"><i class="d-block d-xl-none text-primary toggle-icon font-medium-4" data-feather="x"></i><i class="d-none d-xl-block collapse-toggle-icon font-medium-4  text-primary" data-feather="disc" data-ticon="disc"></i></a></li>
        </ul>
    </div>
    <div class="shadow-bottom"></div>
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
            <li class=" nav-item"><a class="d-flex align-items-center" href="{{url('/home')}}"><i data-feather="home"></i><span class="menu-title text-truncate" data-i18n="Dashboards">داشبورد</span><span class="badge badge-light-warning badge-pill ml-auto mr-1">#</span></a>
                <ul class="menu-content">
                    @role('admin')
                    <li class="active"><a class="d-flex align-items-center" href="{{route('dashboard') }}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="eCommerce">داشبورد ادمین</span></a>
                    </li>
                    @endrole
                    @role('teacher')
                    <li><a class="d-flex align-items-center" href="{{ route('admin.teacher-dashboard') }}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Analytics">  داشبورد استاد </span></a>
                    </li>
                    @endrole
                    @unlessrole('admin|teacher')
                    <li><a class="d-flex align-items-center" href="{{ route('dashboard') }}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Analytics">  داشبورد محصل </span></a>
                    </li>
                    @endunlessrole
                </ul>
            </li>
            <li class=" navigation-header"><span data-i18n="Apps &amp; Pages">نرم افزار وصفحات </span><i data-feather="more-horizontal"></i>
            </li>
            {{-- <li class=" nav-item"><a class="d-flex align-items-center" href="{{url('/email')}}"><i data-feather="mail"></i><span class="menu-title text-truncate" data-i18n="Email">ایمیل</span></a>
            </li> --}}
            
            @role('admin')
            <li  class=" nav-item"><a class="d-flex align-items-center" href="#"><i data-feather="user"></i><span class="menu-title text-truncate" data-i18n="User">استفاده کننده گان</span></a>
                <ul class="menu-content">
                    <li><a class="d-flex align-items-center" href="{{ route('admin.all-user') }}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="List">لیست استفاده کننده گان</span></a>
                    </li>
                    {{-- <li><a class="d-flex align-items-center" href="{{url('/edit-user')}}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Edit">تغیر دادن </span></a>
                    </li> --}}
                    <li><a class="d-flex align-items-center" href="{{ route('admin.create-role') }}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Edit"> اضافه کردن قانون و اختیارها </span></a>
                    </li>
                        <li><a class="d-flex align-items-center" href="{{ route('admin.all-role')}}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Edit"> تمام قوانین و اختیارها </span></a>
                        </li>
                    </ul>
            </li>
            @endrole
                <li class=" nav-item"><a class="d-flex align-items-center" href="#"><i data-feather="file-text"></i><span class="menu-title text-truncate" data-i18n="Pages">صفحات</span></a>
                <ul class="menu-content">
                    
                    <li><a class="d-flex align-items-center" href=""><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Profile">پروفایل</span></a>
                        <ul class="menu-content">

                            <li><a class="d-flex align-items-center" href="{{ route('user.account-setting', Auth::id())}}" target="_blank"><span class="menu-item text-truncate" data-i18n="Reset Password"> تنظیمات پروفایل</span></a>
                            </li>
                            <li><a class="d-flex align-items-center" href="{{ route('update.password') }}" target="_blank"><span class="menu-item text-truncate" data-i18n="ResetPasswordV2"> تجدید رمز </span></a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </li>
            <li class=" navigation-header"><span data-i18n="User Interface">صفحه استفاده کننده گان</span><i data-feather="more-horizontal"></i>
            </li>
            @role('admin')
                <li class=" nav-item"><a class="d-flex align-items-center" href="#"><i data-feather="user"></i><span class="menu-title text-truncate" data-i18n="User">استادان</span><span class="badge badge-light-success badge-pill ml-auto mr-1">جدید</span></a>
                <ul class="menu-content">
                    <li><a class="d-flex align-items-center" href="{{ route('admin.all-teacher')}}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Statistics"> تمام استادان</span></a>
                    </li>
                </ul>
            </li>
            @endrole
            <li class=" nav-item"><a class="d-flex align-items-center" href="#"><i data-feather="briefcase"></i><span class="menu-title text-truncate" data-i18n="Components">کورس ها</span></a>
                <ul class="menu-content">
                    @role('admin|teacher')
                    <li><a class="d-flex align-items-center" href="{{ route('user.add-course') }}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Alerts">صفت کردن کورس ها</span></a>
                    </li>
                    <li><a class="d-flex align-items-center" href="{{ route('user.my-courses') }}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Progress"> کورس ها من</span></a>
                    </li>
                    @endrole
                    @role('admin')
                    <li><a class="d-flex align-items-center" href="{{ route('user.all-courses') }}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Progress">تمام کورس ها</span></a>
                    </li>
                    @endrole
                    @unlessrole('admin|teacher')
                    <li><a class="d-flex align-items-center" href="{{ route('user.learning') }}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Progress"> کورس ها من</span></a>
                    </li>
                    @endunlessrole
                </ul>
            </li>
            @role('admin')
                <li class=" nav-item"><a class="d-flex align-items-center" href="#"><i data-feather="users"></i><span class="menu-title text-truncate" data-i18n="User">محصلین</span></a>
                    <ul class="menu-content">
                        <li><a class="d-flex align-items-center" href="{{ route('user.all-student') }}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Sweet Alert">تمام محصلین </span></a>
                        </li>
                        
                        {{-- <li><a class="d-flex align-items-center" href="{{url('/form-input')}}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Sliders">اضافه محصلین</span></a>
                        </li> --}}
                        
                    </ul>
                </li>
            @endrole
            @role('admin|teacher')
                <li class=" navigation-header"><span data-i18n="Forms &amp; Tables"> محتویات</span><i data-feather="more-horizontal"></i>
                </li>
                <li class=" nav-item"><a class="d-flex align-items-center" href="#"><i data-feather="copy"></i><span class="menu-title text-truncate" data-i18n="Form Elements">محتویات کورس</span></a>
                    <ul class="menu-content">
                        <li><a class="d-flex align-items-center" href="{{ route('all.contents')}}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Input">تمام محتویات</span></a>
                        </li>
                        <li><a class="d-flex align-items-center" href="{{ route('add.contents') }}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Input">اضافه کردن</span></a>
                        </li>
                    </ul>
                </li>
                <li class=" navigation-header"><span data-i18n="Forms &amp; Tables"> سوالات</span><i data-feather="more-horizontal"></i>
                </li>
                <li class=" nav-item"><a class="d-flex align-items-center" href="#"><i data-feather="file"></i><span class="menu-title text-truncate" data-i18n="Form Elements">سوالات کورس</span></a>
                    <ul class="menu-content">
                        <li><a class="d-flex align-items-center" href="{{ route('user.add-question') }}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Input Groups">اضافه کردن سوالات</span></a>
                        </li>
                        <li><a class="d-flex align-items-center" href="{{ route('user.all-question') }}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Input Groups"> تمام سوالات</span></a>
                        </li>
                    </ul>
                </li>
            @endrole
            <li><a class="d-flex align-items-center" href="{{ route('user.edit-settings', Auth::id() ) }}"><i data-feather="settings"></i><span class="menu-item text-truncate" data-i18n="Account Settings">تنظیمات</span></a>
            </li>
        </ul>
    </div>
</div>

    <!-- END: Main Menu-->