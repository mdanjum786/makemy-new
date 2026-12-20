  @extends('front.layouts.layout2')

  @section('content')

  <style>
      /* Job Guarantee Courses Carousel Styling */
      .job-guarantee-slick-carousel {
          position: relative;
          padding: 20px 0 50px;
      }
      
      .job-guarantee-slick-carousel .slick-slide {
          padding: 0 15px;
      }
      
      .job-guarantee-slick-carousel .slick-list {
          margin: 0 -15px;
      }
      
      .job-guarantee-slick-carousel .slick-dots {
          bottom: -40px;
      }
      
      .job-guarantee-slick-carousel .slick-dots li button:before {
          font-size: 12px;
          color: #ff6b35;
      }
      
      .job-guarantee-slick-carousel .slick-dots li.slick-active button:before {
          color: #ff6b35;
      }
      
      .job-guarantee-slick-carousel .slick-prev,
      .job-guarantee-slick-carousel .slick-next {
          z-index: 1;
          width: 40px;
          height: 40px;
          background: #ff6b35;
          border-radius: 50%;
          display: flex;
          align-items: center;
          justify-content: center;
          transition: all 0.3s ease;
      }
      
      .job-guarantee-slick-carousel .slick-prev {
          left: -20px;
      }
      
      .job-guarantee-slick-carousel .slick-next {
          right: -20px;
      }
      
      .job-guarantee-slick-carousel .slick-prev:hover,
      .job-guarantee-slick-carousel .slick-next:hover {
          background: #37856f;
          transform: scale(1.1);
      }
      
      .job-guarantee-slick-carousel .slick-prev:before,
      .job-guarantee-slick-carousel .slick-next:before {
          display: none;
      }
      
      .job-guarantee-slick-carousel .slick-prev i,
      .job-guarantee-slick-carousel .slick-next i {
          color: #fff;
          font-size: 18px;
      }
      
      /* Course Card Improvements */
      .job-guarantee-slick-carousel .newcourse {
          box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
          border-radius: 10px;
          overflow: hidden;
          transition: transform 0.3s ease, box-shadow 0.3s ease;
          background: #fff;
          margin-bottom: 20px;
      }
      
      .job-guarantee-slick-carousel .newcourse:hover {
          transform: translateY(-5px);
          box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
      }
      
      .job-guarantee-slick-carousel .newcourse img {
          transition: transform 0.3s ease;
      }
      
      .job-guarantee-slick-carousel .newcourse:hover img {
          transform: scale(1.05);
      }
      
      /* Responsive adjustments */
      @media (max-width: 992px) {
          .job-guarantee-slick-carousel .slick-prev {
              left: -10px;
          }
          
          .job-guarantee-slick-carousel .slick-next {
              right: -10px;
          }
      }
      
      @media (max-width: 768px) {
          .job-guarantee-slick-carousel .slick-prev,
          .job-guarantee-slick-carousel .slick-next {
              display: none !important;
          }
      }

      /* Student Slick Carousel Styling */
      .student-slick-carousel-wrapper {
          position: relative;
          padding: 30px 0 60px;
      }
      
      .student-slick-carousel {
          position: relative;
      }
      
      .student-slick-carousel .slick-slide {
          padding: 0 15px;
      }
      
      .student-slick-carousel .slick-list {
          margin: 0 -15px;
      }
      
      .student-slick-carousel .slick-dots {
          bottom: -45px;
      }
      
      .student-slick-carousel .slick-dots li button:before {
          font-size: 12px;
          color: #ff6b35;
      }
      
      .student-slick-carousel .slick-dots li.slick-active button:before {
          color: #ff6b35;
      }
      
      .student-slick-carousel .slick-prev,
      .student-slick-carousel .slick-next {
          z-index: 1;
          width: 45px;
          height: 45px;
          background: #ff6b35;
          border-radius: 50%;
          display: flex;
          align-items: center;
          justify-content: center;
          transition: all 0.3s ease;
          box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
      }
      
      .student-slick-carousel .slick-prev {
          left: -25px;
      }
      
      .student-slick-carousel .slick-next {
          right: -25px;
      }
      
      .student-slick-carousel .slick-prev:hover,
      .student-slick-carousel .slick-next:hover {
          background: #37856f;
          transform: scale(1.1);
          box-shadow: 0 4px 15px rgba(0, 0, 0, 0.25);
      }
      
      .student-slick-carousel .slick-prev:before,
      .student-slick-carousel .slick-next:before {
          display: none;
      }
      
      .student-slick-carousel .slick-prev i,
      .student-slick-carousel .slick-next i {
          color: #fff;
          font-size: 20px;
      }
      
      /* Student Card Styling */
      .student-card {
          background: #fff;
          border-radius: 15px;
          padding: 30px 20px;
          text-align: center;
          box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
          transition: all 0.3s ease;
          height: 100%;
          display: flex;
          flex-direction: column;
          align-items: center;
      }
      
      .student-card:hover {
          transform: translateY(-10px);
          box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
      }
      
      .student-image-wrapper {
          position: relative;
          margin-bottom: 20px;
          display: inline-block;
      }
      
      .student-avatar {
          width: 150px;
          height: 150px;
          border-radius: 50%;
          object-fit: cover;
          border: 5px solid #ff6b35;
          box-shadow: 0 5px 15px rgba(255, 107, 53, 0.3);
          transition: all 0.3s ease;
      }
      
      .student-card:hover .student-avatar {
          border-color: #37856f;
          box-shadow: 0 5px 20px rgba(55, 133, 111, 0.4);
          transform: scale(1.05);
      }
      
      .student-badge {
          position: absolute;
          bottom: 5px;
          right: 5px;
          width: 35px;
          height: 35px;
          background: #37856f;
          border-radius: 50%;
          display: flex;
          align-items: center;
          justify-content: center;
          border: 3px solid #fff;
          box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
      }
      
      .student-badge i {
          color: #fff;
          font-size: 18px;
      }
      
      .student-info {
          flex-grow: 1;
          display: flex;
          flex-direction: column;
          justify-content: center;
      }
      
      .student-name {
          font-size: 20px;
          font-weight: 700;
          color: #333;
          margin-bottom: 8px;
      }
      
      .student-label {
          font-size: 14px;
          color: #666;
          margin-bottom: 5px;
          font-style: italic;
      }
      
      .company-name {
          color: #ff6b35;
          font-size: 18px;
          font-weight: 600;
          text-decoration: none;
          transition: color 0.3s ease;
          margin-top: 5px;
      }
      
      .company-name:hover {
          color: #37856f;
          text-decoration: none;
      }
      
      /* Responsive adjustments for student carousel */
      @media (max-width: 1200px) {
          .student-slick-carousel .slick-prev {
              left: -15px;
          }
          
          .student-slick-carousel .slick-next {
              right: -15px;
          }
      }
      
      @media (max-width: 992px) {
          .student-slick-carousel .slick-prev {
              left: -10px;
          }
          
          .student-slick-carousel .slick-next {
              right: -10px;
          }
          
          .student-avatar {
              width: 130px;
              height: 130px;
          }
      }
      
      @media (max-width: 768px) {
          .student-slick-carousel .slick-prev,
          .student-slick-carousel .slick-next {
              display: none !important;
          }
          
          .student-avatar {
              width: 120px;
              height: 120px;
          }
          
          .student-card {
              padding: 25px 15px;
          }
      }

  </style>

    <!-- start slider -->
    @if($sliders->count() > 0)
    <div id="demo" class="carousel slide " data-bs-ride="carousel">
      <ul class="carousel-indicators">
        @foreach($sliders as $index => $slider)
        <li data-bs-target="#demo" data-bs-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}"></li>
        @endforeach
      </ul>
      <div class="carousel-inner">
        @foreach($sliders as $index => $slider)
        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
          <img src="{{ asset('assets/images/slider/' . $slider->image) }}" alt="{{ $slider->title }}" class="img-fluid">
          <div class="carousel-caption animated fadeInLeft delay-0.5s">
            <h1 class="fw-bold">{{ $slider->title }}</h1>
            <h6 class="banner-desc">{{ $slider->sub_title }}</h6>
            @if($slider->btn_text && $slider->btn_url)
            <a href="{{ $slider->btn_url }}" class="theme-orange btn mt-3 apply-now">{{ $slider->btn_text }}</a>
            @endif
          </div>
        </div>
        @endforeach
      </div>
      @if($sliders->count() > 1)
      <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
      @endif
    </div>
    @else
    <!-- Fallback static slider if no dynamic sliders -->
    <div id="demo" class="carousel slide s1" data-bs-ride="carousel">
      <ul class="carousel-indicators">
        <li data-bs-target="#demo" data-bs-slide-to="0" class="active"></li>
        <li data-bs-target="#demo" data-bs-slide-to="1"></li>
        <li data-bs-target="#demo" data-bs-slide-to="2"></li>
        <li data-bs-target="#demo" data-bs-slide-to="3"></li>
      </ul>
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="{{asset('/')}}assets/front/images/banner_1.jpg" alt="education" class="img-fluid">
          <div class="carousel-caption animated fadeInLeft delay-0.5s">
            <h1 class="fw-bold">An investment in knowledge pays the best interest.</h1>
            <h6 class="banner-desc">We had such a great time in Education</h6>
            <a href="javascript:" class="theme-orange btn mt-3 apply-now">Apply Now</a>
          </div>
        </div>
        <div class="carousel-item">
          <img src="{{asset('/')}}assets/front/images/banner_2.jpg" alt="education" class="img-fluid">
          <div class="carousel-caption animated fadeInUp delay-0.5s">
            <h1 class="fw-bold">Education is what remains after one has forgotten what one has learned in school.</h1>
            <h6 class="banner-desc">We had such a great time in Education</h6>
            <a href="javascript:" class="theme-orange btn mt-3 apply-now">Apply Now</a>
          </div>
        </div>
        <div class="carousel-item">
          <img src="{{asset('/')}}assets/front/images/banner_3.jpg" alt="education" class="img-fluid">
          <div class="carousel-caption animated fadeInDown delay-0.5s">
            <h1 class="fw-bold">Education is not the filling of a pail, but the lighting of a fire.</h1>
            <h6 class="banner-desc">We had such a great time in Education</h6>
            <a href="javascript:" class="theme-orange btn mt-3 apply-now">Apply Now</a>
          </div>
        </div>
        <div class="carousel-item">
          <img src="{{asset('/')}}assets/front/images/banner_4.jpg" alt="education" class="img-fluid">
          <div class="carousel-caption animated zoomIn delay-0.5s">
            <h1 class="fw-bold">Education is not preparation for life; education is life itself.</h1>
            <h6 class="banner-desc">We had such a great time in Education</h6>
            <a href="javascript:" class="theme-orange btn mt-3 apply-now">Apply Now</a>
          </div>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
    @endif
    <!-- end slider -->
    <!-- start counter -->
    <section class="counter-section d-none" >
      <div class="container">
        <div class="counter-box">
          <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6">
              <div class="counter" data-aos="fade-up" data-aos-duration="550">
                <div class="border-line"></div>
                <div class="counter-img">
                  <img src="{{asset('/')}}assets/front/images/teacher.png" class="img-fluid" alt="teacher">
                </div>
                <h5 class="count-text mt-2">Teachers</h5>
                <h2 class="timer count-title count-number" data-to="300" data-speed="1500">300</h2>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
              <div class="counter mt-xl-0 mt-lg-0 mt-md-0 mt-sm-0 mt-3" data-aos="fade-up" data-aos-duration="550">
                <div class="border-line"></div>
                <div class="counter-img">
                  <img src="{{asset('/')}}assets/front/images/classroom.png" class="img-fluid" alt="classroom">
                </div>
                <h5 class="count-text mt-2">Classroom</h5>
                <h2 class="timer count-title count-number" data-to="1700" data-speed="1500">1700</h2>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
              <div class="counter mt-xl-0 mt-lg-0 mt-md-4 mt-sm-3 mt-3" data-aos="fade-up" data-aos-duration="550">
                <div class="border-line"></div>
                <div class="counter-img">
                  <img src="{{asset('/')}}assets/front/images/career.png" class="img-fluid" alt="career">
                </div>
                <h5 class="count-text mt-2">Career</h5>
                <h2 class="timer count-title count-number" data-to="11900" data-speed="1500">11,900</h2>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
              <div class="counter mt-xl-0 mt-lg-0 mt-md-4 mt-sm-3 mt-3" data-aos="fade-up" data-aos-duration="550">
                <div class="border-line"></div>
                <div class="counter-img">
                  <img src="{{asset('/')}}assets/front/images/activity.png" class="img-fluid" alt="activity">
                </div>
                <h5 class="count-text mt-2">Activities</h5>
                <h2 class="timer count-title count-number" data-to="157" data-speed="1500">157</h2>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- end counter -->
    
    <!-- start about us -->
    <section class="about_us py-5" data-aos="fade-up" data-aos-duration="950">
      <div class="container">
       <div class="row">
           <div class="col-md-6">
              
        <h5 data-aos="fade-up" data-aos-duration="1050">Key to unlock the golden door of freedom.</h5>
        <h2 class="fw-bold pb-3   mb-0" data-aos="fade-up" data-aos-duration="1050">About Us</h2>
        <p class="bottom_line p-0 text-start">{!! ($config_data->about_us) !!}</p>
        <h5 class="pt-3">Sanoj Kumar</h5>
        <p>Founder & Chairman</p>
        <div class="button-box">
          <a href="{{url('about-us')}}" class="left-btn">More About Us</a>
          <a href="{{url('contact-us')}}" class="right-btn">Contact Us</a>
        </div>
           </div>
           <div class="col-md-6">
               <img src="{{ asset('assets/front/images/about.jpg') }}" class="w100" alt="about">
           </div>
       </div>
      </div>
    </section>
    <!-- end about us -->
    <!-- start target -->
    <section class="target section-py">
      <div class="container">
        <div class="sec-title text-center bg-fill mb-5">
          <span class="title">Why Choose Us</span>
          <h2 class="text-white">Ethics Behind Success</h2>
          <div class="divider">
            <span class="fa fa-mortar-board"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4 mb-4">
            <div class="target-block bg_light p-3" data-aos="fade-up" data-aos-duration="550">
              <div class="border-line"></div>
              <i class="fa fa-users fa-3x color-orange mb-3 target-icon"></i>
              <h4 class="fw-bold">Mentorship</h4>
                <ul>
                     <li>Knowledge sharing: Place Candidates Guide you and share their expertise and experience with you.</li>
                <li>Career development: Mentors can provide guidance on career paths and opportunities to develop personal and profession career life.</li>
                <li>Personal growth: Mentors can help mentees develop soft skills and build confidence by their experience</li>

                </ul>
              <a href="javascript:" class="btn text_white ps-0">Read More <i class="fa fa-angle-double-right ms-2"></i>
              </a>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="target-block bg_green p-3" data-aos="fade-up" data-aos-duration="550">
              <div class="border-line"></div>
              <i class="fa fa-mortar-board fa-3x color-orange mb-3 target-icon"></i>
              <h4 class="fw-bold">Referrals</h4>
                <ul>
                    <li>Increased trust: Referrals can establish credibility and trust with potential of Students.</li>
                   <li> Refer to any fresher candidates and get INR-5000/ Referral bonus once Candidates get place and get salary.</li>
                   <li> Referral bonus to get lifetime access of makemyjobs.com sites.</li>
                   <li> Referral Students are trustier give priority to referral candidates.</li>
                   

                </ul>
              <a href="javascript:" class="btn text_white ps-0">Read More <i class="fa fa-angle-double-right ms-2"></i>
              </a>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="target-block bg_light p-3" data-aos="fade-up" data-aos-duration="550">
              <div class="border-line"></div>
              <i class="fa fa-book fa-3x color-orange mb-3 target-icon"></i>
              <h4 class="fw-bold">Resume Preparation</h4>
              <ul>
                    <li>Resume Review: I'll review your resume and provide feedback on content, structure, and format.</li>
                    <li>Resume Writing: I can help you write a professional resume that highlights your skills, experience, and achievements.</li>
                    <li>Resume Editing: I'll edit your resume to ensure its error-free, concise, and effective.</li>

              </ul>
              <a href="javascript:" class="btn text_white ps-0">Read More <i class="fa fa-angle-double-right ms-2"></i>
              </a>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="target-block bg_green p-3" data-aos="fade-up" data-aos-duration="550">
              <div class="border-line"></div>
              <i class="fa fa-bolt fa-3x color-orange mb-3 target-icon"></i>
              <h4 class="fw-bold">Get Instant Help</h4>
              <p>Get instant help and feedback on your questions</p>
              <a href="javascript:" class="btn text_white ps-0">Read More <i class="fa fa-angle-double-right ms-2"></i>
              </a>
            </div>
          </div>
         
           <div class="col-md-4 mb-4">
             <div class="target-block bg_light p-3" data-aos="fade-up" data-aos-duration="550">
               <div class="border-line"></div>
               <i class="fa fa-building fa-3x color-orange mb-3 target-icon"></i>
               <h4 class="fw-bold">Organization Associates</h4>
              <p>We have around 500+ Plus IT & Non IT Company associates.</p>
              <a href="javascript:" class="btn text_white ps-0">Read More <i class="fa fa-angle-double-right ms-2"></i>
              </a>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="target-block bg_green p-3" data-aos="fade-up" data-aos-duration="550">
              <div class="border-line"></div>
              <i class="fa fa-comments fa-3x color-orange mb-3 target-icon"></i>
              <h4 class="fw-bold">Technical Discussions</h4>
              <p>Daily basis technical discussion and interview mock prepration.Practice daily basis Interview and technical discussion by HR and Place students.</p>
              <a href="javascript:" class="btn text_white ps-0">Read More <i class="fa fa-angle-double-right ms-2"></i>
              </a>
            </div>
          </div>
          
          
          
        </div>
      </div>
    </section>
    <!-- end target -->
    
 <!-- start team -->
    <section class="our-team text-center py-5">
      <div class="container">
        <div class="sec-title text-center mb-4">
          <span class="title">Our Student</span>
          <h2>Our Student Got Place At</h2>
          <div class="divider">
            <span class="fa fa-mortar-board"></span>
          </div>
        </div>
        @if($student_profiles_data->count() > 0)
        <div class="student-slick-carousel-wrapper">
          <div class="student-slick-carousel">
            @foreach($student_profiles_data as $index => $instructor)
            <div class="student-slide-item">
              <div class="student-card">
                <div class="student-image-wrapper">
                  @if($instructor->avatar && file_exists(public_path('assets/images/users/' . $instructor->avatar)))
                    <img src="{{ asset('assets/images/users/' . $instructor->avatar) }}" class="student-avatar" alt="{{ $instructor->name }}">
                  @else
                    <img src="{{asset('/')}}assets/front/images/team_{{ ($index % 4) + 1 }}.png" class="student-avatar" alt="{{ $instructor->name }}">
                  @endif
                  <div class="student-badge">
                    <i class="fa fa-check-circle"></i>
                  </div>
                </div>
                <div class="student-info">
                  <h4 class="student-name">{{ $instructor->name }}</h4>
                  <p class="student-label">Placed at</p>
                  @if($instructor->profile_link)
                    <a href="{{ $instructor->profile_link }}" target="_blank" class="company-name">
                      <h5 class="mb-0">{{ $instructor->company_name ?? 'Company Name' }}</h5>
                    </a>
                  @else
                    <h5 class="company-name mb-0">{{ $instructor->company_name ?? 'Company Name' }}</h5>
                  @endif
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>
        @else
        <div class="row">
          <div class="col-12">
            <div class="text-center py-5">
              <h4>No Students Available</h4>
              <p>Our placed students will be displayed here soon!</p>
            </div>
          </div>
        </div>
        @endif
      </div>
    </section>
    <!-- end team -->
    <section class="event-gallery bg-light">
      <div class="sec-title text-center mb-3" data-aos="fade-up" data-aos-duration="550">
        <span class="title">Online Courses</span>
        <h2>Life At Our Campus</h2>
        <div class="divider">
          <span class="fa fa-mortar-board"></span>
        </div>
      </div>
      <div class="container">
          <div class="row">
          <div class="col-md-12">
              <div class="partner_item" data-aos="fade-up" data-aos-duration="150">
           <div class="student_id">
          <div class="gallery-item">
            <img src="{{ asset('assets/front/images/event_1.jpg') }}" class="img-fluid" alt="Campus Life">
            <div class="content d-flex justify-content-between">
              <h5>Campus Life</h5>
              <i class="fa fa-chevron-circle-right fa-2x"></i>
            </div>
          </div>
        </div>
        <div class="student_id">
          <div class="gallery-item">
            <img src="{{ asset('assets/front/images/event_2.jpg') }}" class="img-fluid" alt="Learning">
            <div class="content d-flex justify-content-between">
              <h5>Learning</h5>
              <i class="fa fa-chevron-circle-right fa-2x"></i>
            </div>
          </div>
        </div>
        <div class="student_id">
          <div class="gallery-item">
            <img src="{{ asset('assets/front/images/event_3.jpg') }}" class="img-fluid" alt="Training">
            <div class="content d-flex justify-content-between">
              <h5>Training</h5>
              <i class="fa fa-chevron-circle-right fa-2x"></i>
            </div>
          </div>
        </div>
        <div class="student_id">
          <div class="gallery-item">
            <img src="{{ asset('assets/front/images/event_4.jpg') }}" class="img-fluid" alt="Placement">
            <div class="content d-flex justify-content-between">
              <h5>Placement</h5>
              <i class="fa fa-chevron-circle-right fa-2x"></i>
            </div>
          </div>
        </div>
        <div class="student_id">
          <div class="gallery-item">
            <img src="{{ asset('assets/front/images/event_5.jpg') }}" class="img-fluid" alt="Growth">
            <div class="content d-flex justify-content-between">
              <h5>Growth</h5>
              <i class="fa fa-chevron-circle-right fa-2x"></i>
            </div>
          </div>
        </div>
      </div>
          </div>
      </div>
      </div>
    </section>
    
   
	 <!-- start online course -->
    <section class="online_course py-5">
      <div class="container">
        <div class="sec-title text-center mb-4">
          <span class="title">Our Courses</span>
          <h2 class="text-dark">Job Guarantee Courses We Offer</h2>
          <p class="mb-3">(100% Fees is refundable if we are not able to Place you for Online and offline, Our Online fees are only Rs-4500 INR).</p>
          <div class="divider">
            <span class="fa fa-mortar-board"></span>
          </div>
        </div>
        <div class="job-guarantee-slick-carousel mt-4">
          @forelse($jobGuaranteeCourses as $course)
          <div>
            <div class="newcourse h-100" style="display: flex; flex-direction: column;">
              @if($course->feature_image && file_exists(public_path('assets/images/job-guarantee-courses/' . $course->feature_image)))
                <img src="{{ asset('assets/images/job-guarantee-courses/' . $course->feature_image) }}" class="w100" alt="{{ $course->name }}" style="height: 250px; object-fit: cover;">
              @else
                <img src="{{ asset('assets/front/images/net.jpg') }}" class="w100" alt="{{ $course->name }}" style="height: 250px; object-fit: cover;">
              @endif
              <div class="sec-title p-3" style="flex-grow: 1; display: flex; flex-direction: column;">
                <span class="tit_le mt-3 py-1"><strong>{{ $course->name }}</strong></span>
                @if($course->target_audience)
                  <h6 class="mb-2 pl6">{{ $course->target_audience }}</h6>
                @endif
                <ul style="flex-grow: 1;">
                  @if($course->duration_days)
                    <li><strong>Duration:</strong> {{ $course->duration_days }} Days</li>
                  @endif
                  @if($course->salary_range_min && $course->salary_range_max)
                    <li><strong>Salary Range:</strong> ₹{{ number_format($course->salary_range_min, 0) }} - ₹{{ number_format($course->salary_range_max, 0) }}</li>
                  @endif
                  @if($course->online_fees)
                    <li><strong>Online Fees:</strong> ₹{{ number_format($course->online_fees, 0) }}</li>
                  @else
                    <li><strong>Online Fees:</strong> Free</li>
                  @endif
                  @if($course->placement_guarantee)
                    <li><i class="fa fa-check-circle text-success"></i> <strong>100% Placement Guarantee</strong></li>
                  @endif
                  @if($course->is_refundable)
                    <li><i class="fa fa-redo text-info"></i> <strong>100% Refundable Fees</strong></li>
                  @endif
                </ul>
                <div class="mt-auto">
                  <a href="{{ route('front.job-guarantee-course.detail', $course->slug) }}" class="register d-inline-block mt-3">Register Now</a>
                </div>
              </div>
            </div>
          </div>
          @empty
          <!-- Fallback if no courses added yet -->
          <div>
            <div class="newcourse">
              <img src="{{ asset('assets/front/images/net.jpg') }}" class="w100" alt="course">
              <div class="sec-title p-1">
                <span class="tit_le mt-3 py-1">Job Guarantee Course are below </span>
                <h6 class="mb-0 pl6">( Fresher / Experience )</h6>
                <ul>
                  <li> System Analyst/IT Engineer</li>
                  <li> Basic Hardware & Networking</li>
                  <li> Live organization training Session.</li>
                  <li>Live ITIL Process Session</li>
                  <li> Duration: 45 to 60 Days</li>
                  <li> Minimum Starting Salary range 3.0 Lac to 6.5 Lac</li>
                </ul>
                <a href="" class="register">Register Now</a>
              </div>
            </div>
          </div>
          @endforelse
        </div>
      </div>
    </section>
    <!-- end online course -->

 <!-- start course list -->
    <section class="search-course">
      <div class="container">
        <div class="sec-title text-center mb-5">
          <span class="title">Our Courses</span>
          <h2 class="text-white">Discover Our Featured Courses</h2>
          <div class="divider">
            <span class="fa fa-mortar-board"></span>
          </div>
        </div>
        
        @if($recentCourses->count() > 0)
        <div class="row">
          @foreach($recentCourses->take(6) as $course)
          <div class="col-lg-4 col-md-6 mb-4">
            <div class="course-card" data-aos="fade-up" data-aos-duration="550">
              <div class="course-image">
                @if($course->feature_image && file_exists(public_path('assets/images/course/' . $course->feature_image)))
                  <img src="{{ asset('assets/images/course/' . $course->feature_image) }}" class="img-fluid" alt="{{ $course->name }}">
                @else
                  <img src="{{ asset('assets/front/images/course_1.png') }}" class="img-fluid" alt="{{ $course->name }}">
                @endif
                <div class="course-overlay">
                  <a href="{{ route('front.course.detail', $course->slug) }}" class="btn theme-orange">View Details</a>
                </div>
              </div>
              <div class="course-content p-3">
                @if($course->category)
                <p class="small text-muted mb-1">
                  <i class="fa fa-tag me-1"></i> {{ $course->category->name }}
                </p>
                @endif
                <h5 class="fw-bold">{{ Str::limit($course->name, 50) }}</h5>
                <p class="small">{{ Str::limit(strip_tags($course->description), 100) }}</p>
                @if($course->instructor)
                <p class="small text-muted mb-2">
                  <i class="fa fa-user me-1"></i> {{ $course->instructor->name }}
                </p>
                @endif
                <div class="d-flex justify-content-between align-items-center">
                  @if($course->price)
                  <span class="price fw-bold">
                    ₹{{ number_format($course->price, 0) }}
                  </span>
                  @endif
                  <a href="{{ route('front.course.detail', $course->slug) }}" class="btn theme-blue btn-sm">
                    Learn More <i class="fa fa-angle-double-right ms-1"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
          @endforeach
        </div>
        <div class="text-center mt-4">
          <a href="{{ route('front.course.list') }}" class="btn theme-orange theme-btn">View All Courses</a>
        </div>
        @else
        <div class="row">
          <div class="col-12">
            <div class="text-center py-5">
              <h4>No Courses Available</h4>
              <p>Check back soon for exciting new courses!</p>
            </div>
          </div>
        </div>
        @endif
      </div>
    </section>
    <!-- end course list -->
  	<!-- start event listing -->
    <section class="event-listing">
      <div class="container">
           <div class="sec-title text-center mb-5">
          <span class="title">Partners</span>
          <h2 class="text-dark">Our Hiring <span style="color:#37856f">Partners</span></h2>
          <div class="divider">
            <span class="fa fa-mortar-board"></span>
          </div>
        </div>
        @if($partners->count() > 0)
        <div class="partners-marquee-wrapper">
          <div class="partners-marquee-track">
            @foreach($partners as $partner)
            <div class="partner-logo-card">
              <img src="{{asset('/')}}assets/images/partners/{{$partner->logo}}" class="img-fluid" alt="{{$partner->name}}">
            </div>
            @endforeach
            {{-- duplicated so the track can loop seamlessly --}}
            @foreach($partners as $partner)
            <div class="partner-logo-card" aria-hidden="true">
              <img src="{{asset('/')}}assets/images/partners/{{$partner->logo}}" class="img-fluid" alt="">
            </div>
            @endforeach
          </div>
        </div>
        @else
        <div class="row">
          <p>No Partners Found</p>
        </div>
        @endif
      </div>
    </section>
    <!-- end event listing -->
	  <!-- start video & FAQ -->
    <section class="video-faq">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-6 col-md-6 ps-0 small-screen">
            <div class="video-area">
              <div class="video-icon">
                <!--<a href="https://www.youtube.com/watch?v=YLN1Argi7ik" class="animated pulse" data-fancybox="gallery">-->
                <!--  <span>sasa</span>-->
                <!--</a>-->
              </div>
            </div>
          </div>
          <div class="col-lg-6 col-md-6 p-5" data-aos="fade-up" data-aos-duration="550">
            <div class="sec-title bg-fill">
              <span class="title">FAQUALITY ASK QUESTION</span>
              <h2 class="text-white">Some FAQ’s</h2>
              <div class="divider">
                <span class="fa fa-mortar-board"></span>
              </div>
            </div>
            <div class="accordion" id="accordionExample">
              <div class="accordion-item">
                <h2 class="accordion-header" id="headingOne">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    Which type of course you want to learn?
                  </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                    <p class="mb-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent nisl lorem, dictum id pellentesque at, vestibulum ut arcu. Curabitur erat libero, egestas eu tincidunt ac, rutrum ac justo. Vivamus condimentum laoreet lectus, blandit posuere tortor aliquam vitae. Curabitur molestie eros.</p>
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h2 class="accordion-header" id="headingTwo">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    How can you get your result?
                  </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                    <p class="mb-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent nisl lorem, dictum id pellentesque at, vestibulum ut arcu. Curabitur erat libero, egestas eu tincidunt ac, rutrum ac justo. Vivamus condimentum laoreet lectus, blandit posuere tortor aliquam vitae. Curabitur molestie eros.</p>
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h2 class="accordion-header" id="headingThree">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    How can you contact us?
                  </button>
                </h2>
                <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                    <p class="mb-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent nisl lorem, dictum id pellentesque at, vestibulum ut arcu. Curabitur erat libero, egestas eu tincidunt ac, rutrum ac justo. Vivamus condimentum laoreet lectus, blandit posuere tortor aliquam vitae. Curabitur molestie eros.</p>
                  </div>
                </div>
              </div>
            </div>
           
          </div>
        </div>
      </div>
    </section>
    <!-- end video & FAQ -->
	<!-- start event gallery -->
	

    <section class="event-gallery bg-light">
      <div class="sec-title text-center mb-3" data-aos="fade-up" data-aos-duration="550">
        <span class="title">Online Courses</span>
        <h2>Life At Our Campus</h2>
        <div class="divider">
          <span class="fa fa-mortar-board"></span>
        </div>
      </div>
      <div class="autoplay" data-aos="fade-up" data-aos-duration="550">
        <div>
          <div class="gallery-item">
            <img src="{{asset('/')}}assets/front/images/event_1.jpg" class="img-fluid" alt="Event">
            <div class="content d-flex justify-content-between">
              <h5>content</h5>
              <i class="fa fa-chevron-circle-right fa-2x"></i>
            </div>
          </div>
        </div>
        <div>
          <div class="gallery-item">
            <img src="{{asset('/')}}assets/front/images/event_2.jpg" class="img-fluid" alt="Event">
            <div class="content d-flex justify-content-between">
              <h5>content</h5>
              <i class="fa fa-chevron-circle-right fa-2x"></i>
            </div>
          </div>
        </div>
        <div>
          <div class="gallery-item">
            <img src="{{asset('/')}}assets/front/images/event_3.jpg" class="img-fluid" alt="Event">
            <div class="content d-flex justify-content-between">
              <h5>content</h5>
              <i class="fa fa-chevron-circle-right fa-2x"></i>
            </div>
          </div>
        </div>
        <div>
          <div class="gallery-item">
            <img src="{{asset('/')}}assets/front/images/event_4.jpg" class="img-fluid" alt="Event">
            <div class="content d-flex justify-content-between">
              <h5>content</h5>
              <i class="fa fa-chevron-circle-right fa-2x"></i>
            </div>
          </div>
        </div>
        <div>
          <div class="gallery-item">
            <img src="{{asset('/')}}assets/front/images/event_5.jpg" class="img-fluid" alt="Event">
            <div class="content d-flex justify-content-between">
              <h5>content</h5>
              <i class="fa fa-chevron-circle-right fa-2x"></i>
            </div>
          </div>
        </div>
        <div>
          <div class="gallery-item">
            <img src="{{asset('/')}}assets/front/images/event_1.jpg" class="img-fluid" alt="Event">
            <div class="content d-flex justify-content-between">
              <h5>content</h5>
              <i class="fa fa-chevron-circle-right fa-2x"></i>
            </div>
          </div>
        </div>
        <div>
          <div class="gallery-item">
            <img src="{{asset('/')}}assets/front/images/event_2.jpg" class="img-fluid" alt="Event">
            <div class="content d-flex justify-content-between">
              <h5>content</h5>
              <i class="fa fa-chevron-circle-right fa-2x"></i>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- end event gallery -->



 <!-- start contact us -->
    <section class="contact-us mt-5">
      <div class="container">
        <div class="row">
          <div class="col-md-12 contact-us-block">
            <div class="border-line"></div>
            <div class="row">
              <div class="col-lg-6 col-md-12 py-5">
                <h3 class="text-center fw-bold">Student Review</h3>
                @if($testimonials->count() > 0)
                <div class="single-item">
                  @foreach($testimonials as $index => $testimonial)
                  <div class="text-center py-4">
                    @if($testimonial->image && file_exists(public_path('assets/images/testimonials/' . $testimonial->image)))
                      <img src="{{ asset('assets/images/testimonials/' . $testimonial->image) }}" class="img-fluid m-auto d-block rounded-circle" width="80" height="80" alt="{{ $testimonial->name }}">
                    @else
                      <img src="{{asset('/')}}assets/front/images/{{ ($index % 3) + 1 }}.png" class="img-fluid m-auto d-block" alt="{{ $testimonial->name }}">
                    @endif
                    <h5 class="mt-3 fw-bold">{{ $testimonial->name }}</h5>
                    @if($testimonial->designation)
                    <p class="small text-muted">{{ $testimonial->designation }}{{ $testimonial->company ? ' at ' . $testimonial->company : '' }}</p>
                    @endif
                    <div class="rating mb-2">
                      @for($i = 1; $i <= 5; $i++)
                        <i class="fa fa-star{{ $i <= $testimonial->rating ? '' : '-o' }} color-orange"></i>
                      @endfor
                    </div>
                    <h6>"{{ $testimonial->testimonial }}"</h6>
                  </div>
                  @endforeach
                  <button class="slick-prev slick-arrow" aria-label="Previous" type="button"> Previous </button>
                  <button class="slick-next slick-arrow" aria-label="Next" type="button">Next </button>
                </div>
                @else
                <div class="text-center py-5">
                  <h4>No Reviews Available</h4>
                  <p>Student reviews will be displayed here soon!</p>
                </div>
                @endif
              </div>
              <div class="col-md-6 hidden-md">
                <div class="joinus-content theme-orange mx-5">
                  <p class="text-uppercase fw-bold mb-0">Join Us</p>
                  <h2 class="fw-bold mb-3">Talk With Our Expert</h2>
                  <form id="joinUsFormDesktop">
                    @csrf
                    <div class="mb-3">
                      <label for="exampleInputName">Name <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" id="exampleInputName" name="name" placeholder="Enter Your Name" required>
                    </div>
                    <div class="mb-3">
                      <label for="exampleInputEmail1">Email address <span class="text-danger">*</span></label>
                      <input type="email" class="form-control" id="exampleInputEmail1" name="email" placeholder="Enter Your Email" required>
                    </div>
                    <div class="mb-3">
                      <label for="exampleInputPhone1">Phone Number <span class="text-danger">*</span></label>
                      <input type="tel" class="form-control" id="exampleInputPhone1" name="phone" placeholder="Enter Your Phone Number" required>
                    </div>
                    <div class="mb-3">
                      <label for="exampleFormControlSelect1">Course Interest <span class="text-danger">*</span></label>
                      <select class="form-control" id="exampleFormControlSelect1" name="course_interest" required>
                        <option value="">Select a Course</option>
                        @if($allCourses->count() > 0)
                          @foreach($allCourses as $course)
                            <option value="{{ $course->name }}">{{ $course->name }}</option>
                          @endforeach
                        @else
                          <option value="Web Design">Web Design</option>
                          <option value="UX/UI Design">UX/UI Design</option>
                          <option value="Business Management">Business Management</option>
                          <option value="Business Analysis">Business Analysis</option>
                          <option value="Web Development">Web Development</option>
                        @endif
                      </select>
                    </div>
                    <button type="submit" class="btn read-more">Let's Start To Talk <i class="fa fa-long-arrow-alt-right ms-1"></i></button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- end contact us -->
    
 <!-- start join us -->
    <section class="pt-5">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="joinus-content theme-orange mx-5 hidden-lg">
              <p class="text-uppercase fw-bold mb-0">Join Us</p>
              <h2 class="fw-bold mb-3">Talk With Our Expert</h2>
              <form id="joinUsFormMobile">
                @csrf
                <div class="mb-3">
                  <label for="exampleInputName1">Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="exampleInputName1" name="name" placeholder="Enter Your Name" required>
                </div>
                <div class="mb-3">
                  <label for="exampleInputEmail2">Email address <span class="text-danger">*</span></label>
                  <input type="email" class="form-control" id="exampleInputEmail2" name="email" placeholder="Enter Your Email" required>
                </div>
                <div class="mb-3">
                  <label for="exampleInputPhone2">Phone Number <span class="text-danger">*</span></label>
                  <input type="tel" class="form-control" id="exampleInputPhone2" name="phone" placeholder="Enter Your Phone Number" required>
                </div>
                <div class="mb-3">
                  <label for="exampleFormControlSelect3">Course Interest <span class="text-danger">*</span></label>
                  <select class="form-control" id="exampleFormControlSelect3" name="course_interest" required>
                    <option value="">Select a Course</option>
                    @if($allCourses->count() > 0)
                      @foreach($allCourses as $course)
                        <option value="{{ $course->name }}">{{ $course->name }}</option>
                      @endforeach
                    @else
                      <option value="Web Design">Web Design</option>
                      <option value="UX/UI Design">UX/UI Design</option>
                      <option value="Business Management">Business Management</option>
                      <option value="Business Analysis">Business Analysis</option>
                      <option value="Web Development">Web Development</option>
                    @endif
                  </select>
                </div>
                <button type="submit" class="btn read-more">Let's Start To Talk <i class="fa fa-long-arrow-alt-right ms-1"></i></button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- end join us -->
  <!-- start blog -->
    <section class="blog">
      <div class="container">
        <div class="sec-title text-center mb-3">
          <span class="title">BLOG & NEWS</span>
          <h2>We keep you always updated with <br> our fresh blog posts </h2>
          <div class="divider">
            <span class="fa fa-mortar-board"></span>
          </div>
        </div>
        @if($recentBlogs->count() > 0)
        <div class="row">
          @foreach($recentBlogs as $index => $blog)
          <div class="col-lg-4 col-md-6 mb-4">
            <div class="post mb-xl-0 mb-lg-0 mb-md-0 mb-5" data-aos="fade-up" data-aos-duration="550">
              @if($blog->feature_image && file_exists(public_path('assets/images/blog/' . $blog->feature_image)))
                <img src="{{ asset('assets/images/blog/' . $blog->feature_image) }}" class="img-fluid" alt="{{ $blog->name }}">
              @else
                <img src="{{ asset('assets/front/images/blog1.jpg') }}" class="img-fluid" alt="{{ $blog->name }}">
              @endif
              <div class="post_inner p-3">
                <p class="mb-1 small" style="color:#ff6b35;font-weight:600;"><i class="fa fa-calendar me-1"></i> {{ $blog->created_at->format('jS F, Y') }}</p>
                <h5 class="fw-bold mb-2">{{ Str::limit($blog->name, 60) }}</h5>
                <p class="text-muted small">{{ Str::limit(strip_tags($blog->description), 115) }}</p>
                <div class="comment d-flex flex-wrap gap-2 mb-3">
                  <span class="small"><i class="fa fa-user me-1" style="color:#ff6b35;"></i>{{ $blog->author ? $blog->author->name : 'Admin' }}</span>
                  <span class="small"><i class="fa fa-clock-o me-1" style="color:#ff6b35;"></i>{{ $blog->created_at->diffForHumans() }}</span>
                </div>
                <a href="{{ route('front.blog.detail', $blog->slug) }}" class="btn read-more mt-2">Read More <i class="fa fa-angle-right ms-1"></i></a>
              </div>
            </div>
          </div>
          @endforeach
        </div>
        <div class="text-center mt-4">
          <a href="{{ route('front.blog.list') }}" class="btn theme-orange theme-btn">View All Blogs</a>
        </div>
        @else
        <!-- Fallback static blog section if no dynamic blogs -->
        <div class="row">
          <div class="col-md-4">
            <div class="post mb-xl-0 mb-lg-0 mb-md-0 mb-5" data-aos="fade-up" data-aos-duration="550">
              <img src="{{asset('/')}}assets/front/images/blog1.jpg" class="img-fluid" alt="Blog">
              <div class="post_inner p-3">
                <p class="mb-1">13th March,2019 </p>
                <h5 class="fw-bold">Education breeds confidence. Confidence breeds hope.</h5>
                <p>Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old.</p>
                <div class="comment d-flex">
                  <span class="me-3">
                    <i class="fa fa-user me-3 color-orange"></i>Admin </span>
                  <span class="me-3">
                    <i class="fa fa-comments me-3 color-orange"></i>Comments </span>
                </div>
                <a href="blog-detail.html" class="btn color-orange read-more mt-3">Read More</a>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="post mb-xl-0 mb-lg-0 mb-md-0 mb-5" data-aos="fade-up" data-aos-duration="550">
              <img src="{{asset('/')}}assets/front/images/blog_2.jpg" class="img-fluid" alt="Blog">
              <div class="post_inner p-3">
                <p class="mb-1">13th March,2019 </p>
                <h5 class="fw-bold">Education is the key to unlock the golden door of freedom.</h5>
                <p>Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old.</p>
                <div class="comment d-flex">
                  <span class="me-3">
                    <i class="fa fa-user me-3 color-orange"></i>Admin </span>
                  <span class="me-3">
                    <i class="fa fa-comments me-3 color-orange"></i>Comments </span>
                </div>
                <a href="blog-detail.html" class="btn color-orange read-more mt-3">Read More</a>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="post " data-aos="fade-up" data-aos-duration="550">
              <img src="{{asset('/')}}assets/front/images/blog_3.jpg" class="img-fluid" alt="Blog">
              <div class="post_inner p-3">
                <p class="mb-1">13th March,2019 </p>
                <h5 class="fw-bold">Failure is the opportunity to begin again more intelligently.</h5>
                <p>Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old.</p>
                <div class="comment d-flex">
                  <span class="me-3">
                    <i class="fa fa-user me-3 color-orange"></i>Admin </span>
                  <span class="me-3">
                    <i class="fa fa-comments me-3 color-orange"></i>Comments </span>
                </div>
                <a href="blog-detail.html" class="btn color-orange read-more mt-3">Read More</a>
              </div>
            </div>
          </div>
        </div>
        @endif
      </div>
    </section>
    <!-- end blog -->

  @endsection
  
  @push('custom-scripts')
  <script>
  $(document).ready(function() {
    // Handle Join Us form submission (Desktop)
    $('#joinUsFormDesktop').on('submit', function(e) {
      e.preventDefault();
      
      let form = $(this);
      let submitBtn = form.find('button[type="submit"]');
      let originalText = submitBtn.html();
      
      // Validate form fields
      let name = form.find('input[name="name"]').val();
      let email = form.find('input[name="email"]').val();
      let phone = form.find('input[name="phone"]').val();
      let course = form.find('select[name="course_interest"]').val();
      
      if (!name || !email || !phone || !course) {
        Swal.fire({
          icon: 'error',
          title: 'Validation Error!',
          text: 'Please fill in all required fields.',
          confirmButtonColor: '#ff6b35'
        });
        return;
      }
      
      // Disable submit button and show loading
      submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Submitting...');
      
      $.ajax({
        url: '{{ route("front.submit-join-us") }}',
        type: 'POST',
        data: form.serialize(),
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
          if (response.status) {
            Swal.fire({
              icon: 'success',
              title: 'Success!',
              text: response.msg,
              confirmButtonColor: '#ff6b35'
            });
            form[0].reset();
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Error!',
              text: response.msg,
              confirmButtonColor: '#ff6b35'
            });
          }
        },
        error: function(xhr) {
          let errors = xhr.responseJSON?.errors || {};
          let errorMsg = 'Please check the form and try again.';
          
          if (Object.keys(errors).length > 0) {
            errorMsg = Object.values(errors).flat().join('<br>');
          } else if (xhr.responseJSON?.msg) {
            errorMsg = xhr.responseJSON.msg;
          }
          
          Swal.fire({
            icon: 'error',
            title: 'Validation Error!',
            html: errorMsg,
            confirmButtonColor: '#ff6b35'
          });
        },
        complete: function() {
          // Re-enable submit button
          submitBtn.prop('disabled', false).html(originalText);
        }
      });
    });

    // Handle Join Us form submission (Mobile)
    $('#joinUsFormMobile').on('submit', function(e) {
      e.preventDefault();
      
      let form = $(this);
      let submitBtn = form.find('button[type="submit"]');
      let originalText = submitBtn.html();
      
      // Validate form fields
      let name = form.find('input[name="name"]').val();
      let email = form.find('input[name="email"]').val();
      let phone = form.find('input[name="phone"]').val();
      let course = form.find('select[name="course_interest"]').val();
      
      if (!name || !email || !phone || !course) {
        Swal.fire({
          icon: 'error',
          title: 'Validation Error!',
          text: 'Please fill in all required fields.',
          confirmButtonColor: '#ff6b35'
        });
        return;
      }
      
      // Disable submit button and show loading
      submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Submitting...');
      
      $.ajax({
        url: '{{ route("front.submit-join-us") }}',
        type: 'POST',
        data: form.serialize(),
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
          if (response.status) {
            Swal.fire({
              icon: 'success',
              title: 'Success!',
              text: response.msg,
              confirmButtonColor: '#ff6b35'
            });
            form[0].reset();
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Error!',
              text: response.msg,
              confirmButtonColor: '#ff6b35'
            });
          }
        },
        error: function(xhr) {
          let errors = xhr.responseJSON?.errors || {};
          let errorMsg = 'Please check the form and try again.';
          
          if (Object.keys(errors).length > 0) {
            errorMsg = Object.values(errors).flat().join('<br>');
          } else if (xhr.responseJSON?.msg) {
            errorMsg = xhr.responseJSON.msg;
          }
          
          Swal.fire({
            icon: 'error',
            title: 'Validation Error!',
            html: errorMsg,
            confirmButtonColor: '#ff6b35'
          });
        },
        complete: function() {
          // Re-enable submit button
          submitBtn.prop('disabled', false).html(originalText);
        }
      });
    });
  });
  </script>
   <script>
        $(document).ready(function(){
            /*event gallery slider*/
$('.partner_item').not('.slick-initialized').slick({
    slidesToShow: 4,
    slidesToScroll: 1,
    centerMargin: '40px',
    autoplay: true,
    autoplaySpeed: 2000,
    responsive: [{
        breakpoint: 992,
        settings: {
            arrows: false,
            centerMode: true,
            centerPadding: '40px',
            slidesToShow: 4
        }
    },
        {
            breakpoint: 768,
            settings: {
                arrows: false,
                centerMode: false,
                centerPadding: '40px',
                slidesToShow: 3
            }
        },
        {
            breakpoint: 600,
            settings: {
                arrows: false,
                centerMode: false,
                centerPadding: '40px',
                slidesToShow: 2
            }
        },
        {
            breakpoint: 480,
            settings: {
                arrows: false,
                centerMode: false,
                centerPadding: '40px',
                slidesToShow: 1
            }
        }
    ]
});

            /*Job Guarantee Courses Carousel*/
            $('.job-guarantee-slick-carousel').not('.slick-initialized').slick({
                slidesToShow: 3,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 3000,
                dots: true,
                arrows: true,
                prevArrow: '<button type="button" class="slick-prev"><i class="fa fa-chevron-left"></i></button>',
                nextArrow: '<button type="button" class="slick-next"><i class="fa fa-chevron-right"></i></button>',
                responsive: [{
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 3,
                        slidesToScroll: 1,
                        dots: true,
                        arrows: true
                    }
                },
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 1,
                        dots: true,
                        arrows: true
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 1,
                        dots: true,
                        arrows: false,
                        centerMode: false
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        dots: true,
                        arrows: false,
                        centerMode: true,
                        centerPadding: '20px'
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        dots: true,
                        arrows: false,
                        centerMode: false
                    }
                }
            ]
            });

            /*Student Slick Carousel*/
            $('.student-slick-carousel').not('.slick-initialized').slick({
                slidesToShow: 4,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 2500,
                dots: true,
                arrows: true,
                prevArrow: '<button type="button" class="slick-prev"><i class="fa fa-chevron-left"></i></button>',
                nextArrow: '<button type="button" class="slick-next"><i class="fa fa-chevron-right"></i></button>',
                responsive: [{
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 4,
                        slidesToScroll: 1,
                        dots: true,
                        arrows: true
                    }
                },
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 3,
                        slidesToScroll: 1,
                        dots: true,
                        arrows: true
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 1,
                        dots: true,
                        arrows: false,
                        centerMode: false
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 1,
                        dots: true,
                        arrows: false,
                        centerMode: false
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        dots: true,
                        arrows: false,
                        centerMode: true,
                        centerPadding: '20px'
                    }
                }
            ]
            });
        })
    </script>
  @endpush