@extends('front.layouts.layout2')
@section('content')

<!-- Profile Section -->
<section class="profile-section py-5" style="background: #f8f9fa; min-height: 100vh;">
  <div class="container">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-lg-3 col-md-4 mb-4">
        @include('front.user.user-sidebar')
      </div>
      
      <!-- Main Content -->
      <div class="col-lg-9 col-md-8">
        <div class="profile-content">
          <!-- Profile Header -->
          <div class="card mb-4" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <div class="card-header bg-white border-0 py-3">
              <h5 class="fw-bold mb-0">
                <i class="fa fa-user-edit me-2 text-primary"></i>Profile Update
              </h5>
            </div>
            <div class="card-body">
              <form class="profile-form" id="profileForm" enctype="multipart/form-data">
                @csrf
                
                <!-- Profile Image Section -->
                <div class="row mb-4">
                  <div class="col-md-12">
                    <div class="text-center">
                      <div class="profile-image-container mb-3">
                        <div id="preview" class="profile-preview">
                          @if(Auth::user()->profile_photo && file_exists(public_path('assets/images/users/' . Auth::user()->profile_photo)))
                            <img src="{{ asset('assets/images/users/' . Auth::user()->profile_photo) }}" alt="Profile" class="img-fluid rounded-circle">
                          @else
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px; font-size: 3rem;">
                              {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                            </div>
                          @endif
                        </div>
                        <label for="profile_image" class="btn btn-outline-primary btn-sm">
                          <i class="fa fa-camera me-2"></i>Change Photo
                        </label>
                        <input type="file" name="profile_image" id="profile_image" class="d-none" accept=".jpg, .jpeg, .png, .gif, .svg">
                      </div>
                    </div>
                  </div>
                </div>
                
                <!-- Basic Information -->
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label for="name" class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                    <div class="input-group">
                      <span class="input-group-text"><i class="fa fa-user"></i></span>
                      <input type="text" class="form-control" id="name" name="name" value="{{ Auth::user()->name ?? '' }}" placeholder="Enter your full name" required>
                    </div>
                    <div class="invalid-feedback"></div>
                  </div>
                  
                  <div class="col-md-6 mb-3">
                    <label for="email" class="form-label fw-bold">Email Address</label>
                    <div class="input-group">
                      <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                      <input type="email" class="form-control" id="email" value="{{ Auth::user()->email ?? '' }}" readonly>
                    </div>
                    <small class="text-muted">Email cannot be changed</small>
                  </div>
                </div>
                
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label for="username" class="form-label fw-bold">Username</label>
                    <div class="input-group">
                      <span class="input-group-text"><i class="fa fa-at"></i></span>
                      <input type="text" class="form-control" id="username" value="{{ Auth::user()->username ?? '' }}" readonly>
                    </div>
                    <small class="text-muted">Username cannot be changed</small>
                  </div>
                  
                  <div class="col-md-6 mb-3">
                    <label for="contact_no" class="form-label fw-bold">Contact Number</label>
                    <div class="input-group">
                      <span class="input-group-text"><i class="fa fa-phone"></i></span>
                      <input type="tel" class="form-control" id="contact_no" name="contact_no" value="{{ Auth::user()->contact_no ?? '' }}" placeholder="Enter contact number">
                    </div>
                    <div class="invalid-feedback"></div>
                  </div>
                </div>
                
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label for="whatsapp_no" class="form-label fw-bold">WhatsApp Number</label>
                    <div class="input-group">
                      <span class="input-group-text"><i class="fa fa-whatsapp"></i></span>
                      <input type="tel" class="form-control" id="whatsapp_no" name="whatsapp_no" value="{{ Auth::user()->whatsapp_no ?? '' }}" placeholder="Enter WhatsApp number">
                    </div>
                    <div class="invalid-feedback"></div>
                  </div>
                  
                  <div class="col-md-6 mb-3">
                    <label for="bio" class="form-label fw-bold">Bio</label>
                    <div class="input-group">
                      <span class="input-group-text"><i class="fa fa-info-circle"></i></span>
                      <textarea class="form-control" id="bio" name="bio" rows="3" placeholder="Tell us about yourself">{{ Auth::user()->bio ?? '' }}</textarea>
                    </div>
                    <div class="invalid-feedback"></div>
                  </div>
                </div>
                
                <!-- Password Update Section -->
                <div class="card mt-4" style="border: 1px solid #e9ecef;">
                  <div class="card-header bg-light">
                    <h6 class="fw-bold mb-0">
                      <i class="fa fa-key me-2"></i>Update Password
                    </h6>
                  </div>
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label for="password" class="form-label fw-bold">New Password</label>
                        <div class="input-group">
                          <span class="input-group-text"><i class="fa fa-lock"></i></span>
                          <input type="password" class="form-control" id="password" name="password" placeholder="Enter new password">
                          <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                            <i class="fa fa-eye"></i>
                          </button>
                        </div>
                        <div class="invalid-feedback"></div>
                      </div>
                      
                      <div class="col-md-6 mb-3">
                        <label for="confirm_password" class="form-label fw-bold">Confirm Password</label>
                        <div class="input-group">
                          <span class="input-group-text"><i class="fa fa-lock"></i></span>
                          <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm new password">
                          <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                            <i class="fa fa-eye"></i>
                          </button>
                        </div>
                        <div class="invalid-feedback"></div>
                      </div>
                    </div>
                    <small class="text-muted">Leave password fields empty if you don't want to change your password</small>
                  </div>
                </div>
                
                <!-- Submit Button -->
                <div class="d-flex justify-content-end mt-4">
                  <button type="button" class="btn btn-secondary me-2">Cancel</button>
                  <button type="submit" class="btn theme-orange">
                    <i class="fa fa-save me-2"></i>Update Profile
                  </button>
                </div>
                
                <!-- Response Message -->
                <div class="res-msg mt-3"></div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
.profile-preview {
  width: 120px;
  height: 120px;
  border: 3px solid #e9ecef;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto;
  overflow: hidden;
  background: #f8f9fa;
}

.profile-preview img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.profile-image-container {
  position: relative;
  display: inline-block;
}

#profile_image {
  position: absolute;
  opacity: 0;
  width: 100%;
  height: 100%;
  cursor: pointer;
}
</style>
@endsection
@push('scripts')
<script type="text/javascript">
	$(document).ready(function(){
		console.log('Profile form script loaded');
		
		// Password toggle functionality
		$('#togglePassword, #toggleConfirmPassword').click(function(){
			const passwordField = $(this).siblings('input');
			const toggleIcon = $(this).find('i');
			
			if(passwordField.attr('type') === 'password'){
				passwordField.attr('type', 'text');
				toggleIcon.removeClass('fa-eye').addClass('fa-eye-slash');
			} else {
				passwordField.attr('type', 'password');
				toggleIcon.removeClass('fa-eye-slash').addClass('fa-eye');
			}
		});

		// Profile image preview
		$('#profile_image').on('change', function() {
			const files = this.files;
			if (files.length > 0) {
				const reader = new FileReader();
				reader.onload = function(e) {
					$('#preview').html(`<img src="${e.target.result}" class="img-fluid rounded-circle" alt="Profile Preview">`);
				}
				reader.readAsDataURL(files[0]);
			}
		});
		
		// Form validation
		$('#profileForm').validate({
			rules: {
				name: {
					required: true,
					minlength: 2
				},
				contact_no: {
					required: true,
					minlength: 10
				},
				whatsapp_no: {
					required: true,
					minlength: 10
				},
				confirm_password: {
					equalTo: '#password'
				}
			},
			messages: {
				name: {
					required: "Please enter your full name",
					minlength: "Name must be at least 2 characters"
				},
				contact_no: {
					required: "Please enter your contact number",
					minlength: "Contact number must be at least 10 digits"
				},
				whatsapp_no: {
					required: "Please enter your WhatsApp number",
					minlength: "WhatsApp number must be at least 10 digits"
				},
				confirm_password: {
					equalTo: "Passwords do not match"
				}
			},
			errorElement: 'div',
			errorPlacement: function(error, element) {
				error.addClass('invalid-feedback');
				error.insertAfter(element);
			},
			highlight: function(element, errorClass, validClass) {
				$(element).addClass('is-invalid').removeClass('is-valid');
			},
			unhighlight: function(element, errorClass, validClass) {
				$(element).removeClass('is-invalid').addClass('is-valid');
			},
			submitHandler: function(form) {
				console.log('Profile form submitted');
				var _this = $('#profileForm');
				var form_data = new FormData(form);
				
				$.ajax({
					type: 'POST',
					url: "{{route('front.update-profile')}}",
					data: form_data,
					cache: false,
					contentType: false,
					processData: false,
					beforeSend: function() {
						_this.find('[type="submit"]').prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-2"></i>Updating...');
						$('.res-msg').html('');
					},
					success: function(response) {
						console.log('Response:', response);
						if (response.status) {
							$('.res-msg').html(`<div class="alert alert-success">${response.msg}</div>`);
							// Refresh page after 2 seconds
							setTimeout(function(){
								location.reload();
							}, 2000);
						} else {
							let errors = response.errors;
							if (errors) {
								$.each(errors, function(key, value) {
									const field = _this.find(`[name="${key}"]`);
									field.addClass('is-invalid');
									field.siblings('.invalid-feedback').text(value[0]);
								});
							}
							$('.res-msg').html(`<div class="alert alert-danger">${response.msg}</div>`);
						}
					},
					complete: function() {
						_this.find('[type="submit"]').prop('disabled', false).html('<i class="fa fa-save me-2"></i>Update Profile');
					},
					error: function(xhr, status, error) {
						console.log('Error:', error);
						$('.res-msg').html(`<div class="alert alert-danger">Something went wrong. Please try again.</div>`);
					}
				});
				return false;
			}
		});
	});
</script>
@endpush