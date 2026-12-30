@extends('front.layouts.layout2')
@section('title', ($blog->meta_title ?? $blog->name).' | MakeMyCareers')
@section('meta_description', $blog->meta_description ?? Str::limit(strip_tags($blog->description), 160))

@php
    $photoOf = fn ($post) => asset($post->feature_image && file_exists(public_path('assets/images/blog/'.$post->feature_image)) ? 'assets/images/blog/'.$post->feature_image : 'assets/front/navy/images/blog-time.jpg');
@endphp
@section('content')
@include('front.partials.page-top', ['title' => $blog->name, 'text' => $blog->created_at->format('j F Y').' by '.($blog->author->name ?? 'Admin'), 'crumbs' => [['Blog', route('front.blog.list')]], 'photo' => 'blog-time'])

<section class="section"><div class="container"><div class="row g-5">
    <article class="col-lg-8 article">
        <img class="cover mb-4" src="{{ $photoOf($blog) }}" alt="">
        @if($blog->category)<p><span class="tag">{{ $blog->category->name }}</span></p>@endif
        <div class="rich">{!! $blog->description !!}</div>
        @include('front.partials.share', ['name' => $blog->name])
    </article>
    <aside class="col-lg-4">
        <form class="mb-4" action="{{ route('front.blog.list') }}" method="GET" role="search">
            <label class="form-label" for="blog-search">Search the blog</label>
            <div class="input-group"><input class="form-control" type="search" id="blog-search" name="search"><button class="btn btn-brand" type="submit" aria-label="Search"><x-icon name="search" /></button></div>
        </form>
        @if($recentBlogs->count())
        <div class="card mb-4"><div class="card-body"><h2 class="h3">Recent posts</h2><ul class="posts-mini">
            @foreach($recentBlogs as $recent)<li><a href="{{ route('front.blog.detail', $recent->slug) }}"><img src="{{ $photoOf($recent) }}" alt="" loading="lazy"><span>{{ Str::limit($recent->name, 55) }}<small>{{ $recent->created_at->format('j M Y') }}</small></span></a></li>@endforeach
        </ul></div></div>
        @endif
        @if($categories->count())
        <div class="card"><div class="card-body"><h2 class="h3">Categories</h2><ul class="list-unstyled mb-0">
            @foreach($categories as $category)<li><a class="d-block py-2" href="{{ route('front.blog.list', ['category' => $category->id]) }}">{{ $category->name }}</a></li>@endforeach
        </ul></div></div>
        @endif
    </aside>
</div></div></section>
@include('front.partials.cta')
@endsection
