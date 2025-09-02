<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coming soon</title>
    <link rel="stylesheet" href="{{asset('userview/asset/css/Log-in-page-style.css')}}">
</head>
<body>
    <div class="log-in-page-container">

        <form action="{{ route('login') }}">
            <figure>
                <img src="{{asset('userview/asset/images/soon.jpg')}}" alt="" width="70px" height="70px">
            </figure> 
            @if (session('lan') == 'پښتو')   
                <div class="input-field-conainer">
                    <h2> ډیر ژر: {{ $course->title }}</h2>
                </div>
            @else
                <div class="input-field-conainer">
                    <h2 style="color: blue"> <strong style="color: black">به زودی:</strong>  {{ $course->title }}</h2>
                </div>
            @endif
            {{-- <figure>
                <img src="{{asset('userview/asset/icons/user-icon-2.jpeg')}}" alt="" width="70px" height="70px">
            </figure> 
           

            <div class="input-field-conainer">
                <a href="#"><img src="{{asset('userview/asset/icons/mymail.jpeg')}}" alt=""></a>
                <input type="Email" placeholder="ایمیل" name="email">
            </div>

            <div class="input-field-conainer">
                <a href="#"><img src="{{asset('userview/asset/icons/password.jpeg')}}" alt=""></a>
                <input type="password" placeholder="پاسورد" name="password">
            </div>


            <div class="input-field-conainer">
                <input type="submit" value="روان کنید">
            </div> --}}
        </form>

    </div>
</body>
</html>