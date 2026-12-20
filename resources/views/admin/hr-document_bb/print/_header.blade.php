@if($layout === 'logo_left')
    @include('admin.hr-document.print._header_logo_left')
@else
    <table class="lh-header">
        <tr>
            <td style="width:32%;"></td>
            <td class="confidential" style="width:36%;">{{ $confidential ? 'Private & Confidential' : '' }}</td>
            <td class="logo" style="width:32%;">
                @if($logoVisible && $logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $company->name }}">
                @endif
            </td>
        </tr>
    </table>
    @if($headLines)
        <div class="lh-details">
            @foreach($headLines as $line)
                <div>{{ $line }}</div>
            @endforeach
        </div>
    @endif
@endif
