@extends('front.layouts.layout2')
@section('title', 'Enrolment Successful!')

@section('content')
<style>
    .success-hero{background:linear-gradient(135deg,#37856f,#ff6b35);padding:100px 0 80px;color:#fff;text-align:center;}
    .success-hero .tick{width:90px;height:90px;background:rgba(255,255,255,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;font-size:2.4rem;}
    .success-card{background:#fff;border-radius:18px;box-shadow:0 18px 55px rgba(0,0,0,.1);padding:45px;max-width:680px;margin:-30px auto 60px;}
    .detail-row{display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f0f0f0;}
    .detail-row:last-child{border-bottom:none;}
    .action-btn{display:inline-block;padding:12px 28px;border-radius:10px;font-weight:600;text-decoration:none;margin:6px;}
</style>

<div class="success-hero">
    <div class="container">
        <div class="tick"><i class="fa fa-check"></i></div>
        <h1 style="font-size:2.6rem;font-weight:800;">Enrolment Confirmed!</h1>
        <p style="font-size:1.1rem;opacity:.95;">You are now enrolled in {{ $enrollment->program->title }}</p>
    </div>
</div>

<div class="container">
    <div class="success-card">
        <h4 class="mb-4 text-center">Payment Receipt</h4>
        <div class="detail-row"><span class="text-muted">Enrollment ID</span><strong>#{{ $enrollment->id }}</strong></div>
        <div class="detail-row"><span class="text-muted">Program</span><strong>{{ $enrollment->program->title }}</strong></div>
        <div class="detail-row"><span class="text-muted">Student</span><strong>{{ $enrollment->user->name }}</strong></div>
        <div class="detail-row"><span class="text-muted">Fee Paid</span><strong>₹{{ number_format($enrollment->fee_paid, 2) }}</strong></div>
        @if($enrollment->razorpay_payment_id)
        <div class="detail-row"><span class="text-muted">Payment ID</span><code>{{ $enrollment->razorpay_payment_id }}</code></div>
        @endif
        <div class="detail-row"><span class="text-muted">Enrolled On</span><strong>{{ $enrollment->created_at->format('d M Y, h:i A') }}</strong></div>
        <div class="detail-row"><span class="text-muted">Status</span><span class="badge badge-success">Enrolled</span></div>

        <div class="text-center mt-4">
            <a href="{{ route('front.internship.my-internships') }}" class="action-btn btn" style="background:linear-gradient(135deg,#37856f,#ff6b35);color:#fff;">
                <i class="fa fa-list mr-1"></i> My Internships
            </a>
            <a href="{{ route('front.internship.list') }}" class="action-btn btn btn-outline-secondary">
                <i class="fa fa-th-list mr-1"></i> Browse Programs
            </a>
        </div>
    </div>
</div>
@endsection
