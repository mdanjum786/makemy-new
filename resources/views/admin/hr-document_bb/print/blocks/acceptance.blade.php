{{-- Block {acceptance}: employee acceptance confirmation --}}
<p style="margin-top:30px;"><strong><u>ACCEPTANCE CONFIRMATION</u></strong></p>
<p>I, <strong>{{ $document->employee_name }}</strong>, have read and understood the above terms and conditions governing my services and employment with {{ $company->name }}, and the same are acceptable to me.</p>
<p style="margin-top:40px;">Signature</p>
<p style="margin:0;">Place: {{ strtoupper((string) $place) }}<br>Date:</p>
