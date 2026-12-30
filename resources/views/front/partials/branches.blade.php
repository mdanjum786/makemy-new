{{-- Branch list: Admin > Address --}}
@php $intl = fn ($n) => (strlen($d = preg_replace('/\D/', '', (string) $n)) === 10 ? '91' : '').$d; @endphp
<div class="row g-4">
    @forelse($addresses ?? [] as $place)
    <address class="col-sm-6 mb-0">
        <h3 class="with-ic"><x-icon name="map-pin" size="20" /><span>{{ $place->address }}</span></h3>
        @if($place->phone)<p class="with-ic"><x-icon name="phone" size="20" /><a href="tel:+{{ $intl($place->phone) }}">{{ $place->phone }}</a></p>@endif
        @if($place->whatsapp_no)<p class="with-ic"><x-icon name="message-circle" size="20" /><a href="https://wa.me/{{ $intl($place->whatsapp_no) }}" target="_blank" rel="noopener">Message on WhatsApp</a></p>@endif
        @if($place->email)<p class="with-ic"><x-icon name="mail" size="20" /><a href="mailto:{{ $place->email }}">{{ $place->email }}</a></p>@endif
    </address>
    @empty
    <address class="col-12 mb-0">
        @if($config_data->address ?? null)<p class="with-ic"><x-icon name="map-pin" size="20" /><span>{{ $config_data->address }}</span></p>@endif
        @if($config_data->phone_no ?? null)<p class="with-ic"><x-icon name="phone" size="20" /><a href="tel:+{{ $intl($config_data->phone_no) }}">{{ $config_data->phone_no }}</a></p>@endif
        @if($config_data->email ?? null)<p class="with-ic"><x-icon name="mail" size="20" /><a href="mailto:{{ $config_data->email }}">{{ $config_data->email }}</a></p>@endif
    </address>
    @endforelse
</div>
