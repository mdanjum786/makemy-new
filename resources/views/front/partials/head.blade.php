{{-- Section heading. $title; optional: $text, $row (id of the moving row), $auto, $link, $linkText --}}
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 section-head">
    <div><h2 class="mb-0">{{ $title }}</h2>@if($text ?? null)<p class="lead-text mt-3 mb-0">{{ $text }}</p>@endif</div>
    @if($row ?? null)
    <div class="d-flex gap-2">
        <button class="arrow" type="button" data-scroll="{{ $row }}" data-dir="-1" aria-label="Previous"><x-icon name="arrow-left" /></button>
        @if($auto ?? false)<button class="arrow" type="button" data-autoplay="{{ $row }}"><x-icon name="pause" /><x-icon name="play" /></button>@endif
        <button class="arrow" type="button" data-scroll="{{ $row }}" data-dir="1" aria-label="Next"><x-icon name="arrow-right" /></button>
    </div>
    @elseif($link ?? null)
    <a class="fw-bold" href="{{ $link }}">{{ $linkText }}</a>
    @endif
</div>
