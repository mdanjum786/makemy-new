@auth
<script type="text/javascript">
  window.location.href = "{{url('dashboard')}}"
</script>
@endauth
  @extends('front.layouts.layout2')

  @section('content')
  <style type="text/css">
      .error, .error-msg{
        color:red;
        font-size:14px;
      }

  </style>

  <!-- Register Section -->
  <section class="register-section py-5" style="background: #e38b00; min-height: 100vh;">
    <div class="container">
      <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-lg-6 col-md-8 col-sm-10">
          <div class="register-card" style="background: white; border-radius: 15px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); padding: 40px;">
            <div class="text-center mb-4">
              <!-- <img src="{{asset('/')}}assets/front/images/logo.png" alt="MakeMyCarrier" style="max-height: 60px; margin-bottom: 20px;"> -->
              <h2 class="fw-bold text-dark mb-2">Join Us Today!</h2>
              <p class="text-muted">Create your account and start your learning journey</p>
            </div>
            
            <form class="register-form" id="registerForm" method="POST">
              @csrf
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="name" class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-user"></i></span>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter your full name" required>
                  </div>
                  <div class="invalid-feedback"></div>
                </div>
                
                <div class="col-md-6 mb-3">
                  <label for="username" class="form-label fw-bold">Username <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-at"></i></span>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Choose a username" required>
                  </div>
                  <div class="invalid-feedback"></div>
                </div>
              </div>
              
              <div class="mb-3">
                <label for="email" class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                  <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email address" required>
                </div>
                <div class="invalid-feedback"></div>
              </div>
              
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="password" class="form-label fw-bold">Password <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Create a password" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                      <i class="fa fa-eye"></i>
                    </button>
                  </div>
                  <div class="invalid-feedback"></div>
                </div>
                
                <div class="col-md-6 mb-3">
                  <label for="confirm_password" class="form-label fw-bold">Confirm Password <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-lock"></i></span>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirm">
                      <i class="fa fa-eye"></i>
                    </button>
                  </div>
                  <div class="invalid-feedback"></div>
                </div>
              </div>
              
              <div class="mb-3">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="agreeTerms" name="terms" required>
                  <label class="form-check-label" for="agreeTerms">
                    I agree to the <a href="{{url('terms')}}" target="_blank" class="text-decoration-none">Terms & Conditions</a> and <a href="{{url('privacy-policy')}}" target="_blank" class="text-decoration-none">Privacy Policy</a>
                  </label>
                </div>
                <div class="invalid-feedback"></div>
              </div>
              
              <div class="d-grid mb-3">
                <button type="submit" class="btn theme-orange btn-lg fw-bold">
                  <i class="fa fa-user-plus me-2"></i>Create Account
                </button>
               
              </div>
              
              <div class="res-msg text-center"></div>
              
              <div class="text-center">
                <p class="mb-0">Already have an account? 
                  <a href="{{url('login')}}" class="text-decoration-none fw-bold">Sign in here</a>
                </p>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
  @endsection
  @push('scripts')
  <script type="text/javascript">
   $(document).ready(function() {
      console.log('Register form script loaded');
      
      // Password toggle functionality
      $('#togglePassword, #togglePasswordConfirm').click(function(){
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
      
      // Test validation button
      $('#testRegisterValidation').click(function(){
        console.log('Test register validation clicked');
        if ($('#registerForm').length) {
          console.log('Register form found, triggering validation');
          var isValid = $('#registerForm').valid();
          console.log('Register form is valid:', isValid);
        } else {
          console.log('Register form not found');
        }
      });

      // Check if jQuery validation is loaded
      if (typeof $.validator === 'undefined') {
        console.error('jQuery Validation plugin not loaded');
        return;
      }

      console.log('Initializing register form validation');

      // Custom validation methods
      $.validator.addMethod("noSpace", function (value, element) {
        return this.optional(element) || value.indexOf(" ") < 0 && value !== "";
      }, "No spaces allowed.");

      $.validator.addMethod("emailFormat", function (value, element) {
        return this.optional(element) || /^[\w\-\.\+]+\@[a-zA-Z0-9\.\-]+\.[a-zA-z]{2,4}$/.test(value);
      }, "Please enter a valid email address.");

      $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
      });

      $('#registerForm').validate({
        rules: {
          name: {
            required: true,
            minlength: 2
          },
          email: {
            required: true,
            email: true,
            emailFormat: true,
            remote: {
              url: "{{route('front.validateEmail')}}",
              type: "get",
              data: {
                email: function() {
                  return $("#email").val();
                }
              }
            }
          },
          username: {
            required: true,
            minlength: 3,
            noSpace: true,
            remote: {
              url: "{{route('front.validateUsername')}}",
              type: "get",
              data: {
                username: function() {
                  return $("#username").val();
                }
              }
            }
          },
          password: {
            required: true,
            minlength: 8,
            noSpace: true
          },
          confirm_password: {
            required: true,
            equalTo: '#password'
          },
          terms: {
            required: true
          }
        },
        messages: {
          name: {
            required: "Please enter your full name",
            minlength: "Name must be at least 2 characters"
          },
          email: {
            required: "Please enter your email address",
            email: "Please enter a valid email address",
            remote: "This email is already registered"
          },
          username: {
            required: "Please choose a username",
            minlength: "Username must be at least 3 characters",
            noSpace: "Username cannot contain spaces",
            remote: "This username is already taken"
          },
          password: {
            required: "Please create a password",
            minlength: "Password must be at least 8 characters",
            noSpace: "Password cannot contain spaces"
          },
          confirm_password: {
            required: "Please confirm your password",
            equalTo: "Passwords do not match"
          },
          terms: {
            required: "You must agree to the terms and conditions"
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
          var _this = $('#registerForm');
          var form_data = _this.serialize();

          $.ajax({
            type: 'POST',
            url: "{{route('front.userRegister')}}",
            data: form_data,
            beforeSend: function() {
              _this.find('[type="submit"]').prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-2"></i>Creating Account...');
              $('.res-msg').html('');
            },
            success: function(response) {
              console.log('Response:', response);
              if (response.status) {
                $('.res-msg').html(`<div class="alert alert-success">${response.msg}</div>`);
                _this[0].reset();
                setTimeout(function(){
                  window.location.href = "{{url('login')}}";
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
              _this.find('[type="submit"]').prop('disabled', false).html('<i class="fa fa-user-plus me-2"></i>Create Account');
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