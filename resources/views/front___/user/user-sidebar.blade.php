<div class="user-profile-box mb-0">
    <div class="sidebar-header text-center">
        <a href="{{route('home')}}"><img style="width:85px;height:auto" src="{{url('assets/front')}}/images/logo.png" alt="header-logo2.png"></a>
    </div>
    <div class="detail clearfix pt-0">
        <ul class="mb-0">
            <li>
                <a href="{{route('front.dashboard')}}" class="{{ request()->routeIs('front.dashboard') ? 'active' : '' }}">
                    <i class="fa fa-map-marker"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{route('front.profile')}}" class="{{ request()->routeIs('front.profile') ? 'active' : '' }}">
                    <i class="fa fa-user"></i>Profile
                </a>
            </li>
            <li>
                <a href="{{route('front.change-password')}}" class="{{ request()->routeIs('front.change-password') ? 'active' : '' }}">
                    <i class="fa fa-key"></i>Change Password
                </a>
            </li>
            <li>
                <a href="{{route('front.resume-upload')}}" class="{{ request()->routeIs('front.resume-upload') ? 'active' : '' }}">
                    <i class="fa fa-file-upload"></i>Upload Resume
                </a>
            </li>
            <li>
                <a href="{{route('front.enquiry-form')}}" class="{{ request()->routeIs('front.enquiry-form') ? 'active' : '' }}">
                    <i class="fa fa-envelope"></i>Enquiry Form
                </a>
            </li>
            <li>
                <a href="{{route('front.logout')}}">
                    <i class="fas fa-sign-out-alt"></i>Log Out
                </a>
            </li>
        </ul>
    </div>
</div>