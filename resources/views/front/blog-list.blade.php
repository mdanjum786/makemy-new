@extends('front.layouts.layout2')
@section('title', 'Blog | MakeMyCareers')

@section('content')
@include('front.partials.page-top', ['title' => $pageSetting->banner_title ?? 'Blog and news', 'text' => $pageSetting->banner_subtitle ?? 'Advice on careers, skills and finding work.', 'current' => 'Blog', 'photo' => 'campus-library'])

<section class="section"><div class="container">
    @if(request('search') || request('category'))
    <p class="mb-4">{{ $blogs->total() }} {{ Str::plural('post', $blogs->total()) }} found. <a class="fw-bold" href="{{ route('front.blog.list') }}">Show all posts</a></p>
    @endif
    @if($blogs->count())
    <div class="row g-4">@foreach($blogs as $blog)<div class="col-md-6 col-lg-4">@include('front.partials.blog-card')</div>@endforeach</div>
    {{ $blogs->links('vendor.pagination.bootstrap-4') }}
    @else<p class="empty">No posts to show here yet.</p>@endif
</div></section>
@endsection
