@extends('admin.layouts.main')
@section('title', 'All Files')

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
                            <h2 class="content-header-title float-left mb-0">همه فایل ها</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">اصلی</a>
                                    </li>
                                    <li class="breadcrumb-item active">همه فایل ها 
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
                            <div class="dropdown-menu dropdown-menu-right"></i><i class="mr-1" data-feather="mail"></i><span class="align-middle">Email</span></a></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <!-- Responsive Datatable -->
                <section id="responsive-datatable">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                {{-- alert message --}}
                                <x-alert />
                                <div class="card-header border-bottom">
                                    <h4 class="card-title">همه فایل ها </h4>
                                    <a class="btn btn-success" href="{{ route('user.add-course') }}">Add File</a>
                                </div>
                                <div class="card-datatable">
                                    <table class="dt-responsive table">
                                        <thead>
                                            <tr>
                                                <th>شماره</th>
                                                <th>نام فایل  </th>
                                                <th>نوع</th>
                                                <th>عمل</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($files as $file)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $file->file_name }}</td>
                                                    <td>{{ $file->type }}</td>
                                                    
                                                    <td>
                                                        <a href="{{ route('user.edit-file', $file->id)}}"><button class="btn btn-primary inline"><span class="bi bi-pencil-square"></span></button></a>
                                                        <form style="display: inline" action="{{ route('user.delete-file', $file->id) }}" method="POST" onsubmit="return confirm('Do you want to delete?') ">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-danger" href="{{ route('user.delete-file', $file->id) }}" type="submit" style="color: white"><span class="bi bi-trash"></span></button>  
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
