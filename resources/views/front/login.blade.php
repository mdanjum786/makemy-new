@auth
<script type="text/javascript">
  window.location.href = "{{url('dashboard')}}"
</script>
@endauth
  @extends('front.layouts.layout2')

  @section('content')
  
  <!-- Login Section -->
  <section class="login-section py-5" style="background: #e38b00; min-height: 100vh;">
    <div class="container">
      <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-lg-5 col-md-7 col-sm-9">
          <div class="login-card" style="background: white; border-radius: 15px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); padding: 40px;">
            <div class="text-center mb-4">
              <!-- <img src="{{asset('/')}}assets/front/images/logo.png" alt="MakeMyCarrier" style="max-height: 60px; margin-bottom: 20px;"> -->
              <h2 class="fw-bold text-dark mb-2">Welcome Back!</h2>
              <p class="text-muted">Sign in to continue your learning journey</p>
            </div>
            
            <form class="login-form" id="loginForm">
              @csrf
              <div class="mb-3">
                <label for="username" class="form-label fw-bold">Email/Username <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fa fa-user"></i></span>
                  <input type="text" class="form-control" id="username" name="username" placeholder="Enter your email or username" required>
                </div>
                <div class="invalid-feedback"></div>
              </div>
              
              <div class="mb-3">
                <label for="password" class="form-label fw-bold">Password <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fa fa-lock"></i></span>
                  <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                  <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                    <i class="fa fa-eye"></i>
                  </button>
                </div>
                <div class="invalid-feedback"></div>
              </div>
              
              <div class="mb-3 d-flex justify-content-between align-items-center">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="rememberMe" name="remember">
                  <label class="form-check-label" for="rememberMe">Remember me</label>
                </div>
                <a href="{{url('forget-password')}}" class="text-decoration-none">Forgot Password?</a>
              </div>
              
              <div class="d-grid mb-3">
                <button type="submit" class="btn theme-orange btn-lg fw-bold">
                  <i class="fa fa-sign-in-alt me-2"></i>Sign In
                </button>
               
              </div>
              
              <div class="res-msg text-center"></div>
              
              <div class="text-center">
                <p class="mb-0">Don't have an account? 
                  <a href="{{url('register')}}" class="text-decoration-none fw-bold">Register here</a>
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
      $(document).ready(function(){
        console.log('Login form script loaded');
        
        // Password toggle functionality
        $('#togglePassword').click(function(){
          const passwordField = $('#password');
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
        $('#testValidation').click(function(){
          console.log('Test validation clicked');
          if ($('#loginForm').length) {
            console.log('Form found, triggering validation');
            var isValid = $('#loginForm').valid();
            console.log('Form is valid:', isValid);
            if (!isValid) {
              console.log('Validation errors:', validator.errorList);
            }
          } else {
            console.log('Form not found');
          }
        });
        
        // Check if jQuery validation is loaded
        if (typeof $.validator === 'undefined') {
          console.error('jQuery Validation plugin not loaded');
          return;
        }
        
        console.log('Initializing login form validation');
        console.log('Form element found:', $('#loginForm').length);
        
        // Custom validation for login form
        var validator = $('#loginForm').validate({
            rules: {
                username: {
                    required: true,
                    minlength: 3
                },
                password: {
                    required: true,
                    minlength: 6
                }
            },
            messages: {
                username: {
                    required: "Please enter your email or username",
                    minlength: "Username must be at least 3 characters"
                },
                password: {
                    required: "Please enter your password",
                    minlength: "Password must be at least 6 characters"
                }
            },
            errorElement: 'div',
            errorPlacement: function(error, element) {
                console.log('Error placement for element:', element.name);
                error.addClass('invalid-feedback');
                error.insertAfter(element);
            },
            highlight: function(element, errorClass, validClass) {
                console.log('Highlighting element:', element.name);
                $(element).addClass('is-invalid').removeClass('is-valid');
            },
            unhighlight: function(element, errorClass, validClass) {
                console.log('Unhighlighting element:', element.name);
                $(element).removeClass('is-invalid').addClass('is-valid');
            },
            success: function(label, element) {
                console.log('Validation success for element:', element.name);
            },
            submitHandler: function(form) {
                let _this = $('#loginForm');
                let form_data = $('#loginForm').serialize();
                
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                
                $.ajax({
                    type: 'POST',
                    url: "{{route('front.auth-user')}}",
                    data: form_data,
                    beforeSend: function(){
                        _this.find('[type="submit"]').prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-2"></i>Signing In...');
                        $('.res-msg').html('');
                    },
                    success: function(response) {
                        console.log('response ', response);
                        if(response.status){
                            $('.res-msg').html(`<div class="alert alert-success">${response.msg}</div>`);
                            setTimeout(function(){
                                window.location.href = "{{url('dashboard')}}";
                            }, 1000);
                            return false;
                        }
                        
                        let errors = response.errors;
                        if(errors){
                            $.each(errors, function(key, value) {
                                const field = _this.find(`[name="${key}"]`);
                                field.addClass('is-invalid');
                                field.siblings('.invalid-feedback').text(value[0]);
                            }); 
                        }
                        $('.res-msg').html(`<div class="alert alert-danger">${response.msg}</div>`);
                    },
                    complete: function(){
                        _this.find('[type="submit"]').prop('disabled', false).html('<i class="fa fa-sign-in-alt me-2"></i>Sign In');
                    },
                    error: function(xhr, status, error){
                        console.log('error ', error);
                        $('.res-msg').html(`<div class="alert alert-danger">Something went wrong. Please try again.</div>`);
                    }
                });
                return false;
            },
            invalidHandler: function(event, validator) {
                console.log('Form validation failed');
                console.log('Number of invalid fields:', validator.numberOfInvalids());
            }
        });
      });
  </script>
  @endpush