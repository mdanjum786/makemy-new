@extends('front.layouts.front-userdashboard-layout')
@section('content')

<style type="text/css">
    .success{
        color:green;
        font-size: 13px;
    }
    .error{
        color:red;
        font-size: 13px;
    }
    .password-strength {
        margin-top: 5px;
        font-size: 12px;
    }
    .strength-weak { color: #dc3545; }
    .strength-medium { color: #ffc107; }
    .strength-strong { color: #28a745; }
</style>

<div class="dashborad-box mb-0 stat">
    <h4 class="heading pt-0">Change Password</h4>
    <div class="section-inforamation">
        <form class="change-password-form" id="change-password-form">
            @csrf
            <div class="row">
                <div class="col-sm-12 input-parent">
                    <div class="form-group">
                        <label>Current Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" placeholder="Enter your current password" name="current_password" id="current_password" required>
                        <i class="fas fa-eye toggle-password" data-target="current_password"></i>
                    </div>
                    <div class="input-error"></div>
                </div>
                
                <div class="col-sm-6 input-parent">
                    <div class="form-group">
                        <label>New Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" placeholder="Enter new password" name="password" id="password" required>
                        <i class="fas fa-eye toggle-password" data-target="password"></i>
                        <div class="password-strength" id="password-strength"></div>
                    </div>
                    <div class="input-error"></div>
                </div>
                
                <div class="col-sm-6 input-parent">
                    <div class="form-group">
                        <label>Confirm New Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" placeholder="Confirm new password" name="password_confirmation" id="password_confirmation" required>
                        <i class="fas fa-eye toggle-password" data-target="password_confirmation"></i>
                    </div>
                    <div class="input-error"></div>
                </div>
            </div>
            
            <div class="password-requirements mt-3">
                <h6>Password Requirements:</h6>
                <ul class="list-unstyled">
                    <li id="req-length" class="text-muted"><i class="fas fa-times me-2"></i>At least 8 characters</li>
                    <li id="req-uppercase" class="text-muted"><i class="fas fa-times me-2"></i>One uppercase letter</li>
                    <li id="req-lowercase" class="text-muted"><i class="fas fa-times me-2"></i>One lowercase letter</li>
                    <li id="req-number" class="text-muted"><i class="fas fa-times me-2"></i>One number</li>
                    <li id="req-special" class="text-muted"><i class="fas fa-times me-2"></i>One special character</li>
                </ul>
            </div>
            
            <button type="submit" class="btn btn-primary btn-lg mt-3">
                <i class="fas fa-key me-2"></i>Update Password
            </button>
            
            <div class="mt-3">
                <div class="res-msg"></div>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script type="text/javascript">
$(function(){
    // Toggle password visibility
    $('.toggle-password').on('click', function() {
        const target = $(this).data('target');
        const input = $('#' + target);
        const icon = $(this);
        
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            input.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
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
        let feedback = [];
        
        if (password.length >= 8) score++;
        else feedback.push('at least 8 characters');
        
        if (/[A-Z]/.test(password)) score++;
        else feedback.push('one uppercase letter');
        
        if (/[a-z]/.test(password)) score++;
        else feedback.push('one lowercase letter');
        
        if (/\d/.test(password)) score++;
        else feedback.push('one number');
        
        if (/[^A-Za-z0-9]/.test(password)) score++;
        else feedback.push('one special character');
        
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
    $('.change-password-form').validate({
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
        submitHandler: function(form) {
            var _this = $(form);
            var form_data = _this.serialize();
            
            $.ajax({
                type: 'POST',
                url: "{{route('front.update-password')}}",
                data: form_data,
                beforeSend: function() {
                    _this.find('[type="submit"]').prop('disabled', true);
                    _this.find('[type="submit"]').html('<i class="fas fa-spinner fa-spin me-2"></i>Updating...');
                },
                success: function(response) {
                    if (response.status) {
                        $('.res-msg').html(`<div class="alert alert-success">${response.msg}</div>`);
                        _this[0].reset();
                        $('#password-strength').text('');
                        updateRequirements('');
                    } else {
                        let errors = response.errors;
                        if (errors) {
                            $.each(errors, function(key, value) {
                                _this.find(`[name="${key}"]`).closest('.input-parent').find('.input-error').text(value[0]);
                            });
                        }
                        $('.res-msg').html(`<div class="alert alert-danger">${response.msg}</div>`);
                    }
                },
                complete: function() {
                    _this.find('[type="submit"]').prop('disabled', false);
                    _this.find('[type="submit"]').html('<i class="fas fa-key me-2"></i>Update Password');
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

<style>
.form-group {
    position: relative;
}

.toggle-password {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #6c757d;
    z-index: 10;
}

.toggle-password:hover {
    color: #1ec28e;
}

.password-requirements ul li {
    margin-bottom: 5px;
}

.password-requirements ul li i {
    width: 15px;
}
</style>
@endpush
