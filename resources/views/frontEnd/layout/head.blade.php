<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    {{-- <title>Home Page - CSAcademy</title> --}}
    @yield('custom-css')
    <link rel="stylesheet" href="{{asset('userview/asset/css/home-page-style.css')}}">
    <script src="{{asset('userview/asset/javaScript/jquery.min.js')}}"></script>
    <script src="{{asset('userview/asset/javaScript/owl.carousel.js')}}"></script>
    <script src="{{asset('userview/asset/javaScript/myScript.js')}}"></script>
    {{-- <script src="{{asset('userview/asset/javascript/instructor-section-script.js')}}"></script> --}}
    <link rel="stylesheet" href="{{asset('userview/asset/css/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{asset('userview/asset/css/animate.css')}}">
    <link rel="stylesheet" href="{{asset('userview/asset/css/owl.theme.green.min.css')}}">
</head>
<body>
    <div class="wrapper">