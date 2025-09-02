
@extends('admin.layouts.main')
@section('title', 'اضافه کردن قانون و اختیارها ')

<!-- BEGIN: Vendor CSS-->
@section('vendor-css')
   <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/vendors-rtl.min.css')}}">
   <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/forms/select/select2.min.css')}}">
   <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/pickers/flatpickr/flatpickr.min.css')}}">
@endsection 
   <!-- END: Vendor CSS-->

<!-- BEGIN: Page CSS-->
@section('page-styles')
   <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/core/menu/menu-types/vertical-menu.css')}}">
   <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/plugins/forms/pickers/form-flat-pickr.css')}}">
   <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/plugins/forms/form-validation.css')}}">
   <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/pages/app-user.css')}}">
@endsection
<!-- BEGIN: Page CSS-->

@section('page-content')
    <!-- BEGIN: Content-->
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <div class="content-header row">
            </div>
            <div class="content-body">
                <!-- users edit start -->
                <section class="app-user-edit">
                    <div class="card">
                        <div class="card-body">
                            <ul class="nav nav-pills" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link d-flex align-items-center active" id="" data-toggle="tab" href="{{route('admin.all-user')}}" aria-controls="account" role="tab" aria-selected="true">
                                        <i data-feather="user" class="font-medium-3 mr-20"></i>
                                        <span class="align-middle"> استفاده کننده </span>
                                    </a>
                                </li>
                            </ul>
                            <div class="p-1 ">
                                <div style="background-color: rgb(236, 209, 209)">نام:  {{$user->name}} </div>
                                <div style="background-color: rgb(236, 209, 209)">ایمیل:  {{$user->email}}</div>
                            </div>
                        </div>
                    </div>
{{-- Start: add roles to use card --}}
                    <div class="card">
                        <div class="card-body">
                            <ul class="nav nav-pills" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link d-flex align-items-center active" id="add-role" data-toggle="tab" href="{{route('admin.all-user')}}" aria-controls="account" role="tab" aria-selected="true">
                                        <span class="align-middle">Roles</span>
                                    </a>
                                </li>
                            </ul>
                            <div class="tab-content">
                                @if ($user->roles)
                                @foreach ($user->roles as $user_roles)
                                    <form style="display: inline" action="{{ route('admin.users.role-delete', [$user->id, $user_roles->id]) }}" 
                                    method="POST" onsubmit="return confirm('Do you want to delete?') ">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" href="" type="submit" style="color: white">{{ $user_roles->name }}</button>  
                                    </form>
                                @endforeach
                            @endif
                                <!-- Account Tab starts -->
                                <div class="tab-pane active" id="add-role" aria-labelledby="account-tab" role="tabpanel">
                                    <!-- users edit account form start -->

                                    <div class="container">
                                        <form action="{{ route('admin.users.roles', $user->id)  }}" method="POST">
                                            @csrf
                                            <div class="form-group">
                                                <label for="role">اختیار ها</label>
                                                <select name="role" id="role" class="form-control" >
                                                    @foreach ($roles as $role)
                                                        <option value="{{ $role->name }}">{{ $role->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <button class="btn btn-primary" type="submit">اختیار دادن</button>
                                            <button class="btn btn-secondary" type="submit">قطعه</button>
                                        </form>
                                    </div>
                                    <!-- users edit account form ends -->
                                </div>
                                <!-- Account Tab ends -->
                            </div>
                        </div>
                    </div>
{{-- END: add roles to user card --}}
 
                     {{-- Start: add permission to user --}}
                     <div class="card">
                        <div class="card-body">
                            <ul class="nav nav-pills" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link d-flex align-items-center active" id="add-permission" data-toggle="tab" href="add-permission" aria-controls="account" role="tab" aria-selected="true">
                                        <i data-feather="lock" class="font-medium-3 mr-25"></i>
                                        <span class="align-middle">اضافه یی اختیارها به قوانین</span>
                                    </a>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <!-- Account Tab starts -->
                                <div class="tab-pane active" id="add-permission" aria-labelledby="account-tab" role="tabpanel">
                                    <!-- users edit account form start -->
                                    <div class="form-group p-2">
                                        @if ($user->permissions)
                                            @foreach ($user->permissions as $user_permission)
                                                <form style="display: inline" action="{{ route('admin.users.permission-delete', [$user->id, $user_permission->id]) }}" 
                                                method="POST" onsubmit="return confirm('Do you want to delete?') ">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger" href="" type="submit" style="color: white">{{$user_permission->name}}</button>  
                                                </form>
                                            @endforeach
                                        @endif
                                    </div>
                                    <div class="container">
                                        <form action="{{ route('admin.users.user-permission', $user->id) }}" method="POST">
                                            @csrf
                                            <div class="form-group">
                                                <label for="permission">اختیار ها</label>
                                                <select name="permission" id="permission" class="form-control" >
                                                    @foreach ($permissions as $permission)
                                                        <option value="{{ $permission->id }}">{{ $permission->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <button class="btn btn-primary" type="submit">اختیار دادن</button>
                                            <button class="btn btn-secondary" type="submit">قطعه</button>
                                        </form>
                                    </div>
                                    <!-- users edit account form ends -->
                                </div>
                                <!-- Account Tab ends -->
                            </div>
                        </div>
                    </div>

                </section>
                <!-- users edit ends -->

            </div>
        </div>
    </div>
    <!-- END: Content-->

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>

@endsection

    <!-- BEGIN: Page Vendor JS-->
@section('page-vendor-js')
    <script src="{{asset('admin/app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/forms/validation/jquery.validate.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/pickers/flatpickr/flatpickr.min.js')}}"></script>
@endsection
    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Page JS-->
@section('page-js')
    <script src="{{asset('admin/app-assets/js/scripts/pages/app-user-edit.js')}}"></script>
    <script src="{{asset('admin/app-assets/js/scripts/components/components-navs.js')}}"></script>
@endsection
    <!-- END: Page JS-->