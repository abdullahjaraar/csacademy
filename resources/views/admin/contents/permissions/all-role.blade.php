@extends('admin.layouts.main')
@section('title', 'قانون و اختیارها')

<!-- BEGIN: Vendor CSS-->
@section('vendor-css')
   <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/vendors-rtl.min.css')}}">
@endsection 
   <!-- END: Vendor CSS-->

<!-- BEGIN: Page CSS-->
@section('page-styles')
   <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/core/menu/menu-types/vertical-menu.css')}}">
@endsection
<!-- BEGIN: Page CSS-->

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
                            <h2 class="content-header-title float-left mb-0">جدول ها</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">صفحه اصلي</a>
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
                            <div class="dropdown-menu dropdown-menu-right"><a class="dropdown-item" href="{{url('/email')}}"><i class="mr-1" data-feather="mail"></i><span class="align-middle">Email</span></a></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <!-- Basic Tables start -->
                <div class="row p-2" id="basic-table">
                    <div class="col-12">
                        @if ($message = Session::get('Success'))
                            <div class="alert alert-success alert-block p-2">
                                    <button class="close" type="button" data-dismiss="alert">x</button>
                                    <strong>{{$message}}</strong>
                            </div>
                        @endif
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">قوانین</h4>
                                <a href="{{ route('admin.create-role') }}">
                                    <button class="float left btn btn-success">اضافه یی قانون</button>
                                </a>
                            </div>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>شماره</th>
                                            <th>نام مقام</th>
                                            <th>عملیه</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($roles as $role)
                                            <tr>
                                                <td>{{$loop->iteration}}</td>
                                                <td>
                                                    {{ $role->name }}
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.edit-role', $role->id) }}" class="btn btn-primary" type="button">تغیر</a>
                                                    <form style="display: inline" action="{{ route('admin.delete.role', $role->id) }}" method="POST" onsubmit="return confirm('Do you want to delete?') ">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-danger" href="{{ route('admin.delete.role', $role->id) }}" type="submit" style="color: white">حذپ</button>  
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
                <!-- roles Tables end -->

                <!-- [permission] Tables start -->
                <div class="row p-2" id="basic-table">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">اختیار ها</h4>
                                <a href="{{ route('admin.create-permission') }}">
                                    <button class="float left btn btn-success">اضافه یی اختیار</button>
                                </a>
                            </div>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>شماره</th>
                                            <th>نام اختیار ها</th>
                                            <th>عملیه</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($permissions as $permission)
                                            <tr>
                                                <td>{{$loop->iteration}}</td>
                                                <td>
                                                    {{ $permission->name }}
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.edit-permission', $permission->id) }}" class="btn btn-primary" type="button">تغیر</a>
                                                    <form style="display: inline" action="{{ route('admin.delete-permission', $permission->id) }}" method="POST" onsubmit="return confirm('Do you want to delete?') ">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-danger" href="{{ route('admin.delete-permission', $permission->id) }}" type="submit" style="color: white">حذپ</button>  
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



            </div>
        </div>
    </div>
    <!-- END: Content-->

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>

@endsection

    <!-- BEGIN: Page Vendor JS-->
    <!-- END: Page Vendor JS-->


    <!-- BEGIN: Page JS-->
    <!-- END: Page JS-->
