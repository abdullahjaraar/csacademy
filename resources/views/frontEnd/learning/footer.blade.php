        <!--------------------- Footer Section ------------------->
        
        <section class="footer-container">
            <footer >
                <div id="footer-first-row">
                    <input type="search" placeholder="ایمیل خود را بنویسید">
                    <a href="#">
                        @if (session('lan') == "پښتو")
                            {{__('pashto.با چینل یوتیوب ما یکجا شوید! ')}}
                        @else
                            با چینل یوتیوب ما یکجا شوید.
                        @endif
                    </a>
                </div>
                <div id="footer-second-row">
                <div  id="academy-part">
                    <h3>
                        @if (session('lan') == "پښتو")
                            {{__('pashto.سی ایس کاډمۍ')}}
                        @else
                            سی ایس اکادمۍ
                        @endif
                    </h3>
                    <a href="{{route('register')}}">
                        @if (session('lan') == "پښتو")
                            {{__('pashto.همین لحظه حساب افتتحاح کنید')}}
                        @else
                            همین لحظه حساب افتتاح کنید.
                        @endif
                    </a>
                </div>
    
                <div id="learning-part">
                    <h3>
                        @if (session('lan') == "پښتو")
                            {{__('pashto.اموزش')}}
                        @else
                            آموزش     
                        @endif
                    </h3>
                    <a href="#">
                        @if (session('lan') == "پښتو")
                            {{__('pashto.ساخت صفحه انترنیتي')}}
                        @else
                            ساخت صفحه انترنیتی
                        @endif
                    </a>
                    <a href="#">
                        @if (session('lan') == "پښتو")
                            {{__('pashto.اموزش کمپیوتر')}}
                        @else
                            آموزش کمپیوتر
                        @endif
                    </a>
                    <a href="#">
                        @if (session('lan') == "پښتو")
                            {{__('pashto.دیټا بیس')}}
                        @else
                            دیتابیس
                        @endif
                    </a>
                    <a href="{{ route('tutorial.index') }}">
                        @if (session('lan') == "پښتو")
                            {{__('pashto.ویدیو ها')}}
                        @else
                            ویدیوها
                        @endif
                    </a>
                </div>
    
                <div id="about-part"> 
                   <h3>
                        @if (session('lan') == "پښتو")
                        {{__('pashto.درباره ما')}}
                        @else
                            درباره ما     
                        @endif
                    </h3> 
                   <a href="{{ route('tutorial.index') }}">
                        @if (session('lan') == "پښتو")
                            {{__('pashto.چګونه کار میکند')}}
                        @else
                            چگونه کار میکند؟
                        @endif
                   </a>
                   <a href="{{ route('about-us.index') }}">
                        @if (session('lan') == "پښتو")
                            {{__('pashto.درباره ')}}
                        @else
                            درباره
                        @endif
                   </a>
                </div>
                <div id="more-part">
                    <h3>
                        @if (session('lan') == "پښتو")
                            {{__('pashto.دیګر')}}
                        @else
                            دیگر
                        @endif
                    </h3> 
                    <a href="#">
                        @if (session('lan') == "پښتو")
                            {{__('pashto.براي آموزش کمپیوتر ')}}
                        @else
                            برای آموزش کمپیوتر
                        @endif
                    </a>
                    <a href="{{ route('content-course-main.index') }}"> 
                        @if (session('lan') == "پښتو")
                            {{__('pashto.آموزش متني رایګان')}}
                        @else
                            آموزش متنی رایگان
                        @endif
                    </a>
                    <a href="#">
                        @if (session('lan') == "پښتو")
                            {{__('pashto.امورش رایگان')}}
                        @else
                            آموزش رایگان
                        @endif
                    </a>
                    <a href="#">
                        @if (session('lan') == "پښتو")
                            {{__('pashto.امتحان رایګان')}}
                        @else
                            امتحان رایگان
                        @endif
                    </a>
                </div>
                <div>
         
                </div>
            </div>
             
            <div id="footer-third-row">
               <div id="line-bar">
                <span></span>
               </div>
               <div id="footer-third-row-content">
                <p> 
                    @if (session('lan') == "پښتو")
                        {{__('pashto.همه حقوق  این صفحه انترنیتي با فیض الله همدرد محفوظ است')}}
                    @else
                        همه حقوق &copy; این صفحه انترنیتی با فیض الله همدرد محفوظ است
                    @endif
                </p>
                        <div class="link-container">
                            <a href="#"> <img src="{{asset('userview/asset/icons/facebook.jpg')}}" alt=""></a>
                            <a href="#"> <img src="{{asset('userview/asset/icons/twitter.png')}}" alt=""></a>
                            <a href="#"> <img src="{{asset('userview/asset/icons/instagram2.jpg')}}" alt=""></a>
                        </div>
                    </div>
                </div>
            </footer> 
        </section>
    </div>
</body>
</html>