
  @extends('front.layouts.front-layouts')

  @section('content')

  @push('styles')
  <style>
  /* Fix slider display issues */
  .hero-slider {
    position: relative;
    z-index: 1;
  }
  
  .hero_area {
    position: relative;
    overflow: hidden;
  }
  
  .hero_area::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.3);
    z-index: 1;
  }
  
  .hero_area .container {
    position: relative;
    z-index: 2;
  }
  
  .carousel-item {
    min-height: 600px;
  }
  
  /* Ensure course images display properly */
  .course-details-thumb img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 8px;
  }
  

  </style>
  @endpush

  <!-- Dynamic Slider Section -->
  @if($sliders->count() > 0)
  <section class="hero-slider">
    <div id="heroCarousel" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner">
        @foreach($sliders as $index => $slider)
        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
          <div class="hero_area style-one d-flex align-items-center" style="background-image: url('{{asset('assets/images/slider/'.$slider->image)}}'); background-size: cover; background-position: center; min-height: 600px; background-color: #f8f9fa;">
            <div class="container">
              <div class="row align-items-center">
                <div class="col-lg-6">
                  <div class="hero_content">
                    @if($slider->sub_title)
                    <h5><i class="bi bi-check2"></i>{{ $slider->sub_title }}</h5>
                    @endif
                    @if($slider->title)
                    <h1>{{ $slider->title }}</h1>
                    @endif
                    <p>MakeMyCarrier - the ultimate destination for knowledge seekers and educators alike. 
                      We are committed to transforming education and helping you build your career.</p>
                    @if($slider->btn_text && $slider->btn_url)
                    <div class="hero-button">
                      <div class="hero-btn">
                        <a href="{{ $slider->btn_url }}">{{ $slider->btn_text }}<i class="flaticon flaticon-right-arrow"></i></a>
                      </div>
                    </div>
                    @endif
                  </div>
                  <div class="hero-rating-box">
                    <div class="hero-rating-icon">
                      <img src="{{asset('/')}}assets/front/images/home-one/star-icon.png" alt="star">
                      <span>{{ $studentCount }}+</span>
                    </div>
                    <div class="hero-rating-item-box">
                      <div class="hero-star-icon">
                        <ul>
                          <li><i class="fa-solid fa-star"></i></li>
                          <li><i class="fa-solid fa-star"></i></li>
                          <li><i class="fa-solid fa-star"></i></li>
                          <li><i class="fa-solid fa-star"></i></li>
                          <li><i class="fa-solid fa-star"></i></li>
                        </ul>
                      </div>
                      <div class="hero-rating-num">
                        <span>(4.7 Ratings)</span>
                      </div>
                      <div class="hero-rating-des">
                        <p>Students learn daily with MakeMyCarrier platform</p>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="hero-thumb-wrapper">
                    <div class="hero-thumb">
                      <img src="{{asset('/')}}assets/front/images/home-one/hero-thumb1.png" alt="thumb">
                    </div>
                    <div class="hero-shape1 rotateme">
                      <img src="{{asset('/')}}assets/front/images/home-one/hero-shape1.png" alt="shape1">
                    </div>
                    <div class="hero-arrow-shape">
                      <img src="{{asset('/')}}assets/front/images/home-one/hero-arrow.png" alt="arrow">
                    </div>
                    <div class="hero-dot-shape">
                      <img src="{{asset('/')}}assets/front/images/home-one/hero-dot.png" alt="dot">
                    </div>
                    <div class="hero-shape3 bounce-animate-3">
                      <img src="{{asset('/')}}assets/front/images/home-one/hero-shape3.png" alt="shape3">
                    </div>
                    <div class="hero-autor-box">
                      <div class="autor-thumb">
                        <img src="{{asset('/')}}assets/front/images/home-one/hero-autor.png" alt="autor">
                      </div>
                      <div class="hero-autor-content">
                        <h3 class="counter">{{ $instructorCount }}</h3>
                        <span>+</span>
                        <p>Expert Instructor</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        @endforeach
      </div>
      @if($sliders->count() > 1)
      <a class="carousel-control-prev" href="#heroCarousel" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
      </a>
      <a class="carousel-control-next" href="#heroCarousel" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
      </a>
      @endif
    </div>
  </section>
  @else
  <!-- Default Hero Section if no sliders -->
  <section class="hero_area style-one d-flex align-items-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 600px;">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <div class="hero_content">
            <h5><i class="bi bi-check2"></i>100% Satisfaction Guarantee</h5>
            <h1>Grow Your Learning</h1>
            <h1>Skills with MakeMyCarrier</h1>
            <p><strong>MakeMyCarrier</strong> the ultimate destination for knowledge seekers and educators alike. 
              We are committed to transforming education and helping you build your career.</p>
            <div class="hero-button">
              <div class="hero-btn">
                <a href="{{route('front.register')}}">GET STARTED<i class="flaticon flaticon-right-arrow"></i></a>
              </div>
              <div class="hero-course-btn">
                <a href="{{route('front.course.list')}}">FIND COURSE<i class="flaticon flaticon-right-arrow"></i></a>
              </div>
            </div>
          </div>
          <div class="hero-rating-box">
            <div class="hero-rating-icon">
              <img src="{{asset('/')}}assets/front/images/home-one/star-icon.png" alt="star">
              <span>{{ $studentCount }}+</span>
            </div>
            <div class="hero-rating-item-box">
              <div class="hero-star-icon">
                <ul>
                  <li><i class="fa-solid fa-star"></i></li>
                  <li><i class="fa-solid fa-star"></i></li>
                  <li><i class="fa-solid fa-star"></i></li>
                  <li><i class="fa-solid fa-star"></i></li>
                  <li><i class="fa-solid fa-star"></i></li>
                </ul>
              </div>
              <div class="hero-rating-num">
                <span>(4.7 Ratings)</span>
              </div>
              <div class="hero-rating-des">
                <p>Students learn daily with MakeMyCarrier platform</p>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="hero-thumb-wrapper">
            <div class="hero-thumb">
              <img src="{{asset('/')}}assets/front/images/home-one/hero-thumb1.png" alt="thumb">
            </div>
            <div class="hero-shape1 rotateme">
              <img src="{{asset('/')}}assets/front/images/home-one/hero-shape1.png" alt="shape1">
            </div>
            <div class="hero-arrow-shape">
              <img src="{{asset('/')}}assets/front/images/home-one/hero-arrow.png" alt="arrow">
            </div>
            <div class="hero-dot-shape">
              <img src="{{asset('/')}}assets/front/images/home-one/hero-dot.png" alt="dot">
            </div>
            <div class="hero-shape3 bounce-animate-3">
              <img src="{{asset('/')}}assets/front/images/home-one/hero-shape3.png" alt="shape3">
            </div>
            <div class="hero-autor-box">
              <div class="autor-thumb">
                <img src="{{asset('/')}}assets/front/images/home-one/hero-autor.png" alt="autor">
              </div>
              <div class="hero-autor-content">
                <h3 class="counter">{{ $instructorCount }}</h3>
                <span>+</span>
                <p>Expert Instructor</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  @endif
<!--==================================================-->
<!-- End educate Hero  Area -->
<!--==================================================-->




<!--==================================================-->
<!-- Start educate feature Area-->
<!--==================================================-->
<section class="feature-area style-one">
	<div class="container">
		<div class="row align-items-center section-title-space">
			<div class="col-lg-6">
				<div class="section-sub-title">
					<h6>core features</h6>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="section_title">
					<h1>Interactive Online Learning</h1>
					<h1>Key Features & Benefits</h1>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-xl-4 col-lg-6 col-md-6 col-sm-6">
				<div class="single-feature-box box-1">
					<div class="feature-icon">
						<img src="{{asset('/')}}assets/front/images/home-one/feature-icon1.png" alt="feature-icon">
					</div>
					<div class="feature-content">
						<h4 class="feature-title">Learning Experiences</h4>
						<p class="feature-desc">The ultimate destination for knowledge for
							We are committed to transforming</p>
					</div>
					<div class="educate-hover-box hover-bx"></div>
					<div class="educate-hover-box hover-bx2"></div>
					<div class="educate-hover-box hover-bx3"></div>
					<div class="educate-hover-box hover-bx4"></div>
				</div>
			</div>
			<div class="col-xl-4 col-lg-6 col-md-6 col-sm-6">
				<div class="single-feature-box box-2">
					<div class="feature-icon">
						<img src="{{asset('/')}}assets/front/images/home-one/feature-icon2.png" alt="feature-icon">
					</div>
					<div class="feature-content">
						<h4 class="feature-title">Professional Instructor</h4>
						<p class="feature-desc">The ultimate destination for knowledge for
							We are committed to transforming</p>
					</div>
					<div class="educate-hover-box hover-bx"></div>
					<div class="educate-hover-box hover-bx2"></div>
					<div class="educate-hover-box hover-bx3"></div>
					<div class="educate-hover-box hover-bx4"></div>
				</div>
			</div>
			<div class="col-xl-4 col-lg-6 col-md-6 col-sm-6">
				<div class="single-feature-box box-3">
					<div class="feature-icon">
						<img src="{{asset('/')}}assets/front/images/home-one/feature-icon3.png" alt="feature-icon">
					</div>
					<div class="feature-content">
						<h4 class="feature-title">Moneyback Gaurantee</h4>
						<p class="feature-desc">The ultimate destination for knowledge for
							We are committed to transforming</p>
					</div>
					<div class="educate-hover-box hover-bx"></div>
					<div class="educate-hover-box hover-bx2"></div>
					<div class="educate-hover-box hover-bx3"></div>
					<div class="educate-hover-box hover-bx4"></div>
				</div>
			</div>
		</div>
		<div class="feature-shape1">
			<img src="{{asset('/')}}assets/front/images/home-one/feature-shape1.png" alt="shape">
		</div>
		<div class="feature-shape2 rotateme">
			<img src="{{asset('/')}}assets/front/images/home-one/feature-shape2.png" alt="shape2">
		</div>
	</div>
</section>
<!--==================================================-->
<!-- End educate feature Area-->
<!--==================================================-->





<!--==================================================-->
<!-- Start educate About Area style-one -->
<!--==================================================-->
<section class="about-area style-one">
	<div class="container">
		<div class="row">
			<div class="col-xl-6 col-lg-12">
				<div class="about-thumb-wrapper">
					<div class="about-thumb">
						<img src="{{asset('/')}}assets/front/images/home-one/about-thumb1.png" alt="thumb">
					</div>
					<div class="about-thumb-shape1 bounce-animate-3">
						<img src="{{asset('/')}}assets/front/images/home-one/about-shape1.png" alt="shape1">
					</div>
					<div class="about-thumb-shape2 rotateme">
						<img src="{{asset('/')}}assets/front/images/home-one/about-shape2.png" alt="shape2">
					</div>
					<div class="about-thumb-shape3">
						<img src="{{asset('/')}}assets/front/images/home-one/about-shape3.png" alt="shape3">
					</div>
				</div>
			</div>	
			<div class="col-xl-6 col-lg-12">
				<div class="about_content">
					<!-- section title -->
					<div class="section-sub-title">
						<h6>ABOUT US</h6>
					</div>
					<div class="section_title">
						<h1>Who We Are – Introduction to</h1>
						<h1>Educate Online Platform</h1>
					</div>
					<div class="section-title-desc">
						<p>Educate the ultimate destination for knowledge seekers and educators alike. 
							We are committed to transforming special education impact global channels 
							without standards compliant systems</p>
					</div>
					<div class="row">
						<div class="col-lg-6">
							<div class="about-item-list">
								<span><img src="{{asset('/')}}assets/front/images/home-one/about-icon.png" alt="icon">Innovative Learning System</span>
							</div>
						</div>
						<div class="col-lg-6">
							<div class="about-item-list">
								<span><img src="{{asset('/')}}assets/front/images/home-one/about-icon.png" alt="icon">Worldwide Intelligent Learner</span>
							</div>
						</div>
					</div>
					<div class="row about-border">
						<div class="col-lg-6">
							<div class="about-item-box">
								<div class="about-item-count">
								<h3 class="counter">{{ $instructorCount }}</h3>
								<span>+</span>
								</div>
								<div class="about-item-desc">
									<p>Expert and Professional
										all Instructor</p>
								</div>	
							</div>
						</div>
						<div class="col-lg-6">
							<div class="about-item-box two">
								<div class="about-iteam-count">
								<h3 class="counter">{{ $studentCount }}</h3>
								<span>+</span>
								</div>
								<div class="about-item-desc last">
									<p>Enrolled Students all<br>
										Over the World</p>
								</div>	
							</div>
						</div>
					</div>
					<div class="about-btn">
						<a href="about.html">more about<i class="flaticon flaticon-right-arrow"></i></a>
					</div>
				</div>
			</div>			
		</div>
		<div class="about-shape4">
			<img src="{{asset('/')}}assets/front/images/home-one/about-shape4.png" alt="shape4">
		</div>
		<div class="about-shape5">
			<img src="{{asset('/')}}assets/front/images/home-one/about-shape5.png" alt="shape5">
		</div>
	</div>
</section>
<!--==================================================-->
<!-- End educate About Area -->
<!--==================================================-->





<!--==================================================-->
<!-- Start educate Marquee Area-->
<!--==================================================-->
<div class="marquee-section">
	<div class="container-fluid">
		<div class="row">
			<div class="col-lg-12">
				<div class="marquee">
					<div class="marquee-block">
						<h3><span><img src="{{asset('/')}}assets/front/images/home-one/marquee-icon.png" alt="icon"></span>learning innovation</h3>
						<h3><span><img src="{{asset('/')}}assets/front/images/home-one/marquee-icon.png" alt="icon"></span>worldwide learners</h3>
						<h3><span><img src="{{asset('/')}}assets/front/images/home-one/marquee-icon.png" alt="icon"></span>unique knowledge</h3>
						<h3><span><img src="{{asset('/')}}assets/front/images/home-one/marquee-icon.png" alt="icon"></span>dream today</h3>
					</div>
					<div class="marquee-block">
						<h3><span><img src="{{asset('/')}}assets/front/images/home-one/marquee-icon.png" alt="icon"></span>learning innovation</h3>
						<h3><span><img src="{{asset('/')}}assets/front/images/home-one/marquee-icon.png" alt="icon"></span>worldwide learners</h3>
						<h3><span><img src="{{asset('/')}}assets/front/images/home-one/marquee-icon.png" alt="icon"></span>unique knowledge</h3>
						<h3><span><img src="{{asset('/')}}assets/front/images/home-one/marquee-icon.png" alt="icon"></span>dream today</h3>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!--==================================================-->
<!-- End educate Marquee Area-->
<!--==================================================-->




<!--==================================================-->
<!-- Start educate case study Area style-one -->
<!--==================================================-->
<div class="case-study-area style-one">
	<div class="container">
		<div class="row align-items-center section-title-space">
			<div class="col-lg-6">
				<div class="section-sub-title">
					<h6>OUR COURSES</h6>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="section_title">
					<h1>Our Courses – Comprehensive</h1>
					<h1>Available all programs</h1>
				</div>
			</div>
		</div>
		<div class="row case-study-bg">
			<div class="col-lg-12 col-sm-12">
				<div class="case_study_nav">
					<div class="case_study_menu">
						<ul class="menu-filtering">
							<li data-filter="*" class="current_menu_item">All Categories</li>
							@foreach($categories as $category)
							<li data-filter=".{{ Str::slug($category->name) }}">{{ $category->name }}</li>
							@endforeach
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="container">
		<!-- row2 -->
		<div class="row image_load">
			@forelse($featuredCourses as $index => $course)
			<div class="col-xl-4 col-lg-6 col-md-6 grid-item {{ Str::slug($course->category->name ?? '') }}">
				<div class="case-study-single-box {{ $index % 6 == 1 ? 'box-2' : ($index % 6 == 2 ? 'box-3' : ($index % 6 == 3 ? 'box-4' : ($index % 6 == 4 ? 'box-5' : ($index % 6 == 5 ? 'box-6' : '')))) }}">
					<div class="case-study-thumb">
						@if($course->feature_image)
						<img src="{{asset('assets/images/course/'.$course->feature_image)}}" alt="{{$course->name}}">
						@else
						<img src="{{asset('/')}}assets/front/images/home-one/case-thumb1.jpg" alt="{{$course->name}}">
						@endif
						<div class="case-meta-top">
							<span>${{$course->price ?? 'Free'}}</span>
						</div>
					</div>
					<div class="case-study-content">
						<h5>{{$course->category->name ?? 'General'}}</h5>
						<h4><a href="{{route('front.course_detail', $course->slug)}}">{{$course->name}}</a></h4>
						<div class="case-rating">
							<ul>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-classic fa-solid fa-star-half-stroke fa-fw"></i></li>
							</ul>
							<div class="case-rating-num">
								<span>(4.5/3 Ratings)</span>
							</div>
						</div>
						<div class="case-autor-box">
							<div class="case-autor-img">
								@if($course->instructor && $course->instructor->avatar)
								<img src="{{asset('assets/images/users/'.$course->instructor->avatar)}}" alt="{{$course->instructor->name}}">
								@else
								<img src="{{asset('/')}}assets/front/images/home-one/case-autor.png" alt="Instructor">
								@endif
							</div>
							<div class="case-autor-content">
								<h3>{{$course->instructor->name ?? 'Expert Instructor'}}</h3>
								<p>Instructor</p>
							</div>
						</div>
						<div class="case-course-content">
							<div class="course-lesson">
								<span><i class="fa-regular fa-file-lines"></i> {{$course->lessions ?? 0}} Lessons</span>
							</div>
							<div class="course-student">
								<span><i class="fa-regular fa-user"></i> {{$course->enroll_students ?? 0}} Students</span>
							</div>
						</div>
						<div class="course-btn">
							<a href="{{route('front.course_detail', $course->slug)}}">ENROL NOW<i class="flaticon flaticon-right-arrow"></i></a>
						</div>
					</div>
				</div>
			</div>
			@empty
			<div class="col-12">
				<div class="text-center py-5">
					<h4>No Featured Courses Available</h4>
					<p>Check back soon for exciting new courses!</p>
				</div>
			</div>
			@endforelse
			<div class="col-xl-4 col-lg-6 col-md-6 grid-item Business Finance Wordpress">
				<div class="case-study-single-box box-2">
					<div class="case-study-thumb">
						<img src="{{asset('/')}}assets/front/images/home-one/case-thumb2.jpg" alt="thumb">
						<div class="case-meta-top">
							<span>Free</span>
						</div>
					</div>
					<div class="case-study-content">
						<h5>Networking</h5>
						<h4><a href="course.html">Fundamentals of Network
							And Domains</a></h4>
						<div class="case-rating">
							<ul>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-classic fa-solid fa-star-half-stroke fa-fw"></i></li>
							</ul>
							<div class="case-rating-num">
								<span>(4.5/3 Ratings)</span>
							</div>
						</div>
						<div class="case-autor-box">
							<div class="case-autor-img">
								<img src="{{asset('/')}}assets/front/images/home-one/case-autor2.png" alt="autor">
							</div>
							<div class="case-autor-content">
								<h3>David Watson</h3>
								<p>Instractor</p>
							</div>
						</div>
						<div class="case-course-content">
							<div class="course-lesson">
								<span><i class="fa-regular fa-file-lines"></i> 16 Leasons</span>
							</div>
							<div class="course-student">
								<span><i class="fa-regular fa-user"></i> 1500 Students</span>
							</div>
						</div>
						<div class="course-btn">
							<a href="course.html">ENROL NOW<i class="flaticon flaticon-right-arrow"></i></a>
						</div>
					</div>
				</div>
			</div>
			<div class="col-xl-4 col-lg-6 col-md-6 grid-item Networking Designing Business">
				<div class="case-study-single-box box-3">
					<div class="case-study-thumb">
						<img src="{{asset('/')}}assets/front/images/home-one/case-thumb3.jpg" alt="thumb">
						<div class="case-meta-top">
							<span>$35</span>
						</div>
					</div>
					<div class="case-study-content">
						<h5>Designing</h5>
						<h4><a href="course.html">Creative Graphic Design 
							with Adobe Suite</a></h4>
						<div class="case-rating">
							<ul>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-classic fa-solid fa-star-half-stroke fa-fw"></i></li>
							</ul>
							<div class="case-rating-num">
								<span>(4.5/3 Ratings)</span>
							</div>
						</div>
						<div class="case-autor-box">
							<div class="case-autor-img">
								<img src="{{asset('/')}}assets/front/images/home-one/case-autor3.png" alt="autor">
							</div>
							<div class="case-autor-content">
								<h3>Nelson Mendela</h3>
								<p>Instractor</p>
							</div>
						</div>
						<div class="case-course-content">
							<div class="course-lesson">
								<span><i class="fa-regular fa-file-lines"></i> 15 Leasons</span>
							</div>
							<div class="course-student">
								<span><i class="fa-regular fa-user"></i> 1600 Students</span>
							</div>
						</div>
						<div class="course-btn">
							<a href="course.html">ENROL NOW<i class="flaticon flaticon-right-arrow"></i></a>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="case-shape1">
			<img src="{{asset('/')}}assets/front/images/home-one/case-shape1.png" alt="shape">
		</div>
	</div>
</div>
<!--==================================================-->
	<!--End educate case study Area -->
<!--==================================================-->





<!--==================================================-->
<!-- Start educate why choose Area -->
<!--==================================================-->
<div class="why-choose-area style-one">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-7">
				<div class="choose-content">
					<!-- section title -->
					<div class="section-sub-title">
						<h6>why choose us?</h6>
					</div>
					<div class="section_title">
						<h1>Innovative and effective</h1>
						<h1>learning approaches</h1>
					</div>
					<div class="section-title-desc">
						<p>Educate the ultimate destination for knowledge seekers and educators alike. 
							We are committed to transforming special education impact global channels 
							without standards compliant systems</p>
					</div>
					<div class="choose-item-menu">
						<ul>
							<li><img src="{{asset('/')}}assets/front/images/home-one/choose-icon1.png" alt="icon">Course Management</li>
							<li><img src="{{asset('/')}}assets/front/images/home-one/choose-icon2.png" alt="icon">Students Progress Tracking</li>
							<li><img src="{{asset('/')}}assets/front/images/home-one/choose-icon3.png" alt="icon">Interactive Live Class</li>
							<li><img src="{{asset('/')}}assets/front/images/home-one/choose-icon4.png" alt="icon">Quiz and Assignments</li>
						</ul>
					</div>
					<p class="choose-suport-des"><img src="{{asset('/')}}assets/front/images/home-one/top-star.png" alt="star">24/7 Hrs Ready to our support team</p>
					<div class="choose-btn">
						<a href="choose.html">GET STARTED<i class="flaticon flaticon-right-arrow"></i></a>
					</div>
				</div>
			</div>
			<div class="col-lg-5">
				<div class="choose-thumb">
					<img src="{{asset('/')}}assets/front/images/home-one/choose-thumb1.png" alt="thumb">
					<div class="choose-skill-box">
						<div class="choose-skill-icon">
							<img src="{{asset('/')}}assets/front/images/home-one/choose-rat-icon.png" alt="rat">
						</div>
						<div class="choose-skill-content">
							<h3 class="counter">26</h3>
							<span>+</span>
							<p>Years of Experiences</p>
						</div>
					</div>
					<div class="choose-shape-dot">
						<img src="{{asset('/')}}assets/front/images/home-one/choose-dot.png" alt="dot-shape">
					</div>
					<div class="choose-shape-star">
						<img src="{{asset('/')}}assets/front/images/home-one/choose-star.png" alt="star-shape">
					</div>
				</div>
			</div>
		</div>
		<div class="choose-shape1">
			<img src="{{asset('/')}}assets/front/images/home-one/choose-shape1.png" alt="shape">
		</div>
		<div class="choose-shape2">
			<img src="{{asset('/')}}assets/front/images/home-one/choose-circle.png" alt="shape">
		</div>
	</div>
</div>

<!--==================================================-->
<!-- Start educate why choose Area -->
<!--==================================================-->






<!--==================================================-->
<!-- Start educate course design offer Area -->
<!--==================================================-->
<div class="course-design-offer-area style-one">
	<div class="container">
		<div class="row">
			<div class="col-lg-6">
				<div class="course-design-thumb">
					<img src="{{asset('/')}}assets/front/images/home-one/offer-video.png" alt="thumb">
					<div class="course-video-icon">	
						<a class="video-vemo-icon venobox vbox-item" data-vbtype="youtube" data-autoplay="true" href="https://www.youtube.com/watch?v=Wx48y_fOfiY"><i class="fa-classic fa-solid fa-play fa-fw"></i></a>
					</div>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="single-course-offer-box">
					<div class="course-offer-content">
						<h6>Designing</h6>
						<h4>Creative Graphic Design</h4>
						<h4>With Adobe Suite</h4>
						<div class="offer-rating">
							<ul>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-classic fa-solid fa-star-half-stroke fa-fw"></i></li>
							</ul>
							<div class="offer-rating-rate">
								<span>(4.5/3 Ratings)</span>
							</div>
							<div class="course-offer-price">
								<span>$35 <del>$60</del></span>
							</div>
						</div>
						<div class="course-offer-btn">
							<a href="course-details.html">ENROL NOW<i class="flaticon flaticon-right-arrow"></i></a>
						</div>
						<div class="course-offer-discount">
							<h5>10%</h5>
							<span>off</span>
						</div>
					</div>
					<div class="offer-thumb">
						<img src="{{asset('/')}}assets/front/images/home-one/offer-thumb.png" alt="thumb">
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!--==================================================-->
<!-- end educate course design offer Area -->
<!--==================================================-->




<!--==================================================-->
<!-- Start educate team Area -->
<!--==================================================-->
<div class="team-area style-one">
	<div class="container">
		<div class="row section-title-space">
			<div class="col-lg-6">
				<div class="section-sub-title">
					<h6>INSTRUCTOR</h6>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="section_title">
					<h1>Introducing the Educators and</h1>
					<h1>Professional Instructor</h1>
				</div>
			</div>
		</div>
		<div class="row">
			@forelse($featuredInstructors as $index => $instructor)
			<div class="col-xl-3 col-lg-6 col-md-6">
				<div class="single-team-box box-{{ ($index % 4) + 1 }}">
					<div class="team-thumb">
						@if($instructor->avatar)
						<img src="{{asset('assets/images/users/'.$instructor->avatar)}}" alt="{{$instructor->name}}">
						@else
						<img src="{{asset('/')}}assets/front/images/home-one/team-thumb{{ ($index % 4) + 1 }}.png" alt="{{$instructor->name}}">
						@endif
						<div class="team-social-icon">
							<div class="team-social">
								<ul>
									<li class="team-icon-1"><a href="#"><i class="fab fa-facebook-f"></i></a></li>
									<li class="team-icon-2"><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
									<li class="team-icon-3"><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
								</ul>
							</div>
						</div>
					</div>
					<div class="team-content">
						<div class="team-title">
							<h3><a href="#">{{$instructor->name}}</a></h3>
						</div>
						<div class="team-sub-title">
							<h5>Expert Instructor</h5>
						</div>
						<div class="team-ratting">
							<ul>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-classic fa-solid fa-star-half-stroke fa-fw"></i></li>
							</ul>
						</div>
						<div class="team-rating-rate">
							<span>(4.8)</span>
						</div>
					</div>
				</div>
			</div>
			@empty
			<div class="col-xl-3 col-lg-6 col-md-6">
				<div class="single-team-box box-1">
					<div class="team-thumb">
						<img src="{{asset('/')}}assets/front/images/home-one/team-thumb1.png" alt="thumb">
						<div class="team-social-icon">
							<div class="team-social">
								<ul>
									<li class="team-icon-1"><a href="#"><i class="fab fa-facebook-f"></i></a></li>
									<li class="team-icon-2"><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
									<li class="team-icon-3"><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
								</ul>
							</div>
						</div>
					</div>
					<div class="team-content">
						<div class="team-title">
							<h3><a href="#">John D. Alexon</a></h3>
						</div>
						<div class="team-sub-title">
							<h5>UI/UX Designer</h5>
						</div>
						<div class="team-ratting">
							<ul>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-classic fa-solid fa-star-half-stroke fa-fw"></i></li>
							</ul>
						</div>
						<div class="team-rating-rate">
							<span>(4.5)</span>
						</div>
					</div>
				</div>
			</div>
			<div class="col-xl-3 col-lg-6 col-md-6">
				<div class="single-team-box box-2">
					<div class="team-thumb">
						<img src="{{asset('/')}}assets/front/images/home-one/team-thumb2.png" alt="thumb">
						<div class="team-social-icon">
							<div class="team-social">
								<ul>
									<li class="team-icon-1"><a href="#"><i class="fab fa-facebook-f"></i></a></li>
									<li class="team-icon-2"><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
									<li class="team-icon-3"><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
								</ul>
							</div>
						</div>
					</div>
					<div class="team-content">
						<div class="team-title">
							<h3><a href="#">Anjelina Watson</a></h3>
						</div>
						<div class="team-sub-title">
							<h5>Finance Specialist</h5>
						</div>
						<div class="team-ratting">
							<ul>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-classic fa-solid fa-star-half-stroke fa-fw"></i></li>
							</ul>
						</div>
						<div class="team-rating-rate">
							<span>(4.5)</span>
						</div>
					</div>
				</div>
			</div>
			<div class="col-xl-3 col-lg-6 col-md-6">
				<div class="single-team-box box-3">
					<div class="team-thumb">
						<img src="{{asset('/')}}assets/front/images/home-one/team-thumb3.png" alt="thumb">
						<div class="team-social-icon">
							<div class="team-social">
								<ul>
									<li class="team-icon-1"><a href="#"><i class="fab fa-facebook-f"></i></a></li>
									<li class="team-icon-2"><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
									<li class="team-icon-3"><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
								</ul>
							</div>
						</div>
					</div>
					<div class="team-content">
						<div class="team-title">
							<h3><a href="#">John D. Alexon</a></h3>
						</div>
						<div class="team-sub-title">
							<h5>UI/UX Designer</h5>
						</div>
						<div class="team-ratting">
							<ul>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-classic fa-solid fa-star-half-stroke fa-fw"></i></li>
							</ul>
						</div>
						<div class="team-rating-rate">
							<span>(4.5)</span>
						</div>
					</div>
				</div>
			</div>
			<div class="col-xl-3 col-lg-6 col-md-6">
				<div class="single-team-box box-4">
					<div class="team-thumb">
						<img src="{{asset('/')}}assets/front/images/home-one/team-thumb4.png" alt="thumb">
						<div class="team-social-icon">
							<div class="team-social">
								<ul>
									<li class="team-icon-1"><a href="#"><i class="fab fa-facebook-f"></i></a></li>
									<li class="team-icon-2"><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
									<li class="team-icon-3"><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
								</ul>
							</div>
						</div>
					</div>
					<div class="team-content">
						<div class="team-title">
							<h3><a href="#">David X. Watson</a></h3>
						</div>
						<div class="team-sub-title">
							<h5>WP Developer</h5>
						</div>
						<div class="team-ratting">
							<ul>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-solid fa-star"></i></li>
								<li><i class="fa-classic fa-solid fa-star-half-stroke fa-fw"></i></li>
							</ul>
						</div>
						<div class="team-rating-rate">
							<span>(4.5)</span>
						</div>
					</div>
				</div>
			</div>
			@endforelse
		</div>
		<div class="team-shape1">
			<img src="{{asset('/')}}assets/front/images/home-one/team-shape1.png" alt="shape1">
		</div>
		<div class="team-shape2">
			<img src="{{asset('/')}}assets/front/images/home-one/team-shape2.png" alt="shape2">
		</div>
	</div>
</div>


<!--==================================================-->
<!-- end educate team Area -->
<!--==================================================-->





<!--==================================================-->
<!-- Start educate testimonial Area -->
<!--==================================================-->
<div class="testimonial-area style-one">
	<div class="container">
		<div class="row section-title-space align-items-center">
			<div class="col-lg-6">
				<div class="section-sub-title">
					<h6>TESTIMONIALS</h6>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="section_title">
					<h1>Real Experiences From Our</h1>
					<h1>Dedicated Learners</h1>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-6">
				<div class="testi-thumb-wrapper">
					<div class="testimonial-thumb">
						<img src="{{asset('/')}}assets/front/images/home-one/testi-thumb.png" alt="thumb">
					</div>
					<div class="testi-dot-shape">
						<img src="{{asset('/')}}assets/front/images/home-one/testi-dot.png" alt="dot">
					</div>
					<div class="testi-map-shape">
						<img src="{{asset('/')}}assets/front/images/home-one/testi-map.png" alt="map">
					</div>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="row">
					<div class="testi-list owl-carousel">
						<div class="col-lg-12">
							<div class="testi-box">
								<div class="single-testi-box">
									<div class="testi-quote">
										<img src="{{asset('/')}}assets/front/images/home-one/testi-quote.png" alt="quote">
									</div>
									<div class="testi-title">
										<h3>Impresive Learning!</h3>
									</div>
									<div class="testi-desc">
										<p>Educate the ultimate destination for knowledge seekers and 
											educators we are committed to transforming special education 
											impact global channels  without standards compliant systems
											attractive learning opinions.</p>
									</div>
									<div class="testi-ratting">
										<ul>
											<li><i class="fa-solid fa-star"></i></li>
											<li><i class="fa-solid fa-star"></i></li>
											<li><i class="fa-solid fa-star"></i></li>
											<li><i class="fa-solid fa-star"></i></li>
											<li><i class="fa-classic fa-solid fa-star-half-stroke fa-fw"></i></li>
										</ul>
									</div>
								</div>
								<div class="testi-autor-box">
									<div class="testi-autor">
										<img src="{{asset('/')}}assets/front/images/home-one/testi-autor1.png" alt="autor">
									</div>
									<div class="testi-autor-content">
										<h5 class="autor-title">Sonia Sara</h5>
										<p class="autor-desi">Students</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg-12">
							<div class="testi-box">
								<div class="single-testi-box">
									<div class="testi-quote">
										<img src="{{asset('/')}}assets/front/images/home-one/testi-quote.png" alt="quote">
									</div>
									<div class="testi-title">
										<h3>Impresive Learning!</h3>
									</div>
									<div class="testi-desc">
										<p>Educate the ultimate destination for knowledge seekers and 
											educators we are committed to transforming special education 
											impact global channels  without standards compliant systems
											attractive learning opinions.</p>
									</div>
									<div class="testi-ratting">
										<ul>
											<li><i class="fa-solid fa-star"></i></li>
											<li><i class="fa-solid fa-star"></i></li>
											<li><i class="fa-solid fa-star"></i></li>
											<li><i class="fa-solid fa-star"></i></li>
											<li><i class="fa-classic fa-solid fa-star-half-stroke fa-fw"></i></li>
										</ul>
									</div>
								</div>
								<div class="testi-autor-box">
									<div class="testi-autor">
										<img src="{{asset('/')}}assets/front/images/home-one/testi-autor3.png" alt="autor">
									</div>
									<div class="testi-autor-content">
										<h5 class="autor-title">Nur Islam</h5>
										<p class="autor-desi">Students</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg-12">
							<div class="testi-box">
								<div class="single-testi-box">
									<div class="testi-quote">
										<img src="{{asset('/')}}assets/front/images/home-one/testi-quote.png" alt="quote">
									</div>
									<div class="testi-title">
										<h3>Impresive Learning!</h3>
									</div>
									<div class="testi-desc">
										<p>Educate the ultimate destination for knowledge seekers and 
											educators we are committed to transforming special education 
											impact global channels  without standards compliant systems
											attractive learning opinions.</p>
									</div>
									<div class="testi-ratting">
										<ul>
											<li><i class="fa-solid fa-star"></i></li>
											<li><i class="fa-solid fa-star"></i></li>
											<li><i class="fa-solid fa-star"></i></li>
											<li><i class="fa-solid fa-star"></i></li>
											<li><i class="fa-classic fa-solid fa-star-half-stroke fa-fw"></i></li>
										</ul>
									</div>
								</div>
								<div class="testi-autor-box">
									<div class="testi-autor">
										<img src="{{asset('/')}}assets/front/images/home-one/testi-autor4.png" alt="autor">
									</div>
									<div class="testi-autor-content">
										<h5 class="autor-title">Saifur Rahman</h5>
										<p class="autor-desi">Students</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!--==================================================-->
<!-- end educate testimonial Area -->
<!--==================================================-->




<!--==================================================-->
<!-- Start educate call to action Area -->
<!--==================================================-->
<div class="call-to-action style-one">
	<div class="container">
		<div class="row align-items-center call-to-bg">
			<div class="col-xl-5 col-lg-4">
				<div class="call-to-title">
					<h3>Learn Anytime, Anywhere</h3>
					<h3>Start Your Free Trial!</h3>
				</div>
			</div>
			<div class="col-xl-4 col-lg-4">
				<div class="call-to-wrapper">
					<div class="call-to-box">
						<div class="call-to-icon">
							<img src="{{asset('/')}}assets/front/images/home-one/call-icon.png" alt="icon">
						</div>
						<div class="call-to-content">
							<h6>Call Anytime</h6>
							<h4>+123 (4567) 890</h4>
						</div>
					</div>
					<div class="call-to-arrow">
						<img src="{{asset('/')}}assets/front/images/home-one/call-arrow.png" alt="arrow">
					</div>
				</div>
			</div>
			<div class="col-xl-3 col-lg-4">
				<div class="call-logo-box">
					<div class="call-to-logo">
						<img src="{{asset('/')}}assets/front/images/home-one/call-logo.png" alt="logo">
					</div>
					<div class="call-rating">
						<p><span>890+</span> Trustpilot 4.9 Ratings</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


<!--==================================================-->
<!-- end educate call to action Area -->
<!--==================================================-->





<!--==================================================-->
<!-- start educate blog Area -->
<!--==================================================-->
<div class="blog-area style-one">
	<div class="container">
		<div class="row section-title-space">
			<div class="col-lg-6">
				<div class="section-sub-title">
					<h6>LATEST BLOG</h6>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="section_title">
					<h1>Read the Latest Insights and</h1>
					<h1>Updates Educate Blog</h1>
				</div>
			</div>
		</div>
		<div class="row">
			@forelse($recentBlogs as $index => $blog)
			<div class="col-xl-4 col-lg-6 col-md-6">
				<div class="single-blog-box {{ $index % 3 == 1 ? 'box-2' : ($index % 3 == 2 ? 'box-3' : 'box-1') }}">
					<div class="single-blog-thumb">
						@if($blog->feature_image)
						<img src="{{asset('assets/images/blog/'.$blog->feature_image)}}" alt="{{$blog->name}}">
						@else
						<img src="{{asset('/')}}assets/front/images/home-one/blog-thumb1.png" alt="{{$blog->name}}">
						@endif
						<div class="blog-meta-top">
							<span>{{date('d M', strtotime($blog->created_at))}}</span>
						</div>
					</div>
					<div class="blog-content">
						<div class="blog-author">
							@if($blog->author && $blog->author->avatar)
							<h4><img src="{{asset('assets/images/users/'.$blog->author->avatar)}}" alt="{{$blog->author->name}}">{{$blog->author->name}}</h4>
							@else
							<h4><img src="{{asset('/')}}assets/front/images/home-one/blog-autor1.png" alt="Author">{{$blog->author->name ?? 'Admin'}}</h4>
							@endif
						</div>
						<div class="blog-title">
							<h3><a href="{{route('front.blog.detail', $blog->slug)}}">{{$blog->name}}</a></h3>
						</div>
						<div class="blog-btn">
							<a href="{{route('front.blog.detail', $blog->slug)}}">Continue Reading <img src="{{asset('/')}}assets/front/images/home-one/blog-icon1.png" alt="icon"></a>
						</div>
					</div>
				</div>
			</div>
			@empty
			<div class="col-12">
				<div class="text-center py-5">
					<h4>No Blog Posts Available</h4>
					<p>Check back soon for exciting new blog posts!</p>
				</div>
			</div>
			@endforelse
		</div>
	</div>
</div>
<!--==================================================-->
<!-- end educate blog Area -->
<!--==================================================-->







<!--==================================================-->
<!-- start educate brand Area -->
<!--==================================================-->
<div class="brand-area style-one">
	<div class="container">
		<div class="row">
			<div class="col-lg-5">
				<div class="section-sub-title">
					<h6>our partners</h6>
				</div>
				<div class="section_title">
					<h1>Our Trusted Partners</h1>
				</div>
			</div>
			<div class="col-lg-7">
				<div class="brand-list owl-carousel">
					@forelse($partners as $partner)
					<div class="col-lg-12">
						<div class="single-brand-box">
							<div class="brand-thumb">
								@if($partner->logo)
								<img src="{{asset('assets/images/partners/'.$partner->logo)}}" alt="{{$partner->name}}">
								@else
								<img src="{{asset('/')}}assets/front/images/home-one/brand-img1.png" alt="{{$partner->name}}">
								@endif
							</div>
						</div>
					</div>
					@empty
					<div class="col-lg-12">
						<div class="single-brand-box">
							<div class="brand-thumb">
								<img src="{{asset('/')}}assets/front/images/home-one/brand-img1.png" alt="Partner">
							</div>
						</div>
					</div>
					<div class="col-lg-12">
						<div class="single-brand-box">
							<div class="brand-thumb">
								<img src="{{asset('/')}}assets/front/images/home-one/brand-img2.png" alt="Partner">
							</div>
						</div>
					</div>
					<div class="col-lg-12">
						<div class="single-brand-box">
							<div class="brand-thumb">
								<img src="{{asset('/')}}assets/front/images/home-one/brand-img3.png" alt="Partner">
							</div>
						</div>
					</div>
					@endforelse
				</div>
			</div>
		</div>
		<div class="brand-arrow-shape">
			<img src="{{asset('/')}}assets/front/images/home-one/brand-arrow.png" alt="arrow">
		</div>
		<div class="brand-star-shape">
			<img src="{{asset('/')}}assets/front/images/home-one/brand-star.png" alt="star">
		</div>
		<div class="brand-line-shape">
			<img src="{{asset('/')}}assets/front/images/home-one/brand-line.png" alt="line">
		</div>
	</div>
</div>

<!--==================================================-->
<!-- end educate brand Area -->
<!--==================================================-->



@endsection



@push('scripts')

@endpush