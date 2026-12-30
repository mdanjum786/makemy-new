@extends('front.layouts.account')
@section('title', 'My account | MakeMyCareers')
@section('heading', 'Welcome, '.Auth::user()->name)
@section('intro', 'Your profile, resume, internships and enquiries in one place.')

@php
    $me = Auth::user();
    $steps = [
        [(bool) $me->phone, 'user', 'Profile', $me->phone ? 'Your phone number is saved.' : 'Add your phone number so we can call you.', $me->phone ? 'Edit profile' : 'Complete profile', 'front.profile'],
        [(bool) $me->resume_file, 'file-text', 'Resume', $me->resume_file ? 'Your resume is uploaded.' : 'Upload your resume for placements.', $me->resume_file ? 'View resume' : 'Upload resume', 'front.resume-upload'],
        [$enrolled > 0, 'graduation-cap', 'Internships', $enrolled ? 'You are enrolled in '.$enrolled.' '.Str::plural('internship', $enrolled).'.' : 'You are not enrolled in an internship yet.', $enrolled ? 'My internships' : 'See internships', $enrolled ? 'front.internship.my-internships' : 'front.internship.list'],
    ];
@endphp
@section('account')
<div class="row g-4 mb-4">
    @foreach($steps as [$done, $icon, $name, $text, $action, $route])
    <div class="col-md-4"><div class="panel h-100 d-flex flex-column">
        <div class="d-flex justify-content-between mb-3"><x-icon :name="$icon" size="28" />@if($done)<span class="done"><x-icon name="circle-check" size="18" /> Done</span>@endif</div>
        <h2 class="h4">{{ $name }}</h2><p>{{ $text }}</p>
        <a class="btn btn-outline-brand mt-auto" href="{{ route($route) }}">{{ $action }}</a>
    </div></div>
    @endforeach
</div>
<div class="panel">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3"><h2 class="h4 mb-0">Your recent enquiries</h2><a href="{{ route('front.enquiry-form') }}">Send an enquiry</a></div>
    @forelse($enquiries as $enquiry)
    <div class="line"><strong>{{ $enquiry->subject ?: 'Enquiry' }}</strong><span>{{ $enquiry->created_at?->format('d M Y') }}</span></div>
    @empty
    <p class="mb-0">You have not sent any enquiries yet.</p>
    @endforelse
</div>
<div class="panel mt-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div><h2 class="h4 mb-1">Looking for a course?</h2><p class="mb-0">See the job guarantee courses and pay after placement.</p></div>
    <a class="btn btn-accent" href="{{ route('front.course.list') }}">See courses</a>
</div>
@endsection
