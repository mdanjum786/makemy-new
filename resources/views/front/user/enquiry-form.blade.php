@extends('front.layouts.account')
@section('title', 'Send an enquiry | MakeMyCareers')
@section('heading', 'Send an enquiry')
@section('intro', 'We normally answer within 24 to 48 hours.')

@section('account')
@php $me = Auth::user(); @endphp
<form class="panel" id="enquiryForm" action="{{ route('front.submit-enquiry') }}" method="POST" data-ajax novalidate>
    @csrf
    <fieldset class="mb-4"><legend class="form-label fs-6">What is it about?</legend>
        <div class="row g-3">
            @foreach([['course', 'graduation-cap', 'A course', 'Courses, fees and joining', 'medium'], ['technical', 'info', 'Technical help', 'Log in, payment or website problems', 'high'], ['general', 'circle-help', 'Something else', 'Any other question', 'low']] as $i => [$type, $icon, $name, $about, $priority])
            <div class="col-md-4"><label class="choice h-100"><input class="form-check-input" type="radio" name="enquiry_type" value="{{ $type }}" data-priority="{{ $priority }}" @checked($i === 0)><x-icon :name="$icon" size="24" /><strong>{{ $name }}</strong><span>{{ $about }}</span></label></div>
            @endforeach
        </div>
    </fieldset>
    <input type="hidden" name="priority" id="priority" value="medium">
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label" for="name">Name</label><input class="form-control" id="name" name="name" autocomplete="name" maxlength="255" value="{{ $me->name }}" required><div class="invalid-feedback">Please enter your name.</div></div>
        <div class="col-md-6"><label class="form-label" for="email">Email address</label><input class="form-control" id="email" type="email" name="email" autocomplete="email" maxlength="255" value="{{ $me->email }}" required><div class="invalid-feedback">Please enter a valid email address.</div></div>
        <div class="col-md-6"><label class="form-label" for="phone">Phone number (optional)</label><input class="form-control" id="phone" type="tel" name="phone" autocomplete="tel" pattern="[0-9+ \-]{10,16}" value="{{ $me->phone }}"><div class="invalid-feedback">Please enter a valid phone number.</div></div>
        <div class="col-md-6"><label class="form-label" for="contact_time">Best time to call (optional)</label><select class="form-select" id="contact_time" name="contact_time"><option value="">Any time</option><option value="morning">Morning (9 AM to 12 PM)</option><option value="afternoon">Afternoon (12 PM to 5 PM)</option><option value="evening">Evening (5 PM to 8 PM)</option></select></div>
        <div class="col-12" data-for="course"><label class="form-label" for="course_interest">Course (optional)</label><select class="form-select" id="course_interest" name="course_interest"><option value="">Choose a course</option>@foreach($courseNames as $course)<option>{{ $course }}</option>@endforeach</select></div>
        <div class="col-md-6" data-for="technical" hidden><label class="form-label" for="issue_type">Problem (optional)</label><select class="form-select" id="issue_type" name="issue_type" disabled><option value="">Choose a problem</option><option value="login">Log in</option><option value="payment">Payment</option><option value="download">Download</option><option value="other">Other</option></select></div>
        <div class="col-md-6" data-for="technical" hidden><label class="form-label" for="device_info">Phone or browser (optional)</label><input class="form-control" id="device_info" name="device_info" maxlength="190" placeholder="Chrome on Windows" disabled></div>
        <div class="col-12"><label class="form-label" for="subject">Subject</label><input class="form-control" id="subject" name="subject" maxlength="255" required><div class="invalid-feedback">Please enter a subject.</div></div>
        <div class="col-12"><label class="form-label" for="message">Message</label><textarea class="form-control" id="message" name="message" rows="5" minlength="10" required></textarea><div class="invalid-feedback">Please write at least 10 characters.</div></div>
        <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="follow_up" id="follow_up" value="1" checked><label class="form-check-label" for="follow_up">You may contact me about this enquiry</label></div></div>
    </div>
    <button class="btn btn-accent mt-4" type="submit">Send enquiry</button>
    <p class="form-msg mb-0 mt-3" role="status"></p>
</form>
@endsection
@push('scripts')
<script>
const enquiry = document.getElementById('enquiryForm');
const showFields = () => {
    const type = enquiry.querySelector('[name="enquiry_type"]:checked');
    document.getElementById('priority').value = type.dataset.priority;
    enquiry.querySelectorAll('[data-for]').forEach(box => {
        box.hidden = box.dataset.for !== type.value;
        box.querySelectorAll('select, input').forEach(field => { field.disabled = box.hidden; });
    });
};
enquiry.querySelectorAll('[name="enquiry_type"]').forEach(radio => radio.addEventListener('change', showFields));
enquiry.addEventListener('reset', () => setTimeout(showFields));
showFields();
</script>
@endpush
