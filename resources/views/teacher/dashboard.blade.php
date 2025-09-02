@extends('admin.layouts.main')
@section('title', 'Teacher-Dashbord')


@section('vendor-css')

    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/vendors-rtl.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/charts/apexcharts.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/extensions/toastr.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/tables/datatable/responsive.bootstrap.min.css')}}">

@endsection

@section('page-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/core/menu/menu-types/vertical-menu.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/plugins/charts/chart-apex.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/plugins/extensions/ext-component-toastr.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/pages/app-invoice-list.css')}}">
@endsection

@section('page-content')
    <!-- BEGIN: Content-->
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <div class="content-header row">
            </div>
            <div class="content-body">
                <!-- Dashboard Analytics Start -->
                <section id="dashboard-analytics">
                    <div class="row match-height">
                        <!-- Greetings Card starts -->
                        <div class="col-lg-6 col-md-12 col-sm-12">
                            <div class="card card-congratulations">
                                <div class="card-body text-center">
                                    <img src="{{asset('admin/app-assets/images/elements/decore-left.png')}}" class="congratulations-img-left" alt="card-img-left" />
                                    <img src="{{asset('admin/app-assets/images/elements/decore-right.png')}}" class="congratulations-img-right" alt="card-img-right" />
                                    {{-- alert message --}}
                                    <x-alert /> 
                                    <div class="avatar avatar-xl bg-primary shadow">
                                        <div class="avatar-content">
                                            <img src="{{Auth::user()->user_image}}" class="font-large-1" alt="">
                                            <i data-feather="award" class="font-large-1"></i>
                                        </div>
                                    </div>
                                    <div class="text-center">
                                        <h1 class="mb-1 text-white">خوش آمدید {{ Auth::user()->name }} !</h1>
                                        <p class="card-text m-auto w-75">
                                            {{Auth::user()->bio}}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Greetings Card ends -->

                        <!-- Subscribers Chart Card starts -->
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="card">
                                <div class="card-header flex-column align-items-start pb-0">
                                    <div class="avatar bg-light-primary p-50 m-0">
                                        <div class="avatar-content">
                                            <i data-feather="users" class="font-medium-5"></i>
                                        </div>
                                    </div>
                                    <h2 class="font-weight-bolder mt-1">{{ $students }}</h2>
                                    <p class="card-text">تمام محصلین من</p>
                                </div>
                                <div id="gained-chart"></div>
                            </div>
                        </div>
                        <!-- Subscribers Chart Card ends -->

                        <!-- Orders Chart Card starts -->
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="card">
                                <div class="card-header flex-column align-items-start pb-0">
                                    <div class="avatar bg-light-warning p-50 m-0">
                                        <div class="avatar-content">
                                            <i data-feather="package" class="font-medium-5"></i>
                                        </div>
                                    </div>
                                    <h2 class="font-weight-bolder mt-1">{{$courses->count()}}</h2>
                                    <p class="card-text">همه کورس های من</p>
                                </div>
                            </div>
                        </div>
                        <!-- Orders Chart Card ends -->
                        <div class="col-lg-6 col-sm-6 col-12">
                            <div class="card">
                                <div class="card-header flex-column align-items-start pb-0">
                                    <div class="avatar bg-light-warning p-50 m-0">
                                        <div class="avatar-content" style="color: rgb(89, 243, 89)">
                                            <i data-feather="package" class="font-medium-5"></i>
                                        </div>
                                    </div>
                                    <h2 class="font-weight-bolder mt-1">{{ $active }}</h2>
                                    <p class="card-text">کورس های فعال </p>
                                </div>
                                <div id="order-chart"></div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-6 col-12">
                            <div class="card">
                                <div class="card-header flex-column align-items-start pb-0">
                                    <div class="avatar bg-light-warning p-50 m-0">
                                        <div class="avatar-content">
                                            <i data-feather="package" class="font-medium-5"></i>
                                        </div>
                                    </div>
                                    <h2 class="font-weight-bolder mt-1">{{$courses->count() - $active}}</h2>
                                    <p class="card-text">کورس های غیرفعال </p>
                                </div>
                                <div id="order-chart"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row match-height">
                        <!-- Avg Sessions Chart Card starts -->
                        <div class="col-lg-6 col-12">
                            <div class="card">
                                <div class="row" style="margin-right: 50px; margin-top: 20px;">
                                    <div class="col-sm-10 col-12 d-flex justify-content-center">
                                        <script>
                                            function columnChart(column) {
                                            
                                            var chart = new CanvasJS.Chart("columnchartContainer", {
                                                animationEnabled: true,
                                                exportEnabled : true,
                                                text: " حالت کورس ها",
                                                
                                                title: {
                                                    text: "حالت کورس ها من",
                                                },
                                                data: [{
                                                    type: "column",
                                                    indexLabelPlacement: "outside",
                                                    indexLabelFontSize: 16,
                                                    startAngle: 240,
                                                    showInLegend: true,
                                                    legendText: "تحلیل",
                                                    indexLabel: "{label} {y}",
                                                    dataPoints: [
                                                        {y: {{$active}}, label: "کورس های فعال"},
                                                        {y: {{$courses->count()-$active }}, label: " کورس های غیرفعال"},

                                                    ]
                                                }]
                                            });
                                                chart.render();
                                            }
                                            
                                        </script>
                                        <div id="columnchartContainer" style="width: 100%; height: 420px"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Avg Sessions Chart Card ends -->

                        <!-- Support Tracker Chart Card starts -->
                        <div class="col-lg-6 col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-10 col-12 d-flex justify-content-center">
                                            {{-- <div id="support-trackers-chart"></div> --}}
                                            <script>
                                                function doughnutChart(doughnut) {
                                                
                                                var chart = new CanvasJS.Chart("doughnutChart", {
                                                    animationEnabled: true,
                                                    exportEnabled: true,
                                                    title:{
                                                        text: " نوع کورس من",
                                                        horizontalAlign: "left",
                                                    
                                                        // fontSize: 16
                                                    },
                                                    data: [{
                                                        type: "doughnut",
                                                        startAngle: 60,
                                                        //innerRadius: 60,
                                                        indexLabelFontSize: 14,
                                                        indexLabel: "{label} - #percent%",
                                                        toolTipContent: "<b>{label}:</b> {y} (#percent%)",
                                                        dataPoints: [
                                                          
                                                            { y: {{$Vcourses}}, label: "کورس های ویدیویی"},
                                                            { y: {{$courses->count()-$Vcourses}}, label: "کورس های متنی " },
    
                                                        ]
                                                    }]
                                                });
                                                    chart.render();
                                                }
                                                
                                                </script>
                                                <div id="doughnutChart" style="height: 300px; width: 100%; box-sizing:border-box; padding: 0px"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Support Tracker Chart Card starts -->
                        <div class="col-lg-12 col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row" style="margin-right: 50px">
                                        <div class="col-sm-10 col-12 d-flex justify-content-center">
                                            {{-- <div id="support-trackers-chart"></div> --}}
                                            <script>
                                                function longChart(column) {
                                                
                                                var chart = new CanvasJS.Chart("longchartContainer", {
                                                    animationEnabled: true,
                                                    exportEnabled : true,
                                                    
                                                    title: {
                                                        text: "معلومات کلی کورس ها من",
                                                    },
                                                    data: [{
                                                        type: "column",
                                                        indexLabelPlacement: "outside",
                                                        indexLabelFontSize: 16,
                                                        startAngle: 240,
                                                        showInLegend: true,
                                                        legendText: "تحلیل",
                                                        indexLabel: "{label} {y}",
                                                        dataPoints: [

                                                            {y: {{$Vcourses}}, label: "کورس های ویدیویی "},
                                                            {y: {{$courses->count() - $Vcourses}}, label: "کورس های متنی "},
                                                            {y: {{$active}}, label: "کورس هال فعال "},
                                                            {y: {{$courses->count()-$active }}, label: "کورس های غیرفعال "},
                                                            {y: {{$courses->count() - $dcourses}}, label: "کورس های پښتو "},
                                                            {y: {{$dcourses}}, label: "کورس های دری "},
    
                                                        ]
                                                    }]
                                                });
                                                    chart.render();
                                                }
                                                window.onload = function() {
                                                    columnChart('column');
                                                    doughnutChart('doughnut');
                                                    longChart('column');
                                                }
                                            </script>
                                            <div id="longchartContainer" style="width: 100%; height: 420px; margin-right: 30px"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- charts my charts --}}
                        <div class="col-lg-12 col-12">
                            <div class="card">
                                <h2 class="text text-center" style="margin-top: 10px;">وضاحت کورس ها</h2>
                                <div class="card-body">
                                    <div class="row" style="margin-right: 50px">
                                        <div class="col-sm-1۲ col-12 d-flex justify-content-center">
                                            
                                            <table class="table table-striped table-inverse table-responsive">
                                                <thead class="thead-inverse">
                                                    <tr>
                                                        <th>شماره</th>
                                                        <th>نام کورس</th>
                                                        <th>تشریح کورس</th>
                                                        <th>نوع کورس</th>
                                                        <th>زبان کورس</th>
                                                        <th>تعداد محصلین</th>
                                                        <th> حالت کورس</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($courses as $course)
                                                        
                                                        <tr>
                                                            <td scope="row">{{$loop->iteration}}</td>
                                                            <td scope="row">{{$course->title}}</td>
                                                            <td scope="row">{{$course->short_description }}</td>
                                                            <td>
                                                                @if ($course->isContent==1)
                                                                    متنی
                                                                @else
                                                                    ویدیویی
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if ($course->isPashto==1)
                                                                    پښتو
                                                                @else
                                                                    دری
                                                                @endif
                                                            </td>
                                                            <td>
                                                                {{ $course->with('users')->join('enrollments', 'enrollments.course_id', '=', 'courses.id')
                                                                    ->where('courses.id', $course->id)
                                                                    ->orderBy('desc')->count();
                                                                }}
                                                            </td>
                                                            <td>
                                                                @if ($course->status==1)
                                                                    فعال
                                                                @else
                                                                    غیرفعال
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
                        </div>
                    </div>
                    </div>
                     
                </section>
                <!-- Dashboard Analytics end -->

            </div>
        </div>
    </div>
    <!-- END: Content-->

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>
@endsection


    <!-- BEGIN: Page Vendor JS-->
@section('page-vendor-js')
    {{-- <script src="{{asset('admin/app-assets/vendors/js/charts/apexcharts.min.js')}}"></script> --}}
    <script src="{{asset('admin/app-assets/vendors/js/charts/chart.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/extensions/toastr.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/extensions/moment.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/tables/datatable/datatables.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/tables/datatable/datatables.buttons.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/tables/datatable/dataTables.responsive.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/tables/datatable/responsive.bootstrap.min.js')}}"></script>
    {{-- <script src="{{asset('admin/app-assets/vendors/js/charts/pie_charts.js')}}"></script> --}}
@endsection
    <!-- END: Page Vendor JS-->


    <!-- BEGIN: Page JS-->
@section('page-js')

    {{-- <script src="{{asset('admin/app-assets/js/scripts/pages/dashboard-analytics.js')}}"></script> --}}
    <script src="{{asset('admin/app-assets/js/scripts/pages/app-invoice-list.js')}}"></script>
    <script src="{{asset('assets/js/canvasjs.min.js')}}"></script>
@endsection
    <!-- END: Page JS-->