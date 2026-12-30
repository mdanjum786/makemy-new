@extends('front.layouts.layout2')
@section('title', 'Account | MakeMyCareers')

@section('content')
<section class="section bg-soft"><div class="container"><div class="row justify-content-center"><div class="col-md-8 col-lg-5">
    <h1 class="h2 mb-4">Your account</h1>
    <div class="form-card border">
    @if(session('msg'))<p class="alert {{ session('status') ? 'alert-success' : 'alert-danger' }}">{{ session('msg') }}</p>@endif
    <div class="d-flex flex-wrap gap-3"><a class="btn btn-accent" href="{{ route('front.login') }}">Log in</a><a class="btn btn-outline-brand" href="{{ route('home') }}">Home</a></div>
    </div>
</div></div></div></section>
@endsection

