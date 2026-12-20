@extends('front.layouts.layout2')
@section('title', 'My Internships')

@section('content')
<style>
    .my-intern-hero{background:linear-gradient(135deg,#37856f,#ff6b35);padding:70px 0 50px;color:#fff;text-align:center;}
    .my-intern-hero h1{font-size:2.4rem;font-weight:800;}
    .enroll-card{background:#fff;border-radius:14px;box-shadow:0 6px 22px rgba(0,0,0,.08);margin-bottom:22px;overflow:hidden;border-left:5px solid #37856f;}
    .enroll-card.completed{border-left-color:#ff6b35;}
    .enroll-header{padding:18px 22px;background:#f8f9fa;border-bottom:1px solid #eee;display:flex;justify-content:space-between;align-items:center;}
    .enroll-body{padding:20px 22px;}
    .cert-badge{display:inline-flex;align-items:center;gap:8px;background:linear-gradient(135deg,#37856f,#ff6b35);color:#fff;padding:8px 18px;border-radius:8px;font-weight:600;text-decoration:none;}
    .cert-badge:hover{color:#fff;opacity:.9;}
    .cert-pending{display:inline-flex;align-items:center;gap:8px;background:#f0f0f0;color:#888;padding:8px 18px;border-radius:8px;font-size:.9rem;}
</style>

<div class="my-intern-hero">
    <div class="container">
        <h1><i class="fa fa-graduation-cap mr-2"></i>My Internships</h1>
        <p style="opacity:.9;">Track your enrolled internship programs and certificates</p>
    </div>
</div>

<div class="container" style="padding:50px 0 80px;">
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @forelse($enrollments as $enrollment)
        <div class="enroll-card {{ $enrollment->isCompleted() ? 'completed' : '' }}">
            <div class="enroll-header">
                <div>
                    <strong style="font-size:1.1rem;">{{ $enrollment->program->title }}</strong>
                    <small class="d-block text-muted">Enrolled: {{ $enrollment->created_at->format('d M Y') }}</small>
                </div>
                @php
                    $colors = ['enrolled'=>'info','in_progress'=>'primary','completed'=>'success','cancelled'=>'secondary'];
                    $color  = $colors[$enrollment->status] ?? 'secondary';
                @endphp
                <span class="badge badge-{{ $color }} badge-lg">{{ ucfirst(str_replace('_',' ',$enrollment->status)) }}</span>
            </div>
            <div class="enroll-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-1"><i class="fa fa-rupee-sign text-success mr-1"></i> <strong>Fee Paid:</strong> ₹{{ number_format($enrollment->fee_paid, 2) }}</p>
                        @if($enrollment->start_date)
                            <p class="mb-1"><i class="fa fa-calendar mr-1 text-muted"></i>
                                <strong>Duration:</strong> {{ $enrollment->start_date->format('d M Y') }}
                                @if($enrollment->end_date) – {{ $enrollment->end_date->format('d M Y') }} @endif
                            </p>
                        @endif
                        @if($enrollment->razorpay_payment_id)
                            <p class="mb-0 text-muted" style="font-size:.8rem;">Payment ID: {{ $enrollment->razorpay_payment_id }}</p>
                        @endif
                    </div>
                    <div class="col-md-6 d-flex align-items-center justify-content-md-end mt-3 mt-md-0">
                        @php $cert = $enrollment->certificate; @endphp
                        @if($cert && $cert->is_published)
                            <a href="{{ route('front.internship.certificate', $enrollment->id) }}"
                               class="cert-badge">
                                <i class="fa fa-certificate"></i> View &amp; Download Certificate
                            </a>
                        @elseif($enrollment->isCompleted())
                            <div class="cert-pending">
                                <i class="fa fa-clock"></i> Certificate being prepared…
                            </div>
                        @else
                            <div class="cert-pending">
                                <i class="fa fa-info-circle"></i> Certificate available after completion
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-5">
            <i class="fa fa-briefcase fa-3x text-muted mb-3 d-block"></i>
            <h5 class="text-muted">No internship enrolments yet.</h5>
            <a href="{{ route('front.internship.list') }}" class="btn mt-2"
               style="background:linear-gradient(135deg,#ff6b35,#37856f);color:#fff;border-radius:10px;padding:10px 28px;">
                Browse Programs
            </a>
        </div>
    @endforelse
</div>
@endsection
