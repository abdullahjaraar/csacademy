@extends('admin.layouts.main')
@section('title', 'edit-course video')

@section('vendor-css')
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/vendors-rtl.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/forms/wizard/bs-stepper.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/forms/select/select2.min.css')}}">
@endsection

@section('page-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/core/menu/menu-types/vertical-menu.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/plugins/forms/form-validation.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/plugins/forms/form-wizard.css')}}">
@endsection

@section('page-content')
<!-- BEGIN: Content-->
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <div class="row breadcrumbs-top">
                        <div class="col-12">
                            <h2 class="content-header-title float-left mb-0">د ویدیو ثبتول</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">کور پاڼه</a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="#"> ویدیو ثبتول</a>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <!-- Horizontal Wizard -->
                <section class="horizontal-wizard">
                    <div class="bs-stepper horizontal-wizard-example">
                        <div class="bs-stepper-header">
                            <div class="step" data-target="#social-links">
                                <button type="button" class="step-trigger">
                                    <span class="bs-stepper-box"><span class="bi bi-play-btn"></span></span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title">د ویدیو ثبتول</span>
                                        <span class="bs-stepper-subtitle">تغیر کردن ویدیو</span>
                                    </span>
                                </button>
                            </div>
                        </div>
                        <div class="bs-stepper-content">
                            <div id="social-links" class="content">
                                <div class="content-header">
                                    <h5 class="mb-0">ویدیو </h5>
                                    {{-- <small>Enter Your Social Links.</small> --}}
                                </div>
                                <form action="{{ route('user.update-video', $video->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label class="form-label" for="title">Title</label>
                                            <input type="text" id="title" name="title" class="form-control" value="{{ $video->title }}" />
                                            @error('title')
                                                <ul class="alert alert-danger">{{ $message }}</ul>
                                            @enderror
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label class="form-label" for="url">Video</label>
                                            <input type="file" id="url" name="url" class="form-control" value="{{ $video->url }}" placeholder="video url" />
                                            @error('url')
                                                <ul class="alert alert-danger">{{ $message }}</ul>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-4">
                                            <div>
                                                <video style="width: 100%; height: 100%" id="video" controls>
                                                    <source src="{{ $video->url }}" type="video/mp4">
                                                </video>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="form-label" for="duration">Duration</label>
                                            <input type="text" id="duration" name="duration" class="form-control" value="{{ $video->duration }}" placeholder="duration" />
                                            @error('duration')
                                                <ul class="alert alert-danger">{{ $message }}</ul>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="form-label" for="poster">Poster</label>
                                            <input type="file" id="poster" name="poster" class="form-control" value="{{ $video->poster }}" />
                                            @error('poster')
                                                <ul class="alert alert-danger">{{ $message }}</ul>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-4">
                                            <div>
                                                <img src="{{ $video->poster }}" style="width: 100%; height: 100%"  alt="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary mt-2 mr-1">بدلونونه ثبت کړئ</button>
                                        <button type="reset" class="btn btn-secondary mt-2">لغوه کړئ</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- /Horizontal Wizard -->
            </div>
        </div>
    </div>
    <!-- END: Content-->

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>
@endsection

    <!-- BEGIN: Page Vendor JS-->
@section('page-vendor-js')
    <script src="{{asset('admin/app-assets/vendors/js/forms/wizard/bs-stepper.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/forms/validation/jquery.validate.min.js')}}"></script>
@endsection
    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Page JS-->
@section('page-js')
    <script src="{{asset('admin/app-assets/js/scripts/forms/form-wizard.js')}}"></script>
@endsection
    <!-- END: Page JS-->