<!DOCTYPE HTML>
<html lang="en-US">

 <head>
	<meta charset="UTF-8">
	<meta http-equiv="x-ua-compatible" content="ie=edge">
	<title>   Education Online     </title>
	<meta name="description" content="">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- Favicon -->
     <link rel="icon" type="image/png" sizes="56x56" href="{{asset('/')}}/assets/images/fav-icon/icon.png">
	<!-- bootstrap CSS -->
	<link rel="stylesheet" href="{{asset('/')}}assets/front/css/bootstrap.min.css" type="text/css" media="all">
	<!-- carousel CSS -->
	<link rel="stylesheet" href="{{asset('/')}}assets/front/css/owl.carousel.min.css" type="text/css" media="all">
	<!-- animate CSS -->
	<link rel="stylesheet" href="{{asset('/')}}assets/front/css/animate.css" type="text/css" media="all">
	<!-- animated-text CSS -->
	<link rel="stylesheet" href="{{asset('/')}}assets/front/css/animated-text.css" type="text/css" media="all">
	<!-- font-awesome CSS -->
	<link rel="stylesheet" href="{{asset('/')}}assets/front/css/all.min.css" type="text/css" media="all">
	<!-- theme-default CSS -->
	<link rel="stylesheet" href="{{asset('/')}}assets/front/css/theme-default.css" type="text/css" media="all">
	<!-- meanmenu CSS -->
	<link rel="stylesheet" href="{{asset('/')}}assets/front/css/meanmenu.min.css" type="text/css" media="all">
	<!-- transitions CSS -->
	<link rel="stylesheet" href="{{asset('/')}}assets/front/css/owl.transitions.css" type="text/css" media="all">
	<!-- venobox CSS -->
	<link rel="stylesheet" href="{{asset('/')}}assets/venobox/venobox.css" type="text/css" media="all">
	<!-- flaticon -->
	<link rel="stylesheet" href="{{asset('/')}}assets/front/css/bootstrap-icons.css" type="text/css" media="all">
	<!-- bootstrap icons -->
	<link rel="stylesheet" href="{{asset('/')}}assets/front/css/flaticon.css" type="text/css" media="all">
	<!-- Main Style CSS -->
	<link rel="stylesheet" href="{{asset('/')}}assets/front/css/style.css" type="text/css" media="all">
	<!-- responsive CSS -->
	<link rel="stylesheet" href="{{asset('/')}}assets/front/css/responsive.css" type="text/css" media="all">
	
	<!-- Header Menu Active Link Styling -->
	<style>
	/* Header Menu Active Link Styling */
	.header-menu .nav_scroll li a.active {
		color: #1ec28e !important;
		font-weight: 600;
		position: relative;
	}

	.header-menu .nav_scroll li a.active::after {
		content: '';
		position: absolute;
		bottom: -5px;
		left: 50%;
		transform: translateX(-50%);
		width: 30px;
		height: 2px;
		background: #1ec28e;
		border-radius: 2px;
	}

	/* Mobile Menu Active Link Styling */
	.mobile-menu .nav_scroll li a.active {
		color: #1ec28e !important;
		font-weight: 600;
		background: rgba(30, 194, 142, 0.1);
		border-radius: 5px;
		padding: 8px 15px;
	}

	/* Header Menu Hover Effects */
	.header-menu .nav_scroll li a:hover {
		color: #ffffff !important;
		background: rgba(30, 194, 142, 0.8);
		border-radius: 5px;
		padding: 8px 15px;
		transition: all 0.3s ease;
	}

	.mobile-menu .nav_scroll li a:hover {
		color: #ffffff !important;
		background: rgba(30, 194, 142, 0.8);
		transition: all 0.3s ease;
	}
	</style>
	<!-- Coustom Animation CSS -->
	<link rel="stylesheet" href="{{asset('/')}}assets/front/css/coustom-animation.css" type="text/css" media="all">
	<!-- odometer CSS -->	
	<link rel="stylesheet" href="{{asset('/')}}assets/front/css/odometer-theme-default.css" type="text/css" media="all">

	<link rel="stylesheet" href="{{asset('/')}}assets/front/css/scroll-up.css" type="text/css" media="all">	
</head>

<body>

<!-- ========= Prealoader ==============-->
<!-- <div class="loading-screen" id="loading-screen">
	<span class="bar top-bar"></span>
	<span class="bar down-bar"></span>
	<div class="animation-preloader">
		<div class="spinner"></div>
		<div class="txt-loading">
			<span data-text-preloader="E" class="letters-loading">E</span>
			<span data-text-preloader="d" class="letters-loading">d</span>
			<span data-text-preloader="u" class="letters-loading">u</span>
			<span data-text-preloader="c" class="letters-loading">c</span>
			<span data-text-preloader="a" class="letters-loading">a</span>
			<span data-text-preloader="t" class="letters-loading">t</span>
			<span data-text-preloader="e" class="letters-loading">e</span>
		</div>
	</div>
</div> -->
<!--========= End Prealoader ============== -->




<!--==================================================-->
<!-- Start educate Header top area -->
<!--==================================================-->
<div class="header-top-area">
	<div class="container-fluid">
		<div class="row header-top">
			<div class="col-xxl-6 col-xl-8 col-lg-8">
				<div class="header-top-welcome">
					<p><img src="{{asset('/')}}assets/front/images/home-one/top-star.png" alt="star">Welcome to <a href="https://makemycarrier.com/">Makemycarrier</a>– Unlocking the Power of Education!</p>
				</div>
			</div>
			<div class="col-xxl-6 col-xl-4 col-lg-4">
				<div class="header-top-right">
					<div class="educate-header-from">
						@auth
						<a class="login-btn" href="{{url('logout')}}"><i class="bi bi-arrow-right-circle"></i>Logout</a>
						@endauth
						@guest
						<a class="login-btn" href="{{url('login')}}"><i class="bi bi-arrow-right-circle"></i>Login</a>
						@endguest
						@guest
						<a class="sign-up-btn" href="{{url('register')}}"><i class="bi bi-person-plus"></i>Register</a>
						@endguest
						
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!--==================================================-->
<!-- End educate Header top area -->
<!--==================================================-->





<!--==================================================-->
<!-- Start educate Header Area-->
<!--==================================================-->
<div class="educate-header-area" id="sticky-header" >
	<div class="container-fluid">
		<div class="row header-wrap align-items-center">
			<div class="col-lg-2">
				<div class="header-logo">
					<a class="active_logo" href="{{route('home')}}"><img src="{{asset('/')}}assets/images/{{$config_data->logo ?? '' }}" alt="logo"></a>
					<a class="logo_two" href="{{route('home')}}"><img src="{{asset('/')}}assets/images/{{$config_data->footer_logo ?? '' }}" alt="logo"></a>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="header-menu text-center">
					<ul class="nav_scroll">
						<li><a href="{{route('home')}}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
						<li><a href="{{route('front.about')}}" class="{{ request()->routeIs('front.about') ? 'active' : '' }}">About</a></li>
						<li><a href="{{route('front.course.list')}}" class="{{ request()->routeIs('front.course.*') ? 'active' : '' }}">Course</a></li>
						<li><a href="{{route('front.blog.list')}}" class="{{ request()->routeIs('front.blog.*') ? 'active' : '' }}">Blog</a></li>
						<li><a href="{{route('front.contact')}}" class="{{ request()->routeIs('front.contact') ? 'active' : '' }}">Contact</a></li>
					</ul>				
				</div>
			</div>
			<div class="col-lg-4">
				<div class="header-right-wrapper">
					<div class="header-sidebar">
						<!-- <div class="header-src-btn">
							<div class="search-box-btn search-box-outer"><i class="fa-solid fa-magnifying-glass"></i></div>
						</div>
						<button class="cart_btn headers-button" type="button">
							<i class="fa-solid fa-cart-shopping"></i>
							<small class="cart_counter">0</small>
						</button> -->
						<div class="header-btn">
							<a href="#">Free Trail<i class="flaticon flaticon-right-arrow"></i></a>
						</div>
						<div class="header-sidbar-button navSidebar-button">
							<a href="#"><i class="bi bi-justify-left"></i></a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!--==================================================-->
<!-- End educate Header Area -->
<!--==================================================-->

<!--========= Start Mobile Memu========== -->

<div class="mobile-menu-area sticky d-sm-block d-md-block d-lg-none">
	<div class="mobile-menu">
		<nav class="header-menu">
			<div class="mobile-logo">
				<a class="logo_img" href="{{route('home')}}" title="MakeMyCarrier">
				    <img src="{{asset('/')}}assets/images/{{$config_data->footer_logo ?? '' }}" alt="logo">
				</a>
			  </div>
			  <ul class="nav_scroll">
						<li><a href="{{route('home')}}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
						<li><a href="{{route('front.about')}}" class="{{ request()->routeIs('front.about') ? 'active' : '' }}">About</a></li>
						<li><a href="{{route('front.course.list')}}" class="{{ request()->routeIs('front.course.*') ? 'active' : '' }}">Course</a></li>
						<li><a href="{{route('front.blog.list')}}" class="{{ request()->routeIs('front.blog.*') ? 'active' : '' }}">Blog</a></li>
						<li><a href="{{route('front.contact')}}" class="{{ request()->routeIs('front.contact') ? 'active' : '' }}">Contact</a></li>
					</ul>		
		</nav>
	</div>
</div>
<!--========= End Mobile Memu========== -->



<!--==================================================-->
<!-- Start Search Popup -->
<!--==================================================-->
<div class="search-popup">
<button class="close-search style-two"><i class="fas fa-times"></i></button>
<button class="close-search"><i class="fas fa-arrow-up"></i></button>
<form method="post" action="#">
	<div class="form-group">
		<input id="search1" type="search" name="search-field" value="" placeholder="Search Here" required="">
		<button type="submit"><i class="fas fa-search"></i></button>
	</div>
</form>
</div>
<!--==================================================-->
<!-- End Search Popup -->
<!--==================================================-->





<!--==================================================-->
<!-- Start Cart Side Bar -->
<!--==================================================-->
<div class="sidebar-menu-wrapper">
	<div class="cart_sidebar">
		<button type="button" class="close_btn"><i class="fas fa-times"></i></button>
		<h2 class="heading_title text-uppercase">Cart Items - <span>4</span></h2>

		<div class="cart_items_list">
			<div class="cart_item">
				<div class="item_image">
					<img src="{{asset('/')}}assets/images/inner-img/rpost-thumb1.png" alt="image_not_found">
				</div>
				<div class="item_content">
					<h4 class="item_title">	
					How Gamification is Changing the Way...
					</h4>
					<span class="item_price">$21.00</span>
					<button type="button" class="remove_btn"><i class="fas fa-times"></i></button>
				</div>
			</div>

			<div class="cart_item">
				<div class="item_image">
					<img src="{{asset('/')}}assets/images/inner-img/rpost-thumb2.png" alt="image_not_found">
				</div>
				<div class="item_content">
					<h4 class="item_title">
						Learning is the Key soft skills and Professional
					</h4>
					<span class="item_price">$23.00</span>
					<button type="button" class="remove_btn"><i class="fas fa-times"></i></button>
				</div>
			</div>

			<div class="cart_item">
				<div class="item_image">
					<img src="{{asset('/')}}assets/images/inner-img/rpost-thumb3.png" alt="image_not_found">
				</div>
				<div class="item_content">
					<h4 class="item_title">
						The Importance of Critical Thinking in Education
					</h4>
					<span class="item_price">$25.00</span>
					<button type="button" class="remove_btn"><i class="fas fa-times"></i></button>
				</div>
			</div>

			<div class="cart_item">
				<div class="item_image">
					<img src="{{asset('/')}}assets/images/inner-img/rpost-thumb2.png" alt="image_not_found">
				</div>
				<div class="item_content">
					<h4 class="item_title">
						Learning is the Key soft skills and Professional
					</h4>
					<span class="item_price">$19.00</span>
					<button type="button" class="remove_btn"><i class="fas fa-times"></i></button>
				</div>
			</div>
		</div>
		<div class="total_price text-uppercase">
			<span>Sub Total:</span>
			<span>$88.00</span>
		</div>
		<ul class="btns_group ul_li">
			<li><a href="cart.html" class="btn btn_primary text-uppercase">View Cart</a></li>
			<li><a href="checkout.html" class="btn btn_border border_black text-uppercase">Checkout</a></li>
		</ul>
	</div>
	<div class="cart_sidebar_overlay"></div>
</div>
<!--==================================================-->
<!-- End Cart Side Bar -->
<!--==================================================-->






<!-- Sidebar Cart Item -->
<div class="xs-sidebar-group info-group">
	<div class="xs-overlay xs-bg-black"></div>
	<div class="xs-sidebar-widget">
		<div class="sidebar-widget-container">
			<div class="widget-heading">
				<a href="#" class="close-side-widget">
					<i class="far fa-times-circle"></i>
				</a>
			</div>
			<div class="sidebar-textwidget">
				<!-- Sidebar Info Content -->
				<div class="sidebar-info-contents">
					<div class="content-inner">
						<div class="nav-logo">
							<a href="{{url('/')}}"><img src="{{asset('/')}}assets/images/{{$config_data->footer_logo ?? '' }}" alt="logo"></a>
						</div>
						<div class="content-box">
							<h2>About Us</h2>
							<p class="text">{{$config_data->about_us_footer ?? '' }}</p>
							<a href="javascript:void(0);" class="theme-btn btn-style-two"><span>Consultation</span> <i class="fas fa-heart"></i></a>
						</div>
						<div class="contact-info">
							<h2>Contact Info</h2>
							<ul class="list-style-one">
								<li><span class="icon flaticon-email"></span>{{$config_data->address}}</li>
								<li><span> <i class="bi bi-telephone-inbound"></i> </span>{{$config_data->phone_no}}</li>
								<li><span><i class="bi bi-geo-alt"></i></span>{{$config_data->email}}</li>
								 
							</ul>
						</div>
						<!-- Social Box -->
						<ul class="social-box">
							<li class="facebook"><a href="#" class="fab fa-facebook-f"></a></li>
							<li class="twitter"><a href="#" class="fab fa-instagram"></a></li>
							<li class="linkedin"><a href="#" class="fa-brands fa-x-twitter"></a></li>
							<li class="instagram"><a href="#" class="fab fa-pinterest-p"></a></li>
							<li class="youtube"><a href="#" class="fab fa-linkedin-in"></a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!--End Sidebar Cart Item -->





@yield('content', '')




<!--==================================================-->
<!-- Start educate Footer Area -->
<!--==================================================-->
<div class="footer-area">
	<div class="container d-none">
		<div class="row subscribe align-items-center">
			<div class="col-lg-4 col-md-12">
				<div class="footer-logo">
					<a href="{{ route('home') }}"><img src="{{asset('/')}}assets/images/{{$config_data->footer_logo ?? '' }}" alt="logo"></a>
				</div>
			</div>
			<div class="col-lg-4 col-md-12">
				<div class="footer-subcribe-title">
					<h3>SUBSCRIB <span>NEWSLETTER</span></h3>
				</div>
			</div>
			<div class="col-lg-4 col-md-12">
				<form action="https://formspree.io/f/myyleorq" method="POST">
					<div class="subscribe-box">
						<span><i class="fa-classic fa-regular fa-envelope fa-fw"></i></span>
						<input type="text" name="Email" placeholder="Enter Your Email" required="">
						<button type="submit"><span><i class="fa-classic fa-solid fa-location-arrow fa-fw"></i></span></button>
					</div>
				</form>
			</div>
		</div>
		<div class="row add-footer-class">
			<div class="col-xl-3 col-lg-3 col-md-6">
				<div class="footer-widget-content">
					<div class="footer-widget-title">
						<h4>Get in Touch</h4>
					</div>
					<div class="footer-desc">
						<p>Educate the ultimate destination for 
							We are committed to transforming
							without standards</p>
					</div>
					<div class="footer-contact-info">
						<div class="footer-contact-phone">
							<p><img src="{{asset('/')}}assets/images/home-one/footer-call.png" alt="call">+123 (4567) 890</p>
						</div>
						<div class="footer-contact-address">
							<span><i class="fa-classic fa-regular fa-envelope fa-fw"></i>example@gmail.com</span>
						</div>
					</div>
				</div>
			</div>
			<div class="col-xl-3 col-lg-3 col-md-6">
				<div class="footer-widget-content">
					<div class="footer-widget-title">
						<h4>Online Platform</h4>
					</div>
					<div class="footer-widget-menu">
						<ul>
							<li><img src="{{asset('/')}}assets/images/home-one/footer-icon.png" alt="icon"><a href="about.html">About Us</a></li>
							<li><img src="{{asset('/')}}assets/images/home-one/footer-icon.png" alt="icon"><a href="course.html">Our Courses</a></li>
							<li><img src="{{asset('/')}}assets/images/home-one/footer-icon.png" alt="icon"><a href="instructor.html">Instructors</a></li>
							<li><img src="{{asset('/')}}assets/images/home-one/footer-icon.png" alt="icon"><a href="contact.html">Enroll Now</a></li>
							<li><img src="{{asset('/')}}assets/images/home-one/footer-icon.png" alt="icon"><a href="course-details.html">Career</a></li>
						</ul>
					</div>
				</div>
			</div>			
			<div class="col-xl-3 col-lg-2 col-md-6">
				<div class="footer-widget-content">
					<div class="footer-widget-title">
						<h4>Quick Links</h4>
					</div>
					<div class="footer-widget-menu">
						<ul>
							<li><img src="{{asset('/')}}assets/images/home-one/footer-icon.png" alt="icon"><a href="blog.html">Latest Blog</a></li>
							<li><img src="{{asset('/')}}assets/images/home-one/footer-icon.png" alt="icon"><a href="#">Our Galary</a></li>
							<li><img src="{{asset('/')}}assets/images/home-one/footer-icon.png" alt="icon"><a href="contact.html">Contact Us</a></li>
							<li><img src="{{asset('/')}}assets/images/home-one/footer-icon.png" alt="icon"><a href="course-details.html">Privacy Policy</a></li>
							<li><img src="{{asset('/')}}assets/images/home-one/footer-icon.png" alt="icon"><a href="faq.html">FAQ’s</a></li>
						</ul>
					</div>
				</div>
			</div>
			<div class="col-xl-3 col-lg-4 col-md-6">
				<div class="footer-widget-title">
					<h4>Recent Posts</h4>
				</div>
				<div class="footer-widget-blog first">
					<div class="footer-widget-blog-thumb">
						<img src="{{asset('/')}}assets/images/home-one/footer-recent-img1.png" alt="recent-img">
					</div>
					<div class="footer-widget-blog-content">
						<a href="blog-details.html">10 Proven Strategies to 
							Online Learning</a>
						<p>8 Jan, 2025</p>
					</div>
				</div>
				<div class="footer-widget-blog">
					<div class="footer-widget-blog-thumb">
						<img src="{{asset('/')}}assets/images/home-one/footer-recent-img2.png" alt="recent-img">
					</div>
					<div class="footer-widget-blog-content">
						<a href="blog-details.html">Trends that are shaping 
							the Learning...</a>
						<p>8 Jan, 2025</p>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="footer-bottom-area">
		<div class="container">
			<div class="row footer-bottom text-center">
				<div class="col-lg-12">
					<div class="footer-bottom-desc">
						<p>© {{date('Y')}}<a href=" https://makemycarrier.com/">makemycarrier</a>. Designed By Dream IT Solution</p>
					</div>
				</div>
				<div class="col-lg-6 d-none">
					<div class="footer-bottom-social-icon">
						<ul>
							<li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
							<li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
							<li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
							<li><a href="#"><i class="fab fa-pinterest-p"></i></a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!--==================================================-->
<!-- End educate Footer Area-->
<!--==================================================-->



<!--==================================================-->
<!-- Start educate Scroll Up-->
<!--==================================================-->
<div class="prgoress_indicator active-progress">
	<svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
		<path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 212.78;"></path>
	</svg>
 </div>
<!--==================================================-->
<!-- End educate Scroll Up-->
<!--==================================================-->

 	<!-- modernizr js -->
	<script src="{{asset('/')}}assets/front/js/vendor/modernizr-3.5.0.min.js"></script>
	<!-- jquery js -->
	<script src="{{asset('/')}}assets/front/js/vendor/jquery-3.6.2.min.js"></script>
	<script src="{{asset('/')}}assets/front/js/popper.min.js"></script>
	<!-- bootstrap js -->
	<script src="{{asset('/')}}assets/front/js/bootstrap.min.js"></script>
	<!-- carousel js -->
	<script src="{{asset('/')}}assets/front/js/owl.carousel.min.js"></script>
	<!-- counterup js -->
	<script src="{{asset('/')}}assets/front/js/jquery.counterup.min.js"></script>
	<!-- waypoints js -->
	<script src="{{asset('/')}}assets/front/js/waypoints.min.js"></script>
	<!-- wow js -->
	<script src="{{asset('/')}}assets/front/js/wow.js"></script>
	<!-- imagesloaded js -->
	<script src="{{asset('/')}}assets/front/js/imagesloaded.pkgd.min.js"></script>
	<!-- venobox js -->
	<script src="{{asset('/')}}assets/venobox/venobox.js"></script>
	<!--  animated-text js -->
	<script src="{{asset('/')}}assets/front/js/animated-text.js"></script>
	<!-- venobox min js -->
	<script src="{{asset('/')}}assets/venobox/venobox.min.js"></script>
	<!-- isotope js -->
	<script src="{{asset('/')}}assets/front/js/isotope.pkgd.min.js"></script>
	<!-- jquery meanmenu js -->
	<script src="{{asset('/')}}assets/front/js/jquery.meanmenu.js"></script>
	<!-- jquery scrollup js -->
	<script src="{{asset('/')}}assets/front/js/jquery.scrollUp.js"></script>
	<!-- barfiller -->
	<script src="{{asset('/')}}assets/front/js/jquery.barfiller.js"></script>
	<!-- theme js -->
	<script src="{{asset('/')}}assets/front/js/theme.js"></script>
	<script src="{{asset('/')}}assets/front/js/jquery.validate.min.js"></script>
	<script src="{{asset('/')}}assets/front/js/additional-methods.min.js"></script>
	
  <script src="https://einfosoft.com/flexweb_template/edusquad_theme/edusquad-preview/assets/js/page/home/home.js"></script>
	  <script>
    
    </script>
 
@stack('scripts')

</body>

 </html>