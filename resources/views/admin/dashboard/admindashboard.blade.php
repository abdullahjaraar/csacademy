@include('admin.layouts.main')
@section('title', 'CSAcademy -Afghanistan')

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
                        <div class="col-xl-4 col-md-6 col-12">
                            <div class="card card-congratulation-medal">
                                <div class="card-body">
                                    <h2>خوش آمدید 🎉 <br>{{ Auth::user()->name }}</h2>
                                    <p class="card-text font-small-3">{{ Auth::user()->email }}</p>
                                    <img src="{{asset('admin/app-assets/images/illustration/badge.svg')}}" class="congratulation-medal" alt="Medal Pic" />
                                </div>
                            </div>
                        </div>
                        <!--/ Medal Card -->

                        <!-- Statistics Card -->
                        <div class="col-xl-8 col-md-6 col-12">
                            <div class="card card-statistics">
                                <div class="card-header">
                                    <h4 class="card-title">تحلیل</h4>
                                    <div class="d-flex align-items-center">
                                        <p class="card-text font-small-2 mr-25 mb-0">Updated at {{ Auth::user()->updated_at->format('d-m-y') }}</p>
                                    </div>
                                </div>
                                <div class="card-body statistics-body">
                                    <div class="row">
                                        <div class="col-xl-3 col-sm-6 col-12 mb-2 mb-xl-0">
                                            <div class="media">
                                                <div class="avatar bg-light-primary mr-2">
                                                    <div class="avatar-content">
                                                        <i data-feather="box" class="avatar-icon" style="color: green"></i>
                                                    </div>
                                                </div>
                                                <div class="media-body my-auto">
                                                    <h4 class="font-weight-bolder mb-0">{{ $active }}</h4>
                                                    <p class="card-text font-small-3 mb-0"> کورس ها فعال</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-sm-6 col-12 mb-2 mb-xl-0">
                                            <div class="media">
                                                <div class="avatar bg-light-info mr-2">
                                                    <div class="avatar-content">
                                                        <i data-feather="users" class="avatar-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="media-body my-auto">
                                                    <h4 class="font-weight-bolder mb-0">{{$students}}</h4>
                                                    <p class="card-text font-small-3 mb-0">تمام محصلین</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-sm-6 col-12 mb-2 mb-sm-0">
                                            <div class="media">
                                                <div class="avatar bg-light-danger mr-2">
                                                    <div class="avatar-content">
                                                        <i data-feather="video" class="avatar-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="media-body my-auto">
                                                    <h4 class="font-weight-bolder mb-0">{{ $courses }}</h4>
                                                    <p class="card-text font-small-3 mb-0">همه کورس ها</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-sm-6 col-12">
                                            <div class="media">
                                                <div class="avatar bg-light-success mr-2">
                                                    <div class="avatar-content">
                                                        <i data-feather="user" class="avatar-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="media-body my-auto">
                                                    <h4 class="font-weight-bolder mb-0">{{ $myTeacher }}</h4>
                                                    <p class="card-text font-small-3 mb-0"> استادان ما</p>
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
                        <div class="col-xl-6 col-md-6 col-12">
                            {{-- <div class="col-xl-4 col-md-6 col-12"> --}}
                                <div class="card" style="padding: 30px">
                                    <div class="row" style="margin-right: 50px">
                                        <script>
                                            function doughnutChart(doughnut) {
                                            
                                            var chart = new CanvasJS.Chart("doughnutChart", {
                                                animationEnabled: true,
                                                exportEnabled: true,
                                                title:{
                                                    text: "اندازه يی کورس ها",
                                                    horizontalAlign: "left",
                                                    // fontSize: 16
                                                },
                                                data: [{
                                                    type: "doughnut",
                                                    startAngle: 60,
                                                    //innerRadius: 60,
                                                    indexLabelFontSize: 17,
                                                    indexLabel: "#percent% - {label}",
                                                    toolTipContent: "<b>{label}:</b> {y} (#percent%)",
                                                    dataPoints: [
                                                      
                                                        { y: {{$videocourses->count()}}, label: " کورس های ویدیويی" },
                                                        { y: {{$courses - $videocourses->count()}}, label: "  کورس های متني " },

                                                    ]
                                                }]
                                            });
                                            chart.render();
                                            
                                            }
                                            </script>
                                            <div id="doughnutChart" style="height: 300px; width: 100%; box-sizing:border-box; padding: 30px"></div>
                                    </div>
                                </div>
                            {{-- </div> --}}
                        </div>

                        <!-- Column-chart Overview Card -->
                        <div class="col-xl-6 col-md-6 col-12">
                            <div class="card" style="padding: 30px">
                                <div class="row" style="margin-right: 50px">
                                    {{-- <div class="col-sm-10 col-12 d-flex justify-content-center mt-50"> --}}
                                        <script>
                                            function columnChart(bar) {
                                            
                                            var chart = new CanvasJS.Chart("columnChart", {
                                                animationEnabled: true,
                                                exportEnabled: true,
                                                theme: "light2", // "light1", "light2", "dark1", "dark2"
                                                title:{
                                                    text: " استفاده کننده گان ویب سایت ما",
                                                    fontSize: 16
                                                },
                                                axisY: {
                                                    title: "تعداد"
                                                },
                                                data: [{        
                                                    type: "column",  
                                                    showInLegend: true, 
                                                    legendMarkerColor: "grey",
                                                    legendText: "تحلیل",
                                                    dataPoints: [      

                                                        { y: {{$users}},  label: "استفاده کننده گان" },
                                                        { y: {{$users - $myTeacher}}, label: "محصلین " },
                                                        { y: {{$myTeacher}},  label: "استادان" },
                                                        { y: 1,  label: "ادمین" },

                                                    ]
                                                }]
                                            });
                                            chart.render();
                                            
                                            }
                                            </script>
                                        <div id="columnChart" style="height: 370px; width: 100%;"></div>
                                    {{-- </div> --}}
                                </div>
                            </div>
                        </div>
                        <!--/ Line-Chart Overview Card -->
                    </div>
                    
                    <!--/ Pie-chart  Overview Card -->
                    <div class="col-lg-12 col-md-6 col-12">
                        <div class="card" style="padding: 30px">
                            <script>
                                function  pieChart(pie) {
                                
                                var chart = new CanvasJS.Chart("piechartContainer", {
                                    exportEnabled: true,
                                    animationEnabled: true,
                                    title:{
                                        text: " حالت کورس ها",
                                        fontSize: 18
                                    },
                                    legend:{
                                        cursor: "pointer",
                                        itemclick: explodePie
                                    },
                                    data: [{
                                        type: "pie",
                                        startAngle: 60,
                                        indexLabel: "{name} - #percent%",
                                        toolTipContent: "<b>{label}:</b> {y} (#percent%)",
                                        showInLegend: true,
                                        dataPoints: [
                                            // { y: {{$courses}}, name: "همه کورس ها" },
                                            { y: {{$active}}, name: "کورس های فعال",exploded: true  },
                                            { y: {{$courses-$active}}, name: "کورس های غیرفعال" },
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
                                    pieChart('pie');
                                    columnChart('column');
                                    doughnutChart('doughnut');
                                }
                                </script>
                                <div id="piechartContainer" style="height: 370px; width: 100%; padding-bottom: 20px"></div>
                        </div>
                    </div>
                    {{-- Pie-chart Owerview card --}}
                    <!-- Revenue Report Card -->
                        <div class="col-lg-12 col-md-6 col-12">
                            <div class="card card-revenue-budget">
                                <div class="card">
                                    <h2 class="text text-center" style="margin-top: 10px;">  استادان ممتاز</h2>
                                    <div class="card-header d-flex justify-content-between align-items-start pb-1">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>شماره</th>
                                                    <th>عکس</th>
                                                    <th>نام</th>
                                                    <th>کشور</th>
                                                    <th>تلیفون</th>
                                                    <th>ایمیل</th>
                                                    <th>کورس ها</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($teachers as $teacher)
                                                    <tr>
                                                        <td>{{$loop->iteration}}</td>
                                                        <td>
                                                            <div class="avatar mr-50">
                                                                <img src="{{ $teacher->user_image }}" alt="Avatar" width="38" height="38" />
                                                            </div>
                                                        </td>
                                                        <td>{{$teacher->name}}</td>
                                                        <td>{{$teacher->country}}</td>
                                                        <td>{{$teacher->contact}}</td>
                                                        <td>{{$teacher->email}}</td>
                                                        <td>{{
                                                            $teacher->courses()->orderBy('desc')->count()
                                                        }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--/ Revenue Report Card -->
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
    <script src="{{asset('assets/js/canvasjs.min.js')}}"></script>
@endsection
    <!-- END: Page JS-->
