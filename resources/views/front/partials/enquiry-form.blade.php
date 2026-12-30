{{-- General enquiry, saved by FrontController::submit_enquiry.
     $id, $button; optional: $subject (true shows the field, text sends it hidden), $type, $interest --}}
@php $user = Auth::user(); $subject = $subject ?? 'Website enquiry'; @endphp
<form action="{{ route('front.submit-enquiry') }}" method="POST" id="{{ $id }}" data-ajax novalidate>
    @csrf
    <input type="hidden" name="enquiry_type" value="{{ $type ?? 'general' }}">
    <input type="hidden" name="priority" value="medium">
    @isset($interest)<input type="hidden" name="course_interest" value="{{ $interest }}">@endisset
    @if($subject !== true)<input type="hidden" name="subject" value="{{ $subject }}">@endif
    <div class="mb-3"><label class="form-label" for="{{ $id }}-name">Name</label><input class="form-control" id="{{ $id }}-name" name="name" autocomplete="name" maxlength="255" value="{{ $user->name ?? '' }}" required><div class="invalid-feedback">Please enter your name.</div></div>
    <div class="mb-3"><label class="form-label" for="{{ $id }}-email">Email address</label><input class="form-control" id="{{ $id }}-email" type="email" name="email" autocomplete="email" maxlength="255" value="{{ $user->email ?? '' }}" required><div class="invalid-feedback">Please enter a valid email address.</div></div>
    <div class="mb-3 {{ $subject === true ? '' : 'wide' }}"><label class="form-label" for="{{ $id }}-phone">Phone number (optional)</label><input class="form-control" id="{{ $id }}-phone" type="tel" name="phone" autocomplete="tel" pattern="[0-9+ \-]{10,16}" value="{{ $user->phone ?? '' }}"><div class="invalid-feedback">Please enter a valid phone number.</div></div>
    @if($subject === true)
    <div class="mb-3"><label class="form-label" for="{{ $id }}-subject">Subject</label><input class="form-control" id="{{ $id }}-subject" name="subject" maxlength="255" required><div class="invalid-feedback">Please enter a subject.</div></div>
    @endif
    <div class="mb-3"><label class="form-label" for="{{ $id }}-message">Message</label><textarea class="form-control" id="{{ $id }}-message" name="message" rows="4" minlength="10" required></textarea><div class="invalid-feedback">Please write at least 10 characters.</div></div>
    <button class="btn btn-accent w-100" type="submit">{{ $button }}</button>
    <p class="form-msg mb-0 mt-3" role="status"></p>
</form>
