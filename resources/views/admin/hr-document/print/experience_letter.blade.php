@php
    $H = \App\Models\HrDocument::class;
    $mode       = $document->field('letter_mode', 'experience_relieving');
    $joining    = $H::formatDate($document->field('joining_date'), 'd-m-Y');
    $relieving  = $H::formatDate($document->field('relieving_date'), 'd-m-Y');
    $resignedOn = $H::formatDate($document->field('resignation_date'), 'd-m-Y');
    $name       = trim($document->field('salutation', '') . ' ' . $document->employee_name);
    $designation = $document->field('designation', '');
    $department  = $document->field('department', '');
@endphp

<p style="margin-top:10px;"><strong>{{ $document->issue_date ? $document->issue_date->format('d-m-Y') : '' }}</strong>
    @if($document->reference_no)<span style="float:right;">Ref: {{ $document->reference_no }}</span>@endif
</p>

<p style="text-align:left;margin-top:16px;">
    @if($document->field('employee_code'))<strong>Emp Code: {{ $document->field('employee_code') }}</strong><br>@endif
    <strong>{{ $document->employee_name }}</strong>
    @if($document->field('address'))<br>{!! nl2br(e($document->field('address'))) !!}@endif
</p>

<p style="margin-top:16px;"><strong><u>Sub: {{ $document->title }}</u></strong></p>

<p style="margin-top:16px;">Dear <strong>{{ $name }}</strong>,</p>

@if(in_array($mode, ['experience_relieving', 'relieving']))
<p>With reference to your letter of resignation{{ $resignedOn ? ' dated ' . $resignedOn : '' }}, we wish to inform you that your resignation is hereby accepted and you are being relieved from the services of the company with effect from close of office hours on <strong>{{ $relieving }}</strong>.</p>
@endif

@if($mode === 'experience_relieving')
<p>We confirm that you worked with {{ $company->name }} from <strong>{{ $joining }}</strong> and your designation at the time of leaving the organization was <strong>{{ $designation }}{{ $department ? ', ' . $department : '' }}</strong>.</p>
@elseif($mode === 'experience')
<p>This is to certify that <strong>{{ $name }}</strong>@if($document->field('employee_code')) (Emp Code: {{ $document->field('employee_code') }})@endif was employed with {{ $company->name }} from <strong>{{ $joining }}</strong> to <strong>{{ $relieving }}</strong>. At the time of leaving the organization, the designation held was <strong>{{ $designation }}{{ $department ? ', ' . $department : '' }}</strong>.</p>
@else
<p>We confirm that you were associated with {{ $company->name }} from <strong>{{ $joining }}</strong> as <strong>{{ $designation }}{{ $department ? ', ' . $department : '' }}</strong>.</p>
@endif

@if($document->field('additional_text'))
    <p>{!! nl2br(e($document->field('additional_text'))) !!}</p>
@endif

@if($document->field('closing_remark'))<p>{{ $document->field('closing_remark') }}</p>@endif
@if($document->field('wishes'))<p>{{ $document->field('wishes') }}</p>@endif

<p style="margin-top:20px;"><strong>Warm Regards</strong></p>
@include('admin.hr-document.print._signature')
