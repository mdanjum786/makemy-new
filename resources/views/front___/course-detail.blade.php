@extends('front.layouts.front-layouts')
@section('content')
<style>
.course-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 10;
}

.course-badge .badge {
    font-size: 0.8rem;
    padding: 0.5rem 0.75rem;
}

.event-sidebar-thumb {
    position: relative;
}

.course-card {
    border: 1px solid #e9ecef;
    border-radius: 8px;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.course-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.course-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.course-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.course-title a {
    color: #333;
    transition: color 0.3s ease;
}

.course-title a:hover {
    color: #007bff;
}

/* Curriculum Styles */
.curriculum-number {
    background: #007bff;
    color: white;
    border-radius: 50%;
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-right: 10px;
    font-size: 14px;
    font-weight: bold;
}

.curriculum-item .card {
    border: 1px solid #e9ecef;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.curriculum-item .card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.curriculum-item .card-header {
    background: #f8f9fa;
    border-bottom: 1px solid #e9ecef;
}

.curriculum-item .card-header h5 {
    color: #333;
    font-size: 16px;
    margin: 0;
}

.related-courses-area {
    background-color: #f8f9fa;
}

.section-title h2 {
    color: #333;
    font-weight: 600;
    margin-bottom: 1rem;
}

.section-title p {
    color: #6c757d;
    font-size: 1.1rem;
}

.stats-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.stat-item {
    background: #f8f9fa;
    transition: all 0.3s ease;
}

.stat-item:hover {
    background: #e9ecef;
    transform: translateY(-2px);
}

.stat-number {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

.stat-label {
    font-size: 0.9rem;
}

.gallery-item {
    transition: all 0.3s ease;
    cursor: pointer;
}

.gallery-item:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.gallery-item img {
    border: 2px solid transparent;
    transition: border-color 0.3s ease;
}

.gallery-item:hover img {
    border-color: #007bff;
}
</style>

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
							<a href="index-2.html"><img src="assets/images/home-one/footer-logo.png" alt="logo"></a>
						</div>
						<div class="content-box">
							<h2>About Us</h2>
							<p class="text">The argument in favor of using filler text goes something like this: If
								if you use real content in the Consulting Process, anytime you reach a review point
								you’ll end up reviewing and negotiating the content itself and not the design.</p>
							<a href="index-8.html" class="theme-btn btn-style-two"><span>Consultation</span> <i class="fas fa-heart"></i></a>
						</div>
						<div class="contact-info">
							<h2>Contact Info</h2>
							<ul class="list-style-one">
								<li><span class="icon flaticon-email"></span>Street No 14, Block C Sector 81 Noida U.P 201305</li>
								<li><span> <i class="bi bi-telephone-inbound"></i> </span>+91 9205161617</li>
								<li><span><i class="bi bi-geo-alt"></i></span>info.makemycarrier@gmail.com</li>
								 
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


<div class="breadcumb-area two d-flex">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-12">
				<div class="breadcumb-content">
					<div class="breadcumb-title">
						<h4>Course Details</h4>
					</div>
					<ul>
						<li><a href="{{ route('home') }}">Home <span><i class="fa-solid fa-arrow-right-long"></i></span></a></li>
						<li><a href="{{ route('front.course.list') }}">Courses <span><i class="fa-solid fa-arrow-right-long"></i></span></a></li>
						<li>{{ $course->name }}</li>
					</ul>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-xl-6 col-lg-8">
				<div class="row breadcumb-autor">
					<div class="col-lg-4 col-md-4">
						<div class="breadcumb-autor-box">
							<div class="breadcumb-autor">
								<img src="{{ asset('assets/images/inner-img/breadcumb-autor.png') }}" alt="instructor">
							</div>
							<div class="breadcumb-autor-content">
								<h5>Expert Instructor</h5>
								<p>Professional</p>
							</div>
						</div>
					</div>
					<div class="col-lg-4 col-md-4">
						<div class="breadcumb-category">
							<span>Course Category</span>
							<h6>{{ $course->category->name ?? 'General' }}</h6>
						</div>
					</div>
					<div class="col-lg-4 col-md-4">
						<div class="breadcumb-ratting">
							<div class="reviews"><span>3 Ratings</span></div>
							<div class="breadcumb-star">
								<ul>
									<li><i class="fa-solid fa-star"></i></li>
									<li><i class="fa-solid fa-star"></i></li>
									<li><i class="fa-solid fa-star"></i></li>
									<li><i class="fa-solid fa-star"></i></li>
									<li><i class="fa-classic fa-solid fa-star-half-stroke fa-fw"></i></li>
								</ul>
							</div>
							<div class="breadcumb-ratting-num">
								<span>(4.5)</span>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-xl-6 col-lg-4"></div>
		</div>
		<div class="bread-dot">
			<img src="assets/images/inner-img/bread-dot.png" alt="dot">
		</div>
	</div>
</div>
<!-- end -->
<section class="course-details-area style-inner">
	<div class="container">
		<div class="row">
			<div class="col-xxl-8 col-xl-8 col-lg-7 col-md-12">
				<div class="course-details-content">
					<div class="course-details-heading">
						<h2 class="course-details-title">Course Overview</h2>
					</div>
					<div class="course-details-content">
						{!! $course->description !!}
					</div>
					<div class="course-details-content">
						<h3 class="course-details-content-title">What you’ll Learn?</h3>
						<div class="course-post-details-list">
							<ul>
								<li><img src="assets/images/inner-img/learn-icon.png" alt="icon">Covering essential topics like entrepreneurship, marketing</li>
								<li><img src="assets/images/inner-img/learn-icon.png" alt="icon">Regular live sessions with industry professionals for real-time learning.</li>
								<li><img src="assets/images/inner-img/learn-icon.png" alt="icon">Interactive tests to reinforce knowledge and track progress.</li>
								<li><img src="assets/images/inner-img/learn-icon.png" alt="icon">Learning from successful business models and failures.</li>
								<li><img src="assets/images/inner-img/learn-icon.png" alt="icon">A recognized certificate to boost credibility.</li>
							</ul>
							<div class="course-details-list-desc">
								<p>Educate the ultimate destination for knowledge seekers and educators alike distinctively restore installed
									We are committed to transforming special education impact global</p>
							</div>
						</div>
					</div>
				</div>
				<!-- Start Accordion -->
				<div class="accordion-title">
					<h2>Course Curriculum</h2>
				</div>
				@if($course->activeCurriculums && count($course->activeCurriculums) > 0)
				<div class="tab_container">
					<div id="tab1" class="tab_content">
						<ul class="accordion">
							@foreach($course->activeCurriculums as $index => $curriculum)
							<li>
								<a class="{{$index == 0 ? 'active' : ''}}">
									<span>{{$curriculum->title}}</span>
									<i class="bi bi-chevron-right"></i>
								</a>
								@if($curriculum->description)
								<p style="{{$index == 0 ? 'display: block;' : ''}}">
									<span class="title"><i class="fa-solid fa-circle-play"></i>{{$curriculum->description}}</span>
									@if($curriculum->additional_data && isset($curriculum->additional_data['duration']))
									<span class="duration">{{$curriculum->additional_data['duration']}}<i class="fa-regular fa-eye"></i></span>
									@endif
								</p>
								@endif
								@if($curriculum->additional_data)
									@foreach($curriculum->additional_data as $key => $value)
										@if($key != 'duration')
										<p>
											<span class="title"><i class="fa-solid fa-circle-play"></i>{{ucfirst(str_replace('_', ' ', $key))}}: {{$value}}</span>
										</p>
										@endif
									@endforeach
								@endif
							</li>
							@endforeach
						</ul>
					</div>
				</div>
				@else
				<div class="tab_container">
					<div id="tab1" class="tab_content">
						<div class="alert alert-info">
							<p class="mb-0">Course curriculum will be available soon.</p>
						</div>
					</div>
				</div>
				@endif
				<!-- Original static content replaced with dynamic content above -->
				<div class="tab_container" style="display: none;">
					<div id="tab1" class="tab_content">
						<ul class="accordion">
							<li>
								<a class="active"><span> What is the Best Extension for Marketing?</span><i class="bi bi-chevron-right"></i></a>
								<p style="display: block;">
									<span class="title"><i class="fa-solid fa-circle-play"></i>Introduction to Business Innovation</span>
									<span class="duration">01:00:12<i class="fa-regular fa-eye"></i></span>
								</p>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Types of innovation (product, process, business model, etc.)</span>
									<span class="duration">02:30:12<i class="fa-regular fa-eye"></i></span>
								</p>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Case studies of successful business innovations</span>
									<span class="duration">03:40:12<i class="fa-regular fa-eye"></i></span>
								</p>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Brainstorming and ideation techniques</span>
									<span class="duration">04:20:12<i class="fa-regular fa-eye"></i></span>
								</p>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Conducting market analysis and trend</span>
									<span class="duration">05:00:12<i class="fa-regular fa-eye"></i></span>
								</p>
							</li>
							<li>
								<a><span>Market Research &amp; Identifying</span><i class="bi bi-chevron-right"></i></a>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Introduction to Business Innovation</span>
									<span class="duration">01:00:12<i class="fa-regular fa-eye"></i></span>
								</p>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Types of innovation (product, process, business model, etc.)</span>
									<span class="duration">02:30:12<i class="fa-regular fa-eye"></i></span>
								</p>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Case studies of successful business innovations</span>
									<span class="duration">03:40:12<i class="fa-regular fa-eye"></i></span>
								</p>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Brainstorming and ideation techniques</span>
									<span class="duration">04:20:12<i class="fa-regular fa-eye"></i></span>
								</p>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Conducting market analysis and trend</span>
									<span class="duration">05:00:12<i class="fa-regular fa-eye"></i></span>
								</p>
							</li>
							<li>
								<a><span> Business Model Innovation</span><i class="bi bi-chevron-right"></i></a>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Introduction to Business Innovation</span>
									<span class="duration">01:00:12<i class="fa-regular fa-eye"></i></span>
								</p>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Types of innovation (product, process, business model, etc.)</span>
									<span class="duration">02:30:12<i class="fa-regular fa-eye"></i></span>
								</p>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Case studies of successful business innovations</span>
									<span class="duration">03:40:12<i class="fa-regular fa-eye"></i></span>
								</p>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Brainstorming and ideation techniques</span>
									<span class="duration">04:20:12<i class="fa-regular fa-eye"></i></span>
								</p>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Conducting market analysis and trend</span>
									<span class="duration">05:00:12<i class="fa-regular fa-eye"></i></span>
								</p>
							</li>
							<li>
								<a><span>Digital Transformation &amp; Emerging</span><i class="bi bi-chevron-right"></i></a>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Introduction to Business Innovation</span>
									<span class="duration">01:00:12<i class="fa-regular fa-eye"></i></span>
								</p>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Types of innovation (product, process, business model, etc.)</span>
									<span class="duration">02:30:12<i class="fa-regular fa-eye"></i></span>
								</p>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Case studies of successful business innovations</span>
									<span class="duration">03:40:12<i class="fa-regular fa-eye"></i></span>
								</p>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Brainstorming and ideation techniques</span>
									<span class="duration">04:20:12<i class="fa-regular fa-eye"></i></span>
								</p>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Conducting market analysis and trend</span>
									<span class="duration">05:00:12<i class="fa-regular fa-eye"></i></span>
								</p>
							</li>
							<li>
								<a><span>Funding &amp; Scaling Innovation</span><i class="bi bi-chevron-right"></i></a>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Introduction to Business Innovation</span>
									<span class="duration">01:00:12<i class="fa-regular fa-eye"></i></span>
								</p>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Types of innovation (product, process, business model, etc.)</span>
									<span class="duration">02:30:12<i class="fa-regular fa-eye"></i></span>
								</p>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Case studies of successful business innovations</span>
									<span class="duration">03:40:12<i class="fa-regular fa-eye"></i></span>
								</p>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Brainstorming and ideation techniques</span>
									<span class="duration">04:20:12<i class="fa-regular fa-eye"></i></span>
								</p>
								<p>
									<span class="title"><i class="fa-solid fa-circle-play"></i>Conducting market analysis and trend</span>
									<span class="duration">05:00:12<i class="fa-regular fa-eye"></i></span>
								</p>
							</li>
						</ul>
					</div>
				</div>
				<!-- End Accordion -->
				
				<!-- Course Gallery -->
				@if($course->galleries && $course->galleries->count() > 0)
				<div class="course-gallery mt-5">
					<div class="course-details-heading">
						<h2 class="course-details-title">Course Gallery</h2>
					</div>
					<div class="row">
						@foreach($course->galleries as $gallery)
						<div class="col-lg-3 col-md-4 col-sm-6 mb-3">
							<div class="gallery-item">
								<img src="{{ asset('assets/images/gallery/' . $gallery->image) }}" 
									 alt="Course Image" 
									 class="img-fluid rounded" 
									 style="width: 100%; height: 150px; object-fit: cover;">
							</div>
						</div>
						@endforeach
					</div>
				</div>
				@endif
				
				@if($course->instructor)
                <div class="course-details-instructors mt-4">
                    <div class="course-instructors-content d-flex align-items-center">
                        <div class="instructors-thumb me-3">
                            <img src="{{ $course->instructor->avatar ? asset('assets/images/users/' . $course->instructor->avatar) : asset('assets/images/inner-img/breadcumb-autor.png') }}" alt="{{ $course->instructor->name }}" style="width:80px;height:80px;border-radius:50%;object-fit:cover;">
                        </div>
                        <div class="course-instructors-info">
                            <div class="instructors-info">
                                <span class="instructor d-block text-muted">Instructor</span>
                                <h3 class="name h5 mb-1">{{ $course->instructor->name }}</h3>
                            </div>
                            @if($course->instructor->bio)
                            <div class="course-instructors-rating">
                                <p class="mb-0" style="max-width:520px;">{{ Str::limit(strip_tags($course->instructor->bio), 140) }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
				<div class="row align-items-center" style="display:none">
					<div class="col-xl-5 col-lg-12">
						<div class="instructor-ratting-box">
							<div class="ins-rating-box-number">
								<h4>5.00</h4>
							</div>
							<div class="ins-rating-box-icon">
								<ul>
									<li><i class="fa-solid fa-star"></i></li>
									<li><i class="fa-solid fa-star"></i></li>
									<li><i class="fa-solid fa-star"></i></li>
									<li><i class="fa-solid fa-star"></i></li>
									<li><i class="fa-solid fa-star"></i></li>
								</ul>
							</div>
							<p class="rating-box-desc">(Total 16 Ratings)</p>
						</div>
					</div>

					<div class="col-xl-7 col-lg-12">
						<div class="instuctor-review-progress-wrapper">
							<!-- Rating for 5 Stars -->
							<!-- prossess bar -->
							<div class="prossess-ber-plugin">
								<span class="prosses-bar"><i class="fa-solid fa-star"></i>5 Star</span>
								<p class="bd-review-number">(05)</p> 
								<div id="bar1" class="barfiller">
									<div class="tipWrap" style="display: inline;">
										<span class="tip" style="left: 247.617px; transition: left 7s ease-in-out;">90%</span>
									</div>
									<span class="fill" data-percentage="90" style="background: rgb(22, 181, 151); width: 280.617px; transition: width 7s ease-in-out;"></span>
								</div> 
								<span class="prosses-bar"><i class="fa-solid fa-star"></i>4 Star</span>
								<p class="bd-review-number">(04)</p> 
								<div id="bar2" class="barfiller">
									<div class="tipWrap" style="display: inline;">
										<span class="tip" style="left: 216.438px; transition: left 7s ease-in-out;">80%</span>
									</div>
									<span class="fill" data-percentage="80" style="background: rgb(22, 181, 151); width: 249.438px; transition: width 7s ease-in-out;"></span>
								</div>	
								<span class="prosses-bar"><i class="fa-solid fa-star"></i>3 Star</span>
								<p class="bd-review-number">(03)</p> 
								<div id="bar3" class="barfiller">
									<div class="tipWrap" style="display: inline;">
										<span class="tip" style="left: 154.078px; transition: left 7s ease-in-out;">60%</span>
									</div>
									<span class="fill" data-percentage="60" style="background: rgb(22, 181, 151); width: 187.078px; transition: width 7s ease-in-out;"></span>
								</div>	
								<span class="prosses-bar"><i class="fa-solid fa-star"></i>2 Star</span>
								<p class="bd-review-number">(02)</p> 
								<div id="bar4" class="barfiller">
									<div class="tipWrap" style="display: inline;">
										<span class="tip" style="left: 122.898px; transition: left 7s ease-in-out;">50%</span>
									</div>
									<span class="fill" data-percentage="50" style="background: rgb(22, 181, 151); width: 155.899px; transition: width 7s ease-in-out;"></span>
								</div>	
								<span class="prosses-bar"><i class="fa-solid fa-star"></i>1 Star</span>
								<p class="bd-review-number">(01)</p> 
								<div id="bar5" class="barfiller">
									<div class="tipWrap" style="display: inline;">
										<span class="tip" style="left: 91.7188px; transition: left 7s ease-in-out;">40%</span>
									</div>
									<span class="fill" data-percentage="40" style="background: rgb(22, 181, 151); width: 124.719px; transition: width 7s ease-in-out;"></span>
								</div>			
							</div>
						</div>
					</div>
					<div class="course-detalis-reviews">
						<h3 class="course-details-content-title">Student’s Reviews</h3>
						<div class="reviews-postbox-comment">
							<ul>
								<li class="post-comment-box-1">
									<div class="reviews-postbox-comment-box">
										<div class="reviews-postbox-comment-text">
											<div class="reviews-postbox-comment-info">
												<div class="reviews-postbox-comment-autor">
													<img src="assets/images/inner-img/review-autor1.png" alt="image">
												</div>
											</div>
											<div class="reviews-postbox-comment-name">
												<a href="#">John D. Alexon</a>
												<div class="post-rating">
													<a href="#"><i class="fa fa-star"></i></a>
													<a href="#"><i class="fa fa-star"></i></a>
													<a href="#"><i class="fa fa-star"></i></a>
													<a href="#"><i class="fa fa-star"></i></a>
													<a href="#"><i class="fa fa-star"></i></a>
													<a class="post-time" href="#">6 min ago</a>
												</div>
											</div>
										</div>
										<div class="reviews-desc">
											<p>Educate the ultimate destination for knowledge seekers and educators alike distinctively restore
												We are committed to transforming special education</p>
										</div>
									</div>
								</li>
								<li class="post-comment-box-2">
									<div class="reviews-postbox-comment-box">
										<div class="reviews-postbox-comment-text">
											<div class="reviews-postbox-comment-info">
												<div class="reviews-postbox-comment-autor">
													<img src="assets/images/inner-img/review-autor2.png" alt="image">
												</div>
											</div>
											<div class="reviews-postbox-comment-name">
												<a href="#">Anjelina Watson</a>
												<div class="post-rating">
													<a href="#"><i class="fa fa-star"></i></a>
													<a href="#"><i class="fa fa-star"></i></a>
													<a href="#"><i class="fa fa-star"></i></a>
													<a href="#"><i class="fa fa-star"></i></a>
													<a href="#"><i class="fa fa-star"></i></a>
													<a class="post-time" href="#">6 min ago</a>
												</div>
											</div>
										</div>
										<div class="reviews-desc">
											<p>Dramatically implement just in time e-commerce via timely architectures. Objectively formulate 
												bleeding-edge quality vectors and cost effective growth </p>
										</div>
									</div>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
			<div class="col-xxl-4 col-xl-4 col-lg-5 col-md-12">
				<div class="event-sidebar-wrapper">
									<div class="event-sidebar">
					<div class="event-sidebar-thumb">
						<img src="{{ asset('assets/images/course/' . $course->feature_image) }}" alt="{{ $course->name }}">
						@if($course->feature)
						<div class="course-badge">
							<span class="badge bg-warning">Featured</span>
						</div>
						@endif
						@if($course->trending)
						<div class="course-badge">
							<span class="badge bg-danger">Trending</span>
						</div>
						@endif
					</div>
					<div class="event-info">
						<div class="event-info-title">
							<h3>Course Information</h3>
						</div>
					</div>
					<div class="event-info-list">
						<ul>
							<li>
								<div class="label">
									<i class="fa-solid fa-dollar-sign"></i>Price
								</div>
								<span class="value-dollar">
									@if($course->has_discount)
										<del class="text-muted">₹{{ number_format($course->price, 2) }}</del><br>
										<span class="text-success">{{ $course->formatted_price }}</span>
										<span class="badge bg-danger ms-2">{{ $course->discount_percentage }}% OFF</span>
									@else
										{{ $course->formatted_price }}
									@endif
								</span>
							</li>
							<li>
								<div class="label">
									<i class="fa-solid fa-user"></i>Instructor
								</div>
								<span class="value">
									@if($course->instructor)
										{{ $course->instructor->name }}
									@else
										Expert Instructor
									@endif
								</span>
							</li>
							<li>
								<div class="label">
									<i class="fa-solid fa-book"></i> Lessons
								</div>
								<span class="value">{{ $course->lessions ?? 'N/A' }}</span>
							</li>
							<li>
								<div class="label">
									<i class="fa-regular fa-circle-user"></i> Enrolled
								</div>
								<span class="value">{{ $course->enroll_students ?? '0' }} Students</span>
							</li>
							<li>
								<div class="label">
									<i class="fa-regular fa-circle-check"></i>Category
								</div>
								<span class="value">{{ $course->category->name ?? 'General' }}</span>
							</li>
							<li>
								<div class="label">
									<i class="fa-solid fa-globe"></i>Status
								</div>
								<span class="value">
									@if($course->status)
										<span class="badge bg-success">Active</span>
									@else
										<span class="badge bg-secondary">Inactive</span>
									@endif
								</span>
							</li>
						</ul>
					</div>
										<div class="event-info-btn">
						<a href="#" class="btn btn-primary btn-lg w-100">Enroll Now<i class="flaticon flaticon-right-arrow"></i></a>
					</div>
					
					<!-- Course Statistics -->
					<div class="course-stats mt-4">
						<div class="stats-title mb-3">
							<h5>Course Statistics</h5>
						</div>
						<div class="stats-grid">
							<div class="stat-item text-center p-3 border rounded">
								<div class="stat-number text-primary fw-bold">{{ $course->lessions ?? '0' }}</div>
								<div class="stat-label text-muted">Lessons</div>
							</div>
							<div class="stat-item text-center p-3 border rounded">
								<div class="stat-number text-success fw-bold">{{ $course->enroll_students ?? '0' }}</div>
								<div class="stat-label text-muted">Students</div>
							</div>
						</div>
					</div>
					
					<div class="course-share-title">
						<h5>Share Now</h5>
					</div>
						<div class="course-share-icon">
							<ul class="share-icon">
								<li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
								<li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
								<li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
								<li><a href="#"><i class="fa-brands fa-pinterest-p"></i></a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Related Courses Section -->
@if($relatedCourses->count() > 0)
<section class="related-courses-area py-5">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<div class="section-title text-center mb-5">
					<h2>Related Courses</h2>
					<p>Explore more courses in this category</p>
				</div>
			</div>
		</div>
		<div class="row">
			@foreach($relatedCourses as $relatedCourse)
			<div class="col-lg-4 col-md-6 mb-4">
				<div class="course-card">
					<div class="course-image">
						<img src="{{ asset('assets/images/course/' . $relatedCourse->feature_image) }}" alt="{{ $relatedCourse->name }}" class="img-fluid">
						@if($relatedCourse->feature)
						<div class="course-badge">
							<span class="badge bg-warning">Featured</span>
						</div>
						@endif
						@if($relatedCourse->trending)
						<div class="course-badge">
							<span class="badge bg-danger">Trending</span>
						</div>
						@endif
					</div>
					<div class="course-content p-3">
						<div class="course-category mb-2">
							<span class="badge bg-primary">{{ $relatedCourse->category->name ?? 'General' }}</span>
						</div>
						<h5 class="course-title mb-2">
							<a href="{{ route('front.course_detail', $relatedCourse->slug) }}" class="text-decoration-none">
								{{ $relatedCourse->name }}
							</a>
						</h5>
						<p class="course-description text-muted mb-3">
							{{ Str::limit(strip_tags($relatedCourse->description), 100) }}
						</p>
						<div class="course-meta d-flex justify-content-between align-items-center">
							<div class="course-price">
								@if($relatedCourse->has_discount)
									<del class="text-muted">₹{{ number_format($relatedCourse->price, 2) }}</del>
									<span class="text-success fw-bold">{{ $relatedCourse->formatted_price }}</span>
								@else
									<span class="fw-bold">{{ $relatedCourse->formatted_price }}</span>
								@endif
							</div>
							<div class="course-lessons">
								<small class="text-muted">
									<i class="fa-solid fa-book me-1"></i>
									{{ $relatedCourse->lessions ?? 'N/A' }} Lessons
								</small>
							</div>
						</div>
					</div>
				</div>
			</div>
			@endforeach
		</div>
	</div>
</section>
@endif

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
@endsection