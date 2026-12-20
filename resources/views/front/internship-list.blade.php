@extends('front.layouts.layout2')

@section('title', ($pageSetting->banner_title ?? 'Internship Programs') . ' | ' . ($config_data->site_name ?? 'makemycarrier'))
@section('meta_keywords', 'internship programs, career internship, training, placement')
@section('meta_description', $pageSetting->banner_subtitle ?? 'Explore our industry-leading internship programs and kickstart your career')

@section('content')

<style>
    /* ── Hero/Banner ─────────────────────────────────────────── */
    .page-hero {
        position: relative;
        padding: 90px 0 70px;
        color: #fff;
        overflow: hidden;
        background: linear-gradient(135deg, #37856f 0%, #ff6b35 100%);
    }
    .page-hero.has-banner { background: none; }
    .hero-bg {
        position: absolute; inset: 0;
        background-size: cover; background-position: center;
    }
    .hero-overlay {
        position: absolute; inset: 0;
        background: linear-gradient(135deg, rgba(55,133,111,.80) 0%, rgba(255,107,53,.72) 100%);
    }
    .hero-content { position: relative; z-index: 1; }
    .page-hero h1 { font-size: 3rem; font-weight: 800; margin-bottom: 15px; text-shadow: 1px 2px 4px rgba(0,0,0,.2); }
    .breadcrumb-custom { background: transparent; padding: 0; margin: 0; }
    .breadcrumb-custom a { color: rgba(255,255,255,.9); text-decoration: none; }
    .breadcrumb-custom a:hover { color: #fff; }

    /* ── Cards ──────────────────────────────────────────────── */
    .internship-card {
        background: #fff; border-radius: 18px;
        box-shadow: 0 8px 30px rgba(0,0,0,.08);
        overflow: hidden; height: 100%;
        transition: all .35s ease;
        display: flex; flex-direction: column;
    }
    .internship-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 50px rgba(0,0,0,.14);
    }
    .internship-card .card-banner {
        position: relative; height: 200px; overflow: hidden;
        background: linear-gradient(135deg, #37856f, #ff6b35);
    }
    .internship-card .card-banner img {
        width: 100%; height: 100%; object-fit: cover;
    }
    .internship-card .card-banner .badge-status {
        position: absolute; top: 12px; right: 12px;
        padding: 5px 12px; border-radius: 20px;
        font-size: .8rem; font-weight: 600;
    }
    .internship-card .card-body { padding: 28px; flex: 1; display: flex; flex-direction: column; }
    .internship-card h4 { font-size: 1.3rem; font-weight: 700; color: #222; margin-bottom: 10px; }
    .internship-card .subtitle { color: #666; font-size: .95rem; margin-bottom: 18px; flex: 1; }
    .stat-row { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 18px; }
    .stat-chip {
        background: #f5f6fa; border-radius: 20px; padding: 4px 12px;
        font-size: .82rem; font-weight: 600; color: #37856f;
    }
    .btn-view {
        display: block; text-align: center;
        background: linear-gradient(135deg, #ff6b35, #37856f);
        color: #fff; padding: 12px 20px; border-radius: 10px;
        font-weight: 600; text-decoration: none; transition: all .3s ease;
    }
    .btn-view:hover { opacity: .88; color: #fff; transform: translateY(-2px); }
    .empty-state { text-align: center; padding: 80px 20px; }
    .empty-state i { font-size: 4rem; color: #ccc; margin-bottom: 20px; display: block; }

    /* ── Page wrapper ────────────────────────────────────────── */
    .internship-listing { padding: 70px 0; background: #f8f9fa; }
    .section-head { text-align: center; margin-bottom: 50px; }
    .section-head span { font-size: 1rem; font-weight: 600; color: #ff6b35; text-transform: uppercase; letter-spacing: 2px; }
    .section-head h2 { font-size: 2.4rem; font-weight: 700; color: #222; margin: 10px 0 15px; }
    .section-head h2 em { font-style: normal; color: #37856f; }
</style>

{{-- ── Hero Section ────────────────────────────────────── --}}
<section class="page-hero {{ ($pageSetting && $pageSetting->banner_image && file_exists(public_path('assets/images/page-banners/'.$pageSetting->banner_image))) ? 'has-banner' : '' }}">
    @if($pageSetting && $pageSetting->banner_image && file_exists(public_path('assets/images/page-banners/'.$pageSetting->banner_image)))
        <div class="hero-bg" style="background-image:url('{{ asset('assets/images/page-banners/'.$pageSetting->banner_image) }}')"></div>
        <div class="hero-overlay"></div>
    @endif
    <div class="container">
        <div class="hero-content text-center">
            <h1>{{ $pageSetting->banner_title ?? 'Internship Programs' }}</h1>
            <p class="mb-4" style="font-size:1.15rem;opacity:.95;">
                {{ $pageSetting->banner_subtitle ?? 'Explore our industry-leading internship programs and kickstart your career' }}
            </p>
            <nav aria-label="breadcrumb" class="d-flex justify-content-center">
                <ol class="breadcrumb breadcrumb-custom">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Internship Programs</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

{{-- ── Listing Section ──────────────────────────────────── --}}
<section class="internship-listing">
    <div class="container">
        <div class="section-head">
            <span>Career Opportunities</span>
            <h2>Our <em>Internship Programs</em></h2>
            <p style="color:#666;font-size:1.05rem;">Choose from a variety of internship programs designed to launch your professional career</p>
        </div>

        @if($programs->count() > 0)
            <div class="row">
                @foreach($programs as $program)
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="550"
                     data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                    <div class="internship-card">
                        <div class="card-banner">
                            @if($program->banner_image && file_exists(public_path('assets/images/internship/'.$program->banner_image)))
                                <img src="{{ asset('assets/images/internship/'.$program->banner_image) }}" alt="{{ $program->title }}">
                            @endif
                            <span class="badge-status badge badge-{{ $program->status ? 'success' : 'secondary' }}">
                                {{ $program->status ? 'Open' : 'Closed' }}
                            </span>
                        </div>
                        <div class="card-body">
                            <h4>{{ $program->title }}</h4>
                            <p class="subtitle">{{ Str::limit($program->subtitle ?? $program->description ?? 'Kickstart your career with industry-leading internship training and placement support.', 110) }}</p>
                            <div class="stat-row">
                                @if($program->interns_trained)
                                    <span class="stat-chip"><i class="fa fa-users mr-1"></i>{{ $program->interns_trained }} Interns</span>
                                @endif
                                @if($program->placement_rate)
                                    <span class="stat-chip"><i class="fa fa-check-circle mr-1"></i>{{ $program->placement_rate }} Placed</span>
                                @endif
                                @if($program->avg_rating)
                                    <span class="stat-chip"><i class="fa fa-star mr-1"></i>{{ $program->avg_rating }} Rating</span>
                                @endif
                            </div>
                            <a href="{{ route('front.internship.detail', $program->slug) }}" class="btn-view">
                                View Program <i class="fa fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($programs->hasPages())
            <div class="d-flex justify-content-center mt-4">
                <nav>
                    <ul class="pagination pagination-lg justify-content-center">
                        @if($programs->onFirstPage())
                            <li class="page-item disabled"><span class="page-link"><i class="fa fa-chevron-left"></i></span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $programs->previousPageUrl() }}"><i class="fa fa-chevron-left"></i></a></li>
                        @endif

                        @foreach($programs->getUrlRange(1, $programs->lastPage()) as $page => $url)
                            <li class="page-item {{ $page == $programs->currentPage() ? 'active' : '' }}">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endforeach

                        @if($programs->hasMorePages())
                            <li class="page-item"><a class="page-link" href="{{ $programs->nextPageUrl() }}"><i class="fa fa-chevron-right"></i></a></li>
                        @else
                            <li class="page-item disabled"><span class="page-link"><i class="fa fa-chevron-right"></i></span></li>
                        @endif
                    </ul>
                </nav>
            </div>
            @endif

        @else
            <div class="empty-state">
                <i class="fa fa-briefcase"></i>
                <h3 style="color:#555;">No Internship Programs Available</h3>
                <p style="color:#888;">Please check back soon. New programs are added regularly.</p>
                <a href="{{ url('/') }}" class="btn-view d-inline-block mt-3" style="max-width:200px;">
                    <i class="fa fa-home mr-1"></i> Go Home
                </a>
            </div>
        @endif
    </div>
</section>

@endsection
