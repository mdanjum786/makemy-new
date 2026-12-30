@extends('front.layouts.layout2')
@section('title', $course->name.' course | MakeMyCareers')

@php
    $photoFile = 'assets/images/course/'.$course->feature_image;
    $photoUrl = asset($course->feature_image && file_exists(public_path($photoFile)) ? $photoFile : 'assets/front/navy/images/online.jpg');
@endphp
@section('content')
@include('front.partials.page-top', ['title' => $course->name, 'text' => $course->category->name ?? null, 'crumbs' => [['Courses', route('front.course.list')]], 'photo' => 'linux'])

<section class="section"><div class="container"><div class="row g-5">
    <div class="col-lg-8">
        <img class="cover mb-4" src="{{ $photoUrl }}" alt="">
        <h2>About this course</h2>
        <div class="rich">{!! $course->description !!}</div>

        @if($course->activeCurriculums->count())
        <h2 class="mt-5">Course curriculum</h2>
        <div class="accordion" id="curriculum">
            @foreach($course->activeCurriculums as $i => $part)
            <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button {{ $i ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#part{{ $i }}" aria-expanded="{{ $i ? 'false' : 'true' }}" aria-controls="part{{ $i }}">{{ $part->title }}@if($part->duration) ({{ $part->duration }})@endif</button></h3><div id="part{{ $i }}" class="accordion-collapse collapse {{ $i ? '' : 'show' }}" data-bs-parent="#curriculum"><div class="accordion-body rich">{!! $part->description !!}</div></div></div>
            @endforeach
        </div>
        @endif

        @if($course->galleries->count())
        <h2 class="mt-5">Course gallery</h2>
        <div class="row g-3">@foreach($course->galleries as $shot)@if($shot->image && file_exists(public_path('assets/images/gallery/'.$shot->image)))<figure class="col-6 col-md-4 mb-0"><img class="cover" src="{{ asset('assets/images/gallery/'.$shot->image) }}" alt="{{ $shot->title }}" loading="lazy">@if($shot->title)<figcaption class="small mt-2">{{ $shot->title }}</figcaption>@endif</figure>@endif @endforeach</div>
        @endif
        @include('front.partials.share', ['name' => $course->name])
    </div>
    <div class="col-lg-4 order-first order-lg-last"><aside class="card summary"><div class="card-body">
        <h2 class="h3">At a glance</h2>
        <p class="price">@if($course->price){{ $course->formatted_price }}@else Free @endif @if($course->has_discount)<s>₹{{ number_format($course->price, 2) }}</s> <span class="tag">{{ $course->discount_percentage }}% off</span>@endif</p>
        <dl class="mb-3">
            @if($course->lessions)<div><dt>Lessons</dt><dd>{{ $course->lessions }}</dd></div>@endif
            @if($course->enroll_students)<div><dt>Students</dt><dd>{{ $course->enroll_students }}</dd></div>@endif
            @if($course->instructor)<div><dt>Instructor</dt><dd>{{ $course->instructor->name }}</dd></div>@endif
        </dl>
        <ul class="checks mb-3">@foreach(['Lifetime access', 'Certificate of completion', 'Mobile and desktop access', 'Downloadable resources', 'Instructor support'] as $point)<li><x-icon name="check" /><span>{{ $point }}</span></li>@endforeach</ul>
        <button class="btn btn-accent w-100" type="button" data-bs-toggle="modal" data-bs-target="#courseEnquiryModal">Enquire now</button>
    </div></aside></div>
</div></div></section>

@if($relatedCourses->count())
<section class="section bg-soft"><div class="container">
    @include('front.partials.head', ['title' => 'Related courses'])
    <div class="row g-4">@foreach($relatedCourses as $other)<div class="col-md-6 col-lg-4">@include('front.partials.course-card', ['course' => $other])</div>@endforeach</div>
</div></section>
@endif

<x-popup id="courseEnquiryModal" :title="'Ask about '.$course->name" text="We will tell you about the fees, timing and next batch." photo="online">
    @include('front.partials.enquiry-form', ['id' => 'courseEnquiry', 'button' => 'Send enquiry', 'subject' => 'Enquiry about '.$course->name, 'type' => 'course', 'interest' => $course->name])
</x-popup>
@endsection
