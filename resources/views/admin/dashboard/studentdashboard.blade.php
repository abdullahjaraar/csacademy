@extends('admin.layouts.main')
@section('title', 'Student dashboard')

<!-- BEGIN: Vendor CSS-->
@section('vendor-css')
    <link rel="stylesheet" type="text/css" href="{{asset('admin/assets/css/style-rtl.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/charts/apexcharts.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/extensions/toastr.min.css')}}">
@endsection
<!-- END: Vendor CSS-->

<!-- BEGIN: Page CSS-->
@section('page-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/core/menu/menu-types/vertical-menu.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/pages/dashboard-ecommerce.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/plugins/charts/chart-apex.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/plugins/extensions/ext-component-toastr.css')}}">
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
                <!-- Dashboard Ecommerce Starts -->
                <section id="dashboard-ecommerce">
                    <div class="row match-height">
                        <!-- Medal Card -->
                        <div class="col-xl-5 col-md-6 col-12">
                            <div class="card card-congratulation-medal">
                                <div class="card-body"><br>
                                    <h2>ښه راغلاست 🎉 {{Auth::user()->name }}!</h2><br>
                                    <p class="card-text font-large-20" style="width: 70%">{{Auth::user()->bio }}</p>
                                    <img src="{{asset('admin/app-assets/images/illustration/badge.svg')}}" class="congratulation-medal" alt="Medal Pic" />
                                </div>
                            </div>
                        </div>
                        <!--/ Medal Card -->

                        <!-- Statistics Card -->
                        <div class="col-xl-7 col-md-6 col-12">
                            <div class="card card-statistics">
                                <div class="card-header">
                                    <h4 class="card-title">تحلیل</h4>
                                    <div class="d-flex align-items-center">
                                        <p class="card-text font-small-2 mr-25 mb-0">Updated 1 month ago</p>
                                    </div>
                                </div>
                                <div class="card-body statistics-body">
                                    <div class="row">
                                        <div class="col-xl-3 col-sm-6 col-12 mb-2 mb-xl-0">
                                            <div class="media">
                                                <div class="avatar bg-light-primary mr-2">
                                                    <div class="avatar-content">
                                                        <i data-feather="check" class="avatar-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="media-body my-auto">
                                                    <h4 class="font-weight-bolder mb-0">{{$complete_courses}}</h4>
                                                    <p class="card-text font-small-3 mb-0"> کورس های تکمیل شده من</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-sm-6 col-12 mb-2 mb-xl-0">
                                            <div class="media">
                                                <div class="avatar bg-light-info mr-2">
                                                    <div class="avatar-content">
                                                        <i data-feather="trending-up" class="avatar-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="media-body my-auto">
                                                    <h4 class="font-weight-bolder mb-0">{{$purchased_courses->count()}}</h4>
                                                    <p class="card-text font-small-3 mb-0">کورس های جاری من</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-sm-6 col-12">
                                            <div class="media">
                                                <div class="avatar bg-light-danger mr-2">
                                                    <div class="avatar-content">
                                                        <i data-feather="box" class="avatar-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="media-body my-auto">
                                                    <h4 class="font-weight-bolder mb-0">{{$courses}}</h4>
                                                    <p class="card-text font-small-3 mb-0">همه یی کورس ها</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--/ Statistics Card -->
                    </div>

                    <div class="row match-height">
                        <div class="col-lg-12 col-md-6 col-12">
                            <div class="card" style="margin-right: 0">
                                <script>
                                    function  pieChart(doughnut) {
                                    
                                    var chart = new CanvasJS.Chart("piechartContainer", {
                                        exportEnabled: true,
                                        animationEnabled: true,
                                        title:{
                                            text: "حالت کورس ها",
                                            fontSize: 18
                                        },
                                        legend:{
                                            cursor: "pointer",
                                            itemclick: explodePie,
                                            
                                        },
                                        data: [{
                                            type: "doughnut",
                                            startAngle: 60,
                                            indexLabelFontSize: 17,
                                            indexLabel: "#percent% - {label}",
                                            toolTipContent: "<b>{label}:</b> {y} (#percent%)",
                                            dataPoints: [
                                                {y: {{$purchased_courses->count()}}, label: "کورس های جاری "},
                                                {y: {{$complete_courses}}.0, label: "کورس های تکمیل شده "}
                                            ]
                                        }]
                                    });
                                        chart.render();
                                    }
                                    
                                    function explodePie (e) {
                                        if(typeof (e.dataSeries.dataPoints[e.dataPointIndex].exploded) === "undefined" || !e.dataSeries.dataPoints[e.dataPointIndex].exploded) {
                                            e.dataSeries.dataPoints[e.dataPointIndex].exploded = true;
                                        } else {
                                            e.dataSeries.dataPoints[e.dataPointIndex].exploded = false;
                                        }
                                        e.chart.render();
                                    
                                    }
                                    window.onload = function() {
                                        pieChart('doughnut');
                                    }
                                    </script>
                                    <div id="piechartContainer" style="width: 100%; height: 300px"></div>
                            </div>
                        </div>

                        <!-- Revenue Report Card -->
                        <div class="col-lg-12 col-md-6 col-12">
                            <div class="card card-revenue-budget">
                                <div class="card">
                                    <h2 class="text text-center" style="padding-top: 20px">معلومات تمام کورس ها</h2>
                                    <div class="card-header d-flex justify-content-between align-items-start pb-1">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>شماره</th>
                                                    <th>نام کورس</th>
                                                    <th>وضاحت</th>
                                                    <th>حالت</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($purchased_courses as $course)
                                                    <tr>
                                                        <td scope="row">{{$loop->iteration}}</td>
                                                        <td scope="row">
                                                            <strong>
                                                                <a href="{{ route('playlist', $course->id) }}">{{$course->title}}</a>
                                                            </strong>
                                                        </td>
                                                        <td>{{$course->short_description}}</td>
                                                        <td>
                                                            @if ( (100 * Auth::user()->videoLessons()->count()) / ($course->videos()->count() ) == 100)
                                                                <a href="{{asset('userview/asset/icons/Certificate.PNG')}}"><span class="badge badge-success">Get Certificate</span></a>
                                                            @else                                                            
                                                                <strong style="font-weight: bolder; font-size:20px;">
                                                                    {{ round((100 * Auth::user()->videoLessons()->count()) / ($course->videos()->count()), 2) }}% 
                                                                </strong>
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
                        <!--/ Revenue Report Card -->
                    </div>
                        
                    </div>
                </section>
                <!-- Dashboard Ecommerce ends -->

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
    <script src="{{asset('admin/app-assets/vendors/js/extensions/toastr.min.js')}}"></script>
@endsection
    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Page JS-->
@section('page-js')
    {{-- <script src="{{asset('admin/app-assets/js/scripts/pages/dashboard-ecommerce.js')}}"></script> --}}
    <script src="{{asset('assets/js/canvasjs.min.js') }}"></script>
@endsection
    <!-- END: Page JS-->
