@auth
<script>window.location.href = "{{ route('front.dashboard') }}"</script>
@endauth
@extends('front.layouts.layout2')
@section('title', 'Log in | MakeMyCareers')

@section('content')
<section class="section account bg-soft"><div class="container">
    <div class="auth">
        <div class="auth-side" style="--photo:url('{{ asset('assets/front/navy/images/classroom.jpg') }}')">
            <h2>Your training, internships and resume in one place</h2>
            <ul class="checks">
                @foreach(['Follow your internships and certificates', 'Keep your resume ready for placement', 'Ask our team about courses and jobs'] as $point)<li><x-icon name="check" /><span>{{ $point }}</span></li>@endforeach
            </ul>
        </div>
        <div class="auth-form">
            <h1 class="h2 mb-1">Log in</h1>
            <p class="mb-4">Welcome back. Enter your details to continue.</p>
            <form id="loginForm" action="{{ route('front.auth-user') }}" method="POST" data-ajax data-go="{{ route('front.dashboard') }}" data-wait="Logging in…" novalidate>
                @csrf
                <div class="mb-3"><label class="form-label" for="username">Email or username</label><input class="form-control" id="username" name="username" autocomplete="username" autocapitalize="none" required><div class="invalid-feedback">Please enter your email or username.</div></div>
                <div class="mb-3"><label class="form-label" for="password">Password</label>
                    <div class="input-group has-validation"><input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required><button class="btn btn-outline-brand px-3" type="button" data-show="password" aria-label="Show password" aria-pressed="false"><x-icon name="eye" /></button><div class="invalid-feedback">Please enter your password.</div></div>
                </div>
                <div class="d-flex justify-content-between flex-wrap gap-2 mb-4"><div class="form-check"><input class="form-check-input" type="checkbox" id="rememberMe" name="remember" value="1"><label class="form-check-label" for="rememberMe">Remember me</label></div><a href="{{ route('front.user.forget-password') }}">Forgot password?</a></div>
                <button class="btn btn-accent w-100" type="submit">Log in</button>
                <p class="form-msg mb-0 mt-3" role="status"></p>
            </form>
            <div class="auth-new"><span>New to MakeMyCareers?</span><a class="btn btn-outline-brand w-100" href="{{ route('front.register') }}">Create an account</a></div>
        </div>
    </div>
</div></section>
@endsection
