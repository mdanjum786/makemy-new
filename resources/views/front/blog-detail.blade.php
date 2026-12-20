@extends('front.layouts.layout2')

@section('title', ($blog->meta_title ?? $blog->name) . ' | ' . ($config_data->site_name ?? 'makemycarrier'))
@section('meta_description', $blog->meta_description ?? Str::limit(strip_tags($blog->description), 160))

@section('content')

@php
    $hasBanner = (isset($pageSetting) && $pageSetting?->banner_image && file_exists(public_path('assets/images/page-banners/'.$pageSetting->banner_image)));
    $bannerBg  = $hasBanner ? asset('assets/images/page-banners/'.$pageSetting->banner_image) : null;
@endphp
<section class="page-hero {{ $hasBanner ? 'has-banner' : '' }}">
    @if($hasBanner)
        <div class="hero-bg" style="background-image:url('{{ $bannerBg }}')"></div>
        <div class="hero-overlay"></div>
    @endif
    <div class="container">
        <div class="hero-content text-center">
            <h1>{{ Str::limit($blog->name, 80) }}</h1>
            <nav aria-label="breadcrumb" class="d-flex justify-content-center mt-3">
                <ol class="breadcrumb breadcrumb-custom">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('front.blog.list') }}">Blog</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Article</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<section class="blog-detail">
  <div class="container">
    <div class="row">

      {{-- ── Main content ── --}}
      <div class="col-lg-8 mb-5 mb-lg-0">

        {{-- Feature image --}}
        <div class="blog-img mb-4">
          @if($blog->feature_image && file_exists(public_path('assets/images/blog/'.$blog->feature_image)))
            <img src="{{ asset('assets/images/blog/'.$blog->feature_image) }}" class="img-fluid w-100" alt="{{ $blog->name }}" style="height:420px;object-fit:cover;border-radius:14px;">
          @else
            <img src="{{ asset('assets/front/images/blog1.jpg') }}" class="img-fluid w-100" alt="{{ $blog->name }}" style="height:420px;object-fit:cover;border-radius:14px;">
          @endif
        </div>

        {{-- Meta row --}}
        <div class="blog-post d-flex flex-wrap gap-3 mb-3">
          <span><i class="fa fa-calendar me-1 color-orange"></i> {{ $blog->created_at->format('F d, Y') }}</span>
          <span><i class="fa fa-user me-1 color-orange"></i> {{ $blog->author?->name ?? 'Admin' }}</span>
          @if($blog->category)
            <span><i class="fa fa-folder me-1 color-orange"></i> {{ $blog->category->name }}</span>
          @endif
        </div>

        {{-- Title --}}
        <div class="blog-title mb-3">
          <h2>{{ $blog->name }}</h2>
        </div>

        {{-- Body --}}
        <div class="blog-desc">
          {!! $blog->description !!}
        </div>

        {{-- Share --}}
        <div class="share">
          <h6 class="text-uppercase fw-bold mb-3">Share This Article</h6>
          <ul class="social-icon ps-0 d-flex gap-2 list-unstyled">
            <li>
              <a href="https://www.facebook.com/sharer/sharer.php?u={{urlencode(request()->url())}}" target="_blank" rel="noopener" title="Share on Facebook">
                <i class="fa fa-facebook-f"></i>
              </a>
            </li>
            <li>
              <a href="https://twitter.com/intent/tweet?url={{urlencode(request()->url())}}&text={{urlencode($blog->name)}}" target="_blank" rel="noopener" title="Share on X">
                <i class="fa fa-twitter"></i>
              </a>
            </li>
            <li>
              <a href="https://www.linkedin.com/sharing/share-offsite/?url={{urlencode(request()->url())}}" target="_blank" rel="noopener" title="Share on LinkedIn">
                <i class="fa fa-linkedin"></i>
              </a>
            </li>
            <li>
              <a href="mailto:?subject={{urlencode($blog->name)}}&body={{urlencode(request()->url())}}" title="Share via Email">
                <i class="fa fa-envelope"></i>
              </a>
            </li>
          </ul>
        </div>
      </div>

      {{-- ── Sidebar ── --}}
      <div class="col-lg-4">

        {{-- Search --}}
        <div class="search-blog mb-4" style="padding:22px;background:#fff;border-radius:14px;box-shadow:0 2px 8px rgba(0,0,0,.07);">
          <h6 class="text-uppercase fw-bold mb-3" style="font-size:.82rem;letter-spacing:1.5px;">Search</h6>
          <form action="{{ route('front.blog.list') }}" method="GET">
            <div class="input-group">
              <input type="text" class="form-control" name="search" placeholder="Search blogs…" value="{{ request('search') }}">
              <div class="input-group-prepend border-0">
                <div class="input-group-text theme-orange" style="cursor:pointer;">
                  <i class="fa fa-search"></i>
                    </div>
                  </div>
                </div>
              </form>
            </div>
    
            @if($categories->count() > 0)
            <div class="blog-category">
              <h6>Blog Categories</h6>
              <ul class="list-unstyled mb-0">
                @foreach($categories as $category)
                <li>
                  <a href="{{ route('front.blog.list') }}?category={{ $category->id }}">{{ $category->name }}</a>
                </li>
                @endforeach
              </ul>
            </div>
            @endif
    
            @if($recentBlogs->count() > 0)
            <div class="recent-blog">
              <h6>Recent Posts</h6>
              @foreach($recentBlogs as $recentBlog)
              <div class="media d-flex mb-3">
                @if($recentBlog->feature_image && file_exists(public_path('assets/images/blog/'.$recentBlog->feature_image)))
                  <img src="{{ asset('assets/images/blog/'.$recentBlog->feature_image) }}" alt="{{ $recentBlog->name }}">
                @else
                  <img src="{{ asset('assets/front/images/blog1.jpg') }}" alt="{{ $recentBlog->name }}">
                @endif
                <div class="media-body ms-3">
                  <p class="fw-bold mb-1">
                    <a href="{{ route('front.blog.detail', $recentBlog->slug) }}">{{ Str::limit($recentBlog->name, 50) }}</a>
                  </p>
                  <p class="small text-muted">{{ $recentBlog->created_at->format('M d, Y') }}</p>
                </div>
              </div>
              @endforeach
            </div>
            @endif
    
            {{-- Back to blog --}}
            <div class="mt-4">
              <a href="{{ route('front.blog.list') }}" class="btn-primary-grad d-block text-center">
                <i class="fa fa-list me-2"></i>All Blog Posts
              </a>
            </div>
    
          </div>{{-- /sidebar --}}
        </div>{{-- /row --}}
      </div>{{-- /container --}}
    </section>
    
    @endsection