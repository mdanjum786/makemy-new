{{-- Block {annexure}: Annexure I tables + notes (offer letters) --}}
@php
    $H = \App\Models\HrDocument::class;
    $annexure = $document->annexure();
    $ctc = $document->annualCtc();
    $notes = array_filter(array_map('trim', preg_split('/\r?\n/', (string) $document->field('salary_notes', ''))));
@endphp
@if($annexure['sections'])
<table class="grid">
    <tr><td colspan="2" class="head">ANNEXURE I<br>STATEMENT OF COMPENSATION AND BENEFITS</td></tr>
    <tr class="gap"><td colspan="2"></td></tr>
    <tr><td style="width:30%;">Name</td><td>{{ $document->employee_name }}</td></tr>
    @if($document->field('employee_code'))<tr><td>Employee Code</td><td>{{ $document->field('employee_code') }}</td></tr>@endif
    <tr><td>Designation</td><td>{{ $document->field('designation', '') }}</td></tr>
    @if($document->field('department'))<tr><td>Department</td><td>{{ $document->field('department') }}</td></tr>@endif
    <tr><td>Annual CTC</td><td>INR {{ $H::money($ctc) }}</td></tr>
</table>

<table class="grid">
    <tr>
        <td style="font-size:22px;vertical-align:middle;">{{ $company->short_name ?: $company->name }}</td>
        <td class="head" style="width:32%;">Annual Salary Breakdown<br>(INR)</td>
    </tr>
    @foreach($annexure['sections'] as $section)
        <tr class="gap"><td colspan="2"></td></tr>
        <tr><td colspan="2"><strong>{{ $section['letter'] }}: {{ $section['title'] }}</strong></td></tr>
        @foreach($section['rows'] as $row)
            <tr><td class="indent">{{ $row['label'] }}</td><td class="num">{{ $H::money($row['amount'] ?? 0) }}</td></tr>
        @endforeach
        <tr class="total"><td>Total {{ $section['letter'] }}</td><td class="num">{{ $H::money($section['total']) }}</td></tr>
    @endforeach
    <tr class="gap"><td colspan="2"></td></tr>
    <tr class="total">
        <td>Total Annual CTC ({{ collect($annexure['sections'])->pluck('letter')->implode('+') }})</td>
        <td class="num">{{ $H::money($annexure['total']) }}</td>
    </tr>
</table>

@foreach($notes as $note)
    <p>{{ $note }}</p>
@endforeach
@endif
