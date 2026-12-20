@extends('front.layouts.layout2')
@section('content')

<!-- Change Password Section -->
<section class="change-password-section py-5" style="background: #f8f9fa; min-height: 100vh;">
  <div class="container">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-lg-3 col-md-4 mb-4">
        @include('front.user.user-sidebar')
      </div>
      
      <!-- Main Content -->
      <div class="col-lg-9 col-md-8">
        <div class="change-password-content">
          <!-- Change Password Header -->
          <div class="card mb-4" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <div class="card-header bg-white border-0 py-3">
              <h5 class="fw-bold mb-0">
                <i class="fa fa-key me-2 text-primary"></i>Change Password
              </h5>
              <p class="text-muted mb-0">Update your password to keep your account secure</p>
            </div>
            <div class="card-body">
              <form class="change-password-form" id="changePasswordForm">
                @csrf
                
                <!-- Current Password -->
                <div class="mb-4">
                  <label for="current_password" class="form-label fw-bold">Current Password <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-lock"></i></span>
                    <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Enter your current password" required>
                    <button class="btn btn-outline-secondary" type="button" id="toggleCurrentPassword">
                      <i class="fa fa-eye"></i>
                    </button>
                  </div>
                  <div class="invalid-feedback"></div>
                </div>
                
                <!-- New Password -->
                <div class="mb-4">
                  <label for="password" class="form-label fw-bold">New Password <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter new password" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                      <i class="fa fa-eye"></i>
                    </button>
                  </div>
                  <div class="password-strength mt-2" id="password-strength"></div>
                  <div class="invalid-feedback"></div>
                </div>
                
                <!-- Confirm Password -->
                <div class="mb-4">
                  <label for="password_confirmation" class="form-label fw-bold">Confirm New Password <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-lock"></i></span>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm new password" required>
                    <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                      <i class="fa fa-eye"></i>
                    </button>
                  </div>
                  <div class="invalid-feedback"></div>
                </div>
                
                <!-- Password Requirements -->
                <div class="card mb-4" style="border: 1px solid #e9ecef; background: #f8f9fa;">
                  <div class="card-body">
                    <h6 class="fw-bold mb-3">Password Requirements:</h6>
                    <ul class="list-unstyled mb-0">
                      <li id="req-length" class="mb-1 text-muted"><i class="fa fa-times me-2"></i>At least 8 characters long</li>
                      <li id="req-uppercase" class="mb-1 text-muted"><i class="fa fa-times me-2"></i>Contains uppercase and lowercase letters</li>
                      <li id="req-lowercase" class="mb-1 text-muted"><i class="fa fa-times me-2"></i>Contains at least one number</li>
                      <li id="req-number" class="mb-1 text-muted"><i class="fa fa-times me-2"></i>Contains at least one special character</li>
                      <li id="req-special" class="mb-0 text-muted"><i class="fa fa-times me-2"></i>Must be different from current password</li>
                    </ul>
                  </div>
                </div>
                
                <!-- Submit Button -->
                <div class="d-flex justify-content-end">
                  <button type="button" class="btn btn-secondary me-2">Cancel</button>
                  <button type="submit" class="btn theme-orange">
                    <i class="fa fa-save me-2"></i>Update Password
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
.password-strength {
  font-size: 12px;
  font-weight: 500;
}

.strength-weak { color: #dc3545; }
.strength-medium { color: #ffc107; }
.strength-strong { color: #28a745; }
</style>

@endsection

@push('scripts')
<script type="text/javascript">
$(document).ready(function(){
    console.log('Change password form script loaded');
    
    // Toggle password visibility
    $('#toggleCurrentPassword, #togglePassword, #toggleConfirmPassword').on('click', function() {
        const passwordField = $(this).siblings('input');
        const toggleIcon = $(this).find('i');
        
        if (passwordField.attr('type') === 'password') {
            passwordField.attr('type', 'text');
            toggleIcon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            passwordField.attr('type', 'password');
            toggleIcon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });
    
    // Password strength checker
    $('#password').on('input', function() {
        const password = $(this).val();
        const strength = checkPasswordStrength(password);
        const strengthDiv = $('#password-strength');
        
        strengthDiv.removeClass('strength-weak strength-medium strength-strong');
        strengthDiv.addClass('strength-' + strength.level);
        strengthDiv.text(strength.text);
        
        // Update requirements
        updateRequirements(password);
    });
    
    function checkPasswordStrength(password) {
        let score = 0;
        
        if (password.length >= 8) score++;
        if (/[A-Z]/.test(password)) score++;
        if (/[a-z]/.test(password)) score++;
        if (/\d/.test(password)) score++;
        if (/[^A-Za-z0-9]/.test(password)) score++;
        
        if (score < 3) {
            return { level: 'weak', text: 'Weak password' };
        } else if (score < 5) {
            return { level: 'medium', text: 'Medium strength' };
        } else {
            return { level: 'strong', text: 'Strong password' };
        }
    }
    
    function updateRequirements(password) {
        const requirements = {
            'req-length': password.length >= 8,
            'req-uppercase': /[A-Z]/.test(password),
            'req-lowercase': /[a-z]/.test(password),
            'req-number': /\d/.test(password),
            'req-special': /[^A-Za-z0-9]/.test(password)
        };
        
        Object.keys(requirements).forEach(function(id) {
            const element = $('#' + id);
            const icon = element.find('i');
            
            if (requirements[id]) {
                element.removeClass('text-muted').addClass('text-success');
                icon.removeClass('fa-times').addClass('fa-check');
            } else {
                element.removeClass('text-success').addClass('text-muted');
                icon.removeClass('fa-check').addClass('fa-times');
            }
        });
    }
    
    // Form validation and submission
    $('#changePasswordForm').validate({
        rules: {
            current_password: {
                required: true,
                minlength: 6
            },
            password: {
                required: true,
                minlength: 8,
                strongPassword: true
            },
            password_confirmation: {
                required: true,
                equalTo: '#password'
            }
        },
        messages: {
            current_password: {
                required: "Please enter your current password",
                minlength: "Password must be at least 6 characters"
            },
            password: {
                required: "Please enter a new password",
                minlength: "Password must be at least 8 characters"
            },
            password_confirmation: {
                required: "Please confirm your new password",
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
            console.log('Change password form submitted');
            var _this = $('#changePasswordForm');
            var form_data = _this.serialize();
            
            $.ajax({
                type: 'POST',
                url: "{{route('front.update-password')}}",
                data: form_data,
                beforeSend: function() {
                    _this.find('[type="submit"]').prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-2"></i>Updating...');
                    $('.res-msg').html('');
                },
                success: function(response) {
                    console.log('Response:', response);
                    if (response.status) {
                        $('.res-msg').html(`<div class="alert alert-success">${response.msg}</div>`);
                        _this[0].reset();
                        $('#password-strength').text('');
                        updateRequirements('');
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
                    _this.find('[type="submit"]').prop('disabled', false).html('<i class="fa fa-save me-2"></i>Update Password');
                },
                error: function(xhr, status, error) {
                    console.log('Error:', error);
                    $('.res-msg').html(`<div class="alert alert-danger">Something went wrong. Please try again.</div>`);
                }
            });
            return false;
        }
    });
    
    // Custom validation method for strong password
    $.validator.addMethod("strongPassword", function(value, element) {
        return this.optional(element) || 
               (value.length >= 8 && 
                /[A-Z]/.test(value) && 
                /[a-z]/.test(value) && 
                /\d/.test(value) && 
                /[^A-Za-z0-9]/.test(value));
    }, "Password must contain at least 8 characters with uppercase, lowercase, number, and special character");
});
</script>
@endpush
