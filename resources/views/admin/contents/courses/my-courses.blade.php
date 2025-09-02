@extends('admin.layouts.main')
@section('title', 'My Courses')

<!-- BEGIN: Vendor CSS-->
@section('vendor-css')
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/vendors-rtl.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/tables/datatable/dataTables.bootstrap4.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/tables/datatable/responsive.bootstrap4.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/pickers/flatpickr/flatpickr.min.css')}}">
@endsection
<!-- end: Vendor CSS-->

<!-- BEGIN: Page CSS-->
@section('page-styles')

   <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/core/menu/menu-types/vertical-menu.css')}}">
   <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/plugins/forms/pickers/form-flat-pickr.css')}}">

@endsection
<!-- END: Page CSS-->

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
                            <h2 class="content-header-title float-left mb-0">همه کورس ها</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">اصلی</a>
                                    </li>
                                    <li class="breadcrumb-item active">همه کورس ها
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <!-- Responsive Datatable -->
                <section id="responsive-datatable">
                    <div class="row">
                        <div class="col-12">
                            <x-alert />
                            <div class="card">
                                <div class="card-header border-bottom">
                                    <h4 class="card-title">همه کورس ها</h4>
                                    <a href="{{ route('user.add-course') }}"><button class="btn btn-success">اضافه کردن کورس</button></a> 
                                </div>
                                <div class="card-datatable">
                                    <table class="dt-responsive table">
                                        <thead>
                                            <tr>
                                                <th>شماره</th>
                                                <th>عنوان</th>
                                                <th>وضاحت</th>
                                                <th>نوع</th>
                                                <th>لیول</th>
                                                <th>بخش</th>
                                                <th>حالت</th>
                                                <th>عملیه</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($courses as $course)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td> <strong>{{ $course->title }}</strong></td>
                                                    <td>{{ $course->short_description }}</td>
                                                    {{-- <td>{{ $course->long_description }}</td> --}}
                                                    <td>
                                                        @if ($course->isContent == 1)
                                                        <span>متنی</span>
                                                        @else
                                                        <span>تصویری</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $course->level }}</td>
                                                    <td>{{ $course->category }}</td>
                                                    {{-- <td>{{ $course->thumbnail }}</td> --}}
                                                    <td>
                                                        @if ($course->status == 1)
                                                            <span class="badge badge-success" type="button">Active</span>
                                                        @else
                                                            <span class="badge badge-danger">pending</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($course->isContent == true)
                                                            <a href="{{ route('content-course-main.index', $course->title)}}"><span class="bi bi-eye-fill" style="color: green"></span></a>
                                                        @else   
                                                            <a href="{{ route('playlist', $course->id )}}"><span class="bi bi-eye-fill" style="color: green"></span></a>
                                                        @endif
                                                        <a href="{{ route('user.edit-course', $course->id)}}"><span class="bi bi-pencil-square"></span></a>
                                                        <form style="display: inline" action="{{ route('user.delete-course', $course->id) }}" method="POST" onsubmit="return confirm('Do you want to delete?') ">
                                                            @csrf
                                                            @method('DELETE')
                                                            <a href="{{ route('user.delete-course', $course->id) }}" style="color: red"><span class="bi bi-trash"></span></a>  
                                                        </form>
                                                        @if ($course->isContent == true)
                                                            <a href="{{ route('user.all-section', $course->id)}}"><span class="bi bi-file-plus"></span></a>
                                                        @else
                                                            <a href="{{ route('user.all-video', $course->id)}}"><span class="bi bi-film"></span></a>
                                                        @endif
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
    <script src="{{asset('admin/app-assets/vendors/js/tables/datatable/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/tables/datatable/dataTables.responsive.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/tables/datatable/responsive.bootstrap4.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/pickers/flatpickr/flatpickr.min.js')}}"></script>
@endsection
    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Page JS-->
@section('page-js')
    {{-- <script src="{{asset('admin/app-assets/js/scripts/tables/table-datatables-advanced.js')}}"></script> --}}
@endsection
    <!-- END: Page JS-->
