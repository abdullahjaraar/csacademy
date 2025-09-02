
@include('admin.layouts.head');
@section('vendor-css')
    <link rel="stylesheet" href="{{asset('admin/app-assets/vendors/css/vendors-rtl.min.css')}}">
@endsection

@section('page-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/core/menu/menu-types/vertical-menu.css')}}">
@endsection
<!-- END: Head-->

<!-- BEGIN: Body-->

<body class="vertical-layout vertical-menu-modern blank-page navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="blank-page">
    <!-- BEGIN: Content-->
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left m-5 col-md-9 col-12 mb-2">
                    <div class="row breadcrumbs-top">
                        <div class="col-12">
                            <h2 class="content-header-title float-left mb-0">کورس</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">کور پاڼه</a>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <!-- account setting page -->
                <section id="page-account-settings">
                    <div class="row">
                        <!-- left menu section -->
                        <div class="col-md-2 mb-2 mb-md-0">
                            <ul class="nav nav-pills flex-column nav-left">
                                
                            </ul>
                        </div> 
                        <!--/ left menu section -->


                        <!-- right content section -->
                        <div class="col-md-9">
                            <div class="card">
                                <div class="card-body">
                                    <div class="tab-content">
                                            <!-- general tab -->
                                        <div role="tabpanel" class="tab-pane active" id="">
                                            <div class="d-flex align-items-center mb-2">
                                                <span class="font-weight-bold">عمومي</span>
                                            </div>
                                            <hr>
                                            <form class="form-group" action="{{ route('user.add-comment', $video) }}" method="POST">
                                                @csrf
                                                <div class="form-group">
                                                    <input type="text" name="comment"  class="form-control border-top-0 border-left-0 border-right-0" id="comment" placeholder="...write comment here">
                                                </div>
                                                <div class="form-group">
                                                    <a href=""><button class="btn btn-primary">Comment</button></a>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="form-group">
                                            @foreach ($comments as $comment)
                                                {{-- <img src="{{url(Auth::user()->user_image)}}" style="width: 30; height: 30; border-radius: 50%" alt=""> --}}
                                                <h2 >
                                                    <img src="{{ $comment->user->user_image }}" style="width: 30; height: 30; border-radius: 50%" alt="">
                                                    <strong>{{ $comment->user->name }}</strong>
                                                </h2>
                                                <h3>{{ $comment->comment }} <small>{{$comment->created_at}}</small></h3>
                                                
                                                    @if ($comment->user->id == Auth::id())
                                                        <a href="{{route('user.edit-comment', $comment->cId )}}"><span class="bi bi-pencil-square"></span></a>
                                                        <form style="display: inline" action="{{ route('user.delete-comment', $comment->cId) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <a  href="{{ route('user.delete-comment', $comment->cId) }}" type="submit" style="color: red" ><span class="bi bi-trash"></span></a>  
                                                        </form>
                                                    @endif
                                            @endforeach
                                        </div>
                                        <!--/ general tab -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--/ right content section -->
                    </div>
                </section>
                <!-- / account setting page -->

            </div>
        </div>
    </div>

    <!-- BEGIN: Vendor JS-->
    <script src="{{asset('admin/app-assets/vendors/js/vendors.min.js')}}"></script>
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Page Vendor JS-->
    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Theme JS-->
    <script src="{{asset('admin/app-assets/js/core/app-menu.js')}}"></script>
    <script src="{{asset('admin/app-assets/js/core/app.js')}}"></script>
    <!-- END: Theme JS-->

    <!-- BEGIN: Page JS-->
    <!-- END: Page JS-->

    <script>
        $(window).on('load', function() {
            if (feather) {
                feather.replace({
                    width: 14,
                    height: 14
                });
            }
        })
    </script>
</body>
<!-- END: Body-->

</html>