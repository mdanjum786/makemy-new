@extends('front.layouts.layout2')
@section('title', 'You are enrolled | MakeMyCareers')

@section('content')
<section class="section bg-soft"><div class="container"><div class="row justify-content-center"><div class="col-md-10 col-lg-7">
    <div class="text-center mb-4"><span class="tick"><x-icon name="check" size="34" /></span><h1 class="h2 mt-3 mb-1">You are enrolled</h1><p class="mx-auto mb-0">{{ $enrollment->program->title ?? 'Internship' }}</p></div>
    <div class="panel">
        <h2 class="h4">Payment receipt</h2>
        @foreach(array_filter([
            'Enrolment number' => '#'.$enrollment->id,
            'Student' => $enrollment->user->name ?? null,
            'Fee paid' => '₹'.number_format($enrollment->fee_paid, 2),
            'Payment ID' => $enrollment->razorpay_payment_id,
            'Date' => $enrollment->created_at->format('d M Y, h:i A'),
            'Status' => ucfirst(str_replace('_', ' ', $enrollment->status)),
        ]) as $label => $value)
        <div class="line"><span>{{ $label }}</span><strong class="text-break text-end">{{ $value }}</strong></div>
        @endforeach
        <div class="d-flex flex-wrap gap-3 mt-4 no-print"><a class="btn btn-accent" href="{{ route('front.internship.my-internships') }}">My internships</a><button class="btn btn-outline-brand" type="button" onclick="window.print()"><x-icon name="printer" /> Print receipt</button></div>
    </div>
</div></div></div></section>
@endsection
