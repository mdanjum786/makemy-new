{{-- Page banner. $title; optional: $text, $crumbs [[label, url]], $current, $photo (file in navy/images), $banner (full image url) --}}
@php
$set = $pageSetting->banner_image ?? null;
$banner = $banner ?? ($set && file_exists(public_path('assets/images/page-banners/'.$set))
    ? asset('assets/images/page-banners/'.rawurlencode($set))
    : asset('assets/front/navy/images/'.($photo ?? 'interview').'.jpg'));
@endphp
<section class="page-top" style="--photo:url('{{ $banner }}')"><div class="container">
    <nav aria-label="Breadcrumb"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        @foreach($crumbs ?? [] as [$label, $link])<li class="breadcrumb-item"><a href="{{ $link }}">{{ $label }}</a></li>@endforeach
        <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($current ?? $title, 45) }}</li>
    </ol></nav>
    <h1>{{ $title }}</h1>
    @if($text ?? null)<p class="lead-text mb-0">{{ $text }}</p>@endif
    {{ $slot ?? '' }}
</div></section>
