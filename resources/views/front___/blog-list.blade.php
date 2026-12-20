@extends('front.layouts.front-layouts')

@section('content')

<style type="text/css">
	.page-link {
  
    color: #1ec28e;
  
}
.active>.page-link, .page-link.active,.page-link:hover {
 
    background-color: #1ec28e;
    border-color: #1ec28e;
}
</style>

<!--==================================================-->
<!-- Start blog listing Area -->
<!--==================================================-->
<div class="blog-area style-one">
	<div class="container">
		<div class="row section-title-space">
			<div class="col-lg-6">
				<div class="section-sub-title">
					<h6>LATEST BLOG</h6>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="section_title">
					<h1>Read the Latest Insights and</h1>
					<h1>Updates Educate Blog</h1>
				</div>
			</div>
		</div>
		<div class="row">
			@forelse($blogs as $index => $blog)
			<div class="col-xl-4 col-lg-6 col-md-6">
				<div class="single-blog-box {{ $index % 3 == 1 ? 'box-2' : ($index % 3 == 2 ? 'box-3' : 'box-1') }}">
					<div class="single-blog-thumb">
						@if($blog->feature_image)
						<img src="{{asset('assets/images/blog/'.$blog->feature_image)}}" alt="{{$blog->name}}">
						@else
						<img src="{{asset('/')}}assets/front/images/home-one/blog-thumb1.png" alt="{{$blog->name}}">
						@endif
						<div class="blog-meta-top">
							<span>{{date('d M', strtotime($blog->created_at))}}</span>
						</div>
					</div>
					<div class="blog-content">
						<div class="blog-author">
							@if($blog->author && $blog->author->avatar)
							<h4><img src="{{asset('assets/images/users/'.$blog->author->avatar)}}" alt="{{$blog->author->name}}">{{$blog->author->name}}</h4>
							@else
							<h4><img src="{{asset('/')}}assets/front/images/home-one/blog-autor1.png" alt="Author">{{$blog->author->name ?? 'Admin'}}</h4>
							@endif
						</div>
						<div class="blog-title">
							<h3><a href="{{route('front.blog.detail', $blog->slug)}}">{{$blog->name}}</a></h3>
						</div>
						<div class="blog-btn">
							<a href="{{route('front.blog.detail', $blog->slug)}}">Continue Reading <img src="{{asset('/')}}assets/front/images/home-one/blog-icon1.png" alt="icon"></a>
						</div>
					</div>
				</div>
			</div>
			@empty
			<div class="col-12">
				<div class="text-center py-5">
					<h4>No Blog Posts Available</h4>
					<p>Check back soon for exciting new blog posts!</p>
				</div>
			</div>
			@endforelse
		</div>

		<!-- Bootstrap 5 Pagination -->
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
	</div>
</div>
<!--==================================================-->
<!-- End blog listing Area -->
<!--==================================================-->

@endsection

@push('styles')
<style>
/* Bootstrap 5 Pagination Styling */
.pagination-wrapper {
    margin-top: 60px;
    text-align: center;
}

.pagination {
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border: none;
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(10px);
    padding: 10px;
}

/* Enhanced Active State Styling */
.page-item.active {
    position: relative;
}

.page-item.active::before {
    content: '';
    position: absolute;
    top: -5px;
    left: -5px;
    right: -5px;
    bottom: -5px;
    background: linear-gradient(135deg, #bf9e66, #1ec28e);
    border-radius: 20px;
    z-index: -1;
    opacity: 0.3;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% {
        transform: scale(1);
        opacity: 0.3;
    }
    50% {
        transform: scale(1.05);
        opacity: 0.2;
    }
    100% {
        transform: scale(1);
        opacity: 0.3;
    }
}

.page-link {
    border: none;
    padding: 15px 20px;
    color: #bf9e66;
    font-weight: 600;
    transition: all 0.3s ease;
    background: transparent;
    font-size: 1rem;
    position: relative;
    overflow: hidden;
}

.page-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #bf9e66, #1ec28e);
    transition: left 0.3s ease;
    z-index: -1;
}

.page-link:hover::before {
    left: 0;
}

.page-link:hover {
    color: white;
    transform: translateY(-2px);
    border: none;
}

.page-item.active .page-link {
    background: linear-gradient(135deg, #bf9e66, #1ec28e) !important;
    color: white !important;
    border: none !important;
    box-shadow: 0 8px 25px rgba(191, 158, 102, 0.4) !important;
    transform: translateY(-2px) !important;
    font-weight: 700 !important;
    position: relative;
    z-index: 2;
}

.page-item.active .page-link::before {
    display: none !important;
}

.page-item.disabled .page-link {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
    border: none;
    cursor: not-allowed;
}

.page-link:focus {
    box-shadow: none;
    border: none;
}

.page-link i {
    font-size: 0.9rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .pagination {
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .page-link {
        padding: 12px 16px;
        font-size: 0.9rem;
    }
}

@media (max-width: 576px) {
    .pagination {
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .page-link {
        padding: 10px 14px;
        font-size: 0.85rem;
    }
}
</style>
@endpush


