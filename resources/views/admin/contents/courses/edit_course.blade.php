@extends('admin.layouts.main')
@section('title', 'Update course')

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
                            <h2 class="content-header-title float-left mb-0">تغیر دادن کورس</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">کور پاڼه</a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="#"> تغیر دادن کورس </a>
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
                                    <span class="bs-stepper-box">کورس</span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title"> تغیر دادن کورس </span>
                                        <span class="bs-stepper-subtitle">  تغیر دادن کورس</span>
                                    </span>
                                </button>
                            </div>
                        </div>
                        <div class="bs-stepper-content">
                            <div id="social-links" class="content">
                                <div class="content-header">
                                    <h5 class="mb-0">دکورس صفتول</h5>
                                </div>
                                <form action="{{ route('user.update-course', $course->id) }}" method="POST" enctype="multipart/form-data" >
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="form-group col-md-12">
                                            <label class="form-label" for="isPashto">زبان</label>
                                            <select class="form-control" id="isPashto" name="isPashto">
                                                <option value="1" {{ ($course->isPashto == 1)? "selected" : "" }}>پښنو</option>
                                                <option value="0" {{ ($course->isPashto == 0)? "selected" : "" }} >دری</option>
                                            </select>
                                            @error('isPashto')
                                                <ul class="alert alert-danger">{{$message}}</ul>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="form-label" for="title">Title</label>
                                            <input type="text" id="title" name="title" class="form-control" placeholder="title" value="{{ $course->title }}" />
                                            <ul></ul>
                                            @error('title')
                                                <ul class="alert alert-danger">{{$message}}</ul>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="form-label" for="description">Description</label>
                                            <input type="text" id="description" name="short_description" class="form-control" value="{{ $course->short_description }}" placeholder="short description" />
                                            @error('short_description')
                                                <ul class="alert alert-danger">{{$message}}</ul>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label class="form-label" for="level">Level</label>
                                            <input type="text" id="level" name="level" class="form-control" value="{{ $course->level }}" placeholder="level" />
                                            @error('level')
                                                <ul class="alert alert-danger">{{$message}}</ul>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="form-label" for="level">IsContent</label>
                                            <select class="form-control" id="isContent" name="isContent">
                                                <option value="1" {{ ($course->isContent == 1)? "selected" : "" }}>Yes</option>
                                                <option value="0" {{ ($course->isContent == 0)? "selected" : "" }} >No</option>
                                            </select>
                                            @error('level')
                                                <ul class="alert alert-danger">{{$message}}</ul>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label class="form-label" for="category">Category</label>
                                            <input type="text" id="category" name="category" class="form-control" value="{{ $course->category }}" placeholder="category" />
                                            @error('category')
                                                <ul class="alert alert-danger">{{$message}}</ul>
                                            @enderror
                                            
                                            <div class="form-group col-md-12">
                                                <label class="form-label" for="status">Status</label>
                                                <select class="form-control" id="status" name="status">
                                                    <option value="1" {{ ($course->status == 1)? "selected" : "" }}>active</option>
                                                    <option value="0" {{ ($course->status == 0)? "selected" : "" }} >deactive</option>
                                                </select>
                                                @error('status')
                                                    <ul class="alert alert-danger">{{$message}}</ul>
                                                @enderror
                                            </div>
                                            {{-- thubnail --}}
                                            <div class="form-group col-md-12">
                                                <label class="form-label" for="thumbnail">Thumbnail</label>
                                                @if (file_exists(public_path('/').$course->thumbnail))
                                                    <input type="file" id="thumbnail" name="thumbnail" class="form-control" value="{{$course->thumbnail}}">
                                                @endif
                                                @error('thumbnail')
                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                @enderror
                                            </div>
                                            {{-- icon --}}
                                            <div class="form-group col-md-12">
                                                <label class="form-label" for="icon">Icon</label>
                                                @if (file_exists(public_path('/').$course->icon))
                                                    <input type="file" id="icon" name="icon" class="form-control" value="{{$course->icon}}">
                                                @endif
                                                @error('icon')
                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <div class="form-group col-md-6">
                                                <img src="{{ $course->thumbnail }}" style="width: 50%; height: 50%; display: inline"  alt="">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <img src="{{ $course->icon }}" style="width: 50%; height: 50%;"  alt="">
                                            </div>

                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-12">
                                            <label class="form-label" for="long_description">Long Description</label>
                                            <textarea class="form-control" name="long_description" id="long_description" rows="4" placeholder="Your Bio data here...">{{ $course->long_description }}</textarea>
                                            @error('long_description')
                                                <ul class="alert alert-danger">{{$message}}</ul>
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