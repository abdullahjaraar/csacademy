
@extends('frontEnd.layout.main')
@section('title', 'about page')

@section('page-js')
    <script src="{{asset('userview/asset/javascript/myScript.js')}}"></script>
@endsection
@section('custom-css')
    <link rel="stylesheet" href="{{asset('userview/asset/css/about-us-page-style.css')}}">
@endsection
    

@section('main-content')

    <header class="about-header-section header-section">
        <main class="header-content">
            <h1>
                @if (session('lan') == 'پښتو')
                    {{__('pashto.درباره ما')}}
                @else    
                   درباره ما
                @endif
            </h1>
        </main>
    </header>

    <section class="about-page-section">
        <div class="about-page-container">
            <div class="about-page-col">
                <h1>
                    @if (session('lan') == 'پښتو')
                        {{__('pashto.ما بهترین های افغانستان هستیم')}}
                    @else    
                        ما بهترین های افغانستان هستیم   
                    @endif
                </h1>
                <p>
                    @if (session('lan') == 'پښتو')
                        {{__('pashto.سازما علمي و آموزشی CSAcademey اولین وب سایت یادګري انلاین است که توانسته بیش از(۶) ماه فعالیت خود بالغ بر (۴۰) ساعت آموزش ویدیوی در قالب بیش از (۹) عنوان عمل مهارتي و کار بردي را منتشر کند وبه بزرګترین فلات فورم آموزشی افغانستان مبدل شود ')}}
                    @else  
                        سازمان علمي و اموزشی (CSAcdemy)   اولین وب سایت یادګري انلاین است که توانسته بیش از (۶) ماه فعالیت  خود بالغ بر (۴۰) ساعت اموزش ویدیوي در قالب بیش از (۹)    عنوان عملي مهارتي و کار بردي را منتشر کند و به بزرګترین فلتپرم اموزشی افغانستان مبدل شود.
                    @endif
                </p>
            </div>
            <div class="about-page-col2">
                <img src="{{asset('userview/asset/images/about-us.png')}}" alt="">
            </div>
        </div>

    </section>

@endsection 

  