@extends('admin.layouts.main')
@section('title', 'add-course')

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
                            <h2 class="content-header-title float-left mb-0">د کورس ثبتول</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">کور پاڼه</a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="#">فورموته</a>
                                    </li>
                                    <li class="breadcrumb-item active">فورم ویزرډ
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
                            <div class="dropdown-menu dropdown-menu-right"><a class="dropdown-item" href="app-todo.html"><i class="mr-1" data-feather="check-square"></i><span class="align-middle">Todo</span></a><a class="dropdown-item" href="app-chat.html"><i class="mr-1" data-feather="message-square"></i><span class="align-middle">Chat</span></a><a class="dropdown-item" href="app-email.html"><i class="mr-1" data-feather="mail"></i><span class="align-middle">Email</span></a><a class="dropdown-item" href="app-calendar.html"><i class="mr-1" data-feather="calendar"></i><span class="align-middle">Calendar</span></a></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <!-- Horizontal Wizard -->
             
                          

                                
             <form action="{{ route('update.contents', $content->id )}}"  method="POST">
             @csrf
             @method('PUT')
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="form-label" for="ctitle">عنوان</label>
                        <input type="text" name="ctitle" id="ctitle" value="{{ $content->ctitle }}" class="form-control" placeholder="عنوان" />
                        @error('title')
                            <span class="text text-danger">نوم باید له ۳ حروفو غټ وي</span>
                        @enderror
                     </div>
                    <div class="form-group col-md-6">
                            <label class="form-label" for="sub_title">فرعي عنوان</label>
                            <input type="text" name="sub_title" id="sub_title" value="{{ $content->sub_title }}" class="form-control" placeholder="فرعي عنوان" aria-label="john.doe" />
                            @error('sub_title')
                                <span class="text text-danger">نوم باید له ۳ حروفو غټ وي</span>
                            @enderror
                    </div>
                </div>
                <div class="row">
                   <div class="form-group col-md-12">
                        <label class="form-label" for="contents">موضوع</label>
                        <textarea class="form-control" name="contents" id="" cols="13" rows="5"> {{ $content->contents }} </textarea>
                    </div>
                </div>        
            <div class="d-flex justify-content-between">                   
               <button class="btn btn-primary btn-next">
                 <span class="align-middle d-sm-inline-block d-none">Save</span>
                <i  class="align-middle ml-sm-25 ml-0"></i>
            </button>
            </div>
            </div>
        </form>
          
        
    </div>
</div>




                            
                           



             



             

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