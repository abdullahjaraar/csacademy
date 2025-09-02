
@extends('admin.layouts.main')
@section('title', 'Progress-page')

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
                            <h2 class="content-header-title float-left mb-0">Progress</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{url('/home')}}">Home</a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="#">Components</a>
                                    </li>
                                    <li class="breadcrumb-item active">Progress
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
                <!-- Basic Progress start -->
                <section id="basic-progress">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Basic Progress</h4>
                                </div>
                                <div class="card-body">
                                    <div class="demo-vertical-spacing">
                                        <div class="progress-wrapper">
                                            <div id="example-caption-1">Reticulating splines&hellip; 0%</div>
                                            <div class="progress progress-bar-primary">
                                                <div class="progress-bar" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" aria-describedby="example-caption-1"></div>
                                            </div>
                                        </div>
                                        <div class="progress-wrapper">
                                            <div id="example-caption-2">Reticulating splines&hellip; 25%</div>
                                            <div class="progress progress-bar-primary">
                                                <div class="progress-bar" role="progressbar" aria-valuenow="25" aria-valuemin="25" aria-valuemax="100" style="width: 25%" aria-describedby="example-caption-2"></div>
                                            </div>
                                        </div>
                                        <div class="progress-wrapper">
                                            <div id="example-caption-3">Reticulating splines&hellip; 50%</div>
                                            <div class="progress progress-bar-primary">
                                                <div class="progress-bar" role="progressbar" aria-valuenow="50" aria-valuemin="50" aria-valuemax="100" style="width: 50%" aria-describedby="example-caption-3"></div>
                                            </div>
                                        </div>
                                        <div class="progress-wrapper">
                                            <div id="example-caption-4">Reticulating splines&hellip; 75%</div>
                                            <div class="progress progress-bar-primary">
                                                <div class="progress-bar" role="progressbar" aria-valuenow="75" aria-valuemin="75" aria-valuemax="100" style="width: 75%" aria-describedby="example-caption-4"></div>
                                            </div>
                                        </div>
                                        <div class="progress-wrapper">
                                            <div id="example-caption-5">Reticulating splines&hellip; 100%</div>
                                            <div class="progress progress-bar-primary">
                                                <div class="progress-bar" role="progressbar" aria-valuenow="100" aria-valuemin="100" aria-valuemax="100" style="width: 100%" aria-describedby="example-caption-5"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Basic Progress end -->

                <!-- Colored Progress start -->
                <section id="colored-progress">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Colored Progress</h4>
                                </div>
                                <div class="card-body">

                                    <div class="demo-vertical-spacing">
                                        <div class="progress progress-bar-primary">
                                            <div class="progress-bar" role="progressbar" aria-valuenow="25" aria-valuemin="25" aria-valuemax="100" style="width: 25%"></div>
                                        </div>
                                        <div class="progress progress-bar-secondary">
                                            <div class="progress-bar" role="progressbar" aria-valuenow="35" aria-valuemin="35" aria-valuemax="100" style="width: 35%"></div>
                                        </div>
                                        <div class="progress progress-bar-success">
                                            <div class="progress-bar" role="progressbar" aria-valuenow="45" aria-valuemin="45" aria-valuemax="100" style="width: 45%"></div>
                                        </div>
                                        <div class="progress progress-bar-danger">
                                            <div class="progress-bar" role="progressbar" aria-valuenow="55" aria-valuemin="55" aria-valuemax="100" style="width: 55%"></div>
                                        </div>
                                        <div class="progress progress-bar-warning">
                                            <div class="progress-bar" role="progressbar" aria-valuenow="65" aria-valuemin="65" aria-valuemax="100" style="width: 65%"></div>
                                        </div>
                                        <div class="progress progress-bar-info">
                                            <div class="progress-bar" role="progressbar" aria-valuenow="75" aria-valuemin="75" aria-valuemax="100" style="width: 75%"></div>
                                        </div>
                                        <div class="progress progress-bar-dark">
                                            <div class="progress-bar" role="progressbar" aria-valuenow="85" aria-valuemin="85" aria-valuemax="100" style="width: 85%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Colored Progress end -->
                
                <!-- Animated Progress start -->
                <section id="animated-progress">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Animated Progress</h4>
                                </div>
                                <div class="card-body">
                                    <p class="card-text">
                                        To get progressbar with animated effect, add <code>.progress-bar-animated</code> with
                                        <code>.progress-bar</code> class.
                                    </p>
                                    <div class="demo-vertical-spacing">
                                        <div class="progress progress-bar-primary">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="20" aria-valuemin="20" aria-valuemax="100" style="width: 20%"></div>
                                        </div>
                                        <div class="progress progress-bar-success">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="40" aria-valuemin="40" aria-valuemax="100" style="width: 40%"></div>
                                        </div>
                                        <div class="progress progress-bar-danger">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="60" aria-valuemin="60" aria-valuemax="100" style="width: 60%"></div>
                                        </div>
                                        <div class="progress progress-bar-warning">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="80" aria-valuemin="80" aria-valuemax="100" style="width: 80%"></div>
                                        </div>
                                        <div class="progress progress-bar-info">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="100" aria-valuemin="100" aria-valuemax="100" style="width: 100%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Animated Progress end -->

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