@extends('front.layouts.layout2')

@section('content')

<style>
    /* About Us Page Styling */
    .about-hero {
        background: linear-gradient(135deg, #ff6b35 0%, #37856f 100%);
        padding: 100px 0 80px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    
    .about-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
        opacity: 0.3;
    }
    
    .about-hero-content {
        position: relative;
        z-index: 1;
    }
    
    .about-hero h1 {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }
    
    .about-hero p {
        font-size: 1.2rem;
        opacity: 0.95;
    }
    
    .breadcrumb-custom {
        background: transparent;
        padding: 0;
        margin: 0;
    }
    
    .breadcrumb-custom a {
        color: rgba(255,255,255,0.9);
        text-decoration: none;
    }
    
    .breadcrumb-custom a:hover {
        color: #fff;
    }
    
    .about-content-section {
        padding: 80px 0;
    }
    
    .about-image-wrapper {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    }
    
    .about-image-wrapper img {
        width: 100%;
        height: auto;
        transition: transform 0.5s ease;
    }
    
    .about-image-wrapper:hover img {
        transform: scale(1.05);
    }
    
    .about-text-content h2 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 25px;
    }
    
    .about-text-content h2 span {
        color: #ff6b35;
    }
    
    .about-text-content p {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #666;
        margin-bottom: 20px;
    }
    
    .feature-box {
        background: #fff;
        padding: 40px 30px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        height: 100%;
        text-align: center;
    }
    
    .feature-box:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }
    
    .feature-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 25px;
        background: linear-gradient(135deg, #ff6b35 0%, #37856f 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: #fff;
        box-shadow: 0 5px 20px rgba(255,107,53,0.3);
    }
    
    .feature-box h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 15px;
    }
    
    .feature-box p {
        color: #666;
        line-height: 1.7;
        margin: 0;
    }
    
    .counter-section-modern {
        background: linear-gradient(135deg, #37856f 0%, #ff6b35 100%);
        padding: 80px 0;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    
    .counter-section-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
    }
    
    .counter-item {
        text-align: center;
        padding: 30px;
        position: relative;
        z-index: 1;
    }
    
    .counter-icon {
        width: 100px;
        height: 100px;
        margin: 0 auto 25px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        color: #fff;
        border: 3px solid rgba(255,255,255,0.3);
    }
    
    .counter-number {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 10px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }
    
    .counter-label {
        font-size: 1.2rem;
        opacity: 0.95;
        font-weight: 600;
    }
    
    @media (max-width: 768px) {
        .about-hero h1 {
            font-size: 2.5rem;
        }
        
        .about-text-content h2 {
            font-size: 2rem;
        }
        
        .counter-number {
            font-size: 2.5rem;
        }
    }
</style>

<!-- Hero Section -->
@php
    $heroBg = (isset($pageSetting) && $pageSetting->banner_image && file_exists(public_path('assets/images/page-banners/'.$pageSetting->banner_image)))
        ? "background-image:url('".asset('assets/images/page-banners/'.$pageSetting->banner_image)."');background-size:cover;background-position:center;"
        : '';
@endphp
<section class="about-hero" @if($heroBg) style="background:none;" @endif>
    @if($heroBg)
    <div style="position:absolute;inset:0;{{ $heroBg }}"></div>
    <div style="position:absolute;inset:0;background:linear-gradient(135deg,rgba(255,107,53,.78) 0%,rgba(55,133,111,.82) 100%);"></div>
    @endif
    <div class="container">
        <div class="about-hero-content text-center">
            <h1>{{ $pageSetting->banner_title ?? 'About MakeMycareers' }}</h1>
            <p class="mb-4">Empowering Careers, Transforming Lives</p>
            <nav aria-label="breadcrumb" class="d-flex justify-content-center">
                <ol class="breadcrumb breadcrumb-custom">
                    <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">About Us</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- About Content Section -->
<section class="about-content-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
                <div class="about-text-content">
                    <h2>About <span>makemycareers</span></h2>
                    <div class="pftext">
                        {!! $config_data->about_us ?? '<p>makemycareers, founded in 2021 and led by Mr. Chaitanya Sharma, has rapidly emerged as a premier institution in IT education. With Mr. Sanoj\'s six years of experience in educational technology, the academy is dedicated to equipping students with the skills needed to thrive in the tech industry.</p><p>We believe in providing quality education that bridges the gap between academic learning and industry requirements. Our mission is to create skilled professionals who are ready to excel in their careers from day one.</p>' !!}
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12">
                <div class="about-image-wrapper">
                    @if(isset($config_data->banner_image) && $config_data->banner_image)
                        <img src="{{url('assets/images')}}/{{$config_data->banner_image}}" alt="About makemycareers" class="img-fluid">
                    @else
                        <img src="{{ asset('assets/front/images/about.jpg') }}" alt="About makemycareers" class="img-fluid">
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="sec-title text-center mb-5">
            <span class="title">Why Choose Us</span>
            <h2 class="text-dark">What Makes Us Different</h2>
            <div class="divider">
                <span class="fa fa-mortar-board"></span>
            </div>
            <p class="mt-3">We provide full service at every step of your career journey.</p>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="550">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fa fa-users"></i>
                    </div>
                    <h3>Expert Mentorship</h3>
                    <p>Get guidance from industry experts with years of experience. Our mentors share their expertise and help you develop both technical and soft skills for career success.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="550" data-aos-delay="100">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fa fa-certificate"></i>
                    </div>
                    <h3>100% Placement Guarantee</h3>
                    <p>We guarantee job placement for our students. Our strong industry connections and comprehensive training ensure you land your dream job in top companies.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="550" data-aos-delay="200">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fa fa-handshake-o"></i>
                    </div>
                    <h3>Industry Partnerships</h3>
                    <p>We have partnerships with 500+ IT and Non-IT companies. This network helps us provide better placement opportunities and real-world training experiences.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="550">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fa fa-book"></i>
                    </div>
                    <h3>Comprehensive Curriculum</h3>
                    <p>Our courses are designed by industry experts to match current market demands. Learn the latest technologies and best practices used in real-world projects.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="550" data-aos-delay="100">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fa fa-comments"></i>
                    </div>
                    <h3>Daily Technical Discussions</h3>
                    <p>Participate in daily technical discussions and mock interviews. Practice with HR and placed students to build confidence and improve your interview skills.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="550" data-aos-delay="200">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fa fa-file-text"></i>
                    </div>
                    <h3>Resume Preparation</h3>
                    <p>Get professional resume review, writing, and editing services. We help you create a standout resume that highlights your skills and achievements effectively.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Counter Section -->
<section class="counter-section-modern">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <div class="counter-item">
                    <div class="counter-icon">
                        <i class="fa fa-graduation-cap"></i>
                    </div>
                    <div class="counter-number" data-count="1000">0</div>
                    <div class="counter-label">Students Trained</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <div class="counter-item">
                    <div class="counter-icon">
                        <i class="fa fa-briefcase"></i>
                    </div>
                    <div class="counter-number" data-count="500">0</div>
                    <div class="counter-label">Partner Companies</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <div class="counter-item">
                    <div class="counter-icon">
                        <i class="fa fa-trophy"></i>
                    </div>
                    <div class="counter-number" data-count="95">0</div>
                    <div class="counter-label">Placement Rate %</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="counter-item">
                    <div class="counter-icon">
                        <i class="fa fa-star"></i>
                    </div>
                    <div class="counter-number" data-count="4.8">0</div>
                    <div class="counter-label">Average Rating</div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Counter Animation
        function animateCounter() {
            $('.counter-number').each(function() {
                var $this = $(this);
                var countTo = $this.attr('data-count');
                
                $({ countNum: $this.text() }).animate({
                    countNum: countTo
                }, {
                    duration: 2000,
                    easing: 'swing',
                    step: function() {
                        $this.text(Math.floor(this.countNum));
                    },
                    complete: function() {
                        if (countTo.includes('.')) {
                            $this.text(countTo);
                        } else {
                            $this.text(this.countNum);
                        }
                    }
                });
            });
        }
        
        // Trigger counter animation when section is in view
        var counterSection = $('.counter-section-modern');
        var counterTriggered = false;
        
        $(window).scroll(function() {
            var scrollTop = $(window).scrollTop();
            var windowHeight = $(window).height();
            var sectionTop = counterSection.offset().top;
            
            if (!counterTriggered && scrollTop + windowHeight > sectionTop + 100) {
                animateCounter();
                counterTriggered = true;
            }
        });
        
        // Trigger on page load if section is already visible
        if ($(window).scrollTop() + $(window).height() > counterSection.offset().top) {
            animateCounter();
            counterTriggered = true;
        }
    });
</script>
@endpush
