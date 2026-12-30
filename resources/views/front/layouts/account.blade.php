{{-- Pages behind the log in: menu on the left, page on the right. Sections: heading, intro, account --}}
@extends('front.layouts.layout2')
@section('content')
<section class="section account bg-soft"><div class="container"><div class="row g-4">
    <div class="col-lg-3">@include('front.user.user-sidebar')</div>
    <div class="col-lg-9">
        <h1 class="h2 mb-1">@yield('heading')</h1>
        <p class="mb-4">@yield('intro')</p>
        @if(session('error'))<p class="form-msg bad">{{ session('error') }}</p>@endif
        @yield('account')
    </div>
</div></div></section>
@endsection
