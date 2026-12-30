@extends('front.layouts.layout2')

@section('content')
@php
    $img = asset('assets/front/navy/images');

    // Uploaded slider photos are used when they are at least 900px wide. Smaller ones look blurred
    // across the full page, so one of the design's own photos takes their place.
    $slides = $sliders->values()->map(function ($slide, $i) use ($img) {
        $path = public_path('assets/images/slider/'.$slide->image);
        $size = $slide->image && is_file($path) ? @getimagesize($path) : false;
        return [
            'photo' => $size && $size[0] >= 900 ? asset('assets/images/slider/'.$slide->image) : $img.'/'.['slide-group', 'linux', 'interview'][$i % 3].'.jpg',
            'title' => $slide->title, 'text' => $slide->sub_title,
            'button' => $slide->btn_url ? $slide->btn_text : null, 'url' => $slide->btn_url,
        ];
    });
    if ($slides->isEmpty()) {
        $slides = collect([['photo' => $img.'/slide-group.jpg', 'title' => '100% job guarantee. Pay after placement.', 'text' => 'Offline classes are free of cost at our Noida and Delhi (Laxmi Nagar) branches.', 'button' => null, 'url' => null]]);
    }

    $steps = [
        ['Register', 'Free at our branches. Online is ₹4,500, refundable if we are not able to place you.'],
        ['Train for 45 to 90 days', 'Live organization training on the tools and process your job will use.'],
        ['Interview', 'Daily mock interviews and resume help, then introductions to hiring partners.'],
        ['Get hired, then pay', '20% of one year’s CTC, only after your salary has started.'],
    ];
    $jobs = [
        ['System Analyst / IT Engineer', 'TechOps', ['Hardware', 'Networking', 'ITIL process']],
        ['Network Security Engineer', 'Cybersecurity', ['Palo Alto', 'NAT', 'VPN', 'App-ID', 'WildFire']],
        ['VMware Administrator', 'VMware', ['vSphere 9', 'ESXi', 'vCenter', 'Azure', 'AWS']],
        ['Linux Administrator', 'Linux', ['RHEL 9', 'File systems', 'Networking commands']],
        ['Azure Data Engineer', 'Azure', ['Data Factory', 'Synapse', 'Databricks']],
        ['Desktop Support Engineer', 'Desktop Support', ['Desktop support', 'IT support', 'Troubleshooting']],
    ];
    $campus = [['slide-group', 'Campus life'], ['classroom', 'Training'], ['linux', 'Practical work'], ['campus-library', 'Learning'], ['interview', 'Interview practice'], ['campus-steps', 'Student community']];
    $questions = [
        ['What do I pay, and when?', 'Offline classes at our branches have no registration charge. Online classes have a ₹4,500 registration charge. Once you have a job and your salary has started, you pay 20% of one year’s CTC.'],
        ['What if you can’t place me?', 'Your fees are refundable if we are not able to place you, for both online and offline courses.'],
        ['Who can join?', 'Any graduate (BA, BSc, BCA, BTech) can join, and so can anyone with a three-year diploma after 10+2. Freshers and experienced candidates are both welcome.'],
        ['I already work. Can I still train?', 'Yes. Weekend batches are available on the Cybersecurity course. The general fee for experienced candidates is ₹35,000 on Cybersecurity and VMware.'],
        ['Where are the classes?', 'At our branches in Noida and Laxmi Nagar, New Delhi, or online.'],
    ];
    $courseNames = $jobGuaranteeCourses->pluck('name')->merge($allCourses->pluck('name'))->unique();
@endphp

{{-- Slider: Admin > Slider --}}
<section class="hero-wrap"><div id="hero" class="carousel slide carousel-fade" data-bs-interval="6000">
    <div class="carousel-inner">
        @foreach($slides as $slide)
        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
            <img src="{{ $slide['photo'] }}" alt="" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
            <div class="container"><div class="hero-copy">
                @if($loop->first)<h1 class="hero-title">{{ $slide['title'] }}</h1>@else<h2 class="hero-title">{{ $slide['title'] }}</h2>@endif
                <p>{{ $slide['text'] }}</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    @if($slide['button'])<a class="btn btn-accent" href="{{ $slide['url'] }}">{{ $slide['button'] }}</a>@else<a class="btn btn-accent" href="#enquire">Enquire now</a>@endif
                    <a class="btn btn-outline-light" href="{{ route('front.course.list') }}">See courses</a>
                </div>
            </div></div>
        </div>
        @endforeach
    </div>
    <div class="slider-controls" @if($slides->count() < 2) hidden @endif>
        <button type="button" data-bs-target="#hero" data-bs-slide="prev" aria-label="Previous slide"><x-icon name="arrow-left" /></button>
        <button type="button" class="pause" data-name="slider" aria-label="Pause slider"><x-icon name="pause" /><x-icon name="play" /></button>
        <button type="button" data-bs-target="#hero" data-bs-slide="next" aria-label="Next slide"><x-icon name="arrow-right" /></button>
    </div>
</div></section>

@include('front.partials.stats')

<section class="section"><div class="container"><div class="row g-5 align-items-center">
    <div class="col-lg-6"><img class="w-100 rounded-3" src="{{ $img }}/classroom.jpg" alt="Trainees listening to an instructor" width="1400" height="933"></div>
    <div class="col-lg-6">
        <h2>About MakeMyCareers</h2>
        <div class="rich">{!! $config_data->about_us ?? '' !!}</div>
        <p class="mt-3"><strong>Sanoj Kumar</strong><br>Founder and Chairman</p>
        <div class="d-flex flex-wrap gap-3"><a class="btn btn-brand" href="{{ route('front.about') }}">More about us</a><a class="btn btn-outline-brand" href="{{ route('front.contact') }}">Contact us</a></div>
    </div>
</div></div></section>

@include('front.partials.why')

<section class="section"><div class="container">
    @include('front.partials.head', ['title' => 'How pay after placement works'])
    <ol class="steps">@foreach($steps as [$name, $about])<li><h3>{{ $name }}</h3><p>{{ $about }}</p></li>@endforeach</ol>
</div></section>

{{-- Admin > Job Guarantee Courses --}}
@if($jobGuaranteeCourses->count())
<section class="section bg-soft"><div class="container">
    @include('front.partials.head', ['title' => 'Job guarantee courses', 'text' => 'Your fees are refundable if we are not able to place you, for online and offline courses.', 'row' => 'courseRow'])
    <div class="scroller" id="courseRow" tabindex="0" role="group" aria-label="Job guarantee courses">
        @foreach($jobGuaranteeCourses as $course)<div>@include('front.partials.job-course-card')</div>@endforeach
    </div>
</div></section>
@endif

{{-- Admin > Users, "home page" switched on --}}
@if($student_profiles_data->count())
<section class="section bg-brand"><div class="container">
    @include('front.partials.head', ['title' => 'Our placed students', 'row' => 'studentRow', 'auto' => true])
    <div class="scroller" id="studentRow" tabindex="0" role="group" aria-label="Placed students">
        @foreach($student_profiles_data as $student)
        <div><figure class="student">
            <div class="face">
                @if($student->avatar && file_exists(public_path('assets/images/users/'.$student->avatar)))<img src="{{ asset('assets/images/users/'.$student->avatar) }}" alt="{{ $student->name }}" loading="lazy" width="170" height="170">
                @else<span aria-hidden="true">{{ collect(explode(' ', $student->name))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}</span>@endif
            </div>
            <figcaption><strong>{{ $student->name }}</strong>
                @if($student->company_name)<span>Placed at</span>
                @if($student->profile_link)<b><a href="{{ $student->profile_link }}" target="_blank" rel="noopener">{{ $student->company_name }}</a></b>@else<b>{{ $student->company_name }}</b>@endif
                @endif
            </figcaption>
        </figure></div>
        @endforeach
    </div>
</div></section>
@endif

<section class="section"><div class="container">
    @include('front.partials.head', ['title' => 'Job roles and skills', 'text' => 'Each role with the tools and tech you learn for it.', 'row' => 'jobRow', 'auto' => true])
    <div class="scroller" id="jobRow" tabindex="0" role="group" aria-label="Job roles">
        @foreach($jobs as [$role, $word, $tech])
        @php $match = $jobGuaranteeCourses->first(fn ($c) => stripos($c->name, $word) !== false); @endphp
        <div><article class="job h-100"><x-icon name="briefcase" size="30" /><h3>{{ $role }}</h3>
            <ul class="tech list-unstyled" aria-label="Tech you learn">@foreach($tech as $tool)<li>{{ $tool }}</li>@endforeach</ul>
            @if($match)<a class="fw-bold stretched-link mt-auto" href="{{ route('front.job-guarantee-course.detail', $match->slug) }}">{{ $match->name }} course</a>
            @else<a class="fw-bold stretched-link mt-auto" href="#enquire">Ask about this course</a>@endif
        </article></div>
        @endforeach
    </div>
</div></section>

{{-- Admin > Courses and Admin > Internship Programs --}}
<section class="section bg-soft"><div class="container">
    @include('front.partials.head', ['title' => 'More courses', 'link' => route('front.course.list'), 'linkText' => 'View all courses'])
    @if($recentCourses->count())
    <div class="row g-4">@foreach($recentCourses->take(3) as $course)<div class="col-md-6 col-lg-4">@include('front.partials.course-card')</div>@endforeach</div>
    @else<p class="empty">New courses will be added here soon.</p>@endif
    @if($internships->count())
    <div class="mt-5 pt-lg-4">
        @include('front.partials.head', ['title' => 'Internships', 'link' => route('front.internship.list'), 'linkText' => 'View all internships'])
        <div class="row g-4">@foreach($internships as $program)<div class="col-md-6 col-lg-4">@include('front.partials.internship-card')</div>@endforeach</div>
    </div>
    @endif
</div></section>

{{-- Admin > Partners --}}
@if($partners->count())
<section class="section tight"><div class="container"><h2 class="h3 mb-4">Our hiring partners</h2>
    <div class="marquee"><div class="track">
        <ul class="partner-row">@foreach($partners as $partner)<li><img src="{{ asset('assets/images/partners/'.$partner->logo) }}" alt="{{ $partner->name }}"></li>@endforeach</ul>
        <ul class="partner-row" aria-hidden="true">@foreach($partners as $partner)<li><img src="{{ asset('assets/images/partners/'.$partner->logo) }}" alt=""></li>@endforeach</ul>
    </div></div>
</div></section>
@endif

<section class="section bg-soft"><div class="container">
    @include('front.partials.head', ['title' => 'Life at our campus'])
    <div class="gallery">
        @foreach($campus as [$file, $name])
        <button type="button" data-bs-toggle="modal" data-bs-target="#photoModal" data-photo="{{ $img }}/{{ $file }}.jpg" data-title="{{ $name }}"><img src="{{ $img }}/{{ $file }}.jpg" alt="" loading="lazy" width="600" height="400"><span>{{ $name }}</span></button>
        @endforeach
    </div>
</div></section>

{{-- Admin > Testimonials --}}
<section class="section"><div class="container"><div class="row g-5">
    @if($testimonials->count())
    <div class="col-lg-5"><h2>Student reviews</h2>
        <div id="reviews" class="carousel slide carousel-fade" data-bs-interval="7000">
            <div class="carousel-inner">
                @foreach($testimonials as $review)
                <div class="carousel-item {{ $loop->first ? 'active' : '' }}"><figure class="review h-100 mb-0">
                    @if($review->rating)<div class="stars" role="img" aria-label="{{ $review->rating }} out of 5">@for($i = 1; $i <= 5; $i++)<x-icon name="star" size="20" class="{{ $i <= $review->rating ? 'on' : '' }}" />@endfor</div>@endif
                    <blockquote>{{ $review->testimonial }}</blockquote>
                    <figcaption>
                        @if($review->image && file_exists(public_path('assets/images/testimonials/'.$review->image)))<img src="{{ asset('assets/images/testimonials/'.$review->image) }}" alt="" width="56" height="56">@endif
                        <span><strong>{{ $review->name }}</strong><br>{{ collect([$review->designation, $review->company])->filter()->implode(', ') }}</span>
                    </figcaption>
                </figure></div>
                @endforeach
            </div>
            <div class="d-flex gap-2 mt-4" @if($testimonials->count() < 2) hidden @endif>
                <button class="arrow" type="button" data-bs-target="#reviews" data-bs-slide="prev" aria-label="Previous review"><x-icon name="arrow-left" /></button>
                <button class="arrow pause" type="button" data-name="reviews"><x-icon name="pause" /><x-icon name="play" /></button>
                <button class="arrow" type="button" data-bs-target="#reviews" data-bs-slide="next" aria-label="Next review"><x-icon name="arrow-right" /></button>
            </div>
        </div>
    </div>
    @endif
    <div class="{{ $testimonials->count() ? 'col-lg-7' : 'col-12' }}"><h2>Frequently asked questions</h2>
        <div class="accordion" id="faq">
            @foreach($questions as $i => [$ask, $answer])
            <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button {{ $i ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}" aria-expanded="{{ $i ? 'false' : 'true' }}" aria-controls="faq{{ $i }}">{{ $ask }}</button></h3><div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i ? '' : 'show' }}" data-bs-parent="#faq"><div class="accordion-body">{{ $answer }}</div></div></div>
            @endforeach
        </div>
    </div>
</div></div></section>

{{-- Admin > Blog --}}
@if($recentBlogs->count())
<section class="section bg-soft"><div class="container">
    @include('front.partials.head', ['title' => 'Latest from the blog', 'link' => route('front.blog.list'), 'linkText' => 'View all posts'])
    <div class="row g-4">@foreach($recentBlogs->take(3) as $blog)<div class="col-md-6 col-lg-4">@include('front.partials.blog-card')</div>@endforeach</div>
</div></section>
@endif

{{-- Saved by FrontController::submit_join_us, shown in Admin > Enquiry --}}
<section class="section bg-brand" id="enquire"><div class="container"><div class="row g-5 align-items-start">
    <div class="col-lg-6"><h2>Talk to our expert</h2><p class="lead-text mb-5">Send your details and we will help you choose a course.</p>
        @include('front.partials.branches')
    </div>
    <div class="col-lg-6"><div class="form-card">
        <form action="{{ route('front.submit-join-us') }}" method="POST" id="talk" data-ajax novalidate>
            @csrf
            <div class="mb-3"><label class="form-label" for="talk-name">Name</label><input class="form-control" id="talk-name" name="name" autocomplete="name" maxlength="255" required><div class="invalid-feedback">Please enter your name.</div></div>
            <div class="mb-3"><label class="form-label" for="talk-email">Email address</label><input class="form-control" id="talk-email" type="email" name="email" autocomplete="email" maxlength="255" required><div class="invalid-feedback">Please enter a valid email address.</div></div>
            <div class="mb-3"><label class="form-label" for="talk-phone">Phone number</label><input class="form-control" id="talk-phone" type="tel" name="phone" autocomplete="tel" pattern="[0-9+ \-]{10,16}" required><div class="invalid-feedback">Please enter a valid phone number.</div></div>
            <div class="mb-3"><label class="form-label" for="talk-course">Course interest</label><select class="form-select" id="talk-course" name="course_interest" required><option value="">Select a course</option>@foreach($courseNames as $name)<option>{{ $name }}</option>@endforeach</select><div class="invalid-feedback">Please choose a course.</div></div>
            <button class="btn btn-accent w-100" type="submit">Request a call back</button>
            <p class="form-msg mb-0 mt-3" role="status"></p>
        </form>
    </div></div>
</div></div></section>

<div class="modal fade" id="photoModal" tabindex="-1" aria-labelledby="photoTitle" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h2 class="modal-title h4" id="photoTitle">Photo</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div><img class="w-100" src="{{ $img }}/classroom.jpg" alt=""></div></div></div>
@endsection
