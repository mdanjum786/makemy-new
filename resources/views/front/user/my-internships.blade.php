@extends('front.layouts.account')
@section('title', 'My internships | MakeMyCareers')
@section('heading', 'My internships')
@section('intro', 'Your enrolled internships and certificates.')

@section('account')
@forelse($enrollments as $enrollment)
@php $cert = $enrollment->certificate; @endphp
<article class="panel mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3"><h2 class="h4 mb-0">{{ $enrollment->program->title ?? 'Internship' }}</h2><span class="tag">{{ ucfirst(str_replace('_', ' ', $enrollment->status)) }}</span></div>
    <dl class="row g-3 mb-4">
        <div class="col-6 col-md-3"><dt>Enrolled</dt><dd>{{ $enrollment->created_at->format('d M Y') }}</dd></div>
        <div class="col-6 col-md-3"><dt>Fee paid</dt><dd>₹{{ number_format($enrollment->fee_paid) }}</dd></div>
        @if($enrollment->start_date)<div class="col-6 col-md-3"><dt>{{ $enrollment->end_date ? 'Dates' : 'Starts' }}</dt><dd>{{ $enrollment->start_date->format('d M Y') }}@if($enrollment->end_date) to {{ $enrollment->end_date->format('d M Y') }}@endif</dd></div>@endif
        @if($enrollment->razorpay_payment_id)<div class="col-6 col-md-3"><dt>Payment ID</dt><dd class="text-break">{{ $enrollment->razorpay_payment_id }}</dd></div>@endif
    </dl>
    <div class="d-flex flex-wrap align-items-center gap-3">
        @if($cert && $cert->is_published)<a class="btn btn-accent" href="{{ route('front.internship.certificate', $enrollment->id) }}"><x-icon name="award" /> View certificate</a>
        @else<span class="with-ic mb-0"><x-icon name="info" size="18" />{{ $enrollment->isCompleted() ? 'Your certificate is being prepared.' : 'You get your certificate after you finish.' }}</span>@endif
        <a href="{{ route('front.internship.enrollment.success', $enrollment->id) }}">Payment receipt</a>
    </div>
</article>
@empty
<div class="panel text-center py-5"><x-icon name="graduation-cap" size="40" /><h2 class="h4 mt-3">You are not enrolled in an internship yet</h2><p class="mx-auto">Choose a program and build real projects.</p><a class="btn btn-accent" href="{{ route('front.internship.list') }}">See internships</a></div>
@endforelse
@endsection
