@extends('front.layouts.layout2')
@section('title', 'Terms and conditions | MakeMyCareers')

@section('content')
@include('front.partials.page-top', ['title' => 'Terms and conditions'])
<section class="section"><div class="container"><div class="rich">{!! preg_replace('~^\s*<h1[^>]*>.*?</h1>~is', '', $terms->terms ?? '') !!}</div></div></section>
@endsection
