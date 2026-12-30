@php
    $brand = asset('assets/front/brand');
    $theme = asset('assets/front/navy');
    $ver = @filemtime(public_path('assets/front/navy/css/site.css'));
    $dial = function ($number) {
        $digits = preg_replace('/\D/', '', (string) $number);
        return '+'.(strlen($digits) === 10 ? '91'.$digits : $digits);
    };
    // The default branch (Admin > Address) comes first, then the general settings
    $mainBranch = isset($addresses) ? $addresses->first() : null;
    $phone = ($mainBranch->phone ?? null) ?: ($config_data->phone_no ?? '');
    $email = ($mainBranch->email ?? null) ?: ($config_data->email ?? '');
    $menu = [
        ['Home', 'home', 'home'],
        ['About us', 'front.about', 'front.about'],
        ['Courses', 'front.course.list', ['front.course.*', 'front.job-guarantee-course.*']],
        ['Internship', 'front.internship.list', ['front.internship.list', 'front.internship.detail']],
        ['Blog', 'front.blog.list', 'front.blog.*'],
        ['Contact', 'front.contact', 'front.contact'],
    ];
    $account = [
        ['Dashboard', 'front.dashboard', 'layout-dashboard'],
        ['Profile', 'front.profile', 'user'],
        ['Change password', 'front.change-password', 'key-round'],
        ['Upload resume', 'front.resume-upload', 'upload'],
        ['My internships', 'front.internship.my-internships', 'graduation-cap'],
        ['Enquiry form', 'front.enquiry-form', 'mail'],
    ];
    $news = isset($announcements) && $announcements->count()
        ? $announcements->map(fn ($a) => ($a->title ? $a->title.': ' : '').$a->message)
        : collect([$config_data->announcement ?? null])->filter();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'MakeMyCareers | IT training, pay after placement')</title>
<meta name="description" content="@yield('meta_description', 'IT training in Noida, Delhi and online with a 100% job guarantee. Pay after placement.')">
<meta name="keywords" content="@yield('meta_keywords', 'career, courses, internship, placement')">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#12234a">
<meta property="og:site_name" content="MakeMyCareers">
<meta property="og:title" content="@yield('title', 'MakeMyCareers | IT training, pay after placement')">
<meta property="og:description" content="@yield('meta_description', 'IT training in Noida, Delhi and online with a 100% job guarantee. Pay after placement.')">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="@yield('share_image', $brand.'/share-image.png')">
<meta name="twitter:card" content="summary_large_image">

<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
<link rel="icon" href="{{ $brand }}/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="{{ $brand }}/apple-touch-icon.png">
<link rel="manifest" href="{{ $brand }}/site.webmanifest">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:wght@600..900&family=Red+Hat+Text:wght@400..700&display=swap">
<link rel="stylesheet" href="{{ $theme }}/css/bootstrap.min.css">
{{-- Font Awesome: used by the icons typed into the admin panel and by the account pages --}}
<link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/v4-shims.min.css') }}">
<link rel="stylesheet" href="{{ $theme }}/css/site.css?v={{ $ver }}">
@stack('styles')
</head>
<body>
<a class="visually-hidden-focusable" href="#main">Skip to content</a>

@if(session('impersonating_admin_id'))
{{-- ── Impersonation banner ── --}}
<div id="impersonation-bar" style="
    position:fixed;bottom:0;left:0;right:0;z-index:99999;
    background:#8a4b00;color:#fff;
    display:flex;align-items:center;justify-content:space-between;
    padding:10px 20px;font-size:.95rem;font-weight:600;
    box-shadow:0 -3px 12px rgba(0,0,0,.25);">
    <span>
        <i class="fa fa-eye mr-2"></i>
        You are browsing as <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }})
    </span>
    <form method="POST" action="{{ route('admin.user.return-to-admin') }}" style="margin:0;">
        @csrf
        <button type="submit" style="
            background:#fff;color:#8a4b00;border:none;
            padding:6px 18px;border-radius:6px;font-weight:700;
            cursor:pointer;font-size:.9rem;">
            <i class="fa fa-arrow-left mr-1"></i> Return to Admin
        </button>
    </form>
</div>
<style>body { padding-bottom: 52px !important; }</style>
@endif

<div class="topbar"><div class="container d-flex justify-content-between align-items-center gap-4">
    <div class="ticker">
        @if($news->count())
        <x-icon name="megaphone" size="20" />
        <div class="marquee" aria-label="Announcements"><div class="track">
            <ul>@foreach($news as $line)<li>{{ $line }}</li>@endforeach</ul>
            <ul aria-hidden="true">@foreach($news as $line)<li>{{ $line }}</li>@endforeach</ul>
        </div></div>
        @else
        <span class="still">IT training in Noida, Delhi and online. Pay after placement.</span>
        @endif
    </div>
    <p class="mb-0 d-none d-lg-flex gap-4">
        @if($phone)<a href="tel:{{ $dial($phone) }}"><x-icon name="phone" size="17" /> {{ $phone }}</a>@endif
        @if($email)<a href="mailto:{{ $email }}"><x-icon name="mail" size="17" /> {{ $email }}</a>@endif
    </p>
</div></div>

<header class="navbar navbar-expand-xl sticky-top"><div class="container">
    <a class="navbar-brand" href="{{ route('home') }}">
        <picture>
            <source media="(max-width: 575px)" srcset="{{ $brand }}/logo-simple.svg">
            <img src="{{ $brand }}/logo-main.svg" alt="MakeMyCareers home" width="255" height="52">
        </picture>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#menu" aria-controls="menu" aria-label="Open menu"><x-icon name="menu" size="28" /></button>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="menu" aria-label="Menu">
        <div class="offcanvas-header">
            <img src="{{ $brand }}/logo-simple.svg" alt="" width="206" height="42">
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close menu"></button>
        </div>
        <nav class="offcanvas-body align-items-xl-center" aria-label="Main">
            <ul class="navbar-nav ms-auto">
                @foreach($menu as [$text, $route, $match])
                <li class="nav-item"><a class="nav-link {{ request()->routeIs($match) ? 'active' : '' }}" @if(request()->routeIs($match)) aria-current="page" @endif href="{{ route($route) }}">{{ $text }}</a></li>
                @endforeach
                @auth
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">{{ Str::limit(Auth::user()->name, 14) }}</a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        @foreach($account as [$text, $route, $icon])
                        <li><a class="dropdown-item" href="{{ route($route) }}"><x-icon :name="$icon" size="18" />{{ $text }}</a></li>
                        @endforeach
                        <li><hr class="dropdown-divider"></li>
                        <li><form action="{{ route('front.logout') }}" method="POST">@csrf<button class="dropdown-item" type="submit"><x-icon name="log-out" size="18" />Log out</button></form></li>
                    </ul>
                </li>
                @else
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('front.login') ? 'active' : '' }}" href="{{ route('front.login') }}">Log in</a></li>
                @endauth
            </ul>
            <button class="btn btn-accent ms-xl-3 mt-3 mt-xl-0" type="button" data-bs-toggle="modal" data-bs-target="#quickEnquiryModal">Quick enquiry</button>
        </nav>
    </div>
</div></header>

<main id="main">
@yield('content')
</main>

<footer class="footer"><div class="container">
    <div class="row g-4 g-lg-5">
        <div class="col-lg-4">
            <a href="{{ route('home') }}"><img class="footer-logo" src="{{ $brand }}/logo-on-blue.svg" alt="MakeMyCareers home" width="255" height="52"></a>
            <p class="mt-3">{{ strip_tags(html_entity_decode($config_data->about_us_footer ?? '')) }}</p>
            <p class="mb-0 d-flex gap-4">
                <a href="https://www.facebook.com/share/1CFHnT8gJi/" target="_blank" rel="noopener">Facebook</a>
                <a href="https://www.linkedin.com/company/makemycarrier" target="_blank" rel="noopener">LinkedIn</a>
                <a href="https://x.com/makemycarrier1" target="_blank" rel="noopener">X</a>
            </p>
        </div>
        <div class="col-6 col-lg-2">
            <h2>Quick links</h2>
            <ul class="list-unstyled mb-0">
                @foreach($menu as [$text, $route])<li><a href="{{ route($route) }}">{{ $text }}</a></li>@endforeach
            </ul>
        </div>
        <div class="col-6 col-lg-2">
            <h2>Your account</h2>
            <ul class="list-unstyled mb-0">
                @auth
                <li><a href="{{ route('front.dashboard') }}">Dashboard</a></li>
                <li><a href="{{ route('front.profile') }}">Profile</a></li>
                @else
                <li><a href="{{ route('front.login') }}">Log in</a></li>
                <li><a href="{{ route('front.register') }}">Register</a></li>
                @endauth
            </ul>
        </div>
        <div class="col-lg-4">
            <h2>Contact us</h2>
            @forelse($addresses ?? [] as $place)
            <p class="with-ic"><x-icon name="map-pin" size="19" /><span>{{ $place->address }}</span></p>
            @if($place->phone)<p class="with-ic"><x-icon name="phone" size="19" /><a href="tel:{{ $dial($place->phone) }}">{{ $place->phone }}</a></p>@endif
            @empty
            @if($config_data->address ?? null)<p class="with-ic"><x-icon name="map-pin" size="19" /><span>{{ $config_data->address }}</span></p>@endif
            @if($phone)<p class="with-ic"><x-icon name="phone" size="19" /><a href="tel:{{ $dial($phone) }}">{{ $phone }}</a></p>@endif
            @endforelse
            @if($email)<p class="with-ic"><x-icon name="mail" size="19" /><a href="mailto:{{ $email }}">{{ $email }}</a></p>@endif
        </div>
    </div>
    <div class="legal d-flex flex-wrap justify-content-between gap-3">
        <span>© {{ date('Y') }} MakeMyCareers. All rights reserved.</span>
        <span class="d-flex gap-4"><a href="{{ route('front.terms') }}">Terms of use</a><a href="{{ route('front.privacy-policy') }}">Privacy policy</a></span>
    </div>
</div></footer>

@if($config_data->whatsapp_no ?? null)
<a class="whatsapp" href="https://wa.me/{{ ltrim($dial($config_data->whatsapp_no), '+') }}" target="_blank" rel="noopener"><x-icon name="message-circle" size="22" /><span>WhatsApp</span></a>
@endif

<x-popup id="quickEnquiryModal" title="Quick enquiry" text="Ask about courses, fees or batch dates.">
    @include('front.partials.enquiry-form', ['id' => 'quick', 'button' => 'Send enquiry', 'subject' => true])
</x-popup>

<script src="{{ asset('assets/front/js/jquery.min.js') }}?v=2"></script>
<script src="{{ $theme }}/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/additional-methods.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ $theme }}/js/site.js?v={{ @filemtime(public_path('assets/front/navy/js/site.js')) }}"></script>
@stack('custom-scripts')
@stack('scripts')
</body>
</html>
