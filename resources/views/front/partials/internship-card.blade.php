@php $file = 'assets/images/internship/'.$program->banner_image; @endphp
<article class="card h-100">
    <img class="card-img-top" src="{{ $program->banner_image && file_exists(public_path($file)) ? asset($file) : asset('assets/front/navy/images/online.jpg') }}" alt="" loading="lazy">
    <div class="card-body d-flex flex-column">
        <h3 class="card-title">{{ $program->title }}</h3>
        <p>{{ Str::limit($program->subtitle ?: strip_tags($program->description ?? ''), 110) }}</p>
        <dl class="row g-2 mt-auto mb-3">
            <div class="col-6"><dt><x-icon name="indian-rupee" size="17" /> Fee</dt><dd>{{ $program->hasFee() ? '₹'.number_format($program->fee) : 'Free' }}</dd></div>
            @if($program->interns_trained)<div class="col-6"><dt><x-icon name="users" size="17" /> Interns trained</dt><dd>{{ $program->interns_trained }}</dd></div>@endif
        </dl>
        <a class="btn btn-outline-brand stretched-link" href="{{ route('front.internship.detail', $program->slug) }}">View internship</a>
    </div>
</article>
