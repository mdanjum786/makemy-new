@php $file = 'assets/images/job-guarantee-courses/'.$course->feature_image; @endphp
<article class="card course h-100">
    <img class="card-img-top" src="{{ $course->feature_image && file_exists(public_path($file)) ? asset($file) : asset('assets/front/navy/images/classroom.jpg') }}" alt="" loading="lazy">
    <div class="card-body d-flex flex-column">
        <h3 class="card-title">{{ $course->name }}</h3>
        @if($course->target_audience)<p>{{ $course->target_audience }}</p>@endif
        <dl class="row g-2 mt-auto mb-3">
            @if($course->duration_text)<div class="col-6"><dt><x-icon name="clock" size="17" /> Duration</dt><dd>{{ $course->duration_text }}</dd></div>@endif
            @if($course->salary_text)<div class="col-6"><dt><x-icon name="briefcase" size="17" /> Salary range</dt><dd>{{ $course->salary_text }}</dd></div>@endif
            <div class="col-6"><dt><x-icon name="indian-rupee" size="17" /> Online fee</dt><dd>{{ $course->online_fees > 0 ? '₹'.number_format($course->online_fees) : 'Free' }}@if($course->online_fees > 0 && $course->is_refundable), refundable @endif</dd></div>
            @if($course->placement_guarantee)<div class="col-6"><dt><x-icon name="shield-check" size="17" /> Placement</dt><dd>Guaranteed</dd></div>@endif
        </dl>
        <a class="btn btn-outline-brand stretched-link" href="{{ route('front.job-guarantee-course.detail', $course->slug) }}">View course</a>
    </div>
</article>
