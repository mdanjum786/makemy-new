@extends('front.layouts.account')
@section('title', 'My profile | MakeMyCareers')
@section('heading', 'My profile')
@section('intro', 'Keep your details up to date so our team can reach you.')

@section('account')
@php $me = Auth::user(); $photo = $me->avatar && file_exists(public_path('assets/images/users/'.$me->avatar)) ? asset('assets/images/users/'.$me->avatar) : null; @endphp
<form class="panel" id="profileForm" action="{{ route('front.update-profile') }}" method="POST" enctype="multipart/form-data" data-ajax data-reload novalidate>
    @csrf
    <div class="d-flex flex-wrap align-items-center gap-4 mb-4">
        <span class="avatar soft"><img id="photoPreview" alt="" @if($photo) src="{{ $photo }}" @else hidden @endif><span @if($photo) hidden @endif aria-hidden="true">{{ mb_strtoupper(mb_substr($me->name ?? 'U', 0, 1)) }}</span></span>
        <div class="flex-fill"><label class="form-label" for="profile_image">Photo</label><input class="form-control" type="file" id="profile_image" name="profile_image" accept=".jpg,.jpeg,.png,.webp" data-max-mb="2"><div class="invalid-feedback">Choose a JPG, PNG or WebP photo up to 2 MB.</div><div class="form-text">JPG, PNG or WebP, up to 2 MB.</div></div>
    </div>
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label" for="name">Full name</label><input class="form-control" id="name" name="name" autocomplete="name" maxlength="191" value="{{ $me->name }}" required><div class="invalid-feedback">Please enter your name.</div></div>
        <div class="col-md-6"><label class="form-label" for="phone">Phone number</label><input class="form-control" id="phone" type="tel" name="phone" autocomplete="tel" pattern="[0-9+ \-]{10,16}" value="{{ $me->phone }}" required><div class="invalid-feedback">Please enter a valid phone number.</div></div>
        <div class="col-md-6"><label class="form-label" for="email">Email address</label><input class="form-control" id="email" value="{{ $me->email }}" disabled><div class="form-text">The email address cannot be changed.</div></div>
        <div class="col-md-6"><label class="form-label" for="username">Username</label><input class="form-control" id="username" value="{{ $me->username }}" disabled><div class="form-text">The username cannot be changed.</div></div>
        <div class="col-12"><label class="form-label" for="bio">About you (optional)</label><textarea class="form-control" id="bio" name="bio" rows="4" maxlength="1000">{{ $me->bio }}</textarea></div>
    </div>
    <div class="d-flex flex-wrap gap-3 mt-4"><button class="btn btn-accent" type="submit">Save profile</button><a class="btn btn-outline-brand" href="{{ route('front.change-password') }}">Change password</a></div>
    <p class="form-msg mb-0 mt-3" role="status"></p>
</form>
@endsection
@push('scripts')
<script>
document.getElementById('profile_image').addEventListener('change', event => {
    const file = event.target.files[0], image = document.getElementById('photoPreview');
    if (!file || !event.target.checkValidity()) return;
    image.src = URL.createObjectURL(file);
    image.hidden = false;
    image.nextElementSibling.hidden = true;
});
</script>
@endpush
