{{-- Block {payslip_table}: employee details, earnings / deductions, net pay --}}
@php
    $H = \App\Models\HrDocument::class;
    $s = $document->slip();
    $monthLabel = \Carbon\Carbon::parse($s['month'] . '-01')->format('F Y');
    $showRate = $document->field('show_rate', '1') === '1';
    $earnRows = $s['earnings'];
    $dedRows  = $s['deductions'];
    $lines    = max(count($earnRows), count($dedRows));
    $info = array_filter([
        'Employee Name'  => $document->employee_name,
        'Employee Code'  => $document->field('employee_code'),
        'Designation'    => $document->field('designation'),
        'Department'     => $document->field('department'),
        'Date of Joining'=> $H::formatDate($document->field('joining_date'), 'd M Y'),
        'Location'       => $document->field('location'),
        'PAN'            => strtoupper((string) $document->field('pan_no')),
        'UAN'            => $document->field('uan_no'),
        'ESIC No.'       => $document->field('esic_no'),
        'Bank'           => $document->field('bank_name'),
        'Account No.'    => $document->field('bank_account_no'),
        'IFSC'           => strtoupper((string) $document->field('ifsc_code')),
        'Payment Mode'   => $document->field('payment_mode'),
        'Pay Date'       => $H::formatDate($document->field('pay_date'), 'd M Y'),
    ], fn ($v) => $v !== null && $v !== '');
    $days = [
        'Days in Month' => rtrim(rtrim(number_format($s['total_days'], 1), '0'), '.'),
        'LOP Days'      => rtrim(rtrim(number_format($s['lop_days'], 1), '0'), '.'),
        'Paid Days'     => rtrim(rtrim(number_format($s['paid_days'], 1), '0'), '.'),
    ];
    $infoPairs = array_chunk($info + $days, 2, true);
@endphp

<table class="grid">
    @foreach($infoPairs as $pair)
        <tr>
            @foreach($pair as $label => $value)
                <td style="width:20%;color:#555;">{{ $label }}</td>
                <td style="width:30%;font-family:Lato,Arial,sans-serif;font-size:12.5px;"><strong>{{ $value }}</strong></td>
            @endforeach
            @if(count($pair) === 1)<td></td><td></td>@endif
        </tr>
    @endforeach
</table>

<table class="grid">
    <tr style="background:#f2f2f2;">
        <th style="text-align:left;">Earnings</th>
        @if($showRate)<th class="num">Rate</th>@endif
        <th class="num">Amount</th>
        <th style="text-align:left;">Deductions</th>
        <th class="num">Amount</th>
    </tr>
    @for($i = 0; $i < $lines; $i++)
        @php $e = $earnRows[$i] ?? null; $d = $dedRows[$i] ?? null; @endphp
        <tr>
            <td>{{ $e['label'] ?? '' }}</td>
            @if($showRate)<td class="num">{{ $e && empty($e['extra']) ? $H::money($e['rate']) : '' }}</td>@endif
            <td class="num">{{ $e ? $H::money($e['earned']) : '' }}</td>
            <td>{{ $d['label'] ?? '' }}</td>
            <td class="num">{{ $d ? $H::money($d['amount']) : '' }}</td>
        </tr>
    @endfor
    <tr class="total" style="background:#f2f2f2;">
        <td>Gross Earnings</td>
        @if($showRate)<td class="num">{{ $H::money($s['gross_rate']) }}</td>@endif
        <td class="num">{{ $H::money($s['gross_earned']) }}</td>
        <td>Total Deductions</td>
        <td class="num">{{ $H::money($s['total_deductions']) }}</td>
    </tr>
</table>

<table class="grid">
    <tr class="total">
        <td style="font-size:15px;">Net Pay (Gross Earnings &minus; Total Deductions)</td>
        <td class="num" style="font-size:15px;width:28%;">INR {{ $H::money($s['net_pay']) }}</td>
    </tr>
    <tr><td colspan="2"><em>{{ $H::amountInWords($s['net_pay']) }}</em></td></tr>
</table>

@if($document->field('show_employer', '0') === '1' && $s['employer']['total'] > 0)
<table class="grid" style="width:60%;">
    <tr style="background:#f2f2f2;"><th style="text-align:left;">Employer Contributions</th><th class="num">Amount</th></tr>
    @if($s['employer']['pf'] > 0)<tr><td>Provident Fund</td><td class="num">{{ $H::money($s['employer']['pf']) }}</td></tr>@endif
    @if($s['employer']['esic'] > 0)<tr><td>ESIC</td><td class="num">{{ $H::money($s['employer']['esic']) }}</td></tr>@endif
</table>
@endif

@if($s['lop_days'] > 0)
    <p style="font-size:12px;color:#555;">Pro-rated components are paid for {{ $days['Paid Days'] }} of {{ $days['Days in Month'] }} days.</p>
@endif
