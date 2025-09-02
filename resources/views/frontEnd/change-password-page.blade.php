
<!DOCTYPE html>
<html lang="en" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Change Password'</title>

    <link rel="stylesheet" href="{{asset('userview/asset/css/sign-up-page-style.css')}}">
    {{-- <link rel="stylesheet" href="{{asset('userview/asset/css/video-page-style.css')}}" /> --}}
    
  </head>
  <body>
    <div class="sign-up-page-container">
        
        <form action="{{ route('change.password') }}" method="POST">
            @csrf
            <figure>
                <img src="{{asset('userview/asset/icons/user-icon-2.jpeg')}}" alt="" width="70px" height="70px">
            </figure> 
            
            <div class="input-field-conainer">
                <a href="#"><img src="{{asset('userview/asset/icons/password.jpeg')}}" alt=""></a>
                <input type="password" placeholder=" رمز کوهنه " name="password">
                @if ($message = Session::get('Success'))
                    <div class="alert alert-success alert-block p-2">
                        <strong>{{$message}}</strong>
                    </div>
                @endif
            </div>
            
            <div class="input-field-conainer">
                <a href="#"><img src="{{asset('userview/asset/icons/password.jpeg')}}" alt=""></a>
                <input type="password" placeholder="پاسورد" name="new_password">
                @error('new_password')
                    <ul class="alert alert-danger">{{$message}}</ul>
                @enderror
            </div>

            <div class="input-field-conainer">
                <a href="#"><img src="{{asset('userview/asset/icons/password.jpeg')}}" alt=""></a>
                <input type="password" placeholder="تایید پاسورد" name="confirm-password">
                @error('new_password')
                    <ul class="alert alert-danger">{{$message}}</ul>
                @enderror
            </div>

            <div class="input-field-conainer">
                <input type="checkbox"  name="rememberme"><span id="rememberme-text">به یاد داشته باش</span>
            </div>

            <div class="input-field-conainer">
                <input type="submit" value="روان کنید">
            </div>
        </form>

    </div>
</body>
</html>