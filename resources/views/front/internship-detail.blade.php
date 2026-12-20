@extends('front.layouts.layout2')

@section('title', $internship->meta_title ?? ($internship->title . ' | ' . ($config_data->site_name ?? 'makemycarrier')))
@section('meta_keywords', $internship->meta_keywords ?? 'internship, career, training, placement')
@section('meta_description', $internship->meta_description ?? ($internship->subtitle ?? 'Kickstart your career with our internship program'))

@section('content')

<style>
    /* ── Hero ──────────────────────────────────────────────── */
    .internship-hero {
        position: relative; padding: 100px 0 80px;
        color: #fff; overflow: hidden;
        background: linear-gradient(135deg, #37856f 0%, #ff6b35 100%);
    }
    .internship-hero.has-banner { background: none; }
    .hero-bg { position: absolute; inset: 0; background-size: cover; background-position: center; }
    .hero-overlay { position: absolute; inset: 0; background: linear-gradient(135deg, rgba(55,133,111,.82) 0%, rgba(255,107,53,.75) 100%); }
    .hero-content { position: relative; z-index: 1; }
    .internship-hero h1 { font-size: 3.2rem; font-weight: 800; margin-bottom: 18px; text-shadow: 2px 2px 4px rgba(0,0,0,.2); }
    .breadcrumb-custom { background: transparent; padding: 0; margin: 0; }
    .breadcrumb-custom a { color: rgba(255,255,255,.9); text-decoration: none; }

    /* ── Sections ─────────────────────────────────────────── */
    .detail-section { padding: 75px 0; }
    .section-title { text-align: center; margin-bottom: 55px; }
    .section-title span { display: inline-block; font-size: 1rem; font-weight: 600; color: #ff6b35; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 12px; }
    .section-title h2 { font-size: 2.6rem; font-weight: 700; color: #333; margin-bottom: 15px; }
    .section-title h2 em { font-style: normal; color: #37856f; }
    .section-title p { font-size: 1.05rem; color: #666; max-width: 680px; margin: 0 auto; }

    /* ── Features ─────────────────────────────────────────── */
    .feature-card { background:#fff; padding:35px 25px; border-radius:18px; box-shadow:0 8px 30px rgba(0,0,0,.08); transition:all .35s ease; height:100%; text-align:center; border:2px solid transparent; }
    .feature-card:hover { transform:translateY(-12px); box-shadow:0 18px 50px rgba(0,0,0,.14); border-color:#ff6b35; }
    .feature-icon { width:90px; height:90px; margin:0 auto 22px; background:linear-gradient(135deg,#ff6b35,#37856f); border-radius:18px; display:flex; align-items:center; justify-content:center; font-size:2.2rem; color:#fff; transition:.3s ease; }
    .feature-card:hover .feature-icon { transform:scale(1.1) rotate(5deg); }
    .feature-card h3 { font-size:1.3rem; font-weight:700; color:#333; margin-bottom:12px; }
    .feature-card p { color:#666; line-height:1.8; margin:0; }

    /* ── Benefits ─────────────────────────────────────────── */
    .benefit-item { display:flex; align-items:flex-start; gap:18px; padding:25px; background:#fff; border-radius:14px; box-shadow:0 4px 18px rgba(0,0,0,.06); transition:.3s ease; margin-bottom:20px; }
    .benefit-item:hover { transform:translateX(8px); }
    .benefit-icon { min-width:55px; height:55px; background:linear-gradient(135deg,#37856f,#ff6b35); border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:1.6rem; color:#fff; flex-shrink:0; }
    .benefit-content h4 { font-size:1.2rem; font-weight:700; color:#333; margin-bottom:8px; }
    .benefit-content p { color:#666; line-height:1.7; margin:0; }

    /* ── Stats ────────────────────────────────────────────── */
    .stats-card { background:linear-gradient(135deg,#37856f,#ff6b35); padding:35px 20px; border-radius:18px; color:#fff; text-align:center; height:100%; }
    .stats-number { font-size:2.8rem; font-weight:800; margin-bottom:8px; }
    .stats-label { font-size:1rem; opacity:.95; }

    /* ── FAQ ──────────────────────────────────────────────── */
    .faq-accordion { background:#fff; border-radius:18px; overflow:hidden; box-shadow:0 8px 35px rgba(0,0,0,.08); }
    .faq-item { border-bottom:1px solid #eee; }
    .faq-item:last-child { border-bottom:none; }
    .faq-question { width:100%; padding:22px 28px; background:transparent; border:none; text-align:left; font-size:1.1rem; font-weight:600; color:#333; cursor:pointer; display:flex; justify-content:space-between; align-items:center; transition:.3s ease; }
    .faq-question:hover { color:#ff6b35; background:#f9f9f9; }
    .faq-question i { color:#ff6b35; transition:transform .3s ease; }
    .faq-question[aria-expanded="true"] i { transform:rotate(180deg); }
    .faq-answer { padding:0 28px 22px; color:#666; line-height:1.8; }

    /* ── Enquiry ──────────────────────────────────────────── */
    .enquiry-section { background:linear-gradient(135deg,#f8f9fa,#e9ecef); }
    .enquiry-card { background:#fff; padding:45px; border-radius:22px; box-shadow:0 18px 55px rgba(0,0,0,.1); }
    .form-label { font-weight:600; color:#333; margin-bottom:8px; display:block; }
    .form-control { border:2px solid #e9ecef; border-radius:10px; padding:13px 18px; font-size:1rem; transition:.3s ease; }
    .form-control:focus { border-color:#ff6b35; box-shadow:0 0 0 .2rem rgba(255,107,53,.15); }
    .form-control.is-invalid { border-color:#dc3545; }
    .invalid-feedback { color:#dc3545; font-size:.875rem; margin-top:5px; }
    .valid-feedback { color:#28a745; font-size:.875rem; margin-top:5px; }
    .submit-btn { background:linear-gradient(135deg,#ff6b35,#37856f); border:none; padding:14px 38px; font-size:1.05rem; font-weight:600; color:#fff; border-radius:10px; cursor:pointer; transition:.3s ease; width:100%; }
    .submit-btn:hover { transform:translateY(-3px); box-shadow:0 10px 28px rgba(255,107,53,.4); }
    .submit-btn:disabled { opacity:.7; cursor:not-allowed; transform:none; }

    /* ── Related ──────────────────────────────────────────── */
    .related-card { background:#fff; border-radius:14px; padding:25px; box-shadow:0 4px 18px rgba(0,0,0,.07); transition:.3s ease; border-left:4px solid #ff6b35; margin-bottom:18px; }
    .related-card:hover { transform:translateX(5px); box-shadow:0 8px 28px rgba(0,0,0,.12); }
    .related-card h5 { font-size:1rem; font-weight:700; color:#222; margin-bottom:6px; }
    .related-card p { font-size:.88rem; color:#666; margin:0 0 12px; }
    .related-card a { font-size:.88rem; color:#ff6b35; font-weight:600; text-decoration:none; }
    .related-card a:hover { color:#37856f; }

    @media (max-width:768px) {
        .internship-hero h1 { font-size:2.2rem; }
        .section-title h2 { font-size:1.9rem; }
        .enquiry-card { padding:28px 18px; }
    }
</style>

{{-- ── Hero ──────────────────────────────────────────── --}}
@php
    $heroBanner = null;
    // Priority: program's own banner → page setting banner
    if($internship->banner_image && file_exists(public_path('assets/images/internship/'.$internship->banner_image))) {
        $heroBanner = asset('assets/images/internship/'.$internship->banner_image);
    } elseif($pageSetting && $pageSetting->banner_image && file_exists(public_path('assets/images/page-banners/'.$pageSetting->banner_image))) {
        $heroBanner = asset('assets/images/page-banners/'.$pageSetting->banner_image);
    }
@endphp
<section class="internship-hero {{ $heroBanner ? 'has-banner' : '' }}">
    @if($heroBanner)
        <div class="hero-bg" style="background-image:url('{{ $heroBanner }}')"></div>
        <div class="hero-overlay"></div>
    @endif
    <div class="container">
        <div class="hero-content text-center">
            <h1>{{ $internship->title }}</h1>
            <p class="mb-4" style="font-size:1.15rem;opacity:.95;">{{ $internship->subtitle ?? 'Kickstart Your Career with Industry-Leading Internships' }}</p>
            <nav aria-label="breadcrumb" class="d-flex justify-content-center">
                <ol class="breadcrumb breadcrumb-custom">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('front.internship.list') }}">Internship Programs</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">{{ $internship->title }}</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

{{-- ── Features ─────────────────────────────────────── --}}
@php
    $features = $internship->features ?? [
        'fa fa-laptop-code|Hands-On Projects|Work on real-world projects that build your portfolio',
        'fa fa-users|Expert Mentorship|Learn from industry professionals who guide you every step',
        'fa fa-certificate|Certificate of Completion|Receive an industry-recognized certificate',
        'fa fa-briefcase|Placement Assistance|Get help with job placements and interview preparation',
        'fa fa-comments|Regular Feedback|Get constructive feedback to help you improve professionally',
        'fa fa-network-wired|Networking Opportunities|Connect with professionals and build your network',
    ];
@endphp
@if(count($features))
<section class="detail-section">
    <div class="container">
        <div class="section-title">
            <span>What We Offer</span>
            <h2>Program <em>Features</em></h2>
            <p>A comprehensive internship experience that prepares you for real-world challenges</p>
        </div>
        <div class="row">
            @foreach($features as $idx => $feature)
                @php
                    $parts = is_string($feature) ? array_map('trim', explode('|', $feature, 3)) : [($feature['icon'] ?? 'fa fa-star'), ($feature['title'] ?? ''), ($feature['description'] ?? '')];
                    $icon  = $parts[0] ?? 'fa fa-star';
                    $title = $parts[1] ?? '';
                    $desc  = $parts[2] ?? '';
                @endphp
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="550"
                     data-aos-delay="{{ ($idx % 3) * 100 }}">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="{{ $icon }}"></i></div>
                        <h3>{{ $title }}</h3>
                        @if($desc)<p>{{ $desc }}</p>@endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── Benefits & Stats ─────────────────────────────── --}}
@php
    $benefits = $internship->benefits ?? [
        'fa fa-rocket|Fast-Track Your Career|Gain practical experience that makes you job-ready upon completion',
        'fa fa-book|Learn Latest Technologies|Work with cutting-edge tools used in the industry today',
        'fa fa-star|Build Your Portfolio|Create impressive projects that showcase your skills',
        'fa fa-handshake-o|Industry Connections|Build relationships that help your career growth',
    ];
    $stats = [
        ['number' => $internship->interns_trained  ?? '500+', 'label' => 'Interns Trained'],
        ['number' => $internship->placement_rate   ?? '95%',  'label' => 'Placement Rate'],
        ['number' => $internship->partner_companies ?? '50+', 'label' => 'Partner Companies'],
        ['number' => $internship->avg_rating        ?? '4.8', 'label' => 'Avg Rating'],
    ];
@endphp
@if(count($benefits))
<section class="detail-section bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="section-title text-left mb-4">
                    <span>Why Join Us</span>
                    <h2>Benefits of <em>This Program</em></h2>
                </div>
                @foreach($benefits as $idx => $benefit)
                    @php
                        $bp = is_string($benefit) ? array_map('trim', explode('|', $benefit, 3)) : [($benefit['icon'] ?? 'fa fa-check'), ($benefit['title'] ?? ''), ($benefit['description'] ?? '')];
                    @endphp
                    <div class="benefit-item" data-aos="fade-right" data-aos-delay="{{ $idx * 100 }}">
                        <div class="benefit-icon"><i class="{{ $bp[0] ?? 'fa fa-check' }}"></i></div>
                        <div class="benefit-content">
                            <h4>{{ $bp[1] ?? '' }}</h4>
                            @if(!empty($bp[2]))<p>{{ $bp[2] }}</p>@endif
                        </div>
                    </div>
                @endforeach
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
@endif

{{-- ── FAQ ──────────────────────────────────────────── --}}
@php
    $faqs = $internship->faqs ?? [];
@endphp
@if(count($faqs))
<section class="detail-section">
    <div class="container">
        <div class="section-title">
            <span>Got Questions?</span>
            <h2>Frequently Asked <em>Questions</em></h2>
            <p>Find answers to common questions about this internship program</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="faq-accordion" id="programFAQ">
                    @foreach($faqs as $i => $faq)
                        @php $q = is_array($faq) ? ($faq['question'] ?? '') : $faq; $a = is_array($faq) ? ($faq['answer'] ?? '') : ''; @endphp
                        <div class="faq-item">
                            <button class="faq-question {{ $i > 0 ? 'collapsed' : '' }}"
                                    type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq{{ $i }}"
                                    aria-expanded="{{ $i === 0 ? 'true' : 'false' }}">
                                {{ $q }}<i class="fa fa-chevron-down"></i>
                            </button>
                            <div id="faq{{ $i }}" class="collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#programFAQ">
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

{{-- ── Enquiry & Related ────────────────────────────── --}}
<section class="detail-section enquiry-section">
    <div class="container">
        <div class="row">
            {{-- Enquiry form --}}
            <div class="col-lg-{{ $otherPrograms->count() ? '8' : '10 offset-lg-1' }} mb-5 mb-lg-0">
                <div class="section-title text-left mb-4">
                    <span>Get Started</span>
                    <h2>Enroll in <em>This Program</em></h2>
                </div>

                {{-- Fee badge --}}
                @if($internship->hasFee())
                <div class="mb-4 p-3" style="background:linear-gradient(135deg,#37856f15,#ff6b3515);border:2px solid #ff6b35;border-radius:12px;display:flex;align-items:center;gap:16px;">
                    <div style="font-size:2rem;color:#ff6b35;"><i class="fa fa-tag"></i></div>
                    <div>
                        <div style="font-size:.85rem;font-weight:600;color:#666;text-transform:uppercase;letter-spacing:1px;">{{ $internship->fee_label ?? 'Enrolment Fee' }}</div>
                        <div style="font-size:1.9rem;font-weight:800;color:#37856f;line-height:1;">₹{{ number_format($internship->fee, 2) }}</div>
                        <div style="font-size:.8rem;color:#888;margin-top:2px;">Complete your enquiry below — payment link will be sent to your email</div>
                    </div>
                </div>
                @else
                <div class="mb-4 p-3" style="background:#e8f5e9;border:2px solid #4caf50;border-radius:12px;display:flex;align-items:center;gap:12px;">
                    <i class="fa fa-check-circle" style="font-size:1.6rem;color:#4caf50;"></i>
                    <div style="font-weight:600;color:#2e7d32;">This program is <strong>Free!</strong> Just submit your enquiry to enrol.</div>
                </div>
                @endif

                <div class="enquiry-card">
                    <form id="internshipEnquiryForm">
                        @csrf
                        <input type="hidden" name="internship_id" value="{{ $internship->id }}">
                        <input type="hidden" name="internship_type" value="{{ $internship->title }}">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Your full name" required>
                                <div class="invalid-feedback" id="nameError"></div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Your email" required>
                                <div class="invalid-feedback" id="emailError"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="10-digit number" required>
                                <div class="invalid-feedback" id="phoneError"></div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Tell us about yourself</label>
                                <textarea class="form-control" id="message" name="message" rows="1" placeholder="Your background, interests…"></textarea>
                            </div>
                        </div>
                        <button type="submit" class="submit-btn" id="submitBtn">
                            <span id="btnText">
                                @if($internship->hasFee())
                                    <i class="fa fa-lock mr-1"></i> Enquire &amp; Proceed to Pay ₹{{ number_format($internship->fee, 2) }}
                                @else
                                    <i class="fa fa-paper-plane mr-1"></i> Submit Enquiry
                                @endif
                            </span>
                            <span id="btnLoader" class="d-none"><i class="fa fa-spinner fa-spin"></i> Submitting...</span>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Related programs --}}
            @if($otherPrograms->count())
            <div class="col-lg-4">
                <div class="section-title text-left mb-4">
                    <span>Explore More</span>
                    <h2 style="font-size:1.8rem;">Other <em>Programs</em></h2>
                </div>
                @foreach($otherPrograms as $other)
                    <div class="related-card">
                        <h5>{{ $other->title }}</h5>
                        <p>{{ Str::limit($other->subtitle ?? $other->description ?? '', 80) }}</p>
                        <a href="{{ route('front.internship.detail', $other->slug) }}">
                            View Program <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                @endforeach
                <div class="mt-3">
                    <a href="{{ route('front.internship.list') }}"
                       style="display:block;text-align:center;background:linear-gradient(135deg,#37856f,#ff6b35);color:#fff;padding:12px;border-radius:10px;font-weight:600;text-decoration:none;">
                        <i class="fa fa-th-list mr-2"></i> View All Programs
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phoneRegex = /^[6-9]\d{9}$/;

    $('#phone').on('input', function() {
        let v = $(this).val().replace(/\D/g, '');
        if (v.length > 10) v = v.substring(0, 10);
        $(this).val(v);
    });

    $('#internshipEnquiryForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        let isValid = true;

        const name = $('#name').val().trim();
        if (!name) {
            $('#name').addClass('is-invalid'); $('#nameError').text('Please enter your name'); isValid = false;
        } else {
            $('#name').removeClass('is-invalid'); $('#nameError').text('');
        }

        const email = $('#email').val().trim();
        if (!email || !emailRegex.test(email)) {
            $('#email').addClass('is-invalid'); $('#emailError').text('Please enter a valid email'); isValid = false;
        } else {
            $('#email').removeClass('is-invalid'); $('#emailError').text('');
        }

        const phone = $('#phone').val().trim().replace(/\D/g, '');
        if (!phone || !phoneRegex.test(phone)) {
            $('#phone').addClass('is-invalid'); $('#phoneError').text('Please enter a valid 10-digit number starting with 6-9'); isValid = false;
        } else {
            $('#phone').removeClass('is-invalid'); $('#phoneError').text('');
        }

        if (!isValid) return;

        $('#submitBtn').prop('disabled', true);
        $('#btnText').addClass('d-none'); $('#btnLoader').removeClass('d-none');

        $.ajax({
            url: '{{ route("front.internship.enquiry") }}',
            type: 'POST',
            data: form.serialize(),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(r) {
                if (r.status) {
                    if (r.payment_url) {
                        Swal.fire({ icon:'success', title:'Enquiry Received!', text: r.msg, confirmButtonColor:'#ff6b35' })
                            .then(() => { window.location.href = r.payment_url; });
                    } else {
                        Swal.fire({ icon:'success', title:'Success!', text: r.msg, confirmButtonColor:'#ff6b35' });
                        form[0].reset();
                        $('.form-control').removeClass('is-valid is-invalid');
                        $('.invalid-feedback').text('');
                    }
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
                $('#submitBtn').prop('disabled', false);
                $('#btnText').removeClass('d-none'); $('#btnLoader').addClass('d-none');
            }
        });
    });
});
</script>
@endpush
