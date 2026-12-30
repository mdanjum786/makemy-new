@auth
<script>window.location.href = "{{ route('front.dashboard') }}"</script>
@endauth
@extends('front.layouts.layout2')
@section('title', 'Create an account | MakeMyCareers')

@section('content')
<section class="section account bg-soft"><div class="container">
    <div class="auth">
        <div class="auth-side" style="--photo:url('{{ asset('assets/front/navy/images/campus-steps.jpg') }}');--at:76%">
            <h2>Start your IT career with MakeMyCareers</h2>
            <ul class="checks">
                @foreach(['Create your account for free', 'Join courses and internships', 'Pay after placement'] as $point)<li><x-icon name="check" /><span>{{ $point }}</span></li>@endforeach
            </ul>
        </div>
        <div class="auth-form">
            <h1 class="h2 mb-1">Create an account</h1>
            <p class="mb-4">We will email you a link to activate it.</p>
            <form id="registerForm" action="{{ route('front.userRegister') }}" method="POST" data-ajax data-wait="Creating account…" novalidate>
                @csrf
                <div class="mb-3"><label class="form-label" for="name">Full name</label><input class="form-control" id="name" name="name" autocomplete="name" minlength="2" maxlength="191" required><div class="invalid-feedback">Please enter your full name.</div></div>
                <div class="mb-3"><label class="form-label" for="email">Email address</label><input class="form-control" id="email" name="email" type="email" autocomplete="email" maxlength="191" required data-free="{{ route('front.validateEmail') }}" data-taken="This email is already registered. Please log in instead."><div class="invalid-feedback">Please enter a valid email address.</div></div>
                <div class="mb-3"><label class="form-label" for="username">Username</label><input class="form-control" id="username" name="username" autocomplete="username" autocapitalize="none" pattern="[A-Za-z0-9._\-]{3,50}" maxlength="50" required data-free="{{ route('front.validateUsername') }}" data-taken="This username is already taken."><div class="invalid-feedback">Use at least 3 letters or numbers, without spaces.</div></div>
                @foreach([['password', 'Password', 'Use at least 8 characters, without spaces.'], ['confirm_password', 'Password again', 'The two passwords do not match.']] as [$field, $label, $error])
                <div class="mb-3"><label class="form-label" for="{{ $field }}">{{ $label }}</label>
                    <div class="input-group has-validation"><input class="form-control" id="{{ $field }}" name="{{ $field }}" type="password" autocomplete="new-password" required @if($field === 'password') pattern="\S{8,}" aria-describedby="passwordRule" @else data-match="password" @endif><button class="btn btn-outline-brand px-3" type="button" data-show="{{ $field }}" aria-label="Show {{ strtolower($label) }}" aria-pressed="false"><x-icon name="eye" /></button><div class="invalid-feedback">{{ $error }}</div></div>
                    @if($field === 'password')<div class="form-text" id="passwordRule">At least 8 characters.</div>@endif
                </div>
                @endforeach
                <div class="form-check mb-4"><input class="form-check-input" type="checkbox" id="agreeTerms" name="terms" value="1" required><label class="form-check-label" for="agreeTerms">I agree to the <a href="{{ route('front.terms') }}" target="_blank">terms and conditions</a> and <a href="{{ route('front.privacy-policy') }}" target="_blank">privacy policy</a></label><div class="invalid-feedback">Please agree to the terms to continue.</div></div>
                <button class="btn btn-accent w-100" type="submit">Create account</button>
                <p class="form-msg mb-0 mt-3" role="status"></p>
            </form>
            <div class="auth-new"><span>Already have an account?</span><a class="btn btn-outline-brand w-100" href="{{ route('front.login') }}">Log in</a></div>
        </div>
    </div>
</div></section>
@endsection
