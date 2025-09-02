
@extends('frontEnd.layout.main')
@section('title', 'Contact Us')
    

@section('custom-css')
        <link rel="stylesheet" href="{{asset('userview/asset/css/contact-us-page-style.css')}}">
@endsection

@section('main-content')
    <section class="contact-us-page">
        <h1>
            @if (session('lan') == 'پښتو')
                {{__('pashto.ارتباط با ما')}}
            @else
                ارتباط با ما
            @endif
        </h1>
        <p class="contact-us-info">
            @if (session('lan') == 'پښتو')
                {{__('pashto.این اولین بار است که در کشور عزیز ما  csacademy    آموزش در هر زمینه به زبان هاي ملي را در اختیار هموطنان عزیز ')}}
                <br>
                {{__('pashto.قرار میدهیم زیرا معتقدیم بالندګي افغاني افتخار همه ماست ')}}
            @else
                این اولین بار است کی در کشور عزیز ما در CSAcdemy،آموزش در هر زمینه اي به زبان هاي ملي را در اختیار هموطنان عزیز
                <br>
                قرار می دهیم زیرا معتقدیم بالندګی افغاني افتخار همه ماست!
            @endif
                
        
        </p>
        <div class="contact-us-address-container">
          
      <div class="contact-us-right-sidebar">
         <div class="contact-us-wrapper">
            <div class="icon-container">
                <img src="{{asset('userview/asset/icons/location white.png')}}" alt="">
            </div>
            <div class="contact-us-content-container">
                <strong>
                    @if (session('lan') == 'پښتو')
                        {{__('pashto.آدرس')}}
                    @else
                        آدرس
                    @endif
                </strong>
                    <p>
                        @if (session('lan') == 'پښتو')
                            {{__('pashto.نجیب نمره ، ناحیه نهم')}}
                            <br>
                            {{__('pashto. قندهار ،افغانستان ')}}
                        @else   
                            نجیب نمره،  ناحیه نهم <br>قندهار، افغانستان
                        @endif
                    </p>
                    
             </div>
         </div>

         <div class="contact-us-wrapper">
            <div class="icon-container">
                <img src="{{asset('userview/asset/icons/telephone.png')}}" alt="">
            </div>
            <div class="contact-us-content-container">
                <strong>تیلیفون</strong>
                <p>0798343050</p>
             </div>
         </div>

         <div class="contact-us-wrapper">
            <div class="icon-container">
                <img src="{{asset('userview/asset/icons/email.png')}}" alt="">
            </div>
            <div class="contact-us-content-container">
                <strong>
                    @if (session('lan') == 'پښتو')
                        {{__('pashto.ایمیل')}}
                    @else
                        ایمیل
                    @endif
                </strong>
                <p>Faizullahkhanhamdard@gmail.com</p>
             </div>
         </div>
    </div>


    <div class="contact-us-left-sidebar">
        <h2>
            @if (session('lan') == 'پښتو')
                {{__('pashto.پیام کنید')}}
            @else
                پیام کنید 
            @endif
        </h2>
        <div>
        <input type="text" placeholder="نام تان را تایپ کنید">
       </div>
       <div>
           <input type="Email" placeholder="ایمیل تان را تایپ کنید">
       </div>
       <div>
           <textarea name="" id="" cols="30" rows="7" value="type your message" placeholder="پیام خود را تایپ کنید">
           </textarea>
       </div>
       <div class="btn-container">
            @if (session('lan') == 'پښتو')
                <input type="submit" value="{{__('pashto.بفرستید')}}">
            @else
                <input type="submit" value="بفرستید">
            @endif
       </div>
       </div>
        </div>
    </section>
@endsection