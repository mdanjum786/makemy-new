<div class="sign" style="margin-top:14px;">
    <p style="margin-bottom:2px;"><strong>For {{ $company->name }}</strong></p>
    <table style="border-collapse:collapse;">
        <tr>
            <td>
                @if($sigUrl)
                    <img src="{{ $sigUrl }}" class="sig" style="height:50px;" alt="Signature">
                @else
                    <div style="height:50px;"></div>
                @endif
                <strong>{{ $sigName }}</strong>
                @if($sigDesig)<br><strong>{{ $sigDesig }}</strong>@endif
            </td>
            @if($stampUrl)
                <td><img src="{{ $stampUrl }}" class="stamp" style="height:80px;" alt="Seal"></td>
            @endif
        </tr>
    </table>
</div>
