@extends('front.layouts.account')
@section('title', 'Change password | MakeMyCareers')
@section('heading', 'Change password')
@section('intro', 'Use a password that you do not use on other websites.')

@section('account')
<form class="panel" id="changePasswordForm" action="{{ route('front.update-password') }}" method="POST" data-ajax novalidate>
    @csrf
    <div class="narrow">
        @foreach([['current_password', 'Current password', 'current-password', 'Please enter your current password.'], ['password', 'New password', 'new-password', 'Use at least 8 characters, with a capital letter, a small letter, a number and a symbol.'], ['password_confirmation', 'New password again', 'new-password', 'The two new passwords do not match.']] as [$field, $label, $fill, $error])
        <div class="mb-3"><label class="form-label" for="{{ $field }}">{{ $label }}</label>
            <div class="input-group has-validation">
                <input class="form-control" type="password" id="{{ $field }}" name="{{ $field }}" autocomplete="{{ $fill }}" required @if($field === 'password') pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}" aria-describedby="rules" @endif @if($field === 'password_confirmation') data-match="password" @endif>
                <button class="btn btn-outline-brand px-3" type="button" data-show="{{ $field }}" aria-label="Show {{ strtolower($label) }}" aria-pressed="false"><x-icon name="eye" /></button>
                <div class="invalid-feedback">{{ $error }}</div>
            </div>
            @if($field === 'password')<div class="form-text" id="rules">At least 8 characters, with a capital letter, a small letter, a number and a symbol.</div>@endif
        </div>
        @endforeach
        <button class="btn btn-accent mt-2" type="submit">Change password</button>
        <p class="form-msg mb-0 mt-3" role="status"></p>
    </div>
</form>
@endsection
