@extends('front.layouts.layout2')
@section('title', 'Payment link expired | MakeMyCareers')

@section('content')
<section class="section bg-soft"><div class="container"><div class="row justify-content-center"><div class="col-md-10 col-lg-7">
    <div class="panel text-center">
        <h1 class="h2">This payment link does not work any more</h1>
        <p>Payment links work for 48 hours. Send your enquiry again and we will give you a new one. If you have already paid, contact us and do not pay again.</p>
        <div class="d-flex flex-wrap justify-content-center gap-3"><a class="btn btn-accent" href="{{ route('front.internship.list') }}">See internships</a><a class="btn btn-outline-brand" href="{{ route('front.contact') }}">Contact us</a></div>
    </div>
</div></div></div></section>
@endsection
