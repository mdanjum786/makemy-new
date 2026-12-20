{{-- Block {salary_structure_table}: monthly / annual CTC breakup --}}
@php
    $H = \App\Models\HrDocument::class;
    $s = $document->salaryBreakup();
    $m = fn ($v) => $H::money($v);
    $y = fn ($v) => $H::money($v * 12);
@endphp

<table class="grid">
    <tr><th style="text-align:left;">Particulars</th><th class="num" style="width:22%;">Monthly (INR)</th><th class="num" style="width:22%;">Annual (INR)</th></tr>
    <tr class="total"><td>CTC PER MONTH</td><td class="num" style="color:#c00;">{{ $m($s['ctc_month']) }}</td><td class="num">{{ $y($s['ctc_month']) }}</td></tr>
    <tr class="gap"><td colspan="3"></td></tr>
    <tr><td>PF CANDIDATE</td><td colspan="2" class="head">{{ $s['pf_on'] ? 'PF APPLICABLE' : 'PF NOT APPLICABLE' }}</td></tr>
    <tr><td>ESIC CANDIDATE</td><td colspan="2" class="head">{{ $s['esic_on'] ? 'ESIC APPLICABLE' : 'ESIC NOT APPLICABLE' }}</td></tr>
    <tr><td>CANDIDATE NAME</td><td colspan="2" class="head">{{ $document->employee_name }}</td></tr>
    @if($document->field('employee_code'))<tr><td>EMPLOYEE CODE</td><td colspan="2" class="head">{{ $document->field('employee_code') }}</td></tr>@endif
    @if($document->field('designation'))<tr><td>DESIGNATION</td><td colspan="2" class="head">{{ $document->field('designation') }}</td></tr>@endif
    @if($document->field('client'))<tr><td>CLIENT</td><td colspan="2" class="head">{{ $document->field('client') }}</td></tr>@endif
    @if($document->field('joining_date'))<tr><td>EFFECTIVE FROM</td><td colspan="2" class="head">{{ $H::formatDate($document->field('joining_date'), 'd M Y') }}</td></tr>@endif
    <tr class="gap"><td colspan="3"></td></tr>

    @foreach($s['earnings'] as $row)
        <tr><td>{{ strtoupper($row['label']) }}</td><td class="num">{{ $m($row['amount'] ?? 0) }}</td><td class="num">{{ $y($row['amount'] ?? 0) }}</td></tr>
    @endforeach
    <tr class="total"><td style="text-align:right;">GROSS</td><td class="num">{{ $m($s['gross']) }}</td><td class="num">{{ $y($s['gross']) }}</td></tr>
    <tr class="gap"><td colspan="3"></td></tr>

    <tr><td colspan="3"><strong>LESS: EMPLOYEE'S SHARE</strong></td></tr>
    @if($s['pf_on'])<tr><td>PF {{ $document->field('pf_employee_pct', 12) }}%</td><td class="num">{{ $m($s['pf_employee']) }}</td><td class="num">{{ $y($s['pf_employee']) }}</td></tr>@endif
    @if($s['professional_tax'] > 0)
        <tr style="background:#d9ead3;"><td>PROFESSION TAX{{ $document->field('pt_note') ? ' (' . strtoupper($document->field('pt_note')) . ')' : '' }}</td><td class="num">{{ $m($s['professional_tax']) }}</td><td class="num">{{ $y($s['professional_tax']) }}</td></tr>
    @endif
    @if($s['esic_on'])<tr><td>ESIC {{ $document->field('esic_employee_pct', 0.75) }}%</td><td class="num">{{ $m($s['esic_employee']) }}</td><td class="num">{{ $y($s['esic_employee']) }}</td></tr>@endif
    @foreach($s['other_deductions'] as $row)
        <tr><td>{{ strtoupper($row['label']) }}</td><td class="num">{{ $m($row['amount'] ?? 0) }}</td><td class="num">{{ $y($row['amount'] ?? 0) }}</td></tr>
    @endforeach
    <tr class="total" style="background:#bfbfbf;"><td style="text-align:right;">TOTAL DEDUCTIONS</td><td class="num">{{ $m($s['total_deductions']) }}</td><td class="num">{{ $y($s['total_deductions']) }}</td></tr>
    <tr class="gap"><td colspan="3"></td></tr>
    <tr class="total" style="background:#f4b6c2;"><td>TAKE HOME EXCL. TDS</td><td class="num">{{ $m($s['take_home']) }}</td><td class="num">{{ $y($s['take_home']) }}</td></tr>
    <tr class="gap"><td colspan="3"></td></tr>

    @if($s['pf_on'])<tr><td>ADD: PF {{ $document->field('pf_employer_pct', 13) }}%</td><td class="num">{{ $m($s['pf_employer']) }}</td><td class="num">{{ $y($s['pf_employer']) }}</td></tr>@endif
    @if($s['esic_on'])<tr><td>ADD: ESIC {{ $document->field('esic_employer_pct', 3.25) }}%</td><td class="num">{{ $m($s['esic_employer']) }}</td><td class="num">{{ $y($s['esic_employer']) }}</td></tr>@endif
    @if($s['gratuity'] > 0)<tr><td>GRATUITY</td><td class="num">{{ $m($s['gratuity']) }}</td><td class="num">{{ $y($s['gratuity']) }}</td></tr>@endif
    <tr class="total" style="background:#d9ead3;"><td>TOTAL OF PF+ESIC+GRATUITY - EMPLOYER SHARE</td><td class="num">{{ $m($s['employer_total']) }}</td><td class="num">{{ $y($s['employer_total']) }}</td></tr>
    <tr class="gap"><td colspan="3"></td></tr>
    <tr class="total"><td>CTC CALCULATED</td><td class="num">{{ $m($s['ctc_calculated']) }}</td><td class="num">{{ $y($s['ctc_calculated']) }}</td></tr>
    <tr><td>DIFF. IN CTC</td><td class="num">{{ abs($s['difference']) >= 1 ? $m($s['difference']) : '-' }}</td><td class="num">{{ abs($s['difference']) >= 1 ? $y($s['difference']) : '-' }}</td></tr>
</table>
