<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'MakeMycareers - Pay after Placement')">
    <meta name="keywords" content="@yield('meta_keywords', 'career, courses, internship, placement')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MakeMycareers - Pay after Placement')</title>

    <!-- Favicon -->
    @if(isset($config_data) && $config_data->fav_icon)
    <link rel="shortcut icon" href="{{ asset('assets/images/'.$config_data->fav_icon) }}" type="image/x-icon">
    <meta property="og:image" content="{{ asset('assets/images/'.$config_data->fav_icon) }}" />
    @else
    <link rel="shortcut icon" href="{{ asset('assets/front/images/favicon.png') }}" type="image/x-icon">
    @endif

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;800&display=swap" rel="stylesheet">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="{{ asset('assets/front/css/bootstrap.min.css') }}?v=2">
<link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css') }}?v=2">
<link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/v4-shims.min.css') }}?v=2">
<link rel="stylesheet" href="{{ asset('assets/front/css/slick.css') }}?v=2">
<link rel="stylesheet" href="{{ asset('assets/front/css/slick-theme.css') }}?v=2">
<link rel="stylesheet" href="{{ asset('assets/front/css/animate.min.css') }}?v=2">
<link rel="stylesheet" href="{{ asset('assets/front/css/aos.css') }}?v=2">
<link rel="stylesheet" href="{{ asset('assets/front/css/jquery.fancybox.min.css') }}?v=2">
<link rel="stylesheet" href="{{ asset('assets/front/css/themify-icons.css') }}?v=2">
<link rel="stylesheet" href="{{ asset('assets/front/css/style.css') }}?v=2">

    <style>
    /* ── Navbar dropdown ── */
    .dropdown-menu {
        border: none;
        box-shadow: 0 4px 12px rgba(0,0,0,.12);
        border-radius: 8px;
        padding: 8px 0;
        min-width: 200px;
    }
    .dropdown-item {
        padding: 8px 20px;
        color: #333;
        transition: background .2s, color .2s;
    }
    .dropdown-item:hover { background-color: #f8f9fa; color: #ff6b35 !important; }
    .dropdown-item i { width: 16px; text-align: center; }
    .dropdown-divider { margin: 6px 0; }

    /* ── Mobile sidenav ── */
    .sidenav h6 { color: #fff !important; font-weight: 600; }
    .sidenav .nav-link { color: #fff; padding: 10px 20px; transition: background .2s; }
    .sidenav .nav-link:hover { background: rgba(255,255,255,.12); color: #fff; }
    .sidenav hr { border-color: rgba(255,255,255,.2); }

    /* ── Navbar brand ── */
    .navbar-brand, .navbar-brand:hover { text-decoration: none; }

    /* ── Active nav link ── */
    .navbar-nav .nav-item .nav-link.nav-active {
        background-position: 0% !important;
    }
    </style>
</head>
<body>

@if(session('impersonating_admin_id'))
{{-- ── Impersonation banner ── --}}
<div id="impersonation-bar" style="
    position:fixed;bottom:0;left:0;right:0;z-index:99999;
    background:#f39c12;color:#fff;
    display:flex;align-items:center;justify-content:space-between;
    padding:10px 20px;font-size:.95rem;font-weight:600;
    box-shadow:0 -3px 12px rgba(0,0,0,.25);">
    <span>
        <i class="fa fa-eye mr-2"></i>
        You are browsing as <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }})
    </span>
    <form method="POST" action="{{ route('admin.user.return-to-admin') }}" style="margin:0;">
        @csrf
        <button type="submit" style="
            background:#fff;color:#f39c12;border:none;
            padding:6px 18px;border-radius:6px;font-weight:700;
            cursor:pointer;font-size:.9rem;">
            <i class="fa fa-arrow-left mr-1"></i> Return to Admin
        </button>
    </form>
</div>
<style>body { padding-bottom: 52px !important; }</style>
@endif

    <!-- Preloader -->
    <!--<div class="preloader">-->
    <!--    <div class="spinner">-->
    <!--        <div class="double-bounce1"></div>-->
    <!--        <div class="double-bounce2"></div>-->
    <!--    </div>-->
    <!--</div>-->

    <div class="page-wrapper" id="page-wrapper">

        <!-- Top header -->
        <header class="top-header py-2">
            <div class="container">
                <div class="row align-content-center">
                    <div class="col-xl-2 col-lg-4 col-md-12 text-start top-btn">
                        <a href="javascript:void(0)" class="btn theme-orange"
                           data-bs-toggle="modal" data-bs-target="#quickEnquiryModal">Quick Enquiry</a>
                    </div>
                    <div class="col-xl-2 col-lg-3 col-md-4 py-2 fw-bold f-15 announcement">
                        <i class="fa fa-bullhorn me-3"></i><span>Announcement</span>
                    </div>
                    <div class="col-xl-8 col-lg-5 col-md-8">
                        @if(isset($announcements) && $announcements->count())
                        <div class="marquee">
                            <div class="marquee-content">
                                @foreach($announcements as $ann)
                                    <span class="announce-item">
                                        {{ $ann->title ? $ann->title.' - ' : '' }}{!! nl2br(e($ann->message)) !!}
                                    </span>
                                    @if(! $loop->last)<span class="announce-sep"> &nbsp; | &nbsp; </span>@endif
                                @endforeach
                            </div>
                        </div>
                        @else
                        <div class="marquee">
                            <div class="marquee-content">
                                <span>{{ $config_data->announcement ?? 'No announcements currently.' }}</span>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </header>

        <!-- Main header -->
        <header class="main-header" id="header">
            <div class="container">
                <nav class="navbar navbar-expand-lg navbar-dark">
                    <a class="navbar-brand logo-container" href="{{ route('home') }}">
                        <img src="{{ asset('assets/images/') }}/{{ $config_data->logo ?? '' }}"
                             alt="MakeMycareers" class="logo-img" style="width:220px;max-height:60px;object-fit:contain;">
                    </a>
                    <span class="navbar-toggler">
                        <i class="ti-align-left" onclick="openNav()"></i>
                    </span>
                    <div class="collapse navbar-collapse justify-content-end" id="collapsibleNavbar">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('home') ? 'nav-active' : '' }}"
                                   href="{{ route('home') }}">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('front.about') ? 'nav-active' : '' }}"
                                   href="{{ route('front.about') }}">About Us</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('front.course.*') ? 'nav-active' : '' }}"
                                   href="{{ route('front.course.list') }}">Courses</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('front.internship.*') ? 'nav-active' : '' }}"
                                   href="{{ route('front.internship.list') }}">Internship</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('front.blog.*') ? 'nav-active' : '' }}"
                                   href="{{ route('front.blog.list') }}">Blog</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('front.contact') ? 'nav-active' : '' }}"
                                   href="{{ route('front.contact') }}">Contact</a>
                            </li>

                            @auth
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown"
                                   role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa fa-user me-1"></i>{{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <li><a class="dropdown-item" href="{{ route('front.dashboard') }}"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a></li>
                                    <li><a class="dropdown-item" href="{{ route('front.profile') }}"><i class="fa fa-user me-2"></i>Profile</a></li>
                                    <li><a class="dropdown-item" href="{{ route('front.change-password') }}"><i class="fa fa-key me-2"></i>Change Password</a></li>
                                    <li><a class="dropdown-item" href="{{ route('front.resume-upload') }}"><i class="fa fa-file-upload me-2"></i>Resume Upload</a></li>
                                    <li><a class="dropdown-item" href="{{ route('front.internship.my-internships') }}"><i class="fa fa-graduation-cap me-2"></i>My Internships</a></li>
                                    <li><a class="dropdown-item" href="{{ route('front.enquiry-form') }}"><i class="fa fa-envelope me-2"></i>Enquiry Form</a></li>
                                    <li><a class="dropdown-item" href="{{ route('front.fav_list') }}"><i class="fa fa-heart me-2"></i>Wishlist</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('front.logout') }}"
                                           onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                                            <i class="fa fa-sign-out-alt me-2"></i>Logout
                                        </a>
                                        <form id="logout-form" action="{{ route('front.logout') }}" method="POST" class="d-none">@csrf</form>
                                    </li>
                                </ul>
                            </li>
                            @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('front.login') }}">
                                    <i class="fa fa-sign-in-alt me-1"></i>Login
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('front.register') }}">
                                    <i class="fa fa-user-plus me-1"></i>Register
                                </a>
                            </li>
                            @endauth
                        </ul>
                    </div>
                </nav>
            </div>
        </header>

        <!-- Mobile sidenav -->
        <div id="mySidenav" class="sidenav">
            <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">×</a>
            <div class="sidenav-links pt-4">
                <a class="nav-link {{ request()->routeIs('home') ? 'nav-active' : '' }}"
                   href="{{ route('home') }}">Home</a>
                <a class="nav-link {{ request()->routeIs('front.about') ? 'nav-active' : '' }}"
                   href="{{ route('front.about') }}">About</a>
                <a class="nav-link {{ request()->routeIs('front.course.*') ? 'nav-active' : '' }}"
                   href="{{ route('front.course.list') }}">Courses</a>
                <a class="nav-link {{ request()->routeIs('front.internship.*') ? 'nav-active' : '' }}"
                   href="{{ route('front.internship.list') }}">Internship</a>
                <a class="nav-link {{ request()->routeIs('front.blog.*') ? 'nav-active' : '' }}"
                   href="{{ route('front.blog.list') }}">Blog</a>
                <a class="nav-link {{ request()->routeIs('front.contact') ? 'nav-active' : '' }}"
                   href="{{ route('front.contact') }}">Contact</a>

                @auth
                <hr class="my-3">
                <h6 class="text-white px-3 mb-2">Welcome, {{ Auth::user()->name }}</h6>
                <a class="nav-link" href="{{ route('front.dashboard') }}"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
                <a class="nav-link" href="{{ route('front.profile') }}"><i class="fa fa-user me-2"></i>Profile</a>
                <a class="nav-link" href="{{ route('front.change-password') }}"><i class="fa fa-key me-2"></i>Change Password</a>
                <a class="nav-link" href="{{ route('front.resume-upload') }}"><i class="fa fa-file-upload me-2"></i>Resume Upload</a>
                <a class="nav-link" href="{{ route('front.internship.my-internships') }}"><i class="fa fa-graduation-cap me-2"></i>My Internships</a>
                <a class="nav-link" href="{{ route('front.enquiry-form') }}"><i class="fa fa-envelope me-2"></i>Enquiry Form</a>
                <a class="nav-link" href="{{ route('front.fav_list') }}"><i class="fa fa-heart me-2"></i>Wishlist</a>
                <hr class="my-3">
                <a class="nav-link" href="{{ route('front.logout') }}"
                   onclick="event.preventDefault();document.getElementById('mobile-logout-form').submit();">
                    <i class="fa fa-sign-out-alt me-2"></i>Logout
                </a>
                <form id="mobile-logout-form" action="{{ route('front.logout') }}" method="POST" class="d-none">@csrf</form>
                @else
                <hr class="my-3">
                <a class="nav-link" href="{{ route('front.login') }}"><i class="fa fa-sign-in-alt me-2"></i>Login</a>
                <a class="nav-link" href="{{ route('front.register') }}"><i class="fa fa-user-plus me-2"></i>Register</a>
                @endauth
            </div>
        </div>

        @yield('content')

        <!-- Footer -->
        <footer class="theme-blue">
            <div class="container">
                <div class="footer-top border-bottom pt-5">
                    <div class="row">
                        <!-- About column -->
                        <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                            <a href="{{ route('home') }}">
                                <img src="{{ asset('assets/images/') }}/{{ $config_data->footer_logo ?? '' }}"
                                     class="img-fluid mb-3" alt="MakeMycareers" style="max-height:70px;object-fit:contain;">
                            </a>
                            <p>{{ strip_tags($config_data->about_us_footer ?? '') }}</p>
                            <ul class="social-icon">
                                <li>
                                    <a href="https://www.facebook.com/share/1CFHnT8gJi/" target="_blank" rel="noopener">
                                        <i class="fa fa-facebook-f"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://x.com/makemycarrier1" target="_blank" rel="noopener">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-label="X (Twitter)">
                                            <path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865z"/>
                                        </svg>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://www.linkedin.com/company/makemycarrier" target="_blank" rel="noopener">
                                        <i class="fa fa-linkedin"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <!-- Quick links -->
                        <div class="col-lg-4 col-md-6 mb-4 mb-lg-0" data-aos="fade-in" data-aos-duration="550">
                            <h5 class="fw-bold mb-3">Quick Links</h5>
                            <ul>
                                <li><a href="{{ route('home') }}"><i class="fa fa-angle-double-right me-2"></i>Home</a></li>
                                <li><a href="{{ route('front.about') }}"><i class="fa fa-angle-double-right me-2"></i>About Us</a></li>
                                <li><a href="{{ route('front.course.list') }}"><i class="fa fa-angle-double-right me-2"></i>Courses</a></li>
                                <li><a href="{{ route('front.internship.list') }}"><i class="fa fa-angle-double-right me-2"></i>Internship</a></li>
                                <li><a href="{{ route('front.blog.list') }}"><i class="fa fa-angle-double-right me-2"></i>Blog</a></li>
                                @auth
                                <li><a href="{{ route('front.dashboard') }}"><i class="fa fa-angle-double-right me-2"></i>Dashboard</a></li>
                                <li><a href="{{ route('front.profile') }}"><i class="fa fa-angle-double-right me-2"></i>Profile</a></li>
                                @else
                                <li><a href="{{ route('front.login') }}"><i class="fa fa-angle-double-right me-2"></i>Login</a></li>
                                <li><a href="{{ route('front.register') }}"><i class="fa fa-angle-double-right me-2"></i>Register</a></li>
                                @endauth
                                <li><a href="{{ route('front.contact') }}"><i class="fa fa-angle-double-right me-2"></i>Contact</a></li>
                            </ul>
                        </div>

                        <!-- Contact info -->
                        <div class="col-lg-4 col-md-6 mb-md-5">
                            <h5 class="fw-bold mb-3">Contact Us</h5>
                            <ul class="address-icon">
                                @if(isset($config_data) && $config_data->address)
                                <li class="mb-3">
                                    <i class="fa fa-map-marker me-3 color-orange"></i>{{ $config_data->address }}
                                </li>
                                @endif
                                @if(isset($config_data) && $config_data->phone_no)
                                <li class="mb-3">
                                    <i class="fa fa-phone me-3 color-orange"></i>
                                    <a href="tel:{{ $config_data->phone_no }}" style="color:inherit;text-decoration:none;">{{ $config_data->phone_no }}</a>
                                </li>
                                @endif
                                @if(isset($config_data) && $config_data->email)
                                <li class="mb-3">
                                    <i class="fa fa-envelope color-orange me-3"></i>
                                    <a href="mailto:{{ $config_data->email }}" style="color:inherit;text-decoration:none;">{{ $config_data->email }}</a>
                                </li>
                                @endif
                                @if(isset($config_data) && $config_data->whatsapp_no)
                                <li class="mb-3">
                                    <i class="fa fa-whatsapp color-orange me-3"></i>
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $config_data->whatsapp_no) }}"
                                       target="_blank" rel="noopener" style="color:inherit;text-decoration:none;">{{ $config_data->whatsapp_no }}</a>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="bottom-footer py-3 d-flex justify-content-between flex-wrap gap-2">
                    <p class="mb-0">© {{ date('Y') }} All Rights Reserved by MakeMycareers.</p>
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item"><a href="{{ route('front.terms') }}">Terms of use</a></li>
                        <li class="list-inline-item"><a href="{{ url('privacy-policy') }}">Privacy policy</a></li>
                    </ul>
                </div>
            </div>
        </footer>

        <a href="#" id="scroll"><span></span></a>
    </div><!-- /.page-wrapper -->

    <!-- Quick Enquiry Modal -->
    <div class="modal fade" id="quickEnquiryModal" tabindex="-1" aria-labelledby="quickEnquiryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold" id="quickEnquiryModalLabel">
                        <i class="fa fa-question-circle me-2 text-primary"></i>Quick Enquiry
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="quickEnquiryForm" class="enquiry-form">
                        @csrf
                        <input type="hidden" name="enquiry_type" value="general">
                        <input type="hidden" name="priority" value="medium">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="modal_name" class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-user"></i></span>
                                    <input type="text" class="form-control" id="modal_name" name="name"
                                           placeholder="Enter your full name"
                                           value="{{ Auth::check() ? Auth::user()->name : '' }}" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="modal_email" class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                                    <input type="email" class="form-control" id="modal_email" name="email"
                                           placeholder="Enter your email"
                                           value="{{ Auth::check() ? Auth::user()->email : '' }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="modal_phone" class="form-label fw-bold">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-phone"></i></span>
                                    <input type="tel" class="form-control" id="modal_phone" name="phone"
                                           placeholder="Enter your phone number"
                                           value="{{ Auth::check() ? Auth::user()->contact_no : '' }}">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="modal_subject" class="form-label fw-bold">Subject <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-tag"></i></span>
                                    <input type="text" class="form-control" id="modal_subject" name="subject"
                                           placeholder="Brief subject" required>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="modal_message" class="form-label fw-bold">Message <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-comment"></i></span>
                                <textarea class="form-control" id="modal_message" name="message"
                                          rows="4" placeholder="How can we help you?" required></textarea>
                            </div>
                        </div>
                        <div class="res-msg-modal mt-3"></div>
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn theme-orange">
                                <i class="fa fa-paper-plane me-2"></i>Submit
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts — jQuery first, then plugins, then app scripts -->
    <!--<script src="{{ asset('assets/front/js/jquery.min.js') }}"></script>-->
    <!--<script src="{{ asset('assets/front/js/popper.min.js') }}"></script>-->
    <!--<script src="{{ asset('assets/front/js/bootstrap.min.js') }}"></script>-->
    <!--<script src="{{ asset('assets/front/js/slick.min.js') }}"></script>-->
    <!--<script src="{{ asset('assets/front/js/jquery.fancybox.min.js') }}"></script>-->
    <!--<script src="{{ asset('assets/front/js/aos.js') }}"></script>-->
    <!--<script src="{{ asset('assets/front/js/script.js') }}"></script>-->
    <!--<script src="{{ asset('assets/front/js/home.js') }}"></script>-->
    <script src="{{ asset('assets/front/js/jquery.min.js') }}?v=2"></script>
    <script src="{{ asset('assets/front/js/popper.min.js') }}?v=2"></script>
<script src="{{ asset('assets/front/js/bootstrap.min.js') }}?v=2"></script>
<script src="{{ asset('assets/front/js/slick.min.js') }}?v=2"></script>
<script src="{{ asset('assets/front/js/jquery.fancybox.min.js') }}?v=2"></script>
<script src="{{ asset('assets/front/js/aos.js') }}?v=2"></script>
<script src="{{ asset('assets/front/js/script.js') }}?v=2"></script>
<script src="{{ asset('assets/front/js/home.js') }}?v=2"></script>

    <!-- jQuery Validation -->
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/additional-methods.min.js" defer></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>

    @stack('custom-scripts')

    <script>
    $(document).ready(function() {
        // Quick Enquiry Form
        $('#quickEnquiryForm').validate({
            rules: {
                name:    { required: true, minlength: 2 },
                email:   { required: true, email: true },
                subject: { required: true, minlength: 5 },
                message: { required: true, minlength: 10 }
            },
            messages: {
                name:    { required: 'Please enter your name' },
                email:   { required: 'Please enter your email', email: 'Please enter a valid email' },
                subject: { required: 'Please enter a subject' },
                message: { required: 'Please enter your message' }
            },
            errorElement: 'div',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                error.insertAfter(element.closest('.input-group'));
            },
            highlight:   function(el) { $(el).addClass('is-invalid').removeClass('is-valid'); },
            unhighlight: function(el) { $(el).removeClass('is-invalid').addClass('is-valid'); },
            submitHandler: function() {
                var $form = $('#quickEnquiryForm');
                $.ajax({
                    type: 'POST',
                    url: '{{ route("front.submit-enquiry") }}',
                    data: $form.serialize(),
                    beforeSend: function() {
                        $form.find('[type="submit"]').prop('disabled', true)
                             .html('<i class="fa fa-spinner fa-spin me-2"></i>Submitting...');
                        $('.res-msg-modal').html('');
                    },
                    success: function(r) {
                        if (r.status) {
                            $('.res-msg-modal').html('<div class="alert alert-success">'+r.msg+'</div>');
                            $form[0].reset();
                            setTimeout(function() {
                                $('#quickEnquiryModal').modal('hide');
                                $('.res-msg-modal').html('');
                            }, 2000);
                        } else {
                            $('.res-msg-modal').html('<div class="alert alert-danger">'+r.msg+'</div>');
                        }
                    },
                    complete: function() {
                        $form.find('[type="submit"]').prop('disabled', false)
                             .html('<i class="fa fa-paper-plane me-2"></i>Submit');
                    },
                    error: function() {
                        $('.res-msg-modal').html('<div class="alert alert-danger">Something went wrong. Please try again.</div>');
                    }
                });
                return false;
            }
        });
    });
    </script>

    @stack('scripts')
</body>
</html>
