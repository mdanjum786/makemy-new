@php
    $me = Auth::user();
    $links = [
        ['Dashboard', 'front.dashboard', 'layout-dashboard'], ['Profile', 'front.profile', 'user'],
        ['Change password', 'front.change-password', 'key-round'], ['Upload resume', 'front.resume-upload', 'upload'],
        ['My internships', 'front.internship.my-internships', 'graduation-cap'], ['Enquiry form', 'front.enquiry-form', 'mail'],
    ];
@endphp
<div class="card overflow-hidden">
    <div class="bg-brand p-4 side-top">
        @if($me->avatar && file_exists(public_path('assets/images/users/'.$me->avatar)))<img class="avatar mb-3" src="{{ asset('assets/images/users/'.$me->avatar) }}" alt="">
        @else<span class="avatar mb-3" aria-hidden="true">{{ mb_strtoupper(mb_substr($me->name ?? 'U', 0, 1)) }}</span>@endif
        <div><strong class="d-block">{{ $me->name }}</strong><span class="text-break">{{ $me->email }}</span></div>
    </div>
    <nav class="side-nav py-2" aria-label="Account">
        @foreach($links as [$text, $route, $icon])<a class="{{ request()->routeIs($route) ? 'active' : '' }}" @if(request()->routeIs($route)) aria-current="page" @endif href="{{ route($route) }}"><x-icon :name="$icon" />{{ $text }}</a>@endforeach
        <form action="{{ route('front.logout') }}" method="POST" class="px-3 pt-2">@csrf<button class="btn btn-outline-brand w-100" type="submit">Log out</button></form>
    </nav>
</div>
