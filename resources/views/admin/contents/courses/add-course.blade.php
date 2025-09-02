
@extends('admin.layouts.main')
@section('title', 'Add course')
<!-- BEGIN: Custom CSS-->
@section('vendor-css')

   <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/vendors-rtl.min.css')}}">
   <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/pickers/flatpickr/flatpickr.min.css')}}">
   <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/forms/select/select2.min.css')}}">

@endsection

@section('page-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/fonts/bahij/Bahij2.ttf')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/core/menu/menu-types/vertical-menu.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/plugins/forms/pickers/form-pickadate.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/plugins/forms/pickers/form-flat-pickr.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/plugins/forms/form-validation.css')}}">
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
                            <h2 class="content-header-title float-left mb-0">کورس ها</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">صفحه اصلی </a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="{{route('user.my-courses') }}"> همه کورس ها </a>
                                    </li>
                                    <li class="breadcrumb-item active"> کورس ها
                                    </li>
                                </ol>
                            </div>
                            
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-right col-md-3 col-12 d-md-block d-none">
                    <div class="form-group breadcrumb-right">
                        <div class="dropdown">
                            <button class="btn-icon btn btn-primary btn-round btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i data-feather="grid"></i></button>
                            <div class="dropdown-menu dropdown-menu-right"><a class="dropdown-item" href="{{url('/email')}}"><i class="mr-1" data-feather="mail"></i><span class="align-middle">ایمیل</span></a></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
                {{-- alert message component --}}
                <x-alert />
                {{-- alert message component --}}
                <!-- account setting page -->
                <section id="page-account-settings">
                    <div class="row">
                        <!-- left menu section -->
                        <div class="col-md-2 mb-2 mb-md-0">
                            <ul class="nav nav-pills flex-column nav-left">
                                <!-- general -->
                                <li class="nav-item">
                                    <a class="nav-link active" id="account-pill-general" data-toggle="pill" href="#account-vertical-general" aria-expanded="true">
                                        <i data-feather="book" class="font-medium-3 mr-1"></i>
                                        <span class="font-weight-bold">اضافه کردن کورس</span>
                                    </a>
                                </li>
                                {{-- sections --}}
                                <li class="nav-item">
                                    <a class="nav-link" id="account-pill-section" data-toggle="pill" href="#account-vertical-section" aria-expanded="false">
                                        <i data-feather="copy" class="font-medium-3 mr-1"></i>
                                        <span class="font-weight-bold">اضافه کردن بخش</span>
                                    </a>
                                </li>
                                {{-- add video --}}
                                <li class="nav-item">
                                    <a class="nav-link" id="account-pill-video" data-toggle="pill" href="#account-vertical-video" aria-expanded="false">
                                        <i data-feather="video" class="font-medium-3 mr-1"></i>
                                        <span class="font-weight-bold">اضافه کردن ویدیو</span>
                                    </a>
                                </li>
                                <!-- add file -->
                                <li class="nav-item">
                                    <a class="nav-link" id="account-pill-file" data-toggle="pill" href="#account-vertical-file" aria-expanded="false">
                                        <i data-feather="file-text" class="font-medium-3 mr-1"></i>
                                        <span class="font-weight-bold">اضافه کردن فایل</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <!--/ left menu section -->

                        <!-- right content section -->
                        <div class="col-md-10">
                            <div class="card">
                                <div class="card-body">
                                    <div class="tab-content">
                                            <!-- general tab -->
                                        <div role="tabpanel" class="tab-pane active" id="account-vertical-general" aria-labelledby="account-pill-general" aria-expanded="true">
                                            <div class="d-flex align-items-center mb-2">
                                                <i data-feather="book" class="font-medium-3 mr-1"></i>
                                                <span class="font-weight-bold">عمومي</span>
                                            </div>
                                            <hr>
                                                <!-- header media -->
                                            <form class="form-group mt-2" action="{{route('user.add-course')}}" method="POST" enctype="multipart/form-data" >
                                                @csrf
                                                    <!-- form -->
                                                        <div class="row">
                                                            <div class="form-group col-md-12">
                                                                <label class="form-label" for="isPashto">زبان</label>
                                                                <select class="form-control" id="isPashto" name="isPashto">
                                                                    <option value="1"> پښتو</option>
                                                                    <option value="0" selected >دری</option>
                                                                </select>
                                                                @error('isPashto')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label class="form-label" for="title">Title</label>
                                                                <input type="text" id="title" name="title" class="form-control" placeholder="title" />
                                                                @error('title')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label class="form-label" for="description">Description</label>
                                                                <input type="text" id="description" name="short_description" class="form-control" placeholder="short description" />
                                                                @error('short_description')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                                    
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label class="form-label" for="level">Level</label>
                                                                <select class="form-control" id="level" name="level">
                                                                    <option>basics</option>
                                                                    <option>intermidate</option>
                                                                    <option>advance</option>
                                                                </select>
                                                                @error('level')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label class="form-label" for="category">Category</label>
                                                                <input type="text" id="category" name="category" class="form-control" placeholder="category" />
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label class="form-label" for="status">Status</label>
                                                                <select class="form-control" id="status" name="status">
                                                                    <option value="1">active</option>
                                                                    <option value="0" selected >deactive</option>
                                                                </select>
                                                                @error('status')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                                {{-- <input type="text" id="status" name="status" class="form-control" placeholder="status" value="0" /> --}}
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label class="form-label" for="thumbnail">Thumbnail</label>
                                                                <input type="file" id="thumbnail" name="thumbnail" class="form-control" placeholder="Select thumbnail for your course" value="" />
                                                                @error('thumbnail')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label class="form-label" for="isContent">Is content Base</label>
                                                                <select class="form-control" id="isContent" name="isContent">
                                                                    <option value="1">yes</option>
                                                                    <option value="0" selected >No</option>
                                                                </select>
                                                                @error('isContent')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label class="form-label" for="icon">Icon</label>
                                                                <input type="file" id="icon" name="icon" class="form-control" placeholder="Select thumbnail for your course" value="" />
                                                                @error('icon')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                            </div>
                                                            <div class="form-group col-md-12">
                                                                <label class="form-label" for="long_description">Long Description</label>
                                                                <textarea class="form-control" name="long_description" id="long_description" rows="4" placeholder="Your Bio data here..."></textarea>
                                                                @error('long_description')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                            </div>
                                                        <div class="col-12">
                                                            <button type="submit" class="btn btn-primary mt-2 mr-1">بدلونونه ثفت کړئ</button>
                                                            <button type="reset" class="btn btn-outline-secondary mt-2">لغوه کړئ</button>
                                                        </div>
                                                    </div>
                                            </form>
                                        </div>
                                        <!--/ course tab -->

                                        <!-- section tab -->
                                        <div role="tabpanel" class="tab-pane" id="account-vertical-section" aria-labelledby="account-pill-section" aria-expanded="false">
                                            <div class="d-flex align-items-center mb-2">
                                                <i data-feather="copy" class="font-medium-3 mr-1"></i>
                                                <span class="font-weight-bold">سیکشن</span>
                                            </div>
                                            <hr>
                                                <!-- header media -->
                                            <form class="form-group mt-2" action="{{ route('user.add-section') }}" method="POST" enctype="multipart/form-data" >
                                                @csrf
                                                    <!-- form -->
                                                        <div class="row">
                                                            <div class="form-group col-md-12">
                                                                <label for="course_id">کورس</label>
                                                                <select class="form-control col-md-12" name="course_id" id="course_id">
                                                                    @foreach ($courses as $course)
                                                                        <option value="{{ $course->id }}">{{ $course->title }}</option>
                                                                    @endforeach 
                                                                </select>
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label class="form-label" for="name">Title</label>
                                                                <input type="text" id="name" name="name" class="form-control" placeholder="section title" />
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label class="form-label" for="priority">Priority</label>
                                                                <input type="number" id="priority" name="priority" class="form-control" placeholder="priority" />
                                                            </div>
                                                        <div class="col-12">
                                                            <button type="submit" class="btn btn-primary mt-2 mr-1">بدلونونه ثفت کړئ</button>
                                                            <button type="reset" class="btn btn-outline-secondary mt-2">لغوه کړئ</button>
                                                        </div>
                                                    </div>
                                            </form>
                                        </div>
                                        <!--/ Section tab -->

                                        <!-- Video tab -->
                                        <div role="tabpanel" class="tab-pane" id="account-vertical-video" aria-labelledby="account-pill-video" aria-expanded="false">
                                            <div class="d-flex align-items-center mb-2">
                                                <i data-feather="video" class="font-medium-3 mr-1"></i>
                                                <a href=""><span class="font-weight-bold" >video</span></a>
                                            </div>
                                            <hr>
                                                <!-- header media -->
                                            <form class="form-group mt-2" action="{{ route('user.add-video') }}" method="POST" enctype="multipart/form-data" >
                                                @csrf
                                                    <!-- form -->
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                    <label for="accountSelect">کورس</label>
                                                                    <select class="form-control col-md-12" name="course_id" id="course_id">
                                                                        @foreach ($courses as $course)
                                                                            <option value="{{ $course->id }}">{{ $course->title }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label class="form-label" for="title">Title</label>
                                                                <input type="text" id="title" name="title" class="form-control" placeholder="video title" />
                                                                @error('title')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label class="form-label" for="url">Video</label>
                                                                <input type="file" id="url" name="url" class="form-control" placeholder="video" />
                                                                @error('url')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label class="form-label" for="duration">Duration</label>
                                                                <input type="text" id="duration" name="duration" class="form-control" value="00:00:00" />
                                                                @error('duration')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label class="form-label" for="poster">Poster</label>
                                                                <input type="file" id="poster" name="poster" class="form-control"  />
                                                                @error('poster')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                            </div>
                                                        <div class="col-12">
                                                            <button type="submit" class="btn btn-primary mt-2 mr-1">بدلونونه ثفت کړئ</button>
                                                            <button type="reset" class="btn btn-outline-secondary mt-2">لغوه کړئ</button>
                                                        </div>
                                                    </div>
                                            </form>
                                        </div>
                                        <!--/ video tab -->

                                        <!-- file tab -->
                                        <div class="tab-pane fade" id="account-vertical-file" role="tabpanel" aria-labelledby="account-pill-file" aria-expanded="false">
                                            <div class="d-flex align-items-center mb-2">
                                                <i data-feather="file-text" class="font-medium-3 mr-1"></i>
                                                <span class="font-weight-bold">File</span>
                                            </div>
                                            <hr>
                                            <!-- form -->
                                            <form class="form-group" action="{{ route('user.add-file') }}" method="POST" enctype="multipart/form-data" >
                                                @csrf
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <label for="accountSelect">کورس</label>
                                                            <select class="form-control col-md-12" name="course_id" id="course_id">
                                                                @foreach ($courses as $course)
                                                                    <option value="{{ $course->id }}">{{ $course->title }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-6">
                                                        <label class="form-label" for="file_name">File</label>
                                                        <input type="file" id="file_name" name="file_name" class="form-control" />
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label class="form-label" for="type">Type</label>
                                                        <input type="text" id="type" name="type" class="form-control" placeholder="file type " />
                                                    </div>
                                                    <div class="col-12">
                                                        <button type="submit" class="btn btn-primary mr-1 mt-1">بدلونونه ثفت کړئ</button>
                                                        <button type="reset" class="btn btn-outline-secondary mt-1">لغوه کړئ</button>
                                                    </div>
                                                </div>
                                            </form>
                                            <!--/ form -->
                                        </div>
                                        <!--/ file tab -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--/ right content section -->
                    </div>
                </section>
                <!-- / account setting page -->

            </div>
        </div>
    </div>
    <!-- END: Content-->

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>
@endsection


@section('page-vendor-js')

    <!-- BEGIN: Page Vendor JS-->
    <script src="{{asset('admin/app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/forms/validation/jquery.validate.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/extensions/dropzone.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/pickers/flatpickr/flatpickr.min.js')}}"></script>
    <!-- END: Page Vendor JS-->
@endsection

    <!-- BEGIN: Page JS-->
@section('page-js')
    <script src="{{asset('admin/app-assets/js/scripts/pages/page-account-settings.js')}}"></script>
    <!-- END: Page JS-->
@endsection
