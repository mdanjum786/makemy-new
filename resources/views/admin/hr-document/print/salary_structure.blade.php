@php
    $H = \App\Models\HrDocument::class;
    $s = $document->salaryBreakup();
    $m = fn ($v) => $H::money($v);
    $y = fn ($v) => $H::money($v * 12);
@endphp

<div class="title">{{ $document->title }}</div>
<p style="text-align:left;">
    {{ $document->issue_date ? 'Date: ' . $document->issue_date->format('d M Y') : '' }}
    @if($document->reference_no)<span style="float:right;">Ref: {{ $document->reference_no }}</span>@endif
</p>

@include('admin.hr-document.print.blocks.salary_structure_table')

<p style="font-size:12px;">Annual CTC: <strong>INR {{ $y($s['ctc_month']) }}</strong> ({{ $H::amountInWords($s['ctc_month'] * 12) }}). Income tax (TDS) and other statutory deductions will be as per applicable law.</p>

@include('admin.hr-document.print._signature')
