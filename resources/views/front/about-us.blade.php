@extends('front.layouts.layout2')
@section('title', 'About us | MakeMyCareers')

@section('content')
@include('front.partials.page-top', ['title' => $pageSetting->banner_title ?? 'About MakeMyCareers', 'text' => $pageSetting->banner_subtitle ?? 'We help graduates into IT jobs, and we get paid after they do.', 'current' => 'About us', 'photo' => 'classroom'])

@php
    $photo = $config_data->banner_image ?? null;
    $photo = $photo && file_exists(public_path('assets/images/'.$photo)) ? asset('assets/images/'.$photo) : asset('assets/front/navy/images/classroom.jpg');
@endphp
<section class="section"><div class="container"><div class="row g-5 align-items-center">
    <div class="col-lg-6"><h2>Who we are</h2><div class="rich">{!! $config_data->about_us ?? '' !!}</div><p class="mt-3 mb-0"><strong>Sanoj Kumar</strong><br>Founder and Chairman</p></div>
    <div class="col-lg-6"><img class="w-100 tall" src="{{ $photo }}" alt="MakeMyCareers training"></div>
</div></div></section>

@include('front.partials.stats')
@include('front.partials.why')
@include('front.partials.cta')
@endsection
