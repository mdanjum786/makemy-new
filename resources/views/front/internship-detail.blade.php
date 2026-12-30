@extends('front.layouts.layout2')
@section('title', $internship->meta_title ?? ($internship->title.' | MakeMyCareers'))
@section('meta_keywords', $internship->meta_keywords ?? 'internship, career, training, placement')
@section('meta_description', $internship->meta_description ?? ($internship->subtitle ?? 'Kickstart your career with our internship program'))

@php
    // Lines are typed in the admin panel as: icon | title | description
    $split = fn ($line, $icon) => is_string($line) ? array_pad(array_map('trim', explode('|', $line, 3)), 3, '') : [$line['icon'] ?? $icon, $line['title'] ?? '', $line['description'] ?? ''];
    $features = $internship->features ?? [
        'fa fa-laptop-code|Hands-on projects|Work on real-world projects that build your portfolio',
        'fa fa-users|Expert mentorship|Learn from industry professionals who guide you every step',
        'fa fa-certificate|Certificate of completion|Receive a certificate when you finish',
        'fa fa-briefcase|Placement assistance|Get help with job placements and interview preparation',
        'fa fa-comments|Regular feedback|Get constructive feedback to help you improve',
        'fa fa-network-wired|Networking|Connect with professionals and build your network',
    ];
    $benefits = $internship->benefits ?? [
        'fa fa-rocket|Job-ready skills|Gain practical experience you can use from day one',
        'fa fa-book|Current technology|Work with the tools used in the industry today',
        'fa fa-star|Your own portfolio|Create projects that show your skills',
        'fa fa-handshake-o|Industry connections|Build relationships that help your career',
    ];
    $figures = collect([[$internship->interns_trained, 'interns trained'], [$internship->placement_rate, 'placement rate'], [$internship->partner_companies, 'partner companies'], [$internship->avg_rating, 'average rating']])->filter(fn ($f) => $f[0]);
    $faqs = $internship->faqs ?? [];
    $own = $internship->banner_image && file_exists(public_path('assets/images/internship/'.$internship->banner_image)) ? asset('assets/images/internship/'.rawurlencode($internship->banner_image)) : null;
@endphp
@section('content')
@include('front.partials.page-top', ['title' => $internship->title, 'text' => $internship->subtitle, 'crumbs' => [['Internships', route('front.internship.list')]], 'photo' => 'online'])

@if($own || $internship->description)
<section class="section"><div class="container"><div class="row g-5 align-items-center">
    <div class="{{ $own ? 'col-lg-7' : 'col-12' }}"><h2>About this internship</h2><div class="rich">{!! $internship->description !!}</div></div>
    @if($own)<div class="col-lg-5"><img class="w-100 rounded-3" src="{{ $own }}" alt="{{ $internship->title }}"></div>@endif
</div></div></section>
@endif
@if($figures->count())
<section class="stat-band"><div class="container"><dl class="stats row g-4 mb-0">@foreach($figures as [$number, $label])<div class="col-6 col-lg-3"><dd>{{ $number }}</dd><dt>{{ $label }}</dt></div>@endforeach</dl></div></section>
@endif
@if(count($features))
<section class="section bg-soft"><div class="container">
    @include('front.partials.head', ['title' => 'What you get'])
    <div class="row g-4">@foreach($features as $line)@php [$fa, $name, $about] = $split($line, 'fa fa-star'); @endphp
        <div class="col-md-6 col-lg-4"><div class="why h-100"><i class="{{ $fa }}" aria-hidden="true"></i><h3>{{ $name }}</h3><p class="mb-0">{{ $about }}</p></div></div>
    @endforeach</div>
</div></section>
@endif
@if(count($benefits))
<section class="section"><div class="container">
    @include('front.partials.head', ['title' => 'Why join this internship'])
    <div class="row g-4">@foreach($benefits as $line)@php [$fa, $name, $about] = $split($line, 'fa fa-check'); @endphp
        <div class="col-md-6"><div class="why h-100"><i class="{{ $fa }}" aria-hidden="true"></i><h3>{{ $name }}</h3><p class="mb-0">{{ $about }}</p></div></div>
    @endforeach</div>
</div></section>
@endif

<section class="section bg-brand" id="enrol"><div class="container"><div class="row g-5">
    <div class="{{ $otherPrograms->count() ? 'col-lg-7' : 'col-lg-8' }}"><div class="form-card">
        <h2>Enrol in this internship</h2>
        @if($internship->hasFee())
        <p>{{ $internship->fee_label ?? 'Enrolment fee' }}: <strong class="price">₹{{ number_format($internship->fee, 2) }}</strong><br>Send your details below. The payment link will be sent to your email.</p>
        @else<p>This internship is <strong>free</strong>. Send your details below to enrol.</p>@endif
        <form id="internshipEnquiryForm" novalidate>
            @csrf
            <input type="hidden" name="internship_id" value="{{ $internship->id }}">
            <input type="hidden" name="internship_type" value="{{ $internship->title }}">
            <div class="mb-3"><label class="form-label" for="name">Name</label><input class="form-control" id="name" name="name" autocomplete="name" required><div class="invalid-feedback" id="nameError"></div></div>
            <div class="mb-3"><label class="form-label" for="email">Email address</label><input class="form-control" id="email" type="email" name="email" autocomplete="email" required><div class="invalid-feedback" id="emailError"></div></div>
            <div class="mb-3"><label class="form-label" for="phone">Phone number (10 digits)</label><input class="form-control" id="phone" type="tel" name="phone" autocomplete="tel-national" required><div class="invalid-feedback" id="phoneError"></div></div>
            <div class="mb-3"><label class="form-label" for="message">About you (optional)</label><textarea class="form-control" id="message" name="message" rows="3"></textarea></div>
            <button type="submit" class="btn btn-accent w-100" id="submitBtn">
                <span id="btnText">{{ $internship->hasFee() ? 'Enquire and proceed to pay ₹'.number_format($internship->fee, 2) : 'Send enquiry' }}</span>
                <span id="btnLoader" class="d-none">Sending…</span>
            </button>
        </form>
    </div></div>
    @if($otherPrograms->count())
    <div class="col-lg-5"><h2>Other internships</h2><div class="row g-3">
        @foreach($otherPrograms as $other)<div class="col-12"><a class="short" href="{{ route('front.internship.detail', $other->slug) }}"><strong>{{ $other->title }}</strong><span>{{ Str::limit($other->subtitle ?? '', 80) }}</span></a></div>@endforeach
    </div></div>
    @endif
</div></div></section>

@if(count($faqs))
<section class="section"><div class="container"><h2>Frequently asked questions</h2><div class="accordion" id="programFAQ">
    @foreach($faqs as $i => $faq)
    <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button {{ $i ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}" aria-expanded="{{ $i ? 'false' : 'true' }}" aria-controls="faq{{ $i }}">{{ is_array($faq) ? ($faq['question'] ?? '') : $faq }}</button></h3><div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i ? '' : 'show' }}" data-bs-parent="#programFAQ"><div class="accordion-body">{{ is_array($faq) ? ($faq['answer'] ?? '') : '' }}</div></div></div>
    @endforeach
</div></div></section>
@endif
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phoneRegex = /^[6-9]\d{9}$/;

    $('#phone').on('input', function() {
        let v = $(this).val().replace(/\D/g, '');
        if (v.length > 10) v = v.substring(0, 10);
        $(this).val(v);
    });

    $('#internshipEnquiryForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        let isValid = true;

        const name = $('#name').val().trim();
        if (!name) {
            $('#name').addClass('is-invalid'); $('#nameError').text('Please enter your name'); isValid = false;
        } else {
            $('#name').removeClass('is-invalid'); $('#nameError').text('');
        }

        const email = $('#email').val().trim();
        if (!email || !emailRegex.test(email)) {
            $('#email').addClass('is-invalid'); $('#emailError').text('Please enter a valid email'); isValid = false;
        } else {
            $('#email').removeClass('is-invalid'); $('#emailError').text('');
        }

        const phone = $('#phone').val().trim().replace(/\D/g, '');
        if (!phone || !phoneRegex.test(phone)) {
            $('#phone').addClass('is-invalid'); $('#phoneError').text('Please enter a valid 10-digit number starting with 6-9'); isValid = false;
        } else {
            $('#phone').removeClass('is-invalid'); $('#phoneError').text('');
        }

        if (!isValid) return;

        $('#submitBtn').prop('disabled', true);
        $('#btnText').addClass('d-none'); $('#btnLoader').removeClass('d-none');

        $.ajax({
            url: '{{ route("front.internship.enquiry") }}',
            type: 'POST',
            data: form.serialize(),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(r) {
                if (r.status) {
                    if (r.payment_url) {
                        Swal.fire({ icon:'success', title:'Enquiry Received!', text: r.msg, confirmButtonColor:'#0646a0' })
                            .then(() => { window.location.href = r.payment_url; });
                    } else {
                        Swal.fire({ icon:'success', title:'Success!', text: r.msg, confirmButtonColor:'#0646a0' });
                        form[0].reset();
                        $('.form-control').removeClass('is-valid is-invalid');
                        $('.invalid-feedback').text('');
                    }
                } else {
                    Swal.fire({ icon:'error', title:'Error!', text: r.msg, confirmButtonColor:'#0646a0' });
                }
            },
            error: function(xhr) {
                const errors = xhr.responseJSON?.errors || {};
                const msg = Object.keys(errors).length
                    ? Object.values(errors).flat().join('<br>')
                    : (xhr.responseJSON?.msg || 'Please check the form and try again.');
                Swal.fire({ icon:'error', title:'Validation Error!', html: msg, confirmButtonColor:'#0646a0' });
            },
            complete: function() {
                $('#submitBtn').prop('disabled', false);
                $('#btnText').removeClass('d-none'); $('#btnLoader').addClass('d-none');
            }
        });
    });
});
</script>
@endpush
