  @extends('front.layouts.layout2')
  @section('content')

  <!-- Dashboard Section -->
  <section class="dashboard-section py-5" style="background: #f8f9fa; min-height: 100vh;">
    <div class="container">
      <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3 col-md-4 mb-4">
          @include('front.user.user-sidebar')
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-9 col-md-8">
          <div class="dashboard-content">
            <!-- Welcome Card -->
            <div class="card mb-4" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
              <div class="card-body">
                <div class="row align-items-center">
                  <div class="col-md-8">
                    <h3 class="fw-bold text-dark mb-2">Welcome back, {{ Auth::user()->name ?? 'User' }}!</h3>
                    <p class="text-muted mb-0">Manage your profile and account settings</p>
                  </div>
                  <div class="col-md-4 text-end">
                    <div class="profile-avatar">
                      @if(Auth::user()->profile_photo && file_exists(public_path('assets/images/users/' . Auth::user()->profile_photo)))
                        <img src="{{ asset('assets/images/users/' . Auth::user()->profile_photo) }}" class="rounded-circle" width="80" height="80" alt="Profile">
                      @else
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 2rem;">
                          {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                        </div>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Profile Edit Form -->
            <div class="card" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
              <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">
                  <i class="fa fa-user-edit me-2 text-primary"></i>Edit Profile
                </h5>
              </div>
              <div class="card-body">
                <form action="#" id="profileForm">
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="first_name" class="form-label fw-bold">First Name <span class="text-danger">*</span></label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-user"></i></span>
                        <input type="text" class="form-control" id="first_name" name="first_name" value="{{ Auth::user()->name ?? '' }}" placeholder="Enter first name" required>
                      </div>
                      <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                      <label for="last_name" class="form-label fw-bold">Last Name</label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-user"></i></span>
                        <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Enter last name">
                      </div>
                      <div class="invalid-feedback"></div>
                    </div>
                  </div>
                  
                  <div class="mb-3">
                    <label for="email" class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                    <div class="input-group">
                      <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                      <input type="email" class="form-control" id="email" name="email" value="{{ Auth::user()->email ?? '' }}" placeholder="Enter email address" required>
                    </div>
                    <div class="invalid-feedback"></div>
                  </div>
                  
                  <div class="mb-3">
                    <label for="phone" class="form-label fw-bold">Phone Number</label>
                    <div class="input-group">
                      <span class="input-group-text"><i class="fa fa-phone"></i></span>
                      <input type="tel" class="form-control" id="phone" name="phone" placeholder="Enter phone number">
                    </div>
                    <div class="invalid-feedback"></div>
                  </div>
                  
                  <div class="mb-3">
                    <label for="bio" class="form-label fw-bold">Bio</label>
                    <textarea class="form-control" id="bio" name="bio" rows="3" placeholder="Tell us about yourself"></textarea>
                    <div class="invalid-feedback"></div>
                  </div>
                  
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <a href="{{ url('user/change-password') }}" class="btn btn-outline-primary">
                        <i class="fa fa-key me-2"></i>Change Password
                      </a>
                    </div>
                    <div>
                      <button type="button" class="btn btn-secondary me-2">Cancel</button>
                      <button type="submit" class="btn theme-orange">
                        <i class="fa fa-save me-2"></i>Save Changes
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
           
  @endsection
@push('scripts')
@endpush