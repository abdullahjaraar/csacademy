@extends('admin.layouts.main')
@section('title', 'Add Quize')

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
                            <h2 class="content-header-title float-left mb-0">ثفت کردن سوالات </h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">کور پاڼه</a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="{{route('user.all-question')}}">  تمام سوالات </a>
                                    </li>
                                </ol>
                            </div>
                            {{-- alert message --}}
                            <x-alert />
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
                                    <span class="bs-stepper-box">سوالات</span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title"> ثفت کردن سوالات </span>
                                        <span class="bs-stepper-subtitle">  ثفت کردن سوالات</span>
                                    </span>
                                </button>
                            </div>
                        </div>
                        <div class="bs-stepper-content">
                            <div id="social-links" class="content">
                                <div class="content-header">
                                    <h5 class="mb-0">دامتحات صفتول</h5>
                                </div>
                                <form action="{{ route('user.add-question') }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="form-group col-md-12">
                                            <select class="form-control col-md-12" name="content_id" id="content_id">
                                                @foreach ($contents as $content)
                                                    <option value="{{ $content->id }}">{{ $content->ctitle }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label class="form-label" for="question">سوال</label>
                                            <input type="text" id="question" name="question" class="form-control" placeholder="question" />
                                            <ul></ul>
                                            @error('question')
                                                <ul class="alert alert-danger">{{$message}}</ul>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="form-label" for="answer_1">جواب اول</label>
                                            <input type="text" id="answer_1" name="answer_1" class="form-control" placeholder="short answer" />
                                            @error('answer_1')
                                                <ul class="alert alert-danger">{{$message}}</ul>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label class="form-label" for="answer_2">جواب دوهم</label>
                                            <input type="text" id="answer_2" name="answer_2" class="form-control"  placeholder="short answer" />
                                            @error('answer_2')
                                                <ul class="alert alert-danger">{{$message}}</ul>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="form-label" for="answer_3">جواب سوم</label>
                                            <input type="text" id="answer_3" name="answer_3" class="form-control @error('category') is-invalid @enderror" placeholder="short answer" />
                                            @error('answer_3')
                                                <ul class="alert alert-danger">{{$message}}</ul>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label class="form-label" for="answer_4">جواب چاروم</label>
                                            <input type="text" id="answer_4" name="answer_4" class="form-control" placeholder="short answer" />
                                            @error('answer_4')
                                                <ul class="alert alert-danger">{{$message}}</ul>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="form-label" for="isCorrect">جواب درست</label>
                                                <input type="text" id="isCorrect" name="isCorrect" class="form-control">
                                            @error('isCorrect')
                                                <ul class="alert alert-danger">{{ $message }}</ul>
                                            @enderror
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