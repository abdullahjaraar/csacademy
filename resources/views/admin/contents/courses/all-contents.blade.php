@extends('admin.layouts.main')
@section('title', 'all contents')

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
                            <h2 class="content-header-title float-left mb-0"> همه محتویات </h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">کور پاڼه</a>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
            <!-- list all course -->
             <div class="card">
                <x-alert />
                <div class="card-header">
                    <h4 class="card-title">محتویات</h4>
                    <a href="{{ route('add.contents') }}">
                        <button class="float left btn btn-success"> ثبت کردن محتویات </button>
                    </a>
                </div>
                        <div class="card-datatable table-responsive pt-0">
                        <div class="row">
                            <table class="course-list-table table col-md-12">
                                <thead class="thead-light">
                                    <tr>
                                        <th>شماره</th>
                                        <th>نام محتویات</th>
                                        <th>نام فرعي محتویات</th>
                                        <th>زبان </th>
                                        <th>عملیه</th>
                                    </tr>   
                                </thead>
                                <tbody>
                                    </tr>
                                        @foreach ($contents as $content)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $content->ctitle }}</td>
                                            <td>{{ $content->sub_title }}</td>
                                            <td>
                                                @if ( $content->isPashto == 1)
                                                    پښتو
                                                @else
                                                    دری
                                                @endif
                                            </td>
                                            <td>
                                            <a href="{{ route('edit.contents', $content->id ) }}" class="btn btn-primary" type="button">تغیر</a>
                                            <form style="display: inline" action="{{ route('delete.contents', $content->id) }}" method="POST" onsubmit="return confirm('Do you want to delete?') ">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger" href="{{ route('delete.contents', $content->id) }}" type="submit" style="color: white">حذب</button>  
                                        </form>
                                    </td>
                                </tr>
                             @endforeach
                        </tbody>
                    </table>
                    {!! $contents->withQueryString()->links('pagination::bootstrap-5') !!}
                </div>
            </div>
        </div>
    </div>
@endsection

    <!-- BEGIN: Page Vendor JS-->
@section('page-vendor-js')
    <script src="{{asset('admin/app-assets/vendors/js/forms/wizard/bs-stepper.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/forms/validation/jquery.validate.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/extensions/dragula.min.js')}}"></script>
@endsection
    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Page JS-->
@section('page-js')
    <script src="{{asset('admin/app-assets/js/scripts/forms/form-wizard.js')}}"></script>
    <script src="{{asset('admin/app-assets/js/scripts/extensions/ext-component-drag-drop.js')}}"></script>
@endsection
    <!-- END: Page JS-->