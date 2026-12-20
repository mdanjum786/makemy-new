@php
    $H = \App\Models\HrDocument::class;
    $designation = $document->field('designation', '');
    $department  = $document->field('department', '');
    $roleTitle   = trim($designation . ($department ? '-' . $department : ''));
    $joining     = $H::formatDate($document->field('joining_date'));
    $annexure    = $document->annexure();
    $ctc         = $document->annualCtc();
    $firstName   = explode(' ', trim($document->employee_name))[0];
    $probation   = (int) $document->field('probation_months', 0);
    $showAnnex   = $document->field('include_annexure', '1') === '1';
    $showAgree   = $document->field('include_agreement', '1') === '1';
    $showAccept  = $document->field('include_acceptance', '1') === '1';
    $notes       = array_filter(array_map('trim', preg_split('/\r?\n/', (string) $document->field('salary_notes', ''))));
@endphp

<div class="title">{{ $document->title }}</div>

<p>Date: {{ $document->issue_date ? $document->issue_date->format('F d, Y') : '' }}
    @if($document->reference_no)<span style="float:right;">Ref: {{ $document->reference_no }}</span>@endif
</p>

<p style="text-align:left;">
    <strong>{{ $document->employee_name }},</strong><br>
    {!! nl2br(e($document->field('address', ''))) !!}
</p>

<p style="margin-top:18px;"><strong>Dear {{ $firstName }},</strong></p>

<p>This letter confirms our offer to you for a full-time position with <strong>{{ $company->name }}</strong> (the &ldquo;Company&rdquo;)@if($joining), effective <strong>{{ $joining }}</strong>@endif, as <strong>{{ $roleTitle }}</strong>.
    This letter{{ $showAgree ? ', together with the attached Terms and Conditions of Employment,' : '' }} contains the details of our offer.</p>

<p>{{ $showAgree ? 'Pursuant to the attached Employment Agreement, you' : 'You' }} will be employed by the Company in the function of <strong>{{ $roleTitle }}</strong> with the general responsibilities as described @if($showAgree)in the Agreement @endif reporting to {{ $document->field('reporting_to', 'the respective Supervisor or Manager') }}, as applicable.</p>

@if($ctc > 0)
<p>You will receive a starting annual Compensation Package of <strong>{{ $H::amountInWords($ctc) }}. (INR {{ $H::money($ctc) }})</strong>.
    @if($showAnnex)The components of the compensation package are illustrated in Annexure &ldquo;I&rdquo; of this letter (&ldquo;Employee Compensation Package&rdquo;).@endif
    Your compensation will be subject to the usual deductions for tax and other applicable statutory deductions normally withheld by an employer in India.</p>
@endif

<p>All reasonable business expenses incurred by you in carrying out your duties shall, upon submission to the Company of written evidence of such expenses to the satisfaction of the Company, be reimbursed by the Company to you.</p>

@if($probation > 0)
<p>Please note that you will initially be on probation for {{ $probation }} months from the actual date of your joining the Company except as may be mutually agreed between you and the Company during such period. During the probation period, your services are liable for termination with a notice of {{ $document->field('probation_notice_days', 15) }} days by the Company without having to assign any reason. The Company reserves the right to pay {{ $document->field('probation_notice_days', 15) }} days remuneration in lieu of notice to you. Confirmation of your employment and the completion of this probation period shall occur only upon successful completion of training and Company&rsquo;s written confirmation to you. Thereafter, your employment may be terminated by either party with {{ $document->field('notice_period_days', 30) }} days&rsquo; notice in accordance with the Agreement.</p>
@endif

@if($showAgree)
<p>In addition to the terms of this Appointment Letter, your employment with the Company will be governed by the <strong>Employment Agreement</strong>. Please confirm your acceptance of our offer and also the Employment Agreement by signing and returning a copy of this letter and the Employment Agreement to the undersigned.</p>
<p>This Appointment Letter and the Employment Agreement together contain all the terms of your employment with the Company and supersede any verbal discussions or prior written communications. In the event of any discrepancy, you are requested to immediately notify the HR department or the undersigned.</p>
@endif

<p>As acceptance of this offer and terms and conditions of your employment with the Company, you are requested to sign this document and share with us a copy for our office records.</p>

<p>We are impressed by your background and unique set of skills that you bring to the organization and are confident that your addition to our team will add significant value to both, you, and the organization.</p>

<p>We look forward to receiving your acceptance of this offer. If you have any questions, please do not hesitate to contact me or the HR Department.</p>

<p>Sincerely,</p>
@include('admin.hr-document.print._signature')

{{-- ── Annexure I ─────────────────────────────────────────── --}}
@if($showAnnex && $annexure['sections'])
@include('admin.hr-document.print._pagebreak')
@include('admin.hr-document.print.blocks.annexure')

<p>Sincerely,</p>
@include('admin.hr-document.print._signature')
@include('admin.hr-document.print.blocks.employee_acceptance_line')
@endif

{{-- ── Employment Agreement ──────────────────────────────── --}}
@if($showAgree && trim(strip_tags((string) $document->field('terms', ''))) !== '')
@include('admin.hr-document.print._pagebreak')
@include('admin.hr-document.print.blocks.agreement')
@include('admin.hr-document.print._signature')
@endif

{{-- ── Acceptance ───────────────────────────────────────── --}}
@if($showAccept)
@include('admin.hr-document.print._pagebreak')
@include('admin.hr-document.print.blocks.acceptance')
@endif
