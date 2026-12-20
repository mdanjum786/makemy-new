@extends('front.layouts.layout2')

@section('content')

@php
    $hasBanner      = (isset($pageSetting) && $pageSetting->banner_image && file_exists(public_path('assets/images/page-banners/'.$pageSetting->banner_image)));
    $bannerBg       = $hasBanner ? asset('assets/images/page-banners/'.$pageSetting->banner_image) : null;
    $bannerTitle    = (isset($pageSetting) ? $pageSetting->banner_title    : null) ?? 'Our Blog';
    $bannerSubtitle = (isset($pageSetting) ? $pageSetting->banner_subtitle : null) ?? 'Stay informed with our latest articles and career insights';
@endphp
<section class="page-hero {{ $hasBanner ? 'has-banner' : '' }}">
    @if($hasBanner)
        <div class="hero-bg" style="background-image:url('{{ $bannerBg }}')"></div>
        <div class="hero-overlay"></div>
    @endif
    <div class="container">
        <div class="hero-content text-center">
            <h1>{{ $bannerTitle }}</h1>
            <p class="mb-4 hero-subtitle">{{ $bannerSubtitle }}</p>
            <nav aria-label="breadcrumb" class="d-flex justify-content-center">
                <ol class="breadcrumb breadcrumb-custom">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Blog</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

	  <section class="blog-block">
        <div class="container">
          <div class="sec-title text-center mb-3 aos-init aos-animate" data-aos="fade-up" data-aos-duration="1000">
            <span class="title">BLOG &amp; NEWS</span>
            <h2>We keep you always updated with</h2>
            <div class="divider">
              <span class="fa fa-mortar-board"></span>
            </div>
          </div>
          
          @if($blogs->count() > 0)
          <div class="row">
            @foreach($blogs as $index => $blog)
            <div class="col-lg-4 col-md-6 mb-5">
              <div class="post aos-init aos-animate" data-aos="fade-up" data-aos-duration="1000">
                @if($blog->feature_image && file_exists(public_path('assets/images/blog/' . $blog->feature_image)))
                       <img class="img-fluid" src="{{ asset('assets/images/blog/' . $blog->feature_image) }}" alt="{{ $blog->name }}">
                       @else
                       <img class="img-fluid" src="{{ asset('assets/front/images/blog1.jpg') }}" alt="{{ $blog->name }}">
                       @endif
                       <div class="post_inner p-3">
                         <p class="mb-1 small" style="color:#ff6b35;font-weight:600;"><i class="fa fa-calendar me-1"></i> {{ $blog->created_at->format('jS F, Y') }}</p>
                         <h5 class="fw-bold mb-2">{{ Str::limit($blog->name, 55) }}</h5>
                         <p class="text-muted small">{{ Str::limit(strip_tags($blog->description), 110) }}</p>
                         <div class="comment d-flex flex-wrap gap-2 mb-3">
                           <span class="small"><i class="fa fa-user me-1" style="color:#ff6b35;"></i>{{ $blog->author ? $blog->author->name : 'Admin' }}</span>
                           <span class="small"><i class="fa fa-clock-o me-1" style="color:#ff6b35;"></i>{{ $blog->created_at->diffForHumans() }}</span>
                         </div>
                         <a class="btn btn-primary-grad btn-sm" href="{{ route('front.blog.detail', $blog->slug) }}">Read More <i class="fa fa-angle-right ms-1"></i></a>
                       </div>
              </div>
            </div>
            @endforeach
          </div>

          <!-- Pagination -->
          @if($blogs->hasPages())
          <div class="row">
            <div class="col-12">
              <div class="pagination-wrapper">
                <nav aria-label="Blog pagination">
                  <ul class="pagination pagination-lg justify-content-center">
                    {{-- Previous Page Link --}}
                    @if ($blogs->onFirstPage())
                      <li class="page-item disabled">
                        <span class="page-link" aria-disabled="true">
                          <i class="fas fa-chevron-left"></i>
                        </span>
                      </li>
                    @else
                      <li class="page-item">
                        <a class="page-link" href="{{ $blogs->previousPageUrl() }}" rel="prev">
                          <i class="fas fa-chevron-left"></i>
                        </a>
                      </li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($blogs->getUrlRange(1, $blogs->lastPage()) as $page => $url)
                      @if ($page == $blogs->currentPage())
                        <li class="page-item active">
                          <span class="page-link">{{ $page }}</span>
                        </li>
                      @else
                        <li class="page-item">
                          <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                        </li>
                      @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($blogs->hasMorePages())
                      <li class="page-item">
                        <a class="page-link" href="{{ $blogs->nextPageUrl() }}" rel="next">
                          <i class="fas fa-chevron-right"></i>
                        </a>
                      </li>
                    @else
                      <li class="page-item disabled">
                        <span class="page-link" aria-disabled="true">
                          <i class="fas fa-chevron-right"></i>
                        </span>
                      </li>
                    @endif
                  </ul>
                </nav>
              </div>
            </div>
          </div>
          @endif
          
          @else
          <div class="row">
            <div class="col-12">
              <div class="text-center py-5">
                <h4>No Blog Posts Available</h4>
                <p>Check back soon for exciting new blog posts!</p>
              </div>
            </div>
          </div>
          @endif
        </div>
      </section>

@endsection

@push('styles')
<style>
/* Blog-list pagination — brand colours */
.pagination-wrapper { margin-top: 50px; }
.pagination { gap: 4px; flex-wrap: wrap; }
.page-link { border: 1px solid #e9ecef; border-radius: 8px !important; padding: 8px 16px; color: #37856f; font-weight: 600; transition: all .25s; }
.page-link:hover { background: #ff6b35; border-color: #ff6b35; color: #fff; }
.page-item.active .page-link { background: linear-gradient(135deg,#ff6b35,#37856f) !important; border-color: transparent !important; color: #fff !important; }
.page-item.disabled .page-link { color: #adb5bd; border-color: #e9ecef; }
.page-link:focus { box-shadow: 0 0 0 .2rem rgba(255,107,53,.25); }
</style>
@endpush