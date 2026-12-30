@props(['id', 'title', 'text' => null, 'photo' => 'interview', 'at' => '30%'])
{{-- Popup with a form. Use: <x-popup id="..." title="...">form</x-popup> --}}
@php
    $place = isset($addresses) ? $addresses->first() : null;
    $phone = ($place->phone ?? null) ?: ($config_data->phone_no ?? null);
    $chat = $config_data->whatsapp_no ?? null;
    $dial = function ($number) {
        $digits = preg_replace('/\D/', '', (string) $number);
        return strlen($digits) === 10 ? '91'.$digits : $digits;
    };
@endphp
<div class="modal fade popup" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Title" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    <div class="popup-side" style="--photo:url('{{ asset('assets/front/navy/images/'.$photo.'.jpg') }}');--at:{{ $at }}">
        <p class="popup-lead">Talk to our team</p>
        <p>We normally answer within 24 to 48 hours. For a quick answer, call or message us.</p>
        @if($phone)<a href="tel:+{{ $dial($phone) }}"><x-icon name="phone" /> {{ $phone }}</a>@endif
        @if($chat)<a href="https://wa.me/{{ $dial($chat) }}" target="_blank" rel="noopener"><x-icon name="message-circle" /> WhatsApp</a>@endif
    </div>
    <div class="popup-form">
        <h2 id="{{ $id }}Title">{{ $title }}</h2>
        @if($text)<p class="popup-text">{{ $text }}</p>@endif
        {{ $slot }}
        <div class="popup-done" role="status" hidden>
            <span class="tick"><x-icon name="check" size="34" /></span>
            <h3>Thank you</h3><p></p>
            <button class="btn btn-brand" type="button" data-bs-dismiss="modal">Close</button>
        </div>
    </div>
</div></div></div>
