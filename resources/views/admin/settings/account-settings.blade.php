
@extends('admin.layouts.main')
@section('title', 'settings')
<!-- BEGIN: Custom CSS-->
@section('vendor-css')

   <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/vendors-rtl.min.css')}}">
   <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/pickers/flatpickr/flatpickr.min.css')}}">
   <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/forms/select/select2.min.css')}}">

@endsection

@section('page-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/fonts/bahij/Bahij2.ttf')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/core/menu/menu-types/vertical-menu.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/plugins/forms/pickers/form-pickadate.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/plugins/forms/pickers/form-flat-pickr.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/plugins/forms/form-validation.css')}}">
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
                            {{-- Alret message component --}}
                                <x-alert />
                            {{-- Alret message component --}}

                            <h2 class="content-header-title float-left mb-0">تنظیمات</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard')}}">کور پاڼه</a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="#">صفحې</a>
                                    </li>
                                    <li class="breadcrumb-item active"> تنظیمات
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
                                <!-- general -->
                                <li class="nav-item">
                                    <a class="nav-link active" id="account-pill-general" data-toggle="pill" href="#account-vertical-general" aria-expanded="true">
                                        <i data-feather="user" class="font-medium-3 mr-1"></i>
                                        <span class="font-weight-bold">عمومي</span>
                                    </a>
                                </li>
                                <!-- change password -->
                                <li class="nav-item">
                                    <a class="nav-link" id="account-pill-password" data-toggle="pill" href="#account-vertical-password" aria-expanded="false">
                                        <i data-feather="lock" class="font-medium-3 mr-1"></i>
                                        <span class="font-weight-bold">د کوډ تغیرول</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <!--/ left menu section -->

                        <!-- right content section -->
                        <div class="col-md-10">
                            <div class="card">
                                <div class="card-body">
                                    <div class="tab-content">
                                            <!-- general tab -->
                                        <div role="tabpanel" class="tab-pane active" id="account-vertical-general" aria-labelledby="account-pill-general" aria-expanded="true">
                                            <div class="d-flex align-items-center mb-2">
                                                <i data-feather="user" class="font-medium-3 mr-1"></i>
                                                <span class="font-weight-bold">عمومي</span>
                                            </div>
                                            <hr>
                                                <!-- header media -->
                                            <form class="form-group mt-2" action="{{ route('user.update-settings', $user->id) }}" method="POST" enctype="multipart/form-data" >
                                                @csrf
                                                @method('PUT')
                                                    <div class="media">
                                                        <a href="javascript:void(0);" class="mr-25">
                                                            @if(!empty(Auth::user()->user_image))
                                                                <img src="{{url(Auth::user()->user_image)}}" id="account-upload-img" class="rounded mr-50" alt="profile image" height="80" width="80" />
                                                            @else
                                                                <p>Image is not <br> available</p>
                                                            @endif
                                                        </a>
                                                        <!-- upload and reset button -->
                                                        <div class="media-body mt-75 ml-1">
                                                            <label for="account-upload" class="btn btn-sm btn-primary mb-75 mr-75">پورته کول</label>
                                                            <input type="file" id="account-upload" name="user_image" hidden accept="image/*" />
                                                            <button class="btn btn-sm btn-outline-secondary mb-75">بیا تنظیم کړئ</button>
                                                            <p>اجازه ورکړل شوې JPG، GIF یا PNG. اعظمي اندازه 800kB</p>
                                                        </div>
                                                       
                                                        <!--/ upload and reset button -->
                                                    </div>
                                                    @error('user_image')
                                                        <ul class="alert alert-danger"> {{ $message }} </ul>
                                                    @enderror
                                                    {{-- <!--/ header media --> --}}
                                                    {{-- <!-- form --> --}}
                                                    
                                                        <div class="row">
                                                            <div class="col-12 col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="account-username">د کاروونکي نوم</label>
                                                                    <input type="text" class="form-control" id="account-username" name="username" placeholder="Username" value="{{ $user->name }}" />
                                                                </div>
                                                                @error('username')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                            </div>
                                                            <div class="col-12 col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="account-name">نوم</label>
                                                                    <input type="text" class="form-control" id="account-name" name="name" placeholder="Name" value="{{ $user->name }}" />
                                                                </div>
                                                                @error('name')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                            </div>
                                                            <div class="col-12 col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="account-e-mail">بریښنالیک</label>
                                                                    <input type="email" class="form-control" id="account-e-mail" name="email" placeholder="Email" value="{{ $user->email }}" />
                                                                </div>
                                                                @error('email')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                            </div>
                                                            <div class="col-12 col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="occupation">مسلک</label>
                                                                    <input type="text" class="form-control" id="occupation" name="occupation" placeholder="PHD" value="{{  $user->occupation }}" />
                                                                </div>
                                                                @error('occupation')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                            </div>

                                                        <!-- information -->

                                                        <div class="col-12 col-sm-12">
                                                            <div class="d-flex align-items-center mb-2">
                                                                <i data-feather="info" class="font-medium-3 mr-1"></i>
                                                                <span class="font-weight-bold">معلومات</span>
                                                            </div>
                                                            <hr>
                                                        </div>
                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                    <label for="bio">ژوندلیک</label>
                                                                    <textarea class="form-control" name="bio" id="bio" rows="4" placeholder="Your Bio data here...">{{ $user->bio }}</textarea>
                                                                </div>
                                                                @error('bio')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                            </div>
                                                            <div class="col-12 col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="degree"> degree</label>
                                                                    <input type="text" class="form-control" id="degree" value="{{ $user->degree }}" name="degree" placeholder="degree"  />
                                                                </div>
                                                                @error('degree')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                            </div>
                                                            <div class="col-12 col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="contact">تلیفون شمیره</label>
                                                                    <input type="text" name="contact" class="form-control" id="contact" value="{{ $user->contact }}" placeholder="Phone number"  />
                                                                </div>
                                                                @error('contact')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                            </div>
            
                                                            <div class="col-12 col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="accountSelect">هیواد</label>
                                                                    <select class="form-control" id="accountSelect" name="country">
                                                                        <option value="افغانستان" {{($user->country == "افغانستان") ? "selected": ""}}>افغانستان</option>
                                                                        <option value="انډیا" {{($user->country == "انډیا") ? "selected": ""}}>انډیا</option>
                                                                        <option value="کاناډا" {{($user->country == "کاناډا") ? "selected": ""}} >کاناډا</option>
                                                                    </select>
                                                                </div>
                                                                @error('country')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                            </div>
                                                            <div class="col-12 col-sm-6">
                                                                <label for="gender">جنسیت</label>
                                                                <br>
                                                                <div class="form-check form-check-inline">
                                                                    <input type="radio" class="form-check-input" name="gender" id="male" value="male"
                                                                    {{ ($user->gender == 'male') ? "checked": "" }}  />
                                                                    <label for="male" class="form-check-label" >Male</label>
                                                                </div>
                                                                <div class="form-check form-check-inline">
                                                                    <input type="radio" class="form-check-input" name="gender" id="female"  value="female"
                                                                    {{ ($user->gender == 'female') ? "checked" : "" }} />
                                                                    <label for="female" class="form-check-label" >Female</label>
                                                                </div>
                                                                <div class="form-check form-check-inline">
                                                                    <input type="radio" class="form-check-input" name="gender" id="other" value="other"
                                                                    {{ ($user->gender == 'other') ? "checked": "" }} />
                                                                    <label for="other" class="form-check-label" >Others</label>
                                                                </div>
                                                                @error('gender')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                            </div>
                                                            
                                                            <div class="col-12 col-sm-12">
                                                                <div class="form-group">
                                                                    <label for="dob">د زیږون نیټه</label>
                                                                    <input type="date" class="form-control" value="{{ $user->dob }}" id="dob" name="dob"  />
                                                                </div>
                                                                @error('dob')
                                                                    <ul class="alert alert-danger">{{ $message }}</ul>
                                                                @enderror
                                                            </div>
                                                            
                                                            <!-- social -->

                                                            <div class="col-12 col-sm-12">
                                                                <div class="d-flex align-items-center mb-2">
                                                                    <i data-feather="link" class="font-medium-3"></i>
                                                                    <h4 class="mb-0 ml-75">اجتماعي صفحي</h4>
                                                                </div>
                                                                <hr>
                                                            </div>
                                                        <!-- twitter link input -->
                                                        <div class="col-12 col-sm-6">
                                                            <div class="form-group">
                                                                <label for="account-twitter">ټویټر</label>
                                                                <input type="text" id="account-twitter" name="midea_links" class="form-control" placeholder="Add link" value="https://www.twitter.com" />
                                                            </div>
                                                        </div>
                                                        <!-- facebook link input -->
                                                        <div class="col-12 col-sm-6">
                                                            <div class="form-group">
                                                                <label for="account-facebook">فیسبوک</label>
                                                                <input type="text" id="account-facebook" class="form-control" placeholder="Add link" />
                                                            </div>
                                                        </div>
                                                        <!-- google plus input -->
                                                        <div class="col-12 col-sm-6">
                                                            <div class="form-group">
                                                                <label for="account-google">ګوګل+</label>
                                                                <input type="text" id="account-google" name="midea_links" class="form-control" placeholder="Add link" />
                                                            </div>
                                                        </div>
                                                        <!-- linkedin link input -->
                                                        <div class="col-12 col-sm-6">
                                                            <div class="form-group">
                                                                <label for="account-linkedin">لینک این</label>
                                                                <input type="text" id="account-linkedin" name="midea_links" class="form-control" placeholder="Add link" value="https://www.linkedin.com" />
                                                            </div>
                                                        </div>
                                                        <!-- instagram link input -->
                                                        <div class="col-12 col-sm-6">
                                                            <div class="form-group">
                                                                <label for="account-instagram">انسټاګرام</label>
                                                                <input type="text" id="account-instagram" name="midea_links" class="form-control" placeholder="Add link" />
                                                            </div>
                                                        </div>
                                                        <!-- Quora link input -->
                                                        <div class="col-12 col-sm-6">
                                                            <div class="form-group">
                                                                <label for="account-quora">کورا</label>
                                                                <input type="text" id="account-quora" name="midea_links" class="form-control" placeholder="Add link" />
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <button type="submit" class="btn btn-primary mt-2 mr-1">بدلونونه ثفت کړئ</button>
                                                            <button type="reset" class="btn btn-outline-secondary mt-2">لغوه کړئ</button>
                                                        </div>
                                                    </div>
                                            </form>
                                        </div>
                                        <!--/ general tab -->

                                        <!-- change password -->
                                        <div class="tab-pane fade" id="account-vertical-password" role="tabpanel" aria-labelledby="account-pill-password" aria-expanded="false">
                                            <div class="d-flex align-items-center mb-2">
                                                <i data-feather="lock" class="font-medium-3 mr-1"></i>
                                                <span class="font-weight-bold">د کوډ تغیرول</span>
                                            </div>
                                            <hr>
                                            <!-- form -->
                                            <form class="form-group" action="{{ route('update.password') }}" method="POST">
                                                @csrf
                                                <div class="row">
                                                    <div class="col-12 col-sm-6">
                                                        <div class="form-group">
                                                            <label for="account-old-password">زوړ پټ نوم</label>
                                                            <div class="input-group form-password-toggle input-group-merge">
                                                                <input type="password" class="form-control" id="account-old-password" name="password" placeholder="Old Password" />
                                                                <div class="input-group-append">
                                                                    <div class="input-group-text cursor-pointer">
                                                                        <i data-feather="eye"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12 col-sm-6">
                                                        <div class="form-group">
                                                            <label for="account-new-password">نوئ پټ نوم</label>
                                                            <div class="input-group form-password-toggle input-group-merge">
                                                                <input type="password" id="account-new-password" name="new_password" class="form-control" placeholder="New Password" />
                                                                <div class="input-group-append">
                                                                    <div class="input-group-text cursor-pointer">
                                                                        <i data-feather="eye"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-sm-6">
                                                        <div class="form-group">
                                                            <label for="account-retype-new-password">نوی پټنوم بیا ټایپ کړئ</label>
                                                            <div class="input-group form-password-toggle input-group-merge">
                                                                <input type="password" class="form-control" id="account-retype-new-password" name="confirm-new-password" placeholder="New Password" />
                                                                <div class="input-group-append">
                                                                    <div class="input-group-text cursor-pointer"><i data-feather="eye"></i></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <button type="submit" class="btn btn-primary mr-1 mt-1">بدلونونه ثفت کړئ</button>
                                                        <button type="reset" class="btn btn-outline-secondary mt-1">لغوه کړئ</button>
                                                    </div>
                                                </div>
                                            </form>
                                            <!--/ form -->
                                        </div>
                                        <!--/ change password -->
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
    <!-- END: Content-->

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>
@endsection


@section('page-vendor-js')

    <!-- BEGIN: Page Vendor JS-->
    <script src="{{asset('admin/app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/forms/validation/jquery.validate.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/extensions/dropzone.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/vendors/js/pickers/flatpickr/flatpickr.min.js')}}"></script>
    <!-- END: Page Vendor JS-->
@endsection

    <!-- BEGIN: Page JS-->
@section('page-js')
    <script src="{{asset('admin/app-assets/js/scripts/pages/page-account-settings.js')}}"></script>
    <!-- END: Page JS-->
@endsection
