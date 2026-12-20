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

<div class="title" style="margin-bottom:6px;">{{ $document->title }}</div>
<p style="text-align:center;margin-bottom:14px;">for the month of <strong>{{ $monthLabel }}</strong></p>

@include('admin.hr-document.print.blocks.payslip')

@if($document->field('computer_generated', '1') === '1')
    <p style="text-align:center;font-size:12px;color:#666;margin-top:24px;">This is a computer-generated payslip and does not require a signature.</p>
@else
    @include('admin.hr-document.print._signature')
@endif
