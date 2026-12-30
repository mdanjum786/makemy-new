@extends('front.layouts.layout2')
@section('title', $course->name.' job guarantee course | MakeMyCareers')
@section('meta_description', Str::limit(trim(strip_tags($course->description ?? '')), 155) ?: $course->name)

@php
    $pageSetting = \App\Models\PageSetting::forPage('job_guarantee_course');
    $photoFile = 'assets/images/job-guarantee-courses/'.$course->feature_image;
    $hasPhoto = $course->feature_image && file_exists(public_path($photoFile));
    $days = $course->duration_text;
@endphp
@section('content')
@include('front.partials.page-top', ['title' => $course->name, 'text' => collect([$course->placement_guarantee ? '100% placement guarantee.' : null, $course->is_refundable ? 'Fees are refundable if we are not able to place you.' : null])->filter()->implode(' '), 'crumbs' => [['Courses', route('front.course.list')]], 'photo' => 'cybersecurity'])

<section class="section"><div class="container"><div class="row g-5">
    <div class="col-lg-8">
        @if($hasPhoto)<img class="cover mb-4" src="{{ asset($photoFile) }}" alt="">@endif
        @if($course->features && count($course->features))
        <h2>What you will learn</h2>
        <ul class="checks mb-5">@foreach($course->features as $point)<li><x-icon name="check" /><span>{{ $point }}</span></li>@endforeach</ul>
        @endif
        @if($course->description)<h2>Course overview</h2><div class="rich">{!! $course->description !!}</div>@endif
        @if($course->refund_condition)<div class="bg-soft p-4 rounded-3 mt-5"><h2 class="h3">Refund policy</h2><div class="rich">{!! $course->refund_condition !!}</div></div>@endif
        @include('front.partials.share', ['name' => $course->name])
    </div>
    <div class="col-lg-4 order-first order-lg-last"><aside class="card summary"><div class="card-body"><h2 class="h3">At a glance</h2><dl class="mb-4">
        @if($days)<div><dt>Duration</dt><dd>{{ $days }}</dd></div>@endif
        @if($course->salary_text)<div><dt>Expected salary range</dt><dd>{{ $course->salary_text }}</dd></div>@endif
        <div><dt>Online training fee</dt><dd>{{ $course->online_fees > 0 ? '₹'.number_format($course->online_fees) : 'Free' }}@if($course->online_fees > 0 && $course->is_refundable), refundable @endif</dd></div>
        @if($course->offline_fees > 0)<div><dt>Offline training fee</dt><dd>₹{{ number_format($course->offline_fees) }}</dd></div>@endif
        @if($course->target_audience)<div><dt>For</dt><dd>{{ $course->target_audience }}</dd></div>@endif
        @if($course->placement_guarantee)<div><dt>Placement guarantee</dt><dd>Yes</dd></div>@endif
    </dl><button class="btn btn-accent w-100" type="button" data-bs-toggle="modal" data-bs-target="#registrationModal">Register now</button></div></aside></div>
</div></div></section>

@if($course->student_placements && count($course->student_placements))
<section class="section bg-brand"><div class="container">
    @include('front.partials.head', ['title' => 'Our placed students'])
    <div class="row g-4">@foreach($course->student_placements as $line)
        @php $bits = array_map('trim', explode('|', $line)); @endphp
        <div class="col-6 col-lg-3"><figure class="student"><div class="face"><span aria-hidden="true">{{ mb_strtoupper(mb_substr($bits[0], 0, 2)) }}</span></div><figcaption><strong>{{ $bits[0] }}</strong>@foreach(array_filter(array_slice($bits, 1)) as $bit)<span>{{ $bit }}</span>@endforeach</figcaption></figure></div>
    @endforeach</div>
</div></section>
@endif
@if($course->company_logos && count($course->company_logos))
<section class="section tight"><div class="container"><h2 class="h3 mb-4">Where our students work</h2><ul class="partners list-unstyled mb-0">@foreach($course->company_logos as $company)<li>{{ trim($company) }}</li>@endforeach</ul></div></section>
@endif
@if($course->placement_highlights && count($course->placement_highlights))
<section class="section bg-soft"><div class="container">
    @include('front.partials.head', ['title' => 'Why choose this course'])
    <div class="row g-4">@foreach($course->placement_highlights as $point)<div class="col-md-6 col-lg-4"><div class="why h-100"><x-icon name="shield-check" size="34" /><p class="mb-0">{{ trim($point) }}</p></div></div>@endforeach</div>
</div></section>
@endif
@if($relatedCourses->count())
<section class="section bg-soft"><div class="container">
    @include('front.partials.head', ['title' => 'Other job guarantee courses'])
    <div class="row g-4">@foreach($relatedCourses as $other)<div class="col-md-6 col-lg-4">@include('front.partials.job-course-card', ['course' => $other])</div>@endforeach</div>
</div></section>
@endif

<x-popup id="registrationModal" :title="'Register for '.$course->name" text="Send your details and our team will call you to confirm." photo="campus-steps" at="76%">
    <form action="{{ route('front.job-guarantee-course.register') }}" method="POST" id="registration" data-ajax novalidate>
        @csrf
        <input type="hidden" name="course_id" value="{{ $course->id }}">
        <input type="hidden" name="course_name" value="{{ $course->name }}">
        <div class="mb-3"><label class="form-label" for="reg_name">Name</label><input class="form-control" id="reg_name" name="name" autocomplete="name" maxlength="255" required><div class="invalid-feedback">Please enter your name.</div></div>
        <div class="mb-3"><label class="form-label" for="reg_email">Email address</label><input class="form-control" id="reg_email" type="email" name="email" autocomplete="email" required><div class="invalid-feedback">Please enter a valid email address.</div></div>
        <div class="mb-3"><label class="form-label" for="reg_phone">Phone number</label><input class="form-control" id="reg_phone" type="tel" name="phone" autocomplete="tel" pattern="[0-9+ \-]{10,16}" required><div class="invalid-feedback">Please enter a valid phone number.</div></div>
        <div class="mb-3"><label class="form-label" for="reg_mode">Training mode</label><select class="form-select" id="reg_mode" name="training_mode" required><option value="">Select a mode</option><option value="online">Online</option><option value="offline">Offline</option></select><div class="invalid-feedback">Please choose online or offline.</div></div>
        <div class="mb-3"><label class="form-label" for="reg_message">Message (optional)</label><textarea class="form-control" id="reg_message" name="message" rows="3"></textarea></div>
        <button class="btn btn-accent w-100" type="submit">Complete registration</button>
        <p class="form-msg mb-0 mt-3" role="status"></p>
    </form>
</x-popup>
@endsection
