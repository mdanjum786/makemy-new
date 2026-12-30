@extends('front.layouts.layout2')
@section('title', 'Certificate – ' . $certificate->certificate_number)

@section('content')
<style>
    .cert-wrapper{padding:50px 0 80px;background:#f8f9fa;min-height:100vh;}
    .cert-doc{background:#fff;max-width:900px;margin:0 auto;border:8px solid #12234a;border-radius:6px;padding:60px;position:relative;box-shadow:0 12px 40px rgba(0,0,0,.15);}
    .cert-doc::before{content:'';position:absolute;inset:14px;border:2px solid #0646a0;border-radius:2px;pointer-events:none;}
    .cert-title{font-size:3rem;font-weight:800;color:#333;text-align:center;letter-spacing:4px;margin-bottom:6px;}
    .cert-sub{text-align:center;font-size:1rem;color:#666;letter-spacing:2px;text-transform:uppercase;margin-bottom:35px;}
    .cert-body p{margin-inline:auto;}
    .cert-body{text-align:center;font-size:1.1rem;color:#444;line-height:1.8;}
    .cert-name{font-size:2.4rem;font-weight:700;color:#12234a;border-bottom:2px solid #0646a0;display:inline-block;padding:0 20px;margin:12px 0;}
    .cert-program{font-size:1.4rem;font-weight:600;color:#0646a0;margin:8px 0;}
    .cert-footer{display:flex;justify-content:space-between;align-items:flex-end;margin-top:55px;}
    .cert-sig{text-align:center;}
    .cert-sig img{height:55px;display:block;margin:0 auto 6px;}
    .cert-sig .sig-line{width:160px;border-top:2px solid #333;margin:4px auto;}
    .cert-sig small{color:#666;font-size:.8rem;}
    .cert-number{text-align:center;margin-top:24px;font-size:.8rem;color:#5b6170;}
    .download-bar{text-align:center;padding:20px 0;background:#12234a;}
    .download-bar a, .download-bar button{margin:0 8px;}
    @media print {
        @page { size: A4 landscape; margin: 8mm; }
        body { background: #fff; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .cert-wrapper { padding: 0; min-height: 0; background: #fff; }
        .cert-wrapper .container { max-width: none; padding: 0; }
        .cert-doc { zoom: .84; max-width: none; padding: 44px 70px; box-shadow: none; break-inside: avoid; }
        .cert-sub { margin-bottom: 20px; }
        .cert-footer { flex-direction: row; margin-top: 24px; }
    }
</style>

<div class="no-print download-bar">
    <button type="button" onclick="window.print()" class="btn btn-accent"><x-icon name="printer" /> Print or save as PDF</button>
    <a href="{{ route('front.internship.my-internships') }}" class="btn btn-outline-light"><x-icon name="arrow-left" /> My internships</a>
</div>

<div class="cert-wrapper">
    <div class="cert-doc">
        @php $logo = $certificate->logo_path && file_exists(public_path('assets/certificates/'.$certificate->logo_path)) ? 'assets/certificates/'.$certificate->logo_path : 'assets/front/brand/logo-main.svg'; @endphp
        <div style="text-align:center;margin-bottom:20px;"><img src="{{ asset($logo) }}" style="height:64px;width:auto;" alt="{{ $certificate->issued_by_company }}"></div>

        <h1 class="cert-title">Certificate</h1>
        <div class="cert-sub">of Completion</div>

        <div class="cert-body">
            <p>This is to certify that</p>
            <div class="cert-name">{{ $enrollment->user->name }}</div>
            <p style="margin-top:16px;">has successfully completed the internship program</p>
            <div class="cert-program">{{ $enrollment->program->title }}</div>
            <p style="margin-top:10px;">at <strong>{{ $certificate->issued_by_company }}</strong></p>
            @if($enrollment->start_date && $enrollment->end_date)
            <p style="color:#888;">Duration: {{ $enrollment->start_date->format('d M Y') }} – {{ $enrollment->end_date->format('d M Y') }}</p>
            @endif
        </div>

        <div class="cert-footer">
            <div class="cert-sig">
                <small>{{ $certificate->issue_date->format('d F Y') }}</small>
                <div class="sig-line mt-2"></div>
                <small>Date of Issue</small>
            </div>
            <div style="text-align:center;">
                <div style="width:120px;height:120px;background:radial-gradient(circle,#12234a30,#0646a030);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;border:2px dashed #12234a;">
                    <span style="font-size:.65rem;color:#12234a;font-weight:600;text-align:center;">VERIFIED<br>{{ $certificate->certificate_number }}</span>
                </div>
            </div>
            <div class="cert-sig">
                @if($certificate->signature_path)
                <img src="{{ asset('assets/certificates/'.$certificate->signature_path) }}" alt="Signature">
                @endif
                <div class="sig-line"></div>
                <strong style="font-size:.9rem;">{{ $certificate->issued_by_name }}</strong>
                @if($certificate->issued_by_designation)
                <br><small>{{ $certificate->issued_by_designation }}</small>
                @endif
                <br><small>{{ $certificate->issued_by_company }}</small>
            </div>
        </div>

        <div class="cert-number">Cert. No: {{ $certificate->certificate_number }}</div>
    </div>
</div>
@endsection
