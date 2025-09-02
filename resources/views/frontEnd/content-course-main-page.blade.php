
<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page - CSAcademy</title>
    <link rel="stylesheet" href="{{asset('userview/asset/css/content-course-main-page-style.css')}}">
    {{-- <link rel="stylesheet" href="{{asset('userview/asset/css/html-course-pages-style.css')}}" /> --}}
</head>
<body>
 <div class="wrapper">
<!-- ------------------Nav bar Section--------------- -->

   <section class="navbar">
    <div class="menu-wrapper">
        <!-- <div id="sidebar-menu-icon-wrapper">
            <a href=""><img src="asset/icons/menu.png" alt=""></a>
        </div> -->
    <ul class="navbar-container">
        <div id="sidebar-menu-icon-wrapper">
            <a href=""><img src="{{asset('userview/asset/icons/menu.png')}}" alt="" onclick="showMenu()"></a>
        </div>
        <li><a href="{{ route('frontview.index') }}">
            @if (session('lan') == "پښتو")
                {{__('pashto.اصلي')}}
            @else
               خانه اصلی
            @endif
        </a></li>
        {{-- we use appServiceProviders to share the  same content with all route --}}
        @if (session('lan')== 'پښتو')
            @foreach ($content_pashtoCourses as $Pcourse)
                <li><a href="{{ route('content-course-main.index', $Pcourse->title) }}">{{$Pcourse->button }}</a></li>
            @endforeach
        @else
            @foreach ($content_courses as $course)
                <li><a href="{{ route('content-course-main.index', $course->title) }}">{{$course->button }}</a></li>
            @endforeach
        @endif
    </ul>
            <div class="search-bar-wrapper">
                <form action="{{route('content-course-main.index')}}" method="GET">
                    @csrf
                    @if (session('lan')=="پښتو")
                        <a href="{{route('content-course-main.index')}} class="search-btn">{{__('pashto.جستجو')}}</a>
                        <input type="search" name="title" placeholder="موضوع ولټوی">
                    @else     
                        <a href="{{route('content-course-main.index')}}" for="title" >جستجو</a>
                        <input type="search" name="title" placeholder=" موضوع را جستجو کنید">
                    @endif
                </form>
            </div>
      </div>
   </section>
{{-- @section('main-page') --}}
   <!------------- Content-course-main-section-page----------- -->
   <main id="content-course-main-section-wrapper">
   <aside id="right-sidebar" class="my-new-right-sidebar">
    <ul>
        @php
          $id;  
        @endphp
        
        @foreach ($sections as $section) 
            @if($loop->first)
                @foreach ($section->contents as $content)
                    @if($loop->first)
                        @php
                            $id = $content->id;
                        @endphp 
                    @endif
                @endforeach
            @endif
            <li class="right-sidebar-section">{{ $section->name }}</li>
            @foreach ($section->contents as $content)
                <li><a href="{{ route('child', $content->id ) }}" target="content-course-main-section-iframe">{{ $content->ctitle }}</a></li>
            @endforeach
        @endforeach
    </ul>
   </aside>
   <iframe src="{{ route('child', $id) }}" name="content-course-main-section-iframe" ></iframe> 
    {{-- <iframe src="{{ route('child') }}" name="content-course-main-section-iframe" ></iframe>   --}}
</main>

{{-- @endsection --}}
        <!--------------------- Footer Section ------------------->
@include('frontEnd.layout.footer')


  
