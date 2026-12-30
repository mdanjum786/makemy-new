@php $file = 'assets/images/blog/'.$blog->feature_image; @endphp
<article class="card post h-100">
    <img class="card-img-top" src="{{ $blog->feature_image && file_exists(public_path($file)) ? asset($file) : asset('assets/front/navy/images/blog-time.jpg') }}" alt="" loading="lazy">
    <div class="card-body">
        <p class="date"><x-icon name="calendar-days" size="17" /> {{ $blog->created_at->format('j F Y') }}</p>
        <h3 class="card-title"><a class="stretched-link" href="{{ route('front.blog.detail', $blog->slug) }}">{{ $blog->name }}</a></h3>
        <p class="mb-0">{{ Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', $blog->description ?? ''))))), 115) }}</p>
    </div>
</article>
