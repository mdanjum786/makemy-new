@extends('front.layouts.front-layouts')

@section('content')

<!--==================================================-->
<!-- Start Header Section -->
<!--==================================================-->
<section class="headings">
    <div class="text-heading text-center">
        <div class="container">
            <h1>Blog Detail</h1>
            <h2><a href="{{route('home')}}">Home</a> &nbsp;/&nbsp; <a href="{{route('front.blog.list')}}">Blog</a> &nbsp;/&nbsp; {{$blog->name}}</h2>
        </div>
    </div>
</section>

<!--==================================================-->
<!-- Start Breadcrumb Section -->
<!--==================================================-->
<div class="breadcumb-area two d-flex">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <div class="breadcumb-content text-center">
                    <div class="breadcumb-title">
                        <h4>{{$blog->name}}</h4>
                    </div>
                    <ul>
                        <li><a href="{{route('home')}}">Home <span><i class="fa-solid fa-arrow-right-long"></i></span></a></li>
                        <li><a href="{{route('front.blog.list')}}">Blog <span><i class="fa-solid fa-arrow-right-long"></i></span></a></li>
                        <li>/ {{$blog->name}}</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="bread-shape">
            <img src="{{asset('/')}}assets/front/images/inner-img/book-hand.png" alt="book">
        </div>
        <div class="bread-dot2">
            <img src="{{asset('/')}}assets/front/images/inner-img/bread-dot.png" alt="dot">
        </div>
    </div>
</div>

<!--==================================================-->
<!-- Start Blog Detail Area -->
<!--==================================================-->
<section class="blog-detail-area">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <article class="blog-detail-content">
                    <!-- Blog Meta Info -->
                    <div class="blog-meta-header">
                        <div class="blog-author-info">
                            @if($blog->author && $blog->author->avatar)
                            <img src="{{asset('assets/images/users/'.$blog->author->avatar)}}" alt="{{$blog->author->name}}" class="author-avatar">
                            @else
                            <img src="{{asset('/')}}assets/front/images/home-one/blog-autor1.png" alt="Author" class="author-avatar">
                            @endif
                            <div class="author-details">
                                <span class="author-name">{{$blog->author->name ?? 'Admin'}}</span>
                                <span class="author-role">Author</span>
                            </div>
                        </div>
                        <div class="blog-meta-items">
                            <div class="meta-item">
                                <i class="fas fa-calendar-alt"></i>
                                <span>{{date('F d, Y', strtotime($blog->created_at))}}</span>
                            </div>
                            @if($blog->category)
                            <div class="meta-item">
                                <i class="fas fa-folder"></i>
                                <span>{{$blog->category->name}}</span>
                            </div>
                            @endif
                            <div class="meta-item">
                                <i class="fas fa-clock"></i>
                                <span>5 min read</span>
                            </div>
                        </div>
                    </div>

                    <!-- Blog Title -->
                    <div class="blog-title">
                        <h1>{{$blog->name}}</h1>
                    </div>

                    <!-- Featured Image -->
                    @if($blog->feature_image)
                    <div class="blog-featured-image">
                        <img src="{{asset('assets/images/blog/'.$blog->feature_image)}}" alt="{{$blog->name}}">
                    </div>
                    @endif

                    <!-- Blog Content -->
                    <div class="blog-content">
                        {!! $blog->description !!}
                    </div>

                    <!-- Blog Tags -->
                    @if($blog->meta_keywords)
                    <div class="blog-tags">
                        <h4>Tags:</h4>
                        <div class="tag-list">
                            @php
                                $tags = explode(',', $blog->meta_keywords);
                            @endphp
                            @foreach($tags as $tag)
                            <span class="tag">{{trim($tag)}}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Share Buttons -->
                    <div class="blog-share">
                        <h4>Share this post:</h4>
                        <div class="share-buttons">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{urlencode(request()->url())}}" target="_blank" class="share-btn facebook">
                                <i class="fab fa-facebook-f"></i> Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{urlencode(request()->url())}}&text={{urlencode($blog->name)}}" target="_blank" class="share-btn twitter">
                                <i class="fab fa-twitter"></i> Twitter
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{urlencode(request()->url())}}" target="_blank" class="share-btn linkedin">
                                <i class="fab fa-linkedin-in"></i> LinkedIn
                            </a>
                            <a href="mailto:?subject={{urlencode($blog->name)}}&body={{urlencode(request()->url())}}" class="share-btn email">
                                <i class="fas fa-envelope"></i> Email
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Related Posts -->
                @if($relatedBlogs->count() > 0)
                <div class="related-posts">
                    <h3>Related Posts</h3>
                    <div class="row">
                        @foreach($relatedBlogs as $relatedBlog)
                        <div class="col-lg-4 col-md-6">
                            <div class="related-post-item">
                                <div class="related-post-thumb">
                                    @if($relatedBlog->feature_image)
                                    <img src="{{asset('assets/images/blog/'.$relatedBlog->feature_image)}}" alt="{{$relatedBlog->name}}">
                                    @else
                                    <img src="{{asset('/')}}assets/front/images/home-one/blog-thumb1.png" alt="{{$relatedBlog->name}}">
                                    @endif
                                </div>
                                <div class="related-post-content">
                                    <h4><a href="{{route('front.blog.detail', $relatedBlog->slug)}}">{{$relatedBlog->name}}</a></h4>
                                    <span class="post-date">{{date('d M Y', strtotime($relatedBlog->created_at))}}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
<!--==================================================-->
<!-- End blog detail Area -->
<!--==================================================-->

@endsection

@push('styles')
<style>
/* Blog Detail Area - Full Width with Better Typography */
.blog-detail-area {
    padding: 80px 0;
    background: #f8f9fa;
}

.blog-detail-content {
    background: #fff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 50px;
}

.blog-meta-header {
    padding: 40px 50px 30px;
    border-bottom: 1px solid #eee;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
}

.blog-author-info {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.author-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #1ec28e;
    box-shadow: 0 4px 15px rgba(30, 194, 142, 0.2);
}

.author-details {
    display: flex;
    flex-direction: column;
}

.author-name {
    font-weight: 700;
    color: #2c3e50;
    font-size: 1.1rem;
    margin-bottom: 5px;
}

.author-role {
    font-size: 0.9rem;
    color: #1ec28e;
    font-weight: 500;
}

.blog-meta-items {
    display: flex;
    flex-wrap: wrap;
    gap: 25px;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #6c757d;
    font-size: 0.95rem;
    font-weight: 500;
}

.meta-item i {
    color: #1ec28e;
    font-size: 1.1rem;
}

.blog-title {
    padding: 40px 50px 30px;
    text-align: center;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
}

.blog-title h1 {
    font-size: 3rem;
    font-weight: 800;
    margin-bottom: 0;
    color: #2c3e50;
    line-height: 1.2;
    letter-spacing: -0.02em;
}

.blog-featured-image {
    margin-bottom: 40px;
    position: relative;
    overflow: hidden;
    border-radius: 0 0 15px 15px;
}

.blog-featured-image img {
    width: 100%;
    height: 500px;
    object-fit: cover;
    transition: transform 0.6s ease;
}

.blog-featured-image:hover img {
    transform: scale(1.05);
}

.blog-content {
    padding: 50px;
    font-size: 1.2rem;
    line-height: 1.8;
    color: #2c3e50;
    font-family: 'Georgia', serif;
}

.blog-content h1, .blog-content h2, .blog-content h3, .blog-content h4, .blog-content h5, .blog-content h6 {
    margin-top: 40px;
    margin-bottom: 20px;
    color: #2c3e50;
    font-weight: 700;
    font-family: 'Arial', sans-serif;
}

.blog-content h2 {
    font-size: 2.2rem;
    border-bottom: 3px solid #1ec28e;
    padding-bottom: 15px;
    margin-top: 50px;
}

.blog-content h3 {
    font-size: 1.8rem;
    color: #1ec28e;
    margin-top: 35px;
}

.blog-content h4 {
    font-size: 1.4rem;
    color: #34495e;
}

.blog-content p {
    margin-bottom: 25px;
    text-align: justify;
    font-size: 1.15rem;
}

.blog-content ul, .blog-content ol {
    margin-bottom: 25px;
    padding-left: 35px;
}

.blog-content li {
    margin-bottom: 12px;
    font-size: 1.1rem;
}

.blog-content blockquote {
    border-left: 5px solid #1ec28e;
    padding: 25px 30px;
    margin: 40px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    border-radius: 0 10px 10px 0;
    font-style: italic;
    color: #6c757d;
    font-size: 1.2rem;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.blog-content img {
    max-width: 100%;
    height: auto;
    border-radius: 10px;
    margin: 30px 0;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.blog-tags {
    padding: 40px 50px;
    border-top: 1px solid #eee;
    background: #f8f9fa;
}

.blog-tags h4 {
    margin-bottom: 20px;
    color: #2c3e50;
    font-size: 1.3rem;
    font-weight: 600;
}

.tag-list {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.tag {
    background: linear-gradient(135deg, #1ec28e, #16a085);
    color: white;
    padding: 10px 18px;
    border-radius: 25px;
    font-size: 0.95rem;
    font-weight: 500;
    border: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(30, 194, 142, 0.3);
}

.tag:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(30, 194, 142, 0.4);
}

.blog-share {
    padding: 40px 50px;
    border-top: 1px solid #eee;
    background: #ffffff;
}

.blog-share h4 {
    margin-bottom: 20px;
    color: #2c3e50;
    font-size: 1.3rem;
    font-weight: 600;
}

.share-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}

.share-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 20px;
    border-radius: 25px;
    text-decoration: none;
    font-size: 0.95rem;
    font-weight: 500;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.share-btn.facebook {
    background: linear-gradient(135deg, #3b5998, #2d4373);
    color: white;
}

.share-btn.twitter {
    background: linear-gradient(135deg, #1da1f2, #0d8bd9);
    color: white;
}

.share-btn.linkedin {
    background: linear-gradient(135deg, #0077b5, #005885);
    color: white;
}

.share-btn.email {
    background: linear-gradient(135deg, #6c757d, #495057);
    color: white;
}

.share-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    color: white;
}

.related-posts {
    background: #fff;
    border-radius: 15px;
    padding: 50px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 50px;
}

.related-posts h3 {
    margin-bottom: 40px;
    color: #2c3e50;
    font-size: 2rem;
    font-weight: 700;
    border-bottom: 3px solid #1ec28e;
    padding-bottom: 15px;
    text-align: center;
}

.related-post-item {
    background: #f8f9fa;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
    height: 100%;
    margin-bottom: 25px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.related-post-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.related-post-thumb img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.related-post-item:hover .related-post-thumb img {
    transform: scale(1.1);
}

.related-post-content {
    padding: 20px;
}

.related-post-content h4 {
    font-size: 1.1rem;
    margin-bottom: 10px;
    font-weight: 600;
}

.related-post-content h4 a {
    color: #2c3e50;
    text-decoration: none;
    transition: color 0.3s ease;
    line-height: 1.4;
}

.related-post-content h4 a:hover {
    color: #1ec28e;
}

.post-date {
    font-size: 0.9rem;
    color: #6c757d;
    font-weight: 500;
}

/* Responsive Design */
@media (max-width: 768px) {
    .blog-detail-area {
        padding: 60px 0;
    }
    
    .blog-meta-header, .blog-title, .blog-content, .blog-tags, .blog-share, .related-posts {
        padding-left: 30px;
        padding-right: 30px;
    }
    
    .blog-title h1 {
        font-size: 2.2rem;
    }
    
    .blog-content {
        font-size: 1.1rem;
        padding: 30px;
    }
    
    .blog-content h2 {
        font-size: 1.8rem;
    }
    
    .blog-content h3 {
        font-size: 1.5rem;
    }
    
    .blog-meta-items {
        flex-direction: column;
        gap: 15px;
    }
    
    .share-buttons {
        flex-direction: column;
    }
    
    .share-btn {
        justify-content: center;
    }
    
    .related-posts h3 {
        font-size: 1.6rem;
    }
}

@media (max-width: 576px) {
    .blog-meta-header, .blog-title, .blog-content, .blog-tags, .blog-share, .related-posts {
        padding-left: 20px;
        padding-right: 20px;
    }
    
    .blog-title h1 {
        font-size: 1.8rem;
    }
    
    .blog-content {
        font-size: 1rem;
        padding: 20px;
    }
    
    .blog-content h2 {
        font-size: 1.5rem;
    }
    
    .blog-content h3 {
        font-size: 1.3rem;
    }
    
    .related-posts h3 {
        font-size: 1.4rem;
    }
}
</style>
@endpush
