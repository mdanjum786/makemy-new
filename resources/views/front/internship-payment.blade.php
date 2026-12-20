@extends('front.layouts.layout2')
@section('title', 'Complete Your Enrolment – ' . $program->title)

@section('content')
<style>
    .pay-hero{background:linear-gradient(135deg,#37856f,#ff6b35);padding:70px 0 50px;color:#fff;text-align:center;}
    .pay-hero h1{font-size:2.4rem;font-weight:800;margin-bottom:10px;}
    .pay-card{background:#fff;border-radius:18px;box-shadow:0 18px 55px rgba(0,0,0,.12);padding:45px;max-width:640px;margin:-30px auto 60px;}
    .fee-badge{background:linear-gradient(135deg,#37856f,#ff6b35);color:#fff;font-size:2rem;font-weight:800;padding:20px 40px;border-radius:14px;display:inline-block;margin:20px 0;}
    .pay-btn{background:linear-gradient(135deg,#ff6b35,#37856f);border:none;padding:16px 48px;font-size:1.1rem;font-weight:700;color:#fff;border-radius:10px;cursor:pointer;transition:.3s;width:100%;}
    .pay-btn:hover{transform:translateY(-3px);box-shadow:0 10px 28px rgba(255,107,53,.4);}
    .info-row{display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid #f0f0f0;}
    .info-row:last-child{border-bottom:none;}
    .info-icon{width:44px;height:44px;background:linear-gradient(135deg,#37856f20,#ff6b3520);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#37856f;font-size:1.1rem;flex-shrink:0;}
</style>

<div class="pay-hero">
    <div class="container">
        <h1>Complete Your Enrolment</h1>
        <p style="opacity:.9;font-size:1.1rem;">{{ $program->title }}</p>
    </div>
</div>

<div class="container">
    <div class="pay-card">
        <div class="info-row">
            <div class="info-icon"><i class="fa fa-user"></i></div>
            <div><strong>Name:</strong> {{ $user->name }}<br><small class="text-muted">{{ $user->email }}</small></div>
        </div>
        <div class="info-row">
            <div class="info-icon"><i class="fa fa-briefcase"></i></div>
            <div><strong>Program:</strong> {{ $program->title }}</div>
        </div>
        @if($program->subtitle)
        <div class="info-row">
            <div class="info-icon"><i class="fa fa-info-circle"></i></div>
            <div>{{ $program->subtitle }}</div>
        </div>
        @endif

        <div class="text-center mt-3">
            <p class="text-muted mb-1">{{ $program->fee_label ?? 'Enrolment Fee' }}</p>
            <div class="fee-badge">₹{{ number_format($program->fee, 2) }}</div>
        </div>

        @if($program->fee > 0)
            <button id="payNowBtn" class="pay-btn mt-3" data-token="{{ $token }}">
                <i class="fa fa-lock mr-2"></i> Pay ₹{{ number_format($program->fee, 2) }} &amp; Enrol Securely
            </button>
            <p class="text-center text-muted mt-2" style="font-size:.85rem;">
                <i class="fa fa-shield-alt"></i> Secured by Razorpay
            </p>
        @else
            {{-- Free program – directly enroll via enquiry --}}
            <div class="alert alert-success text-center mt-3">
                <i class="fa fa-check-circle fa-2x d-block mb-2"></i>
                This program is <strong>Free!</strong> Your enquiry has been submitted. Our team will contact you soon.
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.getElementById('payNowBtn')?.addEventListener('click', function() {
    const btn   = this;
    const token = btn.dataset.token;
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Initiating payment...';

    fetch('{{ route("front.internship.create-order") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ token })
    })
    .then(r => r.json())
    .then(data => {
        if (!data.status) {
            Swal.fire({ icon: 'error', title: 'Error', text: data.msg, confirmButtonColor: '#ff6b35' });
            btn.disabled = false;
            btn.innerHTML = '<i class="fa fa-lock mr-2"></i> Pay ₹{{ number_format($program->fee, 2) }} & Enrol Securely';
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
                        token,
                        razorpay_order_id:   response.razorpay_order_id,
                        razorpay_payment_id: response.razorpay_payment_id,
                        razorpay_signature:  response.razorpay_signature
                    })
                })
                .then(r => r.json())
                .then(res => {
                    if (res.status) {
                        Swal.fire({ icon: 'success', title: 'Payment Successful!', text: res.msg, confirmButtonColor: '#37856f' })
                            .then(() => window.location.href = res.redirect);
                    } else {
                        Swal.fire({ icon: 'error', title: 'Verification Failed', text: res.msg, confirmButtonColor: '#ff6b35' });
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fa fa-lock mr-2"></i> Pay ₹{{ number_format($program->fee, 2) }} & Enrol Securely';
                    }
                });
            },
            prefill: {
                name:  '{{ $user->name }}',
                email: '{{ $user->email }}'
            },
            theme: { color: '#ff6b35' },
            modal: {
                ondismiss: function() {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa fa-lock mr-2"></i> Pay ₹{{ number_format($program->fee, 2) }} & Enrol Securely';
                }
            }
        };

        const rzp = new Razorpay(options);
        rzp.open();
    })
    .catch(() => {
        Swal.fire({ icon: 'error', title: 'Error', text: 'Could not initiate payment. Please try again.', confirmButtonColor: '#ff6b35' });
        btn.disabled = false;
        btn.innerHTML = '<i class="fa fa-lock mr-2"></i> Pay ₹{{ number_format($program->fee, 2) }} & Enrol Securely';
    });
});
</script>
@endpush
