@extends('front.layouts.layout2')
@section('title', 'Page not found | MakeMyCareers')

@section('content')
<section class="section bg-soft"><div class="container text-center">
    <h1>Page not found</h1>
    <p class="mx-auto mb-4">The page may have moved, or the address may be wrong.</p>
    <div class="d-flex flex-wrap justify-content-center gap-3"><a class="btn btn-accent" href="{{ route('home') }}">Go to home</a><a class="btn btn-outline-brand" href="{{ route('front.course.list') }}">See courses</a></div>
</div></section>
@endsection
