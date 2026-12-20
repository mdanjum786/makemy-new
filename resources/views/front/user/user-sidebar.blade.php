<div class="card" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <div class="card-body p-0">
        <!-- User Profile Header -->
        <div class="text-center p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <div class="profile-avatar mb-3">
                @if(Auth::user()->profile_photo && file_exists(public_path('assets/images/users/' . Auth::user()->profile_photo)))
                    <img src="{{ asset('assets/images/users/' . Auth::user()->profile_photo) }}" class="rounded-circle" width="60" height="60" alt="Profile">
                @else
                    <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 60px; height: 60px; font-size: 1.5rem;">
                        {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                    </div>
                @endif
            </div>
            <h6 class="fw-bold mb-1">{{ Auth::user()->name ?? 'User' }}</h6>
            <small class="opacity-75">{{ Auth::user()->email ?? 'user@example.com' }}</small>
        </div>
        
        <!-- Navigation Menu -->
        <div class="p-0">
            <ul class="list-unstyled mb-0">
                <li>
                    <a href="{{route('front.dashboard')}}" class="d-flex align-items-center px-4 py-3 text-decoration-none {{ request()->routeIs('front.dashboard') ? 'active' : '' }}" 
                       style="color: #6c757d; border-left: 3px solid transparent; transition: all 0.3s;">
                        <i class="fa fa-tachometer-alt me-3" style="width: 20px;"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{route('front.profile')}}" class="d-flex align-items-center px-4 py-3 text-decoration-none {{ request()->routeIs('front.profile') ? 'active' : '' }}" 
                       style="color: #6c757d; border-left: 3px solid transparent; transition: all 0.3s;">
                        <i class="fa fa-user me-3" style="width: 20px;"></i>
                        <span>Profile</span>
                    </a>
                </li>
                <li>
                    <a href="{{route('front.change-password')}}" class="d-flex align-items-center px-4 py-3 text-decoration-none {{ request()->routeIs('front.change-password') ? 'active' : '' }}" 
                       style="color: #6c757d; border-left: 3px solid transparent; transition: all 0.3s;">
                        <i class="fa fa-key me-3" style="width: 20px;"></i>
                        <span>Change Password</span>
                    </a>
                </li>
                <li>
                    <a href="{{route('front.resume-upload')}}" class="d-flex align-items-center px-4 py-3 text-decoration-none {{ request()->routeIs('front.resume-upload') ? 'active' : '' }}"
                       style="color: #6c757d; border-left: 3px solid transparent; transition: all 0.3s;">
                        <i class="fa fa-file-upload me-3" style="width: 20px;"></i>
                        <span>Upload Resume</span>
                    </a>
                </li>
                <li>
                    <a href="{{route('front.internship.my-internships')}}" class="d-flex align-items-center px-4 py-3 text-decoration-none {{ request()->routeIs('front.internship.my-internships') ? 'active' : '' }}"
                       style="color: #6c757d; border-left: 3px solid transparent; transition: all 0.3s;">
                        <i class="fa fa-graduation-cap me-3" style="width: 20px;"></i>
                        <span>My Internships</span>
                    </a>
                </li>
                <li>
                    <a href="{{route('front.enquiry-form')}}" class="d-flex align-items-center px-4 py-3 text-decoration-none {{ request()->routeIs('front.enquiry-form') ? 'active' : '' }}"
                       style="color: #6c757d; border-left: 3px solid transparent; transition: all 0.3s;">
                        <i class="fa fa-envelope me-3" style="width: 20px;"></i>
                        <span>Enquiry Form</span>
                    </a>
                </li>
                <li class="border-top">
                    <a href="{{route('front.logout')}}" class="d-flex align-items-center px-4 py-3 text-decoration-none" 
                       style="color: #dc3545; border-left: 3px solid transparent; transition: all 0.3s;">
                        <i class="fas fa-sign-out-alt me-3" style="width: 20px;"></i>
                        <span>Log Out</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<style>
.user-profile-box .list-unstyled li a:hover,
.user-profile-box .list-unstyled li a.active {
    background-color: #f8f9fa;
    color: #667eea !important;
    border-left-color: #667eea !important;
}
</style>