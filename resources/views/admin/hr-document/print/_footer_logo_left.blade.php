{{-- Letterhead "logo_left": small logo bottom-left, website bottom-right --}}
<table class="lh2-footer">
    <tr>
        <td style="width:60%;">
            @if($logoUrl)
                <img src="{{ $logoUrl }}" class="lh2-footer-logo" alt="{{ $company->name }}">
            @else
                <strong style="color:{{ $color }};">{{ $company->short_name ?: $company->name }}</strong>
            @endif
            @if($company->footer_note)
                <div class="lh2-note">{!! nl2br(e($company->footer_note)) !!}</div>
            @endif
        </td>
        <td style="width:40%;text-align:right;vertical-align:bottom;">{{ $company->website }}</td>
    </tr>
</table>
