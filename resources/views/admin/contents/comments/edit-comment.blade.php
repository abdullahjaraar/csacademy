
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

            <div class="content-body">
                <!-- account setting page -->
                <section id="page-account-settings">
                    <div class="row">
                        <!-- left menu section -->
                        <div class="col-md-9 m-9 ">
                            <div class="container text text-center">
                                <div class="card card-center">
                                    <div class="row m-5">
                                        <form class="form-group" action="{{route('user.update-comment', $comment->cId) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="form-group">
                                                <input type="text" name="comment"  class="form-control border-top-0 border-left-0 border-right-0" id="comment" value="{{ $comment->comment }}">
                                            </div>
                                            <div class="form-group">
                                                <a href="{{ route('user.update-comment', $comment->cId )}}"><button class="btn btn-primary">Update</button></a>
                                                <button class="btn btn-secondary">Cancel</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div> 
                        <!--/ left menu section -->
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
