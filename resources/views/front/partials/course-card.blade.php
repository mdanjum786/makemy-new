@php $file = 'assets/images/course/'.$course->feature_image; @endphp
<article class="card course h-100">
    <img class="card-img-top" src="{{ $course->feature_image && file_exists(public_path($file)) ? asset($file) : asset('assets/front/navy/images/online.jpg') }}" alt="" loading="lazy">
    <div class="card-body d-flex flex-column">
        @if($course->category)<p class="mb-2"><span class="tag">{{ $course->category->name }}</span></p>@endif
        <h3 class="card-title">{{ $course->name }}</h3>
        <p>{{ Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', $course->description ?? ''))))), 110) }}</p>
        <p class="price mt-auto mb-3">@if($course->has_discount)₹{{ number_format($course->offer_price) }} <s>₹{{ number_format($course->price) }}</s>@elseif($course->price)₹{{ number_format($course->price) }}@else Free @endif</p>
        <a class="btn btn-outline-brand stretched-link" href="{{ route('front.course.detail', $course->slug) }}">View course</a>
    </div>
</article>
