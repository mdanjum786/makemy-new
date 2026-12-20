@extends('front.layouts.layout2')

@section('title', $internship->meta_title ?? ($internship->title ?? 'Internship Program') . ' | ' . ($config_data->site_name ?? 'makemycarrier'))
@section('meta_keywords', $internship->meta_keywords ?? 'internship program, career, training')
@section('meta_description', $internship->meta_description ?? 'Kickstart your career with our internship program')

@section('content')

<style>
    /* ── Hero ──────────────────────────────────────────────────── */
    .internship-hero {
        position: relative;
        padding: 100px 0 80px;
        color: #fff;
        overflow: hidden;
        background: linear-gradient(135deg, #37856f 0%, #ff6b35 100%);
    }
    .internship-hero.has-banner {
        background: none;
    }
    .hero-bg {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }
    .hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(55,133,111,.82) 0%, rgba(255,107,53,.75) 100%);
    }
    .internship-hero-content {
        position: relative;
        z-index: 1;
    }
    .internship-hero h1 {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0,0,0,.2);
    }
    .internship-hero p { font-size: 1.2rem; opacity: .95; }
    .breadcrumb-custom { background: transparent; padding: 0; margin: 0; }
    .breadcrumb-custom a { color: rgba(255,255,255,.9); text-decoration: none; }
    .breadcrumb-custom a:hover { color: #fff; }

    /* ── Sections ─────────────────────────────────────────────── */
    .internship-section { padding: 80px 0; }
    .section-title { text-align: center; margin-bottom: 60px; }
    .section-title span {
        display: inline-block;
        font-size: 1.1rem; font-weight: 600;
        color: #ff6b35; text-transform: uppercase;
        letter-spacing: 2px; margin-bottom: 15px;
    }
    .section-title h2 { font-size: 2.8rem; font-weight: 700; color: #333; margin-bottom: 20px; }
    .section-title h2 span { color: #37856f; font-size: inherit; text-transform: none; letter-spacing: normal; }
    .section-title p { font-size: 1.1rem; color: #666; max-width: 700px; margin: 0 auto; }

    /* ── Feature Cards ────────────────────────────────────────── */
    .feature-card {
        background: #fff; padding: 40px 30px; border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,.08);
        transition: all .4s ease; height: 100%;
        text-align: center; border: 2px solid transparent;
    }
    .feature-card:hover { transform: translateY(-15px); box-shadow: 0 20px 60px rgba(0,0,0,.15); border-color: #ff6b35; }
    .feature-icon {
        width: 100px; height: 100px; margin: 0 auto 25px;
        background: linear-gradient(135deg,#ff6b35,#37856f);
        border-radius: 20px; display: flex; align-items: center;
        justify-content: center; font-size: 2.5rem; color: #fff;
        box-shadow: 0 10px 30px rgba(255,107,53,.3); transition: all .3s ease;
    }
    .feature-card:hover .feature-icon { transform: scale(1.1) rotate(5deg); }
    .feature-card h3 { font-size: 1.5rem; font-weight: 700; color: #333; margin-bottom: 15px; }
    .feature-card p { color: #666; line-height: 1.8; margin: 0; }

    /* ── Benefit items ────────────────────────────────────────── */
    .benefit-item {
        display: flex; align-items: flex-start; gap: 20px;
        padding: 30px; background: #fff; border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,.06);
        transition: all .3s ease; margin-bottom: 25px;
    }
    .benefit-item:hover { transform: translateX(10px); box-shadow: 0 10px 30px rgba(0,0,0,.1); }
    .benefit-icon {
        min-width: 60px; height: 60px;
        background: linear-gradient(135deg,#37856f,#ff6b35);
        border-radius: 15px; display: flex;
        align-items: center; justify-content: center;
        font-size: 1.8rem; color: #fff; flex-shrink: 0;
    }
    .benefit-content h4 { font-size: 1.3rem; font-weight: 700; color: #333; margin-bottom: 10px; }
    .benefit-content p { color: #666; line-height: 1.7; margin: 0; }

    /* ── Stats ────────────────────────────────────────────────── */
    .stats-card {
        background: linear-gradient(135deg,#37856f,#ff6b35);
        padding: 40px; border-radius: 20px; color: #fff;
        text-align: center; height: 100%;
    }
    .stats-number { font-size: 3rem; font-weight: 800; margin-bottom: 10px; }
    .stats-label { font-size: 1.1rem; opacity: .95; }

    /* ── FAQ ──────────────────────────────────────────────────── */
    .faq-accordion { background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,.08); }
    .faq-item { border-bottom: 1px solid #eee; }
    .faq-item:last-child { border-bottom: none; }
    .faq-question {
        width: 100%; padding: 25px 30px;
        background: transparent; border: none; text-align: left;
        font-size: 1.15rem; font-weight: 600; color: #333;
        cursor: pointer; display: flex; justify-content: space-between;
        align-items: center; transition: all .3s ease;
    }
    .faq-question:hover { color: #ff6b35; background: #f9f9f9; }
    .faq-question i { color: #ff6b35; transition: transform .3s ease; }
    .faq-question[aria-expanded="true"] i { transform: rotate(180deg); }
    .faq-answer { padding: 0 30px 25px; color: #666; line-height: 1.8; }

    /* ── Enquiry Form ─────────────────────────────────────────── */
    .enquiry-section { background: linear-gradient(135deg,#f8f9fa,#e9ecef); }
    .enquiry-card { background: #fff; padding: 50px; border-radius: 25px; box-shadow: 0 20px 60px rgba(0,0,0,.1); }
    .form-label { font-weight: 600; color: #333; margin-bottom: 10px; display: block; }
    .form-control { border: 2px solid #e9ecef; border-radius: 12px; padding: 15px 20px; font-size: 1rem; transition: all .3s ease; }
    .form-control:focus { border-color: #ff6b35; box-shadow: 0 0 0 .2rem rgba(255,107,53,.15); }
    .form-control.is-invalid { border-color: #dc3545; }
    .invalid-feedback { color: #dc3545; font-size: .875rem; margin-top: 5px; }
    .valid-feedback { color: #28a745; font-size: .875rem; margin-top: 5px; }
    .submit-btn {
        background: linear-gradient(135deg,#ff6b35,#37856f);
        border: none; padding: 15px 40px; font-size: 1.1rem;
        font-weight: 600; color: #fff; border-radius: 12px;
        cursor: pointer; transition: all .3s ease; width: 100%;
    }
    .submit-btn:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(255,107,53,.4); }
    .submit-btn:disabled { opacity: .7; cursor: not-allowed; transform: none; }

    @media (max-width: 768px) {
        .internship-hero h1 { font-size: 2.5rem; }
        .section-title h2 { font-size: 2rem; }
        .enquiry-card { padding: 30px 20px; }
    }
</style>

{{-- ── Hero Section ──────────────────────────────────────────────── --}}
<section class="internship-hero {{ $internship && $internship->banner_image ? 'has-banner' : '' }}">
    @if($internship && $internship->banner_image && file_exists(public_path('assets/images/internship/'.$internship->banner_image)))
        <div class="hero-bg" style="background-image:url('{{ asset('assets/images/internship/'.$internship->banner_image) }}')"></div>
        <div class="hero-overlay"></div>
    @endif
    <div class="container">
        <div class="internship-hero-content text-center">
            <h1>{{ $internship->title ?? 'Internship Program' }}</h1>
            <p class="mb-4">{{ $internship->subtitle ?? 'Kickstart Your Career with Industry-Leading Internships' }}</p>
            <nav aria-label="breadcrumb" class="d-flex justify-content-center">
                <ol class="breadcrumb breadcrumb-custom">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">
                        {{ $internship->title ?? 'Internship Program' }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>
</section>

{{-- ── Features Section ──────────────────────────────────────────── --}}
@php
    $features = $internship->features ?? [
        'fa fa-laptop-code|Hands-On Projects|Work on real-world projects that give you practical experience and build your portfolio',
        'fa fa-users|Expert Mentorship|Learn from industry professionals who guide you every step of your internship journey',
        'fa fa-certificate|Certificate of Completion|Receive an industry-recognized certificate that adds value to your resume',
        'fa fa-briefcase|Placement Assistance|Get help with job placements and interview preparation after your internship',
        'fa fa-comments|Regular Feedback|Get constructive feedback to help you improve and grow professionally',
        'fa fa-network-wired|Networking Opportunities|Connect with professionals and fellow interns to build your professional network',
    ];
@endphp
<section class="internship-section">
    <div class="container">
        <div class="section-title">
            <span>What We Offer</span>
            <h2>Our <span>Internship Program</span> Features</h2>
            <p>We provide a comprehensive internship experience that prepares you for real-world challenges</p>
        </div>
        <div class="row">
            @foreach($features as $idx => $feature)
                @php
                    $parts = is_string($feature)
                        ? array_map('trim', explode('|', $feature, 3))
                        : [(is_array($feature) ? ($feature['icon'] ?? 'fa fa-star') : 'fa fa-star'),
                           (is_array($feature) ? ($feature['title'] ?? $feature) : $feature),
                           (is_array($feature) ? ($feature['description'] ?? '') : '')];
                    $icon  = $parts[0] ?? 'fa fa-star';
                    $title = $parts[1] ?? $feature;
                    $desc  = $parts[2] ?? '';
                    $delay = ($idx % 3) * 100;
                @endphp
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="550"
                     @if($delay) data-aos-delay="{{ $delay }}" @endif>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="{{ $icon }}"></i>
                        </div>
                        <h3>{{ $title }}</h3>
                        @if($desc)<p>{{ $desc }}</p>@endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── Benefits Section ──────────────────────────────────────────── --}}
@php
    $benefits = $internship->benefits ?? [
        'fa fa-rocket|Fast-Track Your Career|Gain practical experience that makes you job-ready upon completion',
        'fa fa-book|Learn Latest Technologies|Work with cutting-edge tools and technologies used in the industry today',
        'fa fa-star|Build Your Portfolio|Create impressive projects that showcase your skills to potential employers',
        'fa fa-handshake-o|Industry Connections|Build relationships with professionals that can help your career growth',
    ];
    $stats = [
        ['number' => $internship->interns_trained ?? '500+', 'label' => 'Interns Trained'],
        ['number' => $internship->placement_rate   ?? '95%', 'label' => 'Placement Rate'],
        ['number' => $internship->partner_companies ?? '50+','label' => 'Partner Companies'],
        ['number' => $internship->avg_rating        ?? '4.8','label' => 'Avg Rating'],
    ];
@endphp
<section class="internship-section bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="section-title text-left">
                    <span>Why Join Us</span>
                    <h2>Benefits of Our <span>Internship</span></h2>
                </div>
                <div class="benefits-list">
                    @foreach($benefits as $idx => $benefit)
                        @php
                            $bparts = is_string($benefit)
                                ? array_map('trim', explode('|', $benefit, 3))
                                : [($benefit['icon'] ?? 'fa fa-check'),
                                   ($benefit['title'] ?? ''),
                                   ($benefit['description'] ?? '')];
                            $bDelay = $idx * 100;
                        @endphp
                        <div class="benefit-item" data-aos="fade-right" data-aos-duration="550"
                             @if($bDelay) data-aos-delay="{{ $bDelay }}" @endif>
                            <div class="benefit-icon">
                                <i class="{{ $bparts[0] ?? 'fa fa-check' }}"></i>
                            </div>
                            <div class="benefit-content">
                                <h4>{{ $bparts[1] ?? '' }}</h4>
                                @if(!empty($bparts[2]))<p>{{ $bparts[2] }}</p>@endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-6">
                <div class="row">
                    @foreach($stats as $stat)
                        <div class="col-md-6 mb-4">
                            <div class="stats-card">
                                <div class="stats-number">{{ $stat['number'] }}</div>
                                <div class="stats-label">{{ $stat['label'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── FAQ Section ───────────────────────────────────────────────── --}}
@php
    $faqs = $internship->faqs ?? [
        ['question' => 'What are the eligibility criteria for the internship?',
         'answer'   => 'Our internship program is open to students and fresh graduates who are passionate about learning and building a career in their chosen field.'],
        ['question' => 'What is the duration of the internship?',
         'answer'   => 'Our internship durations vary from 4 weeks to 6 months depending on the program you choose.'],
        ['question' => 'Is this a paid or unpaid internship?',
         'answer'   => 'We offer both paid and unpaid internship opportunities based on the program and your performance.'],
        ['question' => 'Do you provide online or offline internships?',
         'answer'   => 'We offer both online (remote) and offline (in-person) internship options.'],
        ['question' => 'Will I get a certificate after completion?',
         'answer'   => 'Yes! All successful interns receive an industry-recognized certificate of completion.'],
    ];
@endphp
@if(count($faqs))
<section class="internship-section">
    <div class="container">
        <div class="section-title">
            <span>Got Questions?</span>
            <h2>Frequently Asked <span>Questions</span></h2>
            <p>Find answers to common questions about our internship program</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="faq-accordion" id="internshipFAQ">
                    @foreach($faqs as $i => $faq)
                        @php
                            $q = is_array($faq) ? ($faq['question'] ?? '') : $faq;
                            $a = is_array($faq) ? ($faq['answer']   ?? '') : '';
                        @endphp
                        <div class="faq-item">
                            <button class="faq-question {{ $i > 0 ? 'collapsed' : '' }}"
                                    type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq{{ $i }}"
                                    aria-expanded="{{ $i === 0 ? 'true' : 'false' }}">
                                {{ $q }}
                                <i class="fa fa-chevron-down"></i>
                            </button>
                            <div id="faq{{ $i }}" class="collapse {{ $i === 0 ? 'show' : '' }}"
                                 data-bs-parent="#internshipFAQ">
                                <div class="faq-answer">{{ $a }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- ── Enquiry Section ────────────────────────────────────────────── --}}
@php
    $internshipTypes = $internship->internship_types ?? [
        'Web Development','Mobile App Development','UI/UX Design',
        'Digital Marketing','Data Science','Graphic Design','Other',
    ];
@endphp
<section class="internship-section enquiry-section">
    <div class="container">
        <div class="section-title">
            <span>Get Started</span>
            <h2>Enroll in Our <span>Internship Program</span></h2>
            <p>Fill out the form below and our team will get in touch with you soon</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="enquiry-card">
                    <form id="internshipEnquiryForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label" for="name">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Enter your full name" required>
                                <div class="invalid-feedback" id="nameError"></div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label" for="email">Email Address <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                                    <button type="button" class="btn btn-outline-secondary" id="sendEmailOtpBtn">Send OTP</button>
                                </div>
                                <div class="invalid-feedback" id="emailError"></div>
                                <div class="valid-feedback" id="emailSuccess"></div>
                                <div class="mt-2" id="emailOtpSection" style="display:none;">
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="emailOtp" placeholder="Enter OTP" maxlength="6">
                                        <button type="button" class="btn btn-outline-success" id="verifyEmailOtpBtn">Verify</button>
                                    </div>
                                    <div class="text-success mt-1" id="emailVerified" style="display:none;">
                                        <i class="fa fa-check-circle"></i> Email verified!
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label" for="phone">Phone Number <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="Enter your phone number" required>
                                    <button type="button" class="btn btn-outline-secondary" id="sendPhoneOtpBtn">Send OTP</button>
                                </div>
                                <div class="invalid-feedback" id="phoneError"></div>
                                <div class="valid-feedback" id="phoneSuccess"></div>
                                <div class="mt-2" id="phoneOtpSection" style="display:none;">
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="phoneOtp" placeholder="Enter OTP" maxlength="6">
                                        <button type="button" class="btn btn-outline-success" id="verifyPhoneOtpBtn">Verify</button>
                                    </div>
                                    <div class="text-success mt-1" id="phoneVerified" style="display:none;">
                                        <i class="fa fa-check-circle"></i> Phone verified!
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label" for="internship_type">Internship Interest <span class="text-danger">*</span></label>
                                <select class="form-control" id="internship_type" name="internship_type" required>
                                    <option value="">Select Internship Type</option>
                                    @foreach($internshipTypes as $type)
                                        <option value="{{ $type }}">{{ $type }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback" id="internshipTypeError"></div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label" for="message">Tell us about yourself</label>
                            <textarea class="form-control" id="message" name="message" rows="4"
                                      placeholder="Share your background, interests, and what you hope to learn"></textarea>
                        </div>
                        <button type="submit" class="submit-btn" id="submitBtn">
                            <span id="btnText">Submit Enquiry</span>
                            <span id="btnLoader" class="d-none"><i class="fa fa-spinner fa-spin"></i> Submitting...</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phoneRegex = /^[6-9]\d{9}$/;
    let emailVerified = false;
    let phoneVerified = false;

    $('#email').on('blur', function() {
        const v = $(this).val();
        if (!v) { $(this).removeClass('is-valid is-invalid'); return; }
        const ok = emailRegex.test(v);
        $(this).toggleClass('is-valid', ok).toggleClass('is-invalid', !ok);
        $('#emailError').text(ok ? '' : 'Please enter a valid email address');
        $('#emailSuccess').text(ok ? 'Email looks good!' : '');
        if (!ok) { emailVerified = false; $('#emailOtpSection,#emailVerified').hide(); }
    });

    $('#phone').on('blur', function() {
        const v = $(this).val().replace(/\D/g, '');
        if (!v) { $(this).removeClass('is-valid is-invalid'); return; }
        const ok = phoneRegex.test(v);
        $(this).toggleClass('is-valid', ok).toggleClass('is-invalid', !ok);
        $('#phoneError').text(ok ? '' : 'Please enter a valid 10-digit phone number starting with 6-9');
        $('#phoneSuccess').text(ok ? 'Phone number looks good!' : '');
        if (!ok) { phoneVerified = false; $('#phoneOtpSection,#phoneVerified').hide(); }
    });

    $('#phone').on('input', function() {
        let v = $(this).val().replace(/\D/g, '');
        if (v.length > 10) v = v.substring(0, 10);
        $(this).val(v);
    });

    function sendOtp(type, value, onSuccess) {
        $.post('{{ route("front.internship.send-otp") }}',
            { _token: $('meta[name="csrf-token"]').attr('content'), type, value },
            function(r) {
                Swal.fire({ icon: r.status ? 'success' : 'error', title: r.status ? 'OTP Sent!' : 'Error!', text: r.msg, confirmButtonColor: '#ff6b35' });
                if (r.status && onSuccess) onSuccess();
            }
        ).fail(() => Swal.fire({ icon: 'error', title: 'Error!', text: 'Failed to send OTP.', confirmButtonColor: '#ff6b35' }));
    }

    function verifyOtp(type, value, otp, onSuccess) {
        $.post('{{ route("front.internship.verify-otp") }}',
            { _token: $('meta[name="csrf-token"]').attr('content'), type, value, otp },
            function(r) {
                Swal.fire({ icon: r.status ? 'success' : 'error', title: r.status ? 'Verified!' : 'Error!', text: r.msg, confirmButtonColor: '#ff6b35' });
                if (r.status && onSuccess) onSuccess();
            }
        ).fail(() => Swal.fire({ icon: 'error', title: 'Error!', text: 'Failed to verify OTP.', confirmButtonColor: '#ff6b35' }));
    }

    function withLoader(btn, label, fn) {
        const orig = btn.html();
        btn.prop('disabled', true).html(label);
        fn(() => btn.prop('disabled', false).html(orig));
    }

    $('#sendEmailOtpBtn').on('click', function() {
        const email = $('#email').val().trim();
        if (!emailRegex.test(email)) { Swal.fire({ icon:'error', title:'Error!', text:'Enter a valid email first.', confirmButtonColor:'#ff6b35' }); return; }
        withLoader($(this), 'Sending...', done => { sendOtp('email', email, () => $('#emailOtpSection').show()); done(); });
    });

    $('#verifyEmailOtpBtn').on('click', function() {
        const otp = $('#emailOtp').val().trim();
        if (otp.length !== 6) { Swal.fire({ icon:'error', title:'Error!', text:'Enter a valid 6-digit OTP.', confirmButtonColor:'#ff6b35' }); return; }
        withLoader($(this), 'Verifying...', done => {
            verifyOtp('email', $('#email').val().trim(), otp, () => { emailVerified = true; $('#emailOtpSection').hide(); $('#emailVerified').show(); });
            done();
        });
    });

    $('#sendPhoneOtpBtn').on('click', function() {
        const phone = $('#phone').val().trim().replace(/\D/g, '');
        if (!phoneRegex.test(phone)) { Swal.fire({ icon:'error', title:'Error!', text:'Enter a valid 10-digit phone first.', confirmButtonColor:'#ff6b35' }); return; }
        withLoader($(this), 'Sending...', done => { sendOtp('phone', phone, () => $('#phoneOtpSection').show()); done(); });
    });

    $('#verifyPhoneOtpBtn').on('click', function() {
        const otp = $('#phoneOtp').val().trim();
        if (otp.length !== 6) { Swal.fire({ icon:'error', title:'Error!', text:'Enter a valid 6-digit OTP.', confirmButtonColor:'#ff6b35' }); return; }
        withLoader($(this), 'Verifying...', done => {
            verifyOtp('phone', $('#phone').val().trim().replace(/\D/g, ''), otp, () => { phoneVerified = true; $('#phoneOtpSection').hide(); $('#phoneVerified').show(); });
            done();
        });
    });

    $('#internshipEnquiryForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        let isValid = true;

        const name = $('#name').val().trim();
        if (!name) { $('#name').addClass('is-invalid'); $('#nameError').text('Please enter your name'); isValid = false; }
        else { $('#name').removeClass('is-invalid'); $('#nameError').text(''); }

        const email = $('#email').val().trim();
        if (!email || !emailRegex.test(email)) {
            $('#email').addClass('is-invalid'); $('#emailError').text('Please enter a valid email'); isValid = false;
        } else if (!emailVerified) {
            Swal.fire({ icon:'error', title:'Error!', text:'Please verify your email first.', confirmButtonColor:'#ff6b35' }); return;
        }

        const phone = $('#phone').val().trim().replace(/\D/g, '');
        if (!phone || !phoneRegex.test(phone)) {
            $('#phone').addClass('is-invalid'); $('#phoneError').text('Please enter a valid phone number'); isValid = false;
        } else if (!phoneVerified) {
            Swal.fire({ icon:'error', title:'Error!', text:'Please verify your phone first.', confirmButtonColor:'#ff6b35' }); return;
        }

        const type = $('#internship_type').val();
        if (!type) { $('#internship_type').addClass('is-invalid'); $('#internshipTypeError').text('Please select an internship type'); isValid = false; }
        else { $('#internship_type').removeClass('is-invalid'); $('#internshipTypeError').text(''); }

        if (!isValid) return;

        const submitBtn = $('#submitBtn');
        submitBtn.prop('disabled', true);
        $('#btnText').addClass('d-none');
        $('#btnLoader').removeClass('d-none');

        $.ajax({
            url: '{{ route("front.internship.enquiry") }}',
            type: 'POST',
            data: form.serialize(),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(r) {
                if (r.status) {
                    Swal.fire({ icon:'success', title:'Success!', text: r.msg, confirmButtonColor:'#ff6b35' });
                    form[0].reset();
                    $('.form-control').removeClass('is-valid is-invalid');
                    $('.invalid-feedback,.valid-feedback').text('');
                    $('#emailOtpSection,#phoneOtpSection,#emailVerified,#phoneVerified').hide();
                    emailVerified = false; phoneVerified = false;
                } else {
                    Swal.fire({ icon:'error', title:'Error!', text: r.msg, confirmButtonColor:'#ff6b35' });
                }
            },
            error: function(xhr) {
                const errors = xhr.responseJSON?.errors || {};
                const msg = Object.keys(errors).length
                    ? Object.values(errors).flat().join('<br>')
                    : (xhr.responseJSON?.msg || 'Please check the form and try again.');
                Swal.fire({ icon:'error', title:'Validation Error!', html: msg, confirmButtonColor:'#ff6b35' });
            },
            complete: function() {
                submitBtn.prop('disabled', false);
                $('#btnText').removeClass('d-none');
                $('#btnLoader').addClass('d-none');
            }
        });
    });
});
</script>
@endpush
