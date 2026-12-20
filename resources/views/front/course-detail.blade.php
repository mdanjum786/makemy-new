@extends('front.layouts.layout2')

@section('content')

@php
    $hasBanner = (isset($pageSetting) && $pageSetting->banner_image && file_exists(public_path('assets/images/page-banners/'.$pageSetting->banner_image)));
    $bannerBg  = $hasBanner ? asset('assets/images/page-banners/'.$pageSetting->banner_image) : null;
@endphp
<section class="page-hero {{ $hasBanner ? 'has-banner' : '' }}">
    @if($hasBanner)
        <div class="hero-bg" style="background-image:url('{{ $bannerBg }}')"></div>
        <div class="hero-overlay"></div>
    @endif
    <div class="container">
        <div class="hero-content text-center">
            <h1>{{ $course->name }}</h1>
            <nav aria-label="breadcrumb" class="d-flex justify-content-center mt-3">
                <ol class="breadcrumb breadcrumb-custom">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('front.course.list') }}">Courses</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">{{ Str::limit($course->name, 40) }}</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<section class="course-detail py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card p-4">
                <!-- Course Image -->
                <div class="course-image mb-4">
                    @if($course->feature_image && file_exists(public_path('assets/images/course/' . $course->feature_image)))
                    <img src="{{ asset('assets/images/course/' . $course->feature_image) }}" class="img-fluid rounded" alt="{{ $course->name }}">
                    @else
                    <img src="{{ asset('assets/front/images/course_1.png') }}" class="img-fluid rounded" alt="{{ $course->name }}">
                    @endif
                </div>

                <!-- Course Info -->
                <div class="course-info mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="fw-bold mb-0">{{ $course->name }}</h2>
                        <div class="course-badges">
                            @if($course->feature)
                            <span class="badge bg-warning me-2">Featured</span>
                            @endif
                            @if($course->trending)
                            <span class="badge bg-danger">Trending</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="course-meta mb-3">
                        <div class="row">
                            <div class="col-md-6">
                               <div class="info_categ">
                                    @if($course->category)
                                <p class="mb-2">
                                    <i class="fa fa-tag me-2 text-primary"></i>
                                    <strong>Category:</strong> {{ $course->category->name }}
                                </p>
                                @endif
                                @if($course->instructor)
                                <p class="mb-2">
                                    <i class="fa fa-user me-2 text-primary"></i>
                                    <strong>Instructor:</strong> {{ $course->instructor->name }}
                                </p>
                                @endif
                               </div>
                            </div>
                            <div class="col-md-6">
                                 <div class="info_course">
                                <p class="mb-2">
                                    <i class="fa fa-book me-2 text-primary"></i>
                                    <strong>Lessons:</strong> {{ $course->lessions ?? 'N/A' }}
                                </p>
                                <p class="mb-2">
                                    <i class="fa fa-users me-2 text-primary"></i>
                                    <strong>Students:</strong> {{ $course->enroll_students ?? 0 }}
                                </p>
                            </div>
                            </div>
                        </div>
                    </div>

                    <!-- Price Section -->
                    <div class="course-price mb-4">
                        <div class="d-flex gap-3 align-items-center">
                            @if($course->has_discount)
                            <h3 class="course_detail_price fw-bold  ">
                                {{ $course->formatted_price }}
                                <small class="text-muted text-decoration-line-through fs-6">
                                    ₹{{ number_format($course->price, 2) }}
                                </small>
                            </h3>
                            <span class="badge bg-success fs-6">{{ $course->discount_percentage }}% OFF</span>
                            @else
                            <h3 class="text-primary fw-bold">{{ $course->formatted_price }}</h3>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Course Description -->
                <div class="course-description mb-5">
                    <h4 class="fw-bold mb-3">About This Course</h4>
                    <div class="description-content">
                        {!! $course->description !!}
                    </div>
                </div>

                <!-- Course Curriculum -->
                @if($course->activeCurriculums->count() > 0)
                <div class="course-curriculum mb-5">
                    <h4 class="fw-bold mb-3">Course Curriculum</h4>
                    <div class="accordion" id="curriculumAccordion">
                        @foreach($course->activeCurriculums as $index => $curriculum)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading{{ $index }}">
                                <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }}" type="button" 
                                        data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}" 
                                        aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" 
                                        aria-controls="collapse{{ $index }}">
                                    <i class="fa fa-play-circle me-2"></i>
                                    {{ $curriculum->title }}
                                    @if($curriculum->duration)
                                    <span class="badge bg-secondary ms-auto">{{ $curriculum->duration }}</span>
                                    @endif
                                </button>
                            </h2>
                            <div id="collapse{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" 
                                 aria-labelledby="heading{{ $index }}" data-bs-parent="#curriculumAccordion">
                                <div class="accordion-body">
                                    {!! $curriculum->description !!}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Course Gallery -->
                @if($course->galleries->count() > 0)
                <div class="course-gallery mb-5">
                    <h4 class="fw-bold mb-3">Course Gallery</h4>
                    <div class="row">
                        @foreach($course->galleries as $gallery)
                        <div class="col-md-4 mb-3">
                            <div class="gallery-item">
                                @if($gallery->image && file_exists(public_path('assets/images/gallery/' . $gallery->image)))
                                <img src="{{ asset('assets/images/gallery/' . $gallery->image) }}" 
                                     class="img-fluid rounded" alt="{{ $gallery->title }}">
                                @else
                                <img src="{{ asset('assets/front/images/course_1.png') }}" 
                                     class="img-fluid rounded" alt="{{ $gallery->title }}">
                                @endif
                                @if($gallery->title)
                                <div class="gallery-caption mt-2">
                                    <small class="text-muted">{{ $gallery->title }}</small>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            </div>
            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="course-sidebar">
                    <!-- Enroll Now Card -->
                    <div class="card mb-4">
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">Ready to Start?</h5>
                            <div class="course-price mb-3">
                                @if($course->has_discount)
                                <h3 class="text-primary fw-bold">
                                    {{ $course->formatted_price }}
                                    <small class="text-muted text-decoration-line-through fs-6 d-block">
                                        ₹{{ number_format($course->price, 2) }}
                                    </small>
                                </h3>
                                <span class="badge bg-success">{{ $course->discount_percentage }}% OFF</span>
                                @else
                                <h3 class="text-primary fw-bold">{{ $course->formatted_price }}</h3>
                                @endif
                            </div>
                            <button class="enquiry-btn btn theme-blue btn-lg w-100 mb-2" type="button" data-bs-toggle="modal" data-bs-target="#courseEnquiryModal">
                                Enquiry Now
                            </button>
                            {{--<button class="btn btn-outline-primary w-100">
                                <i class="fa fa-heart me-2"></i>Add to Wishlist
                            </button>--}}
                        </div>
                    </div>

                    <!-- Course Features -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="fw-bold mb-0">Course Features</h6>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">
                                    <i class="fa fa-check text-success me-2"></i>
                                    Lifetime Access
                                </li>
                                <li class="mb-2">
                                    <i class="fa fa-check text-success me-2"></i>
                                    Certificate of Completion
                                </li>
                                <li class="mb-2">
                                    <i class="fa fa-check text-success me-2"></i>
                                    Mobile & Desktop Access
                                </li>
                                <li class="mb-2">
                                    <i class="fa fa-check text-success me-2"></i>
                                    Downloadable Resources
                                </li>
                                <li class="mb-2">
                                    <i class="fa fa-check text-success me-2"></i>
                                    Instructor Support
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Instructor Info -->
                    @if($course->instructor)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="fw-bold mb-0">Instructor</h6>
                        </div>
                        <div class="card-body text-center">
                            <div class="instructor-avatar mb-3">
                                <img src="{{ asset('assets/front/images/instructor.jpg') }}" 
                                     class="rounded-circle" width="80" height="80" alt="{{ $course->instructor->name }}">
                            </div>
                            <h6 class="fw-bold">{{ $course->instructor->name }}</h6>
                            <p class="text-muted small">Course Instructor</p>
                            <button class="btn btn-outline-primary btn-sm">
                                <i class="fa fa-user me-1"></i>View Profile
                            </button>
                        </div>
                    </div>
                    @endif

                    <!-- Share Course -->
                    <div class="card">
                        <div class="card-header">
                            <h6 class="fw-bold mb-0">Share This Course</h6>
                        </div>
                        <div class="card-body">
                            <div class="social-share">
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{urlencode(request()->url())}}" 
                                   target="_blank" class="btn btn-outline-primary btn-sm me-2 mb-2">
                                    <i class="fa fa-facebook-f"></i>
                                </a>
                                <a href="https://twitter.com/intent/tweet?url={{urlencode(request()->url())}}&text={{urlencode($course->name)}}" 
                                   target="_blank" class="btn btn-outline-info btn-sm me-2 mb-2">
                                    <i class="fa fa-twitter"></i>
                                </a>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{urlencode(request()->url())}}" 
                                   target="_blank" class="btn btn-outline-primary btn-sm me-2 mb-2">
                                    <i class="fa fa-linkedin"></i>
                                </a>
                                <a href="mailto:?subject={{urlencode($course->name)}}&body={{urlencode(request()->url())}}" 
                                   class="btn btn-outline-danger btn-sm me-2 mb-2">
                                    <i class="fa fa-envelope"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Courses -->
        @if($relatedCourses->count() > 0)
        <div class="related-courses mt-5">
            <h3 class="fw-bold mb-4">Related Courses</h3>
            <div class="row">
                @foreach($relatedCourses as $relatedCourse)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100">
                        @if($relatedCourse->feature_image && file_exists(public_path('assets/images/course/' . $relatedCourse->feature_image)))
                        <img src="{{ asset('assets/images/course/' . $relatedCourse->feature_image) }}" 
                             class="card-img-top" alt="{{ $relatedCourse->name }}">
                        @else
                        <img src="{{ asset('assets/front/images/course_1.png') }}" 
                             class="card-img-top" alt="{{ $relatedCourse->name }}">
                        @endif
                        <div class="card-body">
                            <h6 class="card-title fw-bold">{{ $relatedCourse->name }}</h6>
                            @if($relatedCourse->category)
                            <p class="text-muted small mb-2">
                                <i class="fa fa-tag me-1"></i>{{ $relatedCourse->category->name }}
                            </p>
                            @endif
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="price fw-bold">
                                    @if($relatedCourse->has_discount)
                                    {{ $relatedCourse->formatted_price }}
                                    @else
                                    ₹{{ number_format($relatedCourse->price, 2) }}
                                    @endif
                                </span>
                                <a href="{{ route('front.course.detail', $relatedCourse->slug) }}" 
                                   class="btn btn-sm theme-blue">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

<!-- Course Enquiry Modal -->
<div class="modal fade" id="courseEnquiryModal" tabindex="-1" aria-labelledby="courseEnquiryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content enquiry-modal">
            <div class="modal-header">
                <div class="header-content">
                    <div class="header-icon">
                        <i class="fa fa-graduation-cap"></i>
                    </div>
                    <div class="header-text">
                        <h4 class="modal-title" id="courseEnquiryModalLabel">Course Enquiry</h4>
                        <p class="modal-subtitle">Get more information about this course</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fa fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="enquiry-form-container">
                    <div class="course-reference">
                        <div class="course-info-card">
                            <div class="course-image">
                                @if($course->feature_image && file_exists(public_path('assets/images/course/' . $course->feature_image)))
                                <img src="{{ asset('assets/images/course/' . $course->feature_image) }}" 
                                     alt="{{ $course->name }}">
                                @else
                                <img src="{{ asset('assets/front/images/course_1.png') }}" 
                                     alt="{{ $course->name }}">
                                @endif
                            </div>
                            <div class="course-details">
                                <h5 class="course-title">{{ $course->name }}</h5>
                                @if($course->category)
                                <p class="course-category">
                                    <i class="fa fa-tag me-1"></i>{{ $course->category->name }}
                                </p>
                                @endif
                                @if($course->instructor)
                                <p class="course-instructor">
                                    <i class="fa fa-user me-1"></i>{{ $course->instructor->name }}
                                </p>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <form id="courseEnquiryForm" class="contact-form">
                        @csrf
                        <!-- Hidden fields for course tracking -->
                        <input type="hidden" name="course_id" value="{{ $course->id }}">
                        <input type="hidden" name="course_name" value="{{ $course->name }}">
                        <input type="hidden" name="subject" value="Enquiry about {{ $course->name }}">
                        <input type="hidden" name="enquiry_type" value="course">
                        <input type="hidden" name="priority" value="medium">
                        <input type="hidden" name="course_interest" value="Course Information">
                        <input type="hidden" name="follow_up" value="1">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <div class="input-wrapper">
                                    <label class="form-label">
                                        <i class="fa fa-user"></i>Full Name
                                    </label>
                                    <div class="input-container">
                                        <input type="text" class="form-control input-custom" 
                                               name="name" placeholder="Enter your full name" required>
                                        <div class="input-focus-line"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <div class="input-wrapper">
                                    <label class="form-label">
                                        <i class="fa fa-envelope"></i>Email Address
                                    </label>
                                    <div class="input-container">
                                        <input type="email" class="form-control input-custom" 
                                               name="email" placeholder="Enter your email address" required>
                                        <div class="input-focus-line"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <div class="input-wrapper">
                                <label class="form-label">
                                    <i class="fa fa-phone"></i>Phone Number
                                </label>
                                <div class="input-container">
                                    <input type="tel" class="form-control input-custom" 
                                           name="phone" placeholder="Enter your phone number">
                                    <div class="input-focus-line"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <div class="input-wrapper">
                                <label class="form-label">
                                    <i class="fa fa-comment"></i>Your Message
                                </label>
                                <div class="input-container">
                                    <textarea class="form-control textarea-custom" 
                                              name="message" rows="4" 
                                              placeholder="Tell us about your interest in this course and any specific questions you have..." required></textarea>
                                    <div class="input-focus-line"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fa fa-times"></i>
                                <span>Cancel</span>
                            </button>
                            <button type="submit" id="submitEnquiryBtn" class="btn btn-primary">
                                <i class="fa fa-paper-plane"></i>
                                <span>Send Enquiry</span>
                                <div class="btn-loading">
                                    <div class="spinner"></div>
                                </div>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Response Popup Modal -->
<div class="modal fade" id="responseModal" tabindex="-1" aria-labelledby="responseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content response-modal">
            <div class="modal-body text-center">
                <div class="response-icon">
                    <i class="fa fa-check-circle success-icon"></i>
                    <i class="fa fa-exclamation-circle error-icon"></i>
                </div>
                <h4 class="response-title">Success!</h4>
                <p class="response-message">Your enquiry has been submitted successfully!</p>
                <div class="response-actions">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                        <i class="fa fa-check me-2"></i>Great!
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
.course-detail {
    padding: 60px 0;
}

.course-image img {
    width: 100%;
    height: 400px;
    object-fit: cover;
}

.course-badges .badge {
    font-size: 0.8rem;
}

.course-meta p {
    margin-bottom: 8px;
    color: #666;
}

.course-price h3 {
    font-size: 2rem;
}

.description-content {
    line-height: 1.8;
    color: #555;
}

.course-sidebar .card {
    border: none;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
}

.course-sidebar .card-header {
    background: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
    border-radius: 10px 10px 0 0 !important;
}

.accordion-item {
    border: 1px solid #dee2e6;
    margin-bottom: 10px;
    border-radius: 8px;
    overflow: hidden;
}

.accordion-button {
    background: #f8f9fa;
    border: none;
    font-weight: 600;
}

.accordion-button:not(.collapsed) {
    background: #007bff;
    color: white;
}

.accordion-button:focus {
    box-shadow: none;
    border: none;
}

.gallery-item img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.instructor-avatar img {
    width: 80px;
    height: 80px;
    object-fit: cover;
}

.social-share .btn {
    width: 40px;
    height: 40px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.related-courses .card {
    transition: transform 0.3s ease;
}

.related-courses .card:hover {
    transform: translateY(-5px);
}

.related-courses .card-img-top {
    height: 200px;
    object-fit: cover;
}

/* Beautiful Modal Styling */
.enquiry-modal {
    border-radius: 20px;
    border: none;
    box-shadow: 0 25px 50px rgba(0,0,0,0.15);
    overflow: hidden;
    backdrop-filter: blur(10px);
}

.modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 25px 30px;
    position: relative;
    overflow: hidden;
}

.modal-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    opacity: 0.3;
}

.header-content {
    display: flex;
    align-items: center;
    position: relative;
    z-index: 1;
}

.header-icon {
    width: 60px;
    height: 60px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 20px;
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255,255,255,0.3);
}

.header-icon i {
    font-size: 24px;
    color: white;
}

.header-text {
    flex: 1;
}

.modal-title {
    font-size: 1.8rem;
    font-weight: 700;
    margin: 0;
    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.modal-subtitle {
    font-size: 0.95rem;
    opacity: 0.9;
    margin: 5px 0 0 0;
    font-weight: 400;
}

.modal-header .btn-close {
    background: rgba(255,255,255,0.2);
    border: 2px solid rgba(255,255,255,0.3);
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 1;
    position: relative;
    z-index: 1;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.modal-header .btn-close:hover {
    background: rgba(255,255,255,0.3);
    transform: rotate(90deg);
}

.modal-header .btn-close i {
    color: white;
    font-size: 14px;
}

.modal-body {
    padding: 0;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
}

.enquiry-form-container {
    background: white;
    margin: 30px;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    position: relative;
    overflow: hidden;
}

.enquiry-form-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #f5576c);
    background-size: 300% 100%;
    animation: gradientShift 3s ease infinite;
}

@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.course-reference {
    margin-bottom: 25px;
}

.course-info-card {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 20px;
    border-radius: 12px;
    border: 1px solid #e9ecef;
    display: flex;
    align-items: center;
    transition: all 0.3s ease;
}

.course-info-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.course-image {
    width: 80px;
    height: 80px;
    border-radius: 12px;
    overflow: hidden;
    margin-right: 20px;
    flex-shrink: 0;
}

.course-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.course-details {
    flex: 1;
}

.course-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: #2c3e50;
    margin: 0 0 8px 0;
}

.course-category,
.course-instructor {
    font-size: 0.9rem;
    color: #6c757d;
    margin: 4px 0;
    display: flex;
    align-items: center;
}

.course-category i,
.course-instructor i {
    color: #667eea;
    width: 16px;
}

/* Beautiful Enhanced Form Styling */
.contact-form .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
    margin-bottom: 25px;
}

.contact-form .form-group {
    margin-bottom: 30px;
}

.input-wrapper {
    position: relative;
}

.form-label {
    display: flex;
    align-items: center;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 12px;
    font-size: 1rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.form-label i {
    color: #667eea;
    width: 24px;
    text-align: center;
    font-size: 16px;
    margin-right: 8px;
}

.input-container {
    position: relative;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    border-radius: 15px;
    padding: 3px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}

.input-container:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.contact-form .form-control {
    border: none;
    border-radius: 12px;
    padding: 18px 25px;
    font-size: 15px;
    transition: all 0.3s ease;
    background: transparent;
    width: 100%;
    position: relative;
    z-index: 2;
}

.contact-form .form-control:focus {
    outline: none;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
}

.contact-form .form-control::placeholder {
    color: #adb5bd;
    font-style: italic;
    font-weight: 400;
    transition: all 0.3s ease;
}

.contact-form .form-control:focus::placeholder {
    color: #6c757d;
    transform: translateY(-2px);
}

.input-focus-line {
    position: absolute;
    bottom: 0;
    left: 50%;
    width: 0;
    height: 3px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    border-radius: 2px;
    transition: all 0.3s ease;
    transform: translateX(-50%);
}

.contact-form .form-control:focus + .input-focus-line {
    width: 100%;
}

.contact-form .textarea-custom {
    resize: vertical;
    min-height: 130px;
    font-family: inherit;
    line-height: 1.6;
}

.form-actions {
    display: flex;
    gap: 20px;
    justify-content: flex-end;
    margin-top: 40px;
    padding-top: 25px;
    border-top: 2px solid #f8f9fa;
    position: relative;
}

.form-actions::before {
    content: '';
    position: absolute;
    top: -2px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 2px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    border-radius: 1px;
}

.contact-form .btn {
    border-radius: 15px;
    padding: 15px 30px;
    font-weight: 700;
    font-size: 15px;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
    border: none;
    min-width: 140px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.contact-form .btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s ease;
}

.contact-form .btn:hover::before {
    left: 100%;
}

.contact-form .btn-secondary {
    background: linear-gradient(135deg, #6c757d, #5a6268);
    color: white;
    box-shadow: 0 4px 15px rgba(108,117,125,0.3);
}

.contact-form .btn-secondary:hover {
    background: linear-gradient(135deg, #5a6268, #495057);
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(108,117,125,0.4);
}

.contact-form .btn-primary {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    box-shadow: 0 4px 15px rgba(102,126,234,0.3);
}

.contact-form .btn-primary:hover {
    background: linear-gradient(135deg, #764ba2, #667eea);
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(102,126,234,0.5);
}

.contact-form .btn-primary:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
    background: linear-gradient(135deg, #adb5bd, #6c757d);
}

.btn-loading {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    display: none;
}

.spinner {
    width: 20px;
    height: 20px;
    border: 2px solid rgba(255,255,255,0.3);
    border-top: 2px solid white;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.contact-form .btn i {
    font-size: 16px;
    transition: all 0.3s ease;
}

.contact-form .btn:hover i {
    transform: scale(1.1);
}

.loading-spinner {
    display: none;
    width: 20px;
    height: 20px;
    border: 2px solid #ffffff;
    border-top: 2px solid transparent;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-right: 10px;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Success/Error Messages */
.alert {
    border-radius: 8px;
    border: none;
    padding: 15px 20px;
    margin-bottom: 20px;
    font-weight: 500;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border-left: 4px solid #28a745;
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
    border-left: 4px solid #dc3545;
}

/* Response Popup Modal Styling */
.response-modal {
    border-radius: 20px;
    border: none;
    box-shadow: 0 25px 50px rgba(0,0,0,0.2);
    overflow: hidden;
    backdrop-filter: blur(10px);
}

.response-modal .modal-body {
    padding: 40px 30px;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    position: relative;
}

.response-modal .modal-body::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #28a745, #20c997, #17a2b8);
}

.response-icon {
    margin-bottom: 25px;
    position: relative;
}

.response-icon i {
    font-size: 4rem;
    animation: bounceIn 0.6s ease-out;
}

.success-icon {
    color: #28a745;
    display: block;
}

.error-icon {
    color: #dc3545;
    display: none;
}

.response-title {
    font-size: 1.8rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 15px;
    animation: slideInUp 0.6s ease-out 0.2s both;
}

.response-message {
    font-size: 1rem;
    color: #6c757d;
    margin-bottom: 30px;
    line-height: 1.6;
    animation: slideInUp 0.6s ease-out 0.4s both;
}

.response-actions {
    animation: slideInUp 0.6s ease-out 0.6s both;
}

.response-actions .btn {
    border-radius: 15px;
    padding: 12px 30px;
    font-weight: 600;
    font-size: 15px;
    transition: all 0.3s ease;
    background: linear-gradient(135deg, #28a745, #20c997);
    border: none;
    color: white;
    box-shadow: 0 4px 15px rgba(40,167,69,0.3);
}

.response-actions .btn:hover {
    background: linear-gradient(135deg, #20c997, #28a745);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(40,167,69,0.4);
}

/* Animations */
@keyframes bounceIn {
    0% {
        opacity: 0;
        transform: scale(0.3);
    }
    50% {
        opacity: 1;
        transform: scale(1.05);
    }
    70% {
        transform: scale(0.9);
    }
    100% {
        opacity: 1;
        transform: scale(1);
    }
}

@keyframes slideInUp {
    0% {
        opacity: 0;
        transform: translateY(30px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Error State */
.response-modal.error .success-icon {
    display: none;
}

.response-modal.error .error-icon {
    display: block;
}

.response-modal.error .response-title {
    color: #dc3545;
}

.response-modal.error .response-actions .btn {
    background: linear-gradient(135deg, #dc3545, #c82333);
    box-shadow: 0 4px 15px rgba(220,53,69,0.3);
}

.response-modal.error .response-actions .btn:hover {
    background: linear-gradient(135deg, #c82333, #dc3545);
    box-shadow: 0 8px 25px rgba(220,53,69,0.4);
}

/* Responsive Design */
@media (max-width: 768px) {
    .course-detail {
        padding: 40px 0;
    }
    
    .course-image img {
        height: 250px;
    }
    
    .course-price h3 {
        font-size: 1.5rem;
    }
    
    .modal-dialog {
        margin: 10px;
    }
    
    .enquiry-form-container {
        margin: 15px;
        padding: 20px;
    }
    
    .contact-form .form-row {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .form-actions {
        flex-direction: column;
        gap: 10px;
    }
    
    .contact-form .btn {
        width: 100%;
    }
    
    .course-info-card {
        flex-direction: column;
        text-align: center;
    }
    
    .course-image {
        margin-right: 0;
        margin-bottom: 15px;
    }
    
    .modal-header {
        padding: 20px;
    }
    
    .header-content {
        flex-direction: column;
        text-align: center;
    }
    
    .header-icon {
        margin-right: 0;
        margin-bottom: 15px;
    }
    
    .modal-title {
        font-size: 1.5rem;
    }
}

@media (max-width: 480px) {
    .modal-dialog {
        margin: 5px;
    }
    
    .enquiry-form-container {
        margin: 10px;
        padding: 15px;
    }
    
    .modal-header {
        padding: 15px;
    }
    
    .header-icon {
        width: 50px;
        height: 50px;
    }
    
    .header-icon i {
        font-size: 20px;
    }
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Handle enquiry form submission
    $('#courseEnquiryForm').on('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        var formData = $(this).serialize();
        
        // Show loading state
        var $btn = $('#submitEnquiryBtn');
        var $btnContent = $btn.find('span');
        var $btnIcon = $btn.find('i');
        var $btnLoading = $btn.find('.btn-loading');
        
        $btn.prop('disabled', true);
        $btnContent.text('Sending...');
        $btnIcon.hide();
        $btnLoading.show();
        
        // Submit form via AJAX
        $.ajax({
            url: '{{ route("front.submit-enquiry") }}',
            type: 'POST',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.status) {
                    // Show success response popup
                    showResponsePopup('success', 'Success!', response.msg);
                    
                    // Reset form
                    $('#courseEnquiryForm')[0].reset();
                    
                    // Close enquiry modal
                    $('#courseEnquiryModal').modal('hide');
                } else {
                    // Show error response popup
                    showResponsePopup('error', 'Error!', response.msg || 'Something went wrong. Please try again.');
                }
            },
            error: function(xhr) {
                var errorMsg = 'Something went wrong. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.msg) {
                    errorMsg = xhr.responseJSON.msg;
                }
                showResponsePopup('error', 'Error!', errorMsg);
            },
            complete: function() {
                // Reset button state
                $btn.prop('disabled', false);
                $btnContent.text('Send Enquiry');
                $btnIcon.show();
                $btnLoading.hide();
            }
        });
    });
    
    // Function to show response popup
    function showResponsePopup(type, title, message) {
        var $modal = $('#responseModal');
        var $modalContent = $modal.find('.modal-content');
        var $title = $modal.find('.response-title');
        var $message = $modal.find('.response-message');
        var $icon = $modal.find('.response-icon');
        
        // Update content
        $title.text(title);
        $message.text(message);
        
        // Update styling based on type
        if (type === 'success') {
            $modalContent.removeClass('error');
            $icon.find('.success-icon').show();
            $icon.find('.error-icon').hide();
        } else {
            $modalContent.addClass('error');
            $icon.find('.success-icon').hide();
            $icon.find('.error-icon').show();
        }
        
        // Show modal
        $modal.modal('show');
        
        // Auto-hide after 5 seconds for success
        if (type === 'success') {
            setTimeout(function() {
                $modal.modal('hide');
            }, 5000);
        }
    }
    
    // Reset form when enquiry modal is closed
    $('#courseEnquiryModal').on('hidden.bs.modal', function() {
        $('#courseEnquiryForm')[0].reset();
        $('.alert').remove();
    });
    
    // Reset response modal when closed
    $('#responseModal').on('hidden.bs.modal', function() {
        var $modalContent = $(this).find('.modal-content');
        $modalContent.removeClass('error');
    });
    
    // Add input focus effects
    $('.form-control').on('focus', function() {
        $(this).closest('.input-container').addClass('focused');
    }).on('blur', function() {
        $(this).closest('.input-container').removeClass('focused');
    });
    
    // Add form validation styling
    $('.form-control').on('input', function() {
        var $this = $(this);
        var $container = $this.closest('.input-container');
        
        if ($this.val().length > 0) {
            $container.addClass('has-value');
        } else {
            $container.removeClass('has-value');
        }
    });
});
</script>
@endpush

