@extends('admin.layouts.main')
@section('title', 'edit-course File')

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
                            <h2 class="content-header-title float-left mb-0">د فایل ثبتول</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">کور پاڼه</a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="#"> فایل ثبتول</a>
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
                                    <span class="bs-stepper-box"><span class="bi bi-file-text"></span></span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title">د فایل ثبتول</span>
                                        <span class="bs-stepper-subtitle">تغیر کردن فایل</span>
                                    </span>
                                </button>
                            </div>
                        </div>
                        <div class="bs-stepper-content">
                            <div id="social-links" class="content">
                                <div class="content-header">
                    
                                </div>
                                <form action="{{ route('user.edit-file', $file->id) }}" method="POST" enctype="multipart/form-data" >
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label class="form-label" for="file_name"> فایل</label>
                                            <input type="file" id="file_name" name="file_name" class="form-control" value="{{ $file->file_name }}" placeholder="file name " />
                                            @error('file_name')
                                                <ul class="alert alert-danger">{{ $message }}</ul>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="form-label" for="type">نوع فایل</label>
                                            <input type="text" id="type" name="type" class="form-control" value="{{ $file->type }}" placeholder="file type" />
                                            @error('type')
                                                <ul class="alert alert-danger">{{ $message }}</ul>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-4">
                                            <div>
                                                <input type="text" id="type" name="type" class="form-control" value="{{ $file->file_name }}" placeholder="file type" />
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