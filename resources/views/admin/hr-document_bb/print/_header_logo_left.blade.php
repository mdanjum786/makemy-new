{{-- Letterhead "logo_left": logo, company details below it, thick rule --}}
<div class="lh2-header">
    @if($logoVisible && $logoUrl)
        <img src="{{ $logoUrl }}" class="lh2-logo" alt="{{ $company->name }}">
    @endif
    @foreach($headLines as $line)
        <div>{{ $line }}</div>
    @endforeach
    @if($logoVisible || $headLines)
        <div class="lh2-rule"></div>
    @endif
    @if($confidential)
        <div class="lh2-confidential">Private &amp; Confidential</div>
    @endif
</div>
