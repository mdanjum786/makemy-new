@if($layout === 'logo_left')
    @include('admin.hr-document.print._footer_logo_left')
@else
<table class="lh-footer">
    <tr>
        <td style="width:36%;">
            @if($company->footer_note)
                {!! nl2br(e($company->footer_note)) !!}
            @else
                <strong>{{ $company->short_name ?: $company->name }}</strong><br>{!! nl2br(e($company->office_address)) !!}
            @endif
        </td>
        <td style="width:24%;text-align:center;">
            {{ $company->website }}
            @if($company->email)<br>{{ $company->email }}@endif
            @if($company->phone)<br>{{ $company->phone }}@endif
        </td>
        <td style="width:40%;text-align:right;">
            <strong>{{ $company->name }}</strong>
            @if($company->cin)<br>CIN: {{ $company->cin }}@endif
            @if($company->gst)<br>GST: {{ $company->gst }}@endif
            @if($company->footer_note && $company->office_address)<br>{!! nl2br(e($company->office_address)) !!}@endif
            @if($company->registered_address)<br>Reg. Off.: {!! nl2br(e($company->registered_address)) !!}@endif
        </td>
    </tr>
</table>
@endif
