@php
    $footerLogo = $footerLogoVisible && $logoUrl ? $logoUrl : null;
    $footerName = collect($footerLines)->firstWhere('field', 'company_name');
    $footerItems = collect($footerLines)->reject(fn ($line) => $line['field'] === 'company_name')->values();
    $footerAlign = $footerLogo && $footerLayout === 'logo_left' ? 'right' : 'left';
@endphp
@if($footerLogo || $footerLines)
<div class="company-footer">
    <table class="company-footer-table">
        <tr>
            @if($footerLogo && $footerLayout === 'logo_left')
                <td class="company-footer-logo"><img src="{{ $footerLogo }}" alt="{{ $company->name }}"></td>
            @endif
            <td class="company-footer-content company-footer-content-{{ $footerLayout }}" style="text-align: {{ $footerAlign }};">
                @if($footerName)
                    <div class="company-footer-name" style="color: {{ $color }};">{{ $footerName['value'] }}</div>
                @endif
                @if($footerItems->isNotEmpty())
                    <div class="company-footer-details">
                        @foreach($footerItems as $line)
                            @if(!$loop->first)<span class="company-footer-sep">|</span>@endif
                            @if($line['field'] === 'website')
                                <a href="{{ $company->websiteUrl() }}">{{ $line['value'] }}</a>
                            @else
                                {{ $line['value'] }}
                            @endif
                        @endforeach
                    </div>
                @endif
            </td>
            @if($footerLogo && $footerLayout === 'logo_right')
                <td class="company-footer-logo company-footer-logo-right"><img src="{{ $footerLogo }}" alt="{{ $company->name }}"></td>
            @endif
        </tr>
    </table>
</div>
@endif
