@extends('admin.layouts.main')
@section('title', 'all-section of course ')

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
                            <h2 class="content-header-title float-left mb-0">د سیکشن ثبتول</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">کور پاڼه</a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="#"> کورس ثبتول</a>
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
                            <div class="dropdown-menu dropdown-menu-right"><a class="dropdown-item" href="app-email.html"><i class="mr-1" data-feather="mail"></i><span class="align-middle">Email</span></a></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
                {{-- all sections ......... --}}
                <section id="responsive-datatable">
                    <div class="row p-2">
                        <div class="col-12">
                            {{-- alert message component --}}
                                <x-alert />
                            {{-- alert message component --}}
                            <div class="card">
                                <div class="card-header border-bottom">
                                    <h4 class="card-title">همه سیکشن ها</h4>
                                    <a href="{{ route('user.add-section') }}" class="btn btn-success" type="button">Add Section</a>
                                </div>
                                </div>
                                <div class="card-datatable">
                                    <table class="dt-responsive table">
                                        <thead>
                                            <tr>
                                                <th>شماره</th>
                                                <th>عنوان</th>
                                                <th>وضاحت</th>
                                                <th>files</th>
                                                <th>Course</th>
                                                <th>عمل</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($sections as $section)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $section->name }}</td>
                                                    <td>
                                                        <a href="{{route('all.contents')}}"><span class="bi bi-files"> محتویات </span></a>
                                                    </td>
                                                    <td>{{ $section->course->title }}</td>
                                                    <td>
                                                        <a href="{{route('user.edit-section', $section->sec_id ) }}"><button class="btn btn-primary inline"><span class="bi bi-pencil-square"></span></button></a>
                                                        <form style="display: inline" action="{{route('user.delete-section', $section->sec_id)}}" method="POST" onsubmit="return confirm('Do you want to delete?') ">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-danger" href="{{ route('user.delete-section', $section->sec_id) }}" type="submit" style="color: white"><span class="bi bi-trash"></span></button>  
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!--/ Responsive Datatable -->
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