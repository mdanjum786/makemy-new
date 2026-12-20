@extends('front.layouts.layout2')

@section('content')
<style>
	.Portfolio{
		width: 100% !important;
	}
	
	/* Course Card Hover Effects */
	.course-card {
		position: relative;
		overflow: hidden;
		transition: transform 0.3s ease, box-shadow 0.3s ease;
		background: #fff;
		border-radius: 15px;
		box-shadow: 0 5px 15px rgba(0,0,0,0.08);
		height: 100%;
		display: flex;
		flex-direction: column;
	}
	
	.course-card:hover {
		transform: translateY(-8px);
		box-shadow: 0 15px 35px rgba(0,0,0,0.15);
	}
	
	/* Course Image Link Styling */
	.course-image-link {
		position: relative;
		display: block;
		overflow: hidden;
		text-decoration: none;
	}
	
	.course-image {
		transition: transform 0.3s ease;
		width: 100%;
		height: 250px;
		object-fit: cover;
	}
	
	.course-image-link:hover .course-image {
		transform: scale(1.05);
	}
	
	/* Hover Overlay */
	.course-hover-overlay {
		position: absolute;
		top: 0;
		left: 0;
		right: 0;
		bottom: 0;
		background: rgba(0, 0, 0, 0.7);
		display: flex;
		align-items: center;
		justify-content: center;
		opacity: 0;
		transition: opacity 0.3s ease;
		z-index: 2;
	}
	
	.course-image-link:hover .course-hover-overlay {
		opacity: 1;
	}
	
	.hover-content {
		text-align: center;
		color: white;
		transform: translateY(20px);
		transition: transform 0.3s ease;
	}
	
	.course-image-link:hover .hover-content {
		transform: translateY(0);
	}
	
	.hover-content i {
		display: block;
		margin-bottom: 10px;
	}
	
	.hover-content p {
		font-weight: 600;
		font-size: 16px;
	}
	
	/* Course Title Link Styling */
	.course-title-link {
		color: #333;
		text-decoration: none;
		transition: color 0.3s ease;
	}
	
	.course-title-link:hover {
		color: #007bff;
		text-decoration: none;
	}
	
	/* Course Description Area */
	.course-desc {
		position: relative;
		z-index: 1;
		flex: 1;
		display: flex;
		flex-direction: column;
	}
	
	.course-meta {
		border-top: 1px solid #f0f0f0;
		border-bottom: 1px solid #f0f0f0;
		padding: 10px 0;
	}
	
	.course-meta p {
		margin-bottom: 5px !important;
		font-size: 0.9rem;
	}
	
	/* Price Section Styling */
	.price-section {
		margin-bottom: 15px;
		padding: 10px 0;
		background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
		border-radius: 8px;
		text-align: center;
	}
	
	.current-price {
		font-size: 1.4rem;
		color: #28a745 !important;
		font-weight: 700;
	}
	
	.original-price {
		font-size: 1rem;
		color: #6c757d;
	}
	
	.discount-badge {
		font-size: 0.75rem;
		padding: 4px 8px;
		border-radius: 12px;
		font-weight: 600;
	}
	
	.price {
		font-size: 1.3rem;
		font-weight: 700;
		color: #333;
		margin: 0;
	}
	
	/* Button Styling */
	.course-desc .btn {
		margin-top: auto;
		border-radius: 25px;
		padding: 10px 25px;
		font-weight: 600;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		transition: all 0.3s ease;
	}
	
	.course-desc .btn:hover {
		transform: translateY(-2px);
		box-shadow: 0 5px 15px rgba(0,123,255,0.3);
	}
	
	/* Responsive Design */
	@media (max-width: 768px) {
		.course-card {
			margin-bottom: 20px;
		}
		
		.course-image {
			height: 200px;
		}
		
		.price-section {
			padding: 8px 0;
		}
		
		.current-price {
			font-size: 1.2rem;
		}
		
		.price {
			font-size: 1.1rem;
		}
	}
</style>

@php
    $hasBanner = ($pageSetting && $pageSetting->banner_image && file_exists(public_path('assets/images/page-banners/'.$pageSetting->banner_image)));
    $bannerBg  = $hasBanner ? asset('assets/images/page-banners/'.$pageSetting->banner_image) : null;
    $bannerTitle    = $pageSetting->banner_title    ?? 'Our Courses';
    $bannerSubtitle = $pageSetting->banner_subtitle ?? 'Browse our comprehensive collection of professional courses';
@endphp
<section class="page-hero {{ $hasBanner ? 'has-banner' : '' }}">
    @if($hasBanner)
        <div class="hero-bg" style="background-image:url('{{ $bannerBg }}')"></div>
        <div class="hero-overlay"></div>
    @endif
    <div class="container">
        <div class="hero-content text-center">
            <h1>{{ $bannerTitle }}</h1>
            <p class="mb-4 hero-subtitle">{{ $bannerSubtitle }}</p>
            <nav aria-label="breadcrumb" class="d-flex justify-content-center">
                <ol class="breadcrumb breadcrumb-custom">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Courses</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<section class="course">
        <div class="container">
          <div class="sec-title text-center mb-3 aos-init aos-animate" data-aos="fade-up" data-aos-duration="1000">
            <span class="title">Popular Courses</span>
            <h2>Courses covering a broad range of topics</h2>
            <div class="divider">
              <span class="fa fa-mortar-board"></span>
            </div>
          </div>
          
          <div class="text-center mb-4">
            <p class="text-muted">Browse through our comprehensive collection of courses</p>
          </div>
          
          <div class="row">
            @if($courses->count() > 0)
              @foreach($courses as $course)
              <div class="col-lg-4 col-md-6 mb-4">
                <div class="Portfolio aos-init course-card" data-aos="fade-up" data-aos-duration="1000">
                  <a href="{{ route('front.course.detail', $course->slug) }}" class="course-image-link">
                    @if($course->feature_image && file_exists(public_path('assets/images/course/' . $course->feature_image)))
                    <img alt="{{ $course->name }}" class="img-fluid course-image" src="{{ asset('assets/images/course/' . $course->feature_image) }}">
                    @else
                    <img alt="{{ $course->name }}" class="img-fluid course-image" src="{{ asset('assets/front/images/course_1.png') }}">
                    @endif
                    <div class="course-hover-overlay">
                      <div class="hover-content">
                        <i class="fa fa-eye fa-2x mb-2"></i>
                        <p class="mb-0">View Course Details</p>
                      </div>
                    </div>
                  </a>
                  
                  <div class="course-desc py-4 px-3">
                    <h5 class="fw-bold mb-3">
                      <a href="{{ route('front.course.detail', $course->slug) }}" class="course-title-link">{{ $course->name }}</a>
                    </h5>
                    
                    <p class="text-muted mb-3">{{ Str::limit(strip_tags($course->description), 120) }}</p>
                    
                    <div class="course-meta mb-3">
                      @if($course->category)
                      <p class="small text-muted mb-1">
                        <i class="fa fa-tag me-1"></i> {{ $course->category->name }}
                      </p>
                      @endif
                      @if($course->instructor)
                      <p class="small text-muted mb-1">
                        <i class="fa fa-user me-1"></i> {{ $course->instructor->name }}
                      </p>
                      @endif
                      @if($course->duration)
                      <p class="small text-muted mb-1">
                        <i class="fa fa-clock me-1"></i> {{ $course->duration }}
                      </p>
                      @endif
                    </div>
                    
                    <div class="price-section mb-3">
                      @if($course->price)
                        @if($course->has_discount)
                          <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="current-price fw-bold fs-5">
                              ₹{{ number_format($course->offer_price, 0) }}
                            </span>
                            <span class="original-price text-muted text-decoration-line-through">
                              ₹{{ number_format($course->price, 0) }}
                            </span>
                            <span class="discount-badge badge bg-success">
                              {{ $course->discount_percentage }}% OFF
                            </span>
                          </div>
                        @else
                          <p class="price mb-0 fs-5">
                            ₹{{ number_format($course->price, 0) }}
                          </p>
                        @endif
                      @else
                        <p class="text-success fw-bold mb-0">
                          <i class="fa fa-gift me-1"></i> Free Course
                        </p>
                      @endif
                    </div>
                    
                    <div class="text-center">
                      <a class="btn btn-primary-grad" href="{{ route('front.course.detail', $course->slug) }}">
                        View Details <i class="fa fa-angle-double-right ms-2"></i>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
              @endforeach
            @else
            <div class="col-12">
              <div class="text-center py-5">
                <h4>No Courses Available</h4>
                <p>Check back soon for exciting new courses!</p>
              </div>
            </div>
            @endif
          </div>
          
          @if($courses->count() > 0)
          <div class="row mt-5">
            <div class="col-12">
              <nav aria-label="Course pagination">
                {{ $courses->links('vendor.pagination.bootstrap-4') }}
              </nav>
            </div>
          </div>
          @endif
        </div>
      </section>

@endsection

