@extends('front.layouts.layout2')
@section('title', 'Privacy policy | MakeMyCareers')

@section('content')
@include('front.partials.page-top', ['title' => 'Privacy policy'])
<section class="section"><div class="container"><div class="rich">{!! $privacy->privacy ?? '' !!}</div></div></section>
@endsection
