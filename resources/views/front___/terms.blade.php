
@extends('front.layouts.front-layouts')

@section('content')

<link rel="stylesheet" id="color33" href="{{asset('assets/front')}}/css/default.css">

<div class="container mb-3 mt-3">
    <div class="row">
        <div class="col-12">
            <h3>Term And Conditions</h3>
            <div>
                {!! $terms->terms !!}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')


@endpush