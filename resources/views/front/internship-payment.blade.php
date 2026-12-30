@extends('front.layouts.layout2')
@section('title', 'Complete your enrolment | MakeMyCareers')

@section('content')
<section class="section bg-soft"><div class="container"><div class="row justify-content-center"><div class="col-md-10 col-lg-7">
    <h1 class="h2 mb-4">Complete your enrolment</h1>
    <div class="panel">
        <h2 class="h4 mb-1">{{ $program->title }}</h2>
        @if($program->subtitle)<p>{{ $program->subtitle }}</p>@endif
        <div class="line"><span>Name</span><strong class="text-break text-end">{{ $enquiry->name ?? $user->name }}</strong></div>
        <div class="line"><span>Email address</span><strong class="text-break text-end">{{ $user->email }}</strong></div>
        @if($program->fee > 0)
        <div class="line"><span>{{ $program->fee_label ?? 'Enrolment fee' }}</span><strong class="price">₹{{ number_format($program->fee, 2) }}</strong></div>
        <button id="payNowBtn" type="button" class="btn btn-accent w-100 mt-4" data-token="{{ $token }}">Pay ₹{{ number_format($program->fee, 2) }} and enrol</button>
        <p class="with-ic justify-content-center mt-3 mb-0"><x-icon name="lock" size="18" />Secure payment by Razorpay</p>
        @else
        <p class="form-msg mt-4 mb-0">This internship is free. We have received your enquiry and our team will contact you soon.</p>
        @endif
    </div>
</div></div></div></section>
@endsection

@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.getElementById('payNowBtn')?.addEventListener('click', function() {
    const btn   = this;
    const token = btn.dataset.token;
    btn.disabled = true;
    btn.innerHTML = 'Opening payment…';

    fetch('{{ route("front.internship.create-order") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ token })
    })
    .then(r => r.json())
    .then(data => {
        if (!data.status) {
            Swal.fire({ icon: 'error', title: 'Error', text: data.msg, confirmButtonColor: '#0646a0' });
            btn.disabled = false;
            btn.innerHTML = 'Pay ₹{{ number_format($program->fee, 2) }} and enrol';
            return;
        }

        const options = {
            key:         data.key_id,
            amount:      data.amount,
            currency:    'INR',
            name:        data.name,
            description: data.program,
            order_id:    data.order_id,
            handler: function(response) {
                fetch('{{ route("front.internship.verify-payment") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({
                        token:               data.token,
                        razorpay_order_id:   response.razorpay_order_id,
                        razorpay_payment_id: response.razorpay_payment_id,
                        razorpay_signature:  response.razorpay_signature
                    })
                })
                .then(r => r.json())
                .then(res => {
                    if (res.status) {
                        Swal.fire({ icon: 'success', title: 'Payment Successful!', text: res.msg, confirmButtonColor: '#12234a' })
                            .then(() => window.location.href = res.redirect);
                    } else {
                        Swal.fire({ icon: 'error', title: 'Verification Failed', text: res.msg, confirmButtonColor: '#0646a0' });
                        btn.disabled = false;
                        btn.innerHTML = 'Pay ₹{{ number_format($program->fee, 2) }} and enrol';
                    }
                });
            },
            prefill: {
                name:  @json($enquiry->name ?? $user->name),
                email: @json($user->email)
            },
            theme: { color: '#0646a0' },
            modal: {
                ondismiss: function() {
                    btn.disabled = false;
                    btn.innerHTML = 'Pay ₹{{ number_format($program->fee, 2) }} and enrol';
                }
            }
        };

        const rzp = new Razorpay(options);
        rzp.open();
    })
    .catch(() => {
        Swal.fire({ icon: 'error', title: 'Error', text: 'Could not initiate payment. Please try again.', confirmButtonColor: '#0646a0' });
        btn.disabled = false;
        btn.innerHTML = 'Pay ₹{{ number_format($program->fee, 2) }} and enrol';
    });
});
</script>
@endpush
