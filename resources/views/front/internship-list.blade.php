@extends('front.layouts.layout2')
@section('title', ($pageSetting->banner_title ?? 'Internships').' | MakeMyCareers')
@section('meta_keywords', 'internship programs, career internship, training, placement')
@section('meta_description', $pageSetting->banner_subtitle ?? 'Explore our internship programs and finish with work you can show.')

@section('content')
@include('front.partials.page-top', ['title' => $pageSetting->banner_title ?? 'Internships', 'text' => $pageSetting->banner_subtitle ?? 'Build real projects and finish with work you can show.', 'current' => 'Internships', 'photo' => 'online'])
<section class="section"><div class="container">
    @if($programs->count())
    <div class="row g-4">@foreach($programs as $program)<div class="col-md-6 col-lg-4">@include('front.partials.internship-card')</div>@endforeach</div>
    {{ $programs->links('vendor.pagination.bootstrap-4') }}
    @else<p class="empty">New internships will be added here soon.</p>@endif
</div></section>
@include('front.partials.cta', ['title' => 'Want a full-time job instead?'])
@endsection
