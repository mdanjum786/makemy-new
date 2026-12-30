@extends('front.layouts.layout2')
@section('title', 'Courses | MakeMyCareers')

@section('content')
@include('front.partials.page-top', ['title' => $pageSetting->banner_title ?? 'Our courses', 'text' => $pageSetting->banner_subtitle ?? 'IT courses with live training, and help until you are hired.', 'current' => 'Courses', 'photo' => 'linux'])

@if($jobCourses->count() && $courses->onFirstPage())
<section class="section"><div class="container">
    @include('front.partials.head', ['title' => 'Job guarantee courses', 'text' => 'Your fees are refundable if we are not able to place you, for online and offline courses.'])
    <div class="row g-4">@foreach($jobCourses as $course)<div class="col-md-6 col-lg-4">@include('front.partials.job-course-card')</div>@endforeach</div>
</div></section>
@endif
<section class="section bg-soft"><div class="container">
    @include('front.partials.head', ['title' => 'All courses'])
    @if($courses->count())
    <div class="row g-4">@foreach($courses as $course)<div class="col-md-6 col-lg-4">@include('front.partials.course-card')</div>@endforeach</div>
    {{ $courses->links('vendor.pagination.bootstrap-4') }}
    @else<p class="empty">New courses will be added here soon.</p>@endif
</div></section>
@include('front.partials.cta', ['title' => 'Not sure which one fits?'])
@endsection
