
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
   <!--  <meta name="description" content="html 5 template"> -->
    <meta name="author" content="">
    <title>Hayrise</title>
      <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- FAVICON -->
 <!--    <link rel="shortcut icon" type="image/x-icon" href="favicon.ico"> -->
    <link rel="stylesheet" href="{{asset('assets/front')}}/css/jquery-ui.css">
    <!-- GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css?family=Lato:300,300i,400,400i%7CMontserrat:600,800" rel="stylesheet">
    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="{{asset('assets/front')}}/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="{{asset('assets/front')}}/css/font-awesome.min.css">
    <!-- ARCHIVES CSS -->
    <link rel="stylesheet" href="{{asset('assets/front')}}/css/search.css">
    <link rel="stylesheet" href="{{asset('assets/front')}}/css/dashbord-mobile-menu.css">
    <link rel="stylesheet" href="{{asset('assets/front')}}/css/animate.css">
    <link rel="stylesheet" href="{{asset('assets/front')}}/css/swiper.min.css">
    <link rel="stylesheet" href="{{asset('assets/front')}}/css/magnific-popup.css">
    <link rel="stylesheet" href="{{asset('assets/front')}}/css/lightcase.css">
    <link rel="stylesheet" href="{{asset('assets/front')}}/css/owl-carousel.css">
    <link rel="stylesheet" href="{{asset('assets/front')}}/css/owl.carousel.min.css">
    <link rel="stylesheet" href="{{asset('assets/front')}}/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{asset('assets/front')}}/css/menu.css">
    <link rel="stylesheet" href="{{asset('assets/front')}}/css/slick.css">
    <link rel="stylesheet" href="{{asset('assets/front')}}/css/styles.css">
    <link rel="stylesheet" id="color" href="{{asset('assets/front')}}/css/default.css">
    <!-- <link rel="stylesheet" id="color" href="{{asset('assets/front')}}/css/custom.css"> -->
      <link rel="stylesheet" id="parsley" href="{{asset('assets')}}/css/parsley.css">
       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
      <style type="text/css">
          .input-error{
            color: red;
            font-size: 13px;
          }
          .error:{
            color:red;
          }
      </style>
</head>

<body class="maxw1600 m0a dashboard-bd">
    <!-- Wrapper -->
    <div id="wrapper" class="int_main_wraapper">
        <!-- START SECTION HEADINGS -->
        <!-- Header Container
        ================================================== -->
        <div class="dash-content-wrap">
            <header id="header-container" class="db-top-header">
                <!-- Header -->
                <div id="header">
                    <div class="container-fluid">
                        <!-- Left Side Content -->
                        <div class="left-side">
                            <!-- Logo -->
                            <div id="logo">
                                <a href="{{route('home')}}"><img src="{{asset('/')}}assets/images/{{$config_data->logo ?? '' }}" alt="makemycareers" style="max-height: 50px;"></a>
                            </div>
                            <!-- Mobile Navigation -->
                            <div class="mmenu-trigger">
                                <button class="hamburger hamburger--collapse" type="button">
                                    <span class="hamburger-box">
							<span class="hamburger-inner"></span>
                                    </span>
                                </button>
                            </div>
                            <!-- Main Navigation -->
                            <nav id="navigation" class="style-1">
                                <ul id="responsive">
                                <li><a href="{{url('/')}}">Home</a>
                                    </li>
                                    <li><a href="{{url('properties?type=rent')}}">Rent</a></li>
                                <li><a href="{{url('properties?type=sale')}}">Sale</a></li>
                                <li><a href="#">Blogs</a></li>
                                <li><a href="#">Agents</a></li>                               
                                
                                <li><a href="#">Contact us</a></li>
                          
                                   
                            </ul>
                            </nav>
                            <div class="clearfix"></div>
                            <!-- Main Navigation / End -->
                        </div>
                        <!-- Left Side Content / End -->
                        <!-- Right Side Content / --> 
                        <div class="header-user-menu user-menu">
                            <div class="header-user-name">
                                @php
                                    $profile_image = url('assets/images/profile') . '/profile.png';

                                @endphp
                                @if(!empty(Auth::user()->profile_image))
                                 @php
                                    $profile_image = url('assets/images/profile') . '/' . Auth::user()->profile_image ;

                                @endphp
                                @endif

                                <span><img src="{{$profile_image}}" alt=""></span>{{Auth::user()->name}}
                            </div>
                            <ul>
                                <li><a href="{{url('profile')}}"> Edit profile</a></li>
                                 @if(Auth::user()->role_id == 1 or Auth::user()->role_id == 2)
                                <li><a href="{{url('add-property')}}"> Add Property</a></li>
                                @endif
                               
                                <li><a href="{{url('change-password')}}"> Change Password</a></li>
                                <li><a href="{{url('logout')}}">Log Out</a></li>
                            </ul>
                        </div>
                        <!-- Right Side Content / End -->
                    </div>
                </div>
                <!-- Header / End -->
            </header>
        </div>
        <div class="clearfix"></div>
        <!-- Header Container / End -->

        <!-- START SECTION DASHBOARD -->
        <section class="user-page section-padding">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-3 col-md-12 col-xs-12 pl-0 pr-0 user-dash">
                        @include('front.user.user-sidebar')
                    </div>
                    <div class="col-lg-9 col-md-12 col-xs-12 pl-0 user-dash2">
                       <div class="col-lg-12 mobile-dashbord dashbord">
                            <div class="dashboard_navigationbar dashxl">
                                <div class="dropdown">
                                    <button onclick="myFunction()" class="dropbtn"><i class="fa fa-bars pr10 mr-2"></i> Dashboard Navigation</button>
                                    <ul id="myDropdown" class="dropdown-content">
                                        <li>
                                            <a href="{{route('front.dashboard')}}" class="{{ request()->routeIs('front.dashboard') ? 'active' : '' }}">
                                                <i class="fa fa-map-marker mr-3"></i> Dashboard
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{route('front.profile')}}" class="{{ request()->routeIs('front.profile') ? 'active' : '' }}">
                                                <i class="fa fa-user mr-3"></i>Profile
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{route('front.change-password')}}" class="{{ request()->routeIs('front.change-password') ? 'active' : '' }}">
                                                <i class="fa fa-key mr-3"></i>Change Password
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{route('front.resume-upload')}}" class="{{ request()->routeIs('front.resume-upload') ? 'active' : '' }}">
                                                <i class="fa fa-file-upload mr-3"></i>Upload Resume
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{route('front.enquiry-form')}}" class="{{ request()->routeIs('front.enquiry-form') ? 'active' : '' }}">
                                                <i class="fa fa-envelope mr-3"></i>Enquiry Form
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{route('front.logout')}}">
                                                <i class="fas fa-sign-out-alt mr-3"></i>Log Out
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                            <div class="dashboard-container">
                                @yield('content', '')
                            </div>
                      
                        <!-- START FOOTER -->
                        <div class="second-footer">
                            <div class="container">
                                <p>{{date('Y')}} © Copyright - All Rights Reserved.</p>
                               <!--  <p>Made With <i class="fa fa-heart" aria-hidden="true"></i> By Code-Theme</p> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- END SECTION DASHBOARD -->

        <a data-scroll href="#wrapper" class="go-up"><i class="fa fa-angle-double-up" aria-hidden="true"></i></a>

<!--Start modal-->
<!-- The Modal -->
<div class="modal" id="change-password-modal">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Modal Heading</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        Modal body..
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>




<div class="modal" id="update-password-modal">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Change Password</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
          <form action="" class="update-password-form" id="update-password-form">
              <div class="row mb-3">
                <div class="col-12 error-parent">
                  <input type="password" class="form-control" name="password" placeholder="Password" />
                  <div class="error-msg"></div>
                </div>
              </div>
              <div class="row mb-3">
                <div class="col-12 error-parent">
                  <input type="password" class="form-control" name="password_confirmation" placeholder="Confirm Password" />
                  <div class="error-msg"></div>
                </div>
              </div>

              <div class="row mb-3">
                <div class="col-12">
                  <input type="submit" class="btn btn-primary" name="submit" value="Submit" />
                </div>
              </div>
          </form>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>
<!--end modal-->


        <!-- END FOOTER -->

        <!-- START PRELOADER -->
       <!--  <div id="preloader">
            <div id="status">
                <div class="status-mes"></div>
            </div>
        </div> -->
        <!-- END PRELOADER -->

        <!-- ARCHIVES JS -->
        <script src="{{asset('assets/front')}}/js/jquery-3.5.1.min.js"></script>
         <!-- Popper JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
        <script src="{{asset('assets/front')}}/js/jquery-ui.js"></script>
        <script src="{{asset('assets/front')}}/js/tether.min.js"></script>
        <script src="{{asset('assets/front')}}/js/moment.js"></script>
        <script src="{{asset('assets/front')}}/js/bootstrap.min.js"></script>
        <script src="{{asset('assets/front')}}/js/mmenu.min.js"></script>
        <script src="{{asset('assets/front')}}/js/mmenu.js"></script>
        <script src="{{asset('assets/front')}}/js/swiper.min.js"></script>
        <script src="{{asset('assets/front')}}/js/swiper.js"></script>
        <script src="{{asset('assets/front')}}/js/slick.min.js"></script>
        <script src="{{asset('assets/front')}}/js/slick2.js"></script>
        <script src="{{asset('assets/front')}}/js/fitvids.js"></script>
        <script src="{{asset('assets/front')}}/js/jquery.waypoints.min.js"></script>
        <script src="{{asset('assets/front')}}/js/jquery.counterup.min.js"></script>
        <script src="{{asset('assets/front')}}/js/imagesloaded.pkgd.min.js"></script>
        <script src="{{asset('assets/front')}}/js/isotope.pkgd.min.js"></script>
        <script src="{{asset('assets/front')}}/js/smooth-scroll.min.js"></script>
        <script src="{{asset('assets/front')}}/js/lightcase.js"></script>
        <script src="{{asset('assets/front')}}/js/search.js"></script>
        <script src="{{asset('assets/front')}}/js/owl.carousel.js"></script>
        <script src="{{asset('assets/front')}}/js/jquery.magnific-popup.min.js"></script>
        <script src="{{asset('assets/front')}}/js/ajaxchimp.min.js"></script>
        <script src="{{asset('assets/front')}}/js/newsletter.js"></script>
        <script src="{{asset('assets/front')}}/js/jquery.form.js"></script>
        <script src="{{asset('assets/front')}}/js/jquery.validate.min.js"></script>
        <!-- <script src="{{asset('assets/front')}}/js/searched.js"></script> -->
        <script src="{{asset('assets/front')}}/js/dashbord-mobile-menu.js"></script>
        <script src="{{asset('assets/front')}}/js/forms-2.js"></script>
        <script src="{{asset('assets/front')}}/js/color-switcher.js"></script>
        <script src="{{asset('assets/front')}}/js/dataTables.js"></script>
        <script src="{{asset('assets/front')}}/js/dataTables.bootstrap4.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

        <script>
            $(".header-user-name").on("click", function() {
                $(".header-user-menu ul").toggleClass("hu-menu-vis");
                $(this).toggleClass("hu-menu-visdec");
            });


            $(function(){
                // $('#change-password-modal').modal('show');

                $(document).on('submit', '#update-password-form', function(e){
      e.preventDefault();
      //alert('testttt')
      let _this = $(this);
        $.ajax({
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
          url: '{{route("front.update-password")}}',
          type: 'POST',
          data: _this.serialize(),
          beforeSend:function(){
            _this.find('[type="submit"]').prop('disabled', true);
            _this.find('[type="submit"]').val('Please Wait...');
          },
          success: function(res) {
           //Swal.fire(res.msg);
                    if(res.status){
                       toastr.success(res.msg, 'Success');
            $('.error-msg').html('');
                        $('#update-password-form')[0].reset();
                         //$('#preview').html('Image Preview')
                    }else{
                       toastr.success(res.msg, 'Error');
                        if(res.errors){
                            $.each(res.errors, function(name, error){
                                console.log(name, error);
                                _this.find(`[name="${name}"]`)
                                .closest('.error-parent')
                                .find('.error-msg').html(error[0]);
                            });
                        }
                    }
          },
          complete:function(){
            _this.find('[type="submit"]').prop('disabled', false);
            _this.find('[type="submit"]').val('Submit');
          }
      });
    });

    $(document).on('click', '.btn-update-password', function(){
      $('#update-password-modal').modal('show');
    });
    $(document).on('input', '#update-password-form [name]',function(){
      let _this = $(this);
      _this.closest('.error-parent').find('.error-msg').html('');
    });
            });
        </script>

        <!-- MAIN JS -->
       <!--  <script src="{{asset('assets/front')}}/js/script.js"></script> -->
        @stack('scripts')

    </div>
    <!-- Wrapper / End -->
</body>

</html>
